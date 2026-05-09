<?php

namespace Tests\Feature;

use App\Models\Concept;
use App\Models\Domain;
use App\Models\StudySession;
use App\Models\Subdomain;
use App\Models\Tenant;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudySessionTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;
    private Tenant $otherTenant;
    private User $admin;
    private User $member;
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
        $this->member = User::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->member->assignRole('member');
        $this->viewer = User::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->viewer->assignRole('viewer');

        // Create a concept for this tenant
        $domain     = Domain::create(['tenant_id' => $this->tenant->id, 'name' => 'Filosofia', 'priority' => 3, 'is_active' => true]);
        $subdomain  = Subdomain::create(['tenant_id' => $this->tenant->id, 'domain_id' => $domain->id, 'name' => 'Antiga', 'order' => 1]);
        $topic      = Topic::create(['tenant_id' => $this->tenant->id, 'subdomain_id' => $subdomain->id, 'name' => 'Platão', 'order' => 1, 'is_skipped' => false]);
        $this->concept = Concept::create(['tenant_id' => $this->tenant->id, 'topic_id' => $topic->id, 'name' => 'Alegoria da Caverna', 'difficulty' => 3, 'weight' => 1.00, 'order' => 1, 'is_skipped' => false]);
    }

    public function test_study_sessions_index_accessible(): void
    {
        $this->actingAs($this->admin)->get('/study-sessions')
            ->assertOk()
            ->assertInertia(fn ($p) => $p->component('StudySessions/Index'));
    }

    public function test_study_sessions_index_requires_auth(): void
    {
        $this->get('/study-sessions')->assertRedirect('/login');
    }

    public function test_only_own_sessions_shown(): void
    {
        $session = StudySession::create([
            'tenant_id' => $this->tenant->id, 'user_id' => $this->admin->id,
            'concept_id' => $this->concept->id, 'date' => today()->toDateString(),
            'duration_minutes' => 30,
        ]);

        $otherUser = User::factory()->create(['tenant_id' => $this->tenant->id]);
        $otherUser->assignRole('member');
        StudySession::create([
            'tenant_id' => $this->tenant->id, 'user_id' => $otherUser->id,
            'concept_id' => $this->concept->id, 'date' => today()->toDateString(),
            'duration_minutes' => 45,
        ]);

        $this->actingAs($this->admin)->get('/study-sessions')
            ->assertInertia(fn ($p) => $p
                ->component('StudySessions/Index')
                ->has('sessionsByDay')
            );
    }

    public function test_admin_can_create_study_session(): void
    {
        $this->actingAs($this->admin)->post('/study-sessions', [
            'concept_id'       => $this->concept->id,
            'date'             => today()->toDateString(),
            'duration_minutes' => 45,
        ])->assertRedirect('/study-sessions');

        $this->assertDatabaseHas('study_sessions', [
            'user_id'    => $this->admin->id,
            'concept_id' => $this->concept->id,
            'tenant_id'  => $this->tenant->id,
        ]);
    }

    public function test_member_can_create_study_session(): void
    {
        $this->actingAs($this->member)->post('/study-sessions', [
            'concept_id'       => $this->concept->id,
            'date'             => today()->toDateString(),
            'duration_minutes' => 30,
        ])->assertRedirect('/study-sessions');
    }

    public function test_viewer_cannot_create_study_session(): void
    {
        $this->actingAs($this->viewer)->post('/study-sessions', [
            'concept_id'       => $this->concept->id,
            'date'             => today()->toDateString(),
            'duration_minutes' => 30,
        ])->assertForbidden();
    }

    public function test_create_session_validates_concept_belongs_to_tenant(): void
    {
        $otherDomain    = Domain::create(['tenant_id' => $this->otherTenant->id, 'name' => 'OtherD', 'priority' => 1, 'is_active' => true]);
        $otherSubdomain = Subdomain::create(['tenant_id' => $this->otherTenant->id, 'domain_id' => $otherDomain->id, 'name' => 'OtherS', 'order' => 1]);
        $otherTopic     = Topic::create(['tenant_id' => $this->otherTenant->id, 'subdomain_id' => $otherSubdomain->id, 'name' => 'OtherT', 'order' => 1, 'is_skipped' => false]);
        $otherConcept   = Concept::create(['tenant_id' => $this->otherTenant->id, 'topic_id' => $otherTopic->id, 'name' => 'OtherC', 'difficulty' => 1, 'weight' => 1.00, 'order' => 1, 'is_skipped' => false]);

        $this->actingAs($this->admin)->post('/study-sessions', [
            'concept_id'       => $otherConcept->id,
            'date'             => today()->toDateString(),
            'duration_minutes' => 30,
        ])->assertSessionHasErrors(['concept_id']);
    }

    public function test_user_can_delete_own_session(): void
    {
        $session = StudySession::create([
            'tenant_id' => $this->tenant->id, 'user_id' => $this->member->id,
            'concept_id' => $this->concept->id, 'date' => today()->toDateString(),
            'duration_minutes' => 20,
        ]);

        $this->actingAs($this->member)->delete("/study-sessions/{$session->id}")
            ->assertRedirect('/study-sessions');

        $this->assertDatabaseMissing('study_sessions', ['id' => $session->id]);
    }

    public function test_user_cannot_delete_others_session(): void
    {
        $session = StudySession::create([
            'tenant_id' => $this->tenant->id, 'user_id' => $this->admin->id,
            'concept_id' => $this->concept->id, 'date' => today()->toDateString(),
            'duration_minutes' => 20,
        ]);

        $this->actingAs($this->member)->delete("/study-sessions/{$session->id}")
            ->assertForbidden();
    }
}
