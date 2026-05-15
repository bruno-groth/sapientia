<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Concept;
use App\Models\Domain;
use App\Models\Note;
use App\Models\StudySession;
use App\Models\Subdomain;
use App\Models\Tenant;
use App\Models\Topic;
use App\Models\User;
use App\Models\UserConceptProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyControllerTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;
    private Tenant $otherTenant;
    private User $admin;
    private User $viewer;
    private Concept $concept;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->tenant = Tenant::create([
            'name' => 'Tenant A', 'domain' => 'a.localhost',
            'subdomain' => 'a', 'slug' => 'tenant-a',
            'plan' => 'free', 'is_active' => true,
        ]);
        $this->otherTenant = Tenant::create([
            'name' => 'Tenant B', 'domain' => 'b.localhost',
            'subdomain' => 'b', 'slug' => 'tenant-b',
            'plan' => 'free', 'is_active' => true,
        ]);

        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesAndPermissionsSeeder']);
        $this->tenant->makeCurrent();

        $this->admin = User::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->admin->assignRole('admin');
        $this->viewer = User::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->viewer->assignRole('viewer');

        $domain        = Domain::create(['tenant_id' => $this->tenant->id, 'name' => 'Filosofia', 'priority' => 3, 'is_active' => true]);
        $subdomain     = Subdomain::create(['tenant_id' => $this->tenant->id, 'domain_id' => $domain->id, 'name' => 'Antiga', 'order' => 1]);
        $topic         = Topic::create(['tenant_id' => $this->tenant->id, 'subdomain_id' => $subdomain->id, 'name' => 'Platão', 'order' => 1, 'is_skipped' => false]);
        $this->concept = Concept::create(['tenant_id' => $this->tenant->id, 'topic_id' => $topic->id, 'name' => 'Alegoria da Caverna', 'difficulty' => 3, 'weight' => 1.00, 'order' => 1, 'is_skipped' => false]);
    }

    // ─── Show ─────────────────────────────────────────────────────────────────

    public function test_study_show_renders_correct_page(): void
    {
        $this->actingAs($this->admin)
            ->get("/concepts/{$this->concept->id}/study")
            ->assertOk()
            ->assertInertia(fn ($p) => $p
                ->component('Study/Show')
                ->has('concept')
                ->has('books')
                ->has('previousNotes')
            );
    }

    public function test_study_show_requires_auth(): void
    {
        $this->get("/concepts/{$this->concept->id}/study")
            ->assertRedirect('/login');
    }

    public function test_viewer_can_access_study_show(): void
    {
        $this->actingAs($this->viewer)
            ->get("/concepts/{$this->concept->id}/study")
            ->assertOk();
    }

    public function test_viewer_cannot_create_study_session(): void
    {
        $this->actingAs($this->viewer)->post("/concepts/{$this->concept->id}/study-session", [
            'date'             => today()->toDateString(),
            'duration_minutes' => 30,
            'status'           => 'in_progress',
        ])->assertForbidden();
    }

    // ─── Store Session ────────────────────────────────────────────────────────

    public function test_store_session_creates_study_session(): void
    {
        $this->actingAs($this->admin)->post("/concepts/{$this->concept->id}/study-session", [
            'date'             => today()->toDateString(),
            'duration_minutes' => 30,
            'status'           => 'in_progress',
            'notes'            => null,
        ])->assertRedirect();

        $this->assertDatabaseHas('study_sessions', [
            'user_id'          => $this->admin->id,
            'concept_id'       => $this->concept->id,
            'tenant_id'        => $this->tenant->id,
            'duration_minutes' => 30,
        ]);
    }

    public function test_store_session_updates_user_concept_progress(): void
    {
        $this->actingAs($this->admin)->post("/concepts/{$this->concept->id}/study-session", [
            'date'             => today()->toDateString(),
            'duration_minutes' => 45,
            'status'           => 'in_progress',
        ]);

        $this->assertDatabaseHas('user_concept_progress', [
            'user_id'    => $this->admin->id,
            'concept_id' => $this->concept->id,
            'status'     => 'in_progress',
        ]);
    }

    public function test_store_session_with_completed_status_sets_mastery_to_one(): void
    {
        $this->actingAs($this->admin)->post("/concepts/{$this->concept->id}/study-session", [
            'date'             => today()->toDateString(),
            'duration_minutes' => 60,
            'status'           => 'completed',
        ]);

        $progress = UserConceptProgress::where('user_id', $this->admin->id)
            ->where('concept_id', $this->concept->id)
            ->first();

        $this->assertEquals('completed', $progress->status);
        $this->assertEquals(1.0, (float) $progress->mastery_score);
    }

    public function test_store_session_creates_note_when_notes_provided(): void
    {
        $this->actingAs($this->admin)->post("/concepts/{$this->concept->id}/study-session", [
            'date'             => today()->toDateString(),
            'duration_minutes' => 30,
            'status'           => 'in_progress',
            'notes'            => 'O hábito como mecanismo de virtude.',
        ]);

        $this->assertDatabaseHas('notes', [
            'user_id'    => $this->admin->id,
            'concept_id' => $this->concept->id,
            'content'    => 'O hábito como mecanismo de virtude.',
        ]);
    }

    public function test_store_session_does_not_create_note_when_notes_empty(): void
    {
        $this->actingAs($this->admin)->post("/concepts/{$this->concept->id}/study-session", [
            'date'             => today()->toDateString(),
            'duration_minutes' => 30,
            'status'           => 'in_progress',
            'notes'            => null,
        ]);

        $this->assertEquals(0, Note::count());
    }

    public function test_store_session_redirects_to_calendar_with_day(): void
    {
        $date = today()->toDateString();

        $this->actingAs($this->admin)->post("/concepts/{$this->concept->id}/study-session", [
            'date'             => $date,
            'duration_minutes' => 30,
            'status'           => 'in_progress',
        ])->assertRedirect(route('study-sessions.index', ['day' => $date]));
    }

    public function test_store_session_with_book_reference(): void
    {
        $book = Book::create([
            'tenant_id' => $this->tenant->id,
            'title'     => 'A República',
            'author'    => 'Platão',
        ]);

        $this->actingAs($this->admin)->post("/concepts/{$this->concept->id}/study-session", [
            'date'             => today()->toDateString(),
            'duration_minutes' => 30,
            'status'           => 'in_progress',
            'book_id'          => $book->id,
        ]);

        $this->assertDatabaseHas('study_sessions', [
            'concept_id' => $this->concept->id,
            'book_id'    => $book->id,
        ]);
    }

    // ─── Tenant Isolation ─────────────────────────────────────────────────────

    public function test_user_cannot_study_concept_from_another_tenant(): void
    {
        $this->otherTenant->makeCurrent();
        $otherUser    = User::factory()->create(['tenant_id' => $this->otherTenant->id]);
        $otherUser->assignRole('admin');
        $otherDomain  = Domain::create(['tenant_id' => $this->otherTenant->id, 'name' => 'Other', 'priority' => 1, 'is_active' => true]);
        $otherSub     = Subdomain::create(['tenant_id' => $this->otherTenant->id, 'domain_id' => $otherDomain->id, 'name' => 'OtherS', 'order' => 1]);
        $otherTopic   = Topic::create(['tenant_id' => $this->otherTenant->id, 'subdomain_id' => $otherSub->id, 'name' => 'OtherT', 'order' => 1, 'is_skipped' => false]);
        $otherConcept = Concept::create(['tenant_id' => $this->otherTenant->id, 'topic_id' => $otherTopic->id, 'name' => 'OtherC', 'difficulty' => 1, 'weight' => 1.00, 'order' => 1, 'is_skipped' => false]);
        $this->tenant->makeCurrent();

        $this->actingAs($this->admin)
            ->get("/concepts/{$otherConcept->id}/study")
            ->assertNotFound();
    }

    public function test_user_cannot_post_session_for_concept_from_another_tenant(): void
    {
        $this->otherTenant->makeCurrent();
        $otherUser    = User::factory()->create(['tenant_id' => $this->otherTenant->id]);
        $otherUser->assignRole('admin');
        $otherDomain  = Domain::create(['tenant_id' => $this->otherTenant->id, 'name' => 'Other', 'priority' => 1, 'is_active' => true]);
        $otherSub     = Subdomain::create(['tenant_id' => $this->otherTenant->id, 'domain_id' => $otherDomain->id, 'name' => 'OtherS', 'order' => 1]);
        $otherTopic   = Topic::create(['tenant_id' => $this->otherTenant->id, 'subdomain_id' => $otherSub->id, 'name' => 'OtherT', 'order' => 1, 'is_skipped' => false]);
        $otherConcept = Concept::create(['tenant_id' => $this->otherTenant->id, 'topic_id' => $otherTopic->id, 'name' => 'OtherC', 'difficulty' => 1, 'weight' => 1.00, 'order' => 1, 'is_skipped' => false]);
        $this->tenant->makeCurrent();

        $this->actingAs($this->admin)->post("/concepts/{$otherConcept->id}/study-session", [
            'date'             => today()->toDateString(),
            'duration_minutes' => 30,
            'status'           => 'in_progress',
        ])->assertNotFound();
    }
}
