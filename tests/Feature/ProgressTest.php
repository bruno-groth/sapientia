<?php

namespace Tests\Feature;

use App\Models\Concept;
use App\Models\Domain;
use App\Models\StudySession;
use App\Models\Subdomain;
use App\Models\Tenant;
use App\Models\Topic;
use App\Models\User;
use App\Models\UserConceptProgress;
use App\Services\ProgressService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgressTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;
    private User $admin;
    private Concept $concept;
    private Domain $domain;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->tenant = Tenant::create([
            'name'      => 'Progress Tenant',
            'domain'    => 'prog.localhost',
            'subdomain' => 'prog',
            'slug'      => 'progress-tenant',
            'plan'      => 'free',
            'is_active' => true,
        ]);

        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesAndPermissionsSeeder']);

        $this->tenant->makeCurrent();

        $this->admin = User::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->admin->assignRole('admin');

        // Build minimal hierarchy: Domain → Subdomain → Topic → Concept
        $this->domain = Domain::create([
            'tenant_id'  => $this->tenant->id,
            'name'       => 'Test Domain',
            'color'      => '#2D7DF6',
            'priority'   => 1,
            'is_active'  => true,
        ]);

        $subdomain = Subdomain::create([
            'tenant_id' => $this->tenant->id,
            'domain_id' => $this->domain->id,
            'name'      => 'Subdomain A',
            'order'     => 1,
        ]);

        $topic = Topic::create([
            'tenant_id'    => $this->tenant->id,
            'subdomain_id' => $subdomain->id,
            'name'         => 'Topic A',
            'order'        => 1,
            'is_skipped'   => false,
        ]);

        $this->concept = Concept::create([
            'tenant_id'  => $this->tenant->id,
            'topic_id'   => $topic->id,
            'name'       => 'Concept A',
            'difficulty' => 2,
            'weight'     => 1.00,
            'order'      => 1,
            'is_skipped' => false,
        ]);
    }

    // ─── Observer (3.1.2 / 3.1.3) ──────────────────────────────────────────

    public function test_study_session_creates_progress_record(): void
    {
        StudySession::create([
            'tenant_id'        => $this->tenant->id,
            'user_id'          => $this->admin->id,
            'concept_id'       => $this->concept->id,
            'date'             => today(),
            'duration_minutes' => 30,
        ]);

        $progress = UserConceptProgress::where('user_id', $this->admin->id)
            ->where('concept_id', $this->concept->id)
            ->first();

        $this->assertNotNull($progress);
        $this->assertEquals('in_progress', $progress->status);
        $this->assertEquals(0.25, (float) $progress->mastery_score);
    }

    public function test_multiple_sessions_increment_mastery_to_completed(): void
    {
        for ($i = 0; $i < 4; $i++) {
            StudySession::create([
                'tenant_id'        => $this->tenant->id,
                'user_id'          => $this->admin->id,
                'concept_id'       => $this->concept->id,
                'date'             => today()->subDays($i),
                'duration_minutes' => 30,
            ]);
        }

        $progress = UserConceptProgress::where('user_id', $this->admin->id)
            ->where('concept_id', $this->concept->id)
            ->first();

        $this->assertEquals('completed', $progress->status);
        $this->assertEquals(1.0, (float) $progress->mastery_score);
    }

    public function test_mastery_does_not_exceed_one(): void
    {
        for ($i = 0; $i < 6; $i++) {
            StudySession::create([
                'tenant_id'        => $this->tenant->id,
                'user_id'          => $this->admin->id,
                'concept_id'       => $this->concept->id,
                'date'             => today()->subDays($i),
                'duration_minutes' => 30,
            ]);
        }

        $progress = UserConceptProgress::where('user_id', $this->admin->id)
            ->where('concept_id', $this->concept->id)
            ->first();

        $this->assertEquals(1.0, (float) $progress->mastery_score);
        $this->assertEquals('completed', $progress->status);
    }

    // ─── ProgressService (3.2.4) ────────────────────────────────────────────

    public function test_progress_service_returns_domain_progress(): void
    {
        UserConceptProgress::create([
            'tenant_id'     => $this->tenant->id,
            'user_id'       => $this->admin->id,
            'concept_id'    => $this->concept->id,
            'status'        => 'completed',
            'mastery_score' => 1.00,
        ]);

        $service = new ProgressService();
        $domains = $service->domainProgress($this->admin);
        $overall = $service->overallProgress($this->admin);

        $this->assertCount(1, $domains);
        $this->assertEquals(1.0, $domains->first()['progress']);
        $this->assertEquals(1, $domains->first()['completed']);
        $this->assertEquals(1.0, $overall);
    }

    public function test_progress_excludes_skipped_concepts(): void
    {
        $this->concept->update(['is_skipped' => true]);

        UserConceptProgress::create([
            'tenant_id'     => $this->tenant->id,
            'user_id'       => $this->admin->id,
            'concept_id'    => $this->concept->id,
            'status'        => 'completed',
            'mastery_score' => 1.00,
        ]);

        $service = new ProgressService();
        $domains = $service->domainProgress($this->admin);

        $this->assertEquals(0, $domains->first()['concept_count']);
        $this->assertEquals(0.0, $domains->first()['progress']);
    }

    public function test_progress_excludes_skipped_topics(): void
    {
        // Mark the parent topic as skipped
        $this->concept->topic->update(['is_skipped' => true]);

        UserConceptProgress::create([
            'tenant_id'     => $this->tenant->id,
            'user_id'       => $this->admin->id,
            'concept_id'    => $this->concept->id,
            'status'        => 'completed',
            'mastery_score' => 1.00,
        ]);

        $service = new ProgressService();
        $domains = $service->domainProgress($this->admin);

        // Topic is skipped, so no concepts in progress calculation
        $this->assertEquals(0, $domains->first()['concept_count']);
    }

    public function test_progress_with_no_sessions_is_zero(): void
    {
        $service = new ProgressService();
        $overall = $service->overallProgress($this->admin);

        $this->assertEquals(0.0, $overall);
    }

    public function test_detailed_progress_includes_subdomain_breakdown(): void
    {
        UserConceptProgress::create([
            'tenant_id'     => $this->tenant->id,
            'user_id'       => $this->admin->id,
            'concept_id'    => $this->concept->id,
            'status'        => 'in_progress',
            'mastery_score' => 0.50,
        ]);

        $service  = new ProgressService();
        $detailed = $service->detailedProgress($this->admin);

        $domain = $detailed->first();
        $this->assertArrayHasKey('subdomains', $domain);
        $this->assertCount(1, $domain['subdomains']);

        $sub = $domain['subdomains'][0];
        $this->assertArrayHasKey('topics', $sub);
        $this->assertCount(1, $sub['topics']);

        $topic = $sub['topics'][0];
        $concept = $topic['concepts'][0];
        $this->assertEquals('in_progress', $concept['status']);
        $this->assertEquals(0.50, $concept['mastery_score']);
    }

    // ─── Progress page (3.3.6) ───────────────────────────────────────────────

    public function test_progress_page_accessible(): void
    {
        $this->actingAs($this->admin)
            ->get('/progress')
            ->assertOk()
            ->assertInertia(fn ($p) => $p->component('Progress/Index'));
    }

    public function test_progress_page_requires_auth(): void
    {
        $this->get('/progress')->assertRedirect('/login');
    }
}
