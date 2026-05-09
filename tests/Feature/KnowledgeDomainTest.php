<?php

namespace Tests\Feature;

use App\Models\Domain;
use App\Models\Subdomain;
use App\Models\Tenant;
use App\Models\Topic;
use App\Models\Concept;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KnowledgeDomainTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;
    private Tenant $otherTenant;
    private User $admin;
    private User $member;
    private User $viewer;
    private User $otherAdmin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->tenant = Tenant::create([
            'name' => 'Tenant A',
            'domain' => 'a.localhost',
            'subdomain' => 'a',
            'slug' => 'tenant-a',
            'plan' => 'free',
            'is_active' => true,
        ]);

        $this->otherTenant = Tenant::create([
            'name' => 'Tenant B',
            'domain' => 'b.localhost',
            'subdomain' => 'b',
            'slug' => 'tenant-b',
            'plan' => 'free',
            'is_active' => true,
        ]);

        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesAndPermissionsSeeder']);

        $this->tenant->makeCurrent();

        $this->admin = User::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->admin->assignRole('admin');

        $this->member = User::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->member->assignRole('member');

        $this->viewer = User::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->viewer->assignRole('viewer');

        $this->otherAdmin = User::factory()->create(['tenant_id' => $this->otherTenant->id]);
        $this->otherAdmin->assignRole('admin');
    }

    // ─── Index ─────────────────────────────────────────────────────────────

    public function test_domains_index_is_accessible(): void
    {
        $response = $this->actingAs($this->admin)->get('/domains');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page->component('Knowledge/Domains/Index'));
    }

    public function test_domains_index_requires_auth(): void
    {
        $response = $this->get('/domains');

        $response->assertRedirect('/login');
    }

    // ─── Tenant Isolation ──────────────────────────────────────────────────

    public function test_domains_index_only_shows_current_tenant_domains(): void
    {
        $myDomain = Domain::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'My Domain',
            'priority' => 3,
        ]);

        // Create a domain for another tenant (bypassing scope with direct insert)
        \DB::table('domains')->insert([
            'tenant_id' => $this->otherTenant->id,
            'name' => 'Other Domain',
            'priority' => 3,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)->get('/domains');

        $response->assertInertia(fn ($page) =>
            $page->component('Knowledge/Domains/Index')
                ->where('domains.data.0.name', 'My Domain')
                ->has('domains.data', 1) // only 1, not 2
        );
    }

    public function test_cannot_view_domain_from_another_tenant(): void
    {
        $otherDomainId = \DB::table('domains')->insertGetId([
            'tenant_id' => $this->otherTenant->id,
            'name' => 'Other Domain',
            'priority' => 3,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)->get("/domains/{$otherDomainId}");

        // TenantScope causes model not found (404)
        $response->assertNotFound();
    }

    // ─── Create / Store ────────────────────────────────────────────────────

    public function test_admin_can_create_domain(): void
    {
        $response = $this->actingAs($this->admin)->post('/domains', [
            'name' => 'Filosofia',
            'description' => 'Estudo da filosofia',
            'color' => '#2D7DF6',
            'priority' => 4,
            'is_active' => true,
        ]);

        $response->assertRedirect('/domains');
        $this->assertDatabaseHas('domains', [
            'name' => 'Filosofia',
            'tenant_id' => $this->tenant->id,
        ]);
    }

    public function test_member_can_create_domain(): void
    {
        $response = $this->actingAs($this->member)->post('/domains', [
            'name' => 'Economia',
            'priority' => 3,
        ]);

        $response->assertRedirect('/domains');
        $this->assertDatabaseHas('domains', [
            'name' => 'Economia',
            'tenant_id' => $this->tenant->id,
        ]);
    }

    public function test_viewer_cannot_create_domain(): void
    {
        $response = $this->actingAs($this->viewer)->post('/domains', [
            'name' => 'Proibido',
            'priority' => 1,
        ]);

        $response->assertForbidden();
    }

    public function test_domain_requires_name(): void
    {
        $response = $this->actingAs($this->admin)->post('/domains', [
            'priority' => 3,
        ]);

        $response->assertSessionHasErrors('name');
    }

    // ─── Update ────────────────────────────────────────────────────────────

    public function test_admin_can_update_domain(): void
    {
        $domain = Domain::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Old Name',
            'priority' => 2,
        ]);

        $response = $this->actingAs($this->admin)->put("/domains/{$domain->id}", [
            'name' => 'New Name',
        ]);

        $response->assertRedirect("/domains/{$domain->id}");
        $this->assertDatabaseHas('domains', ['id' => $domain->id, 'name' => 'New Name']);
    }

    public function test_viewer_cannot_update_domain(): void
    {
        $domain = Domain::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Protected',
            'priority' => 2,
        ]);

        $response = $this->actingAs($this->viewer)->put("/domains/{$domain->id}", [
            'name' => 'Hacked',
        ]);

        $response->assertForbidden();
    }

    // ─── Delete ────────────────────────────────────────────────────────────

    public function test_admin_can_delete_domain(): void
    {
        $domain = Domain::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'To Delete',
            'priority' => 1,
        ]);

        $response = $this->actingAs($this->admin)->delete("/domains/{$domain->id}");

        $response->assertRedirect('/domains');
        $this->assertSoftDeleted('domains', ['id' => $domain->id]);
    }

    public function test_viewer_cannot_delete_domain(): void
    {
        $domain = Domain::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Protected',
            'priority' => 1,
        ]);

        $response = $this->actingAs($this->viewer)->delete("/domains/{$domain->id}");

        $response->assertForbidden();
    }
}
