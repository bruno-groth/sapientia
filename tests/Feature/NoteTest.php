<?php

namespace Tests\Feature;

use App\Models\Concept;
use App\Models\Domain;
use App\Models\Note;
use App\Models\Subdomain;
use App\Models\Tenant;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;
    private Tenant $otherTenant;
    private User $admin;
    private User $member;
    private User $viewer;
    private Concept $concept;
    private Domain $domain;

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

        $this->domain    = Domain::create(['tenant_id' => $this->tenant->id, 'name' => 'Filosofia', 'priority' => 3, 'is_active' => true]);
        $subdomain       = Subdomain::create(['tenant_id' => $this->tenant->id, 'domain_id' => $this->domain->id, 'name' => 'Antiga', 'order' => 1]);
        $topic           = Topic::create(['tenant_id' => $this->tenant->id, 'subdomain_id' => $subdomain->id, 'name' => 'Platão', 'order' => 1, 'is_skipped' => false]);
        $this->concept   = Concept::create(['tenant_id' => $this->tenant->id, 'topic_id' => $topic->id, 'name' => 'Alegoria da Caverna', 'difficulty' => 3, 'weight' => 1.00, 'order' => 1, 'is_skipped' => false]);
    }

    // ─── Index ────────────────────────────────────────────────────────────────

    public function test_notes_index_accessible(): void
    {
        $this->actingAs($this->admin)->get('/notes')
            ->assertOk()
            ->assertInertia(fn ($p) => $p->component('Notes/Index'));
    }

    public function test_notes_index_requires_auth(): void
    {
        $this->get('/notes')->assertRedirect('/login');
    }

    // ─── Store ────────────────────────────────────────────────────────────────

    public function test_admin_can_create_note(): void
    {
        $this->actingAs($this->admin)->post('/notes', [
            'content'    => 'A virtude é o meio-termo.',
            'domain_id'  => $this->domain->id,
            'concept_id' => $this->concept->id,
        ])->assertRedirect();

        $this->assertDatabaseHas('notes', [
            'user_id'   => $this->admin->id,
            'tenant_id' => $this->tenant->id,
            'content'   => 'A virtude é o meio-termo.',
        ]);
    }

    public function test_member_can_create_note(): void
    {
        $this->actingAs($this->member)->post('/notes', [
            'content' => 'Reflexão livre.',
        ])->assertRedirect();

        $this->assertDatabaseHas('notes', [
            'user_id'   => $this->member->id,
            'tenant_id' => $this->tenant->id,
        ]);
    }

    public function test_viewer_cannot_create_note(): void
    {
        $this->actingAs($this->viewer)->post('/notes', [
            'content' => 'Tentativa de nota.',
        ])->assertForbidden();
    }

    public function test_content_is_required(): void
    {
        $this->actingAs($this->admin)->post('/notes', [
            'content' => '',
        ])->assertSessionHasErrors(['content']);
    }

    // ─── Show ─────────────────────────────────────────────────────────────────

    public function test_admin_can_view_own_note(): void
    {
        $note = Note::create([
            'tenant_id' => $this->tenant->id,
            'user_id'   => $this->admin->id,
            'content'   => 'Minha nota.',
        ]);

        $this->actingAs($this->admin)->get("/notes/{$note->id}")
            ->assertOk()
            ->assertInertia(fn ($p) => $p->component('Notes/Show'));
    }

    // ─── Update ───────────────────────────────────────────────────────────────

    public function test_admin_can_update_note(): void
    {
        $note = Note::create([
            'tenant_id' => $this->tenant->id,
            'user_id'   => $this->admin->id,
            'content'   => 'Conteúdo original.',
        ]);

        $this->actingAs($this->admin)->put("/notes/{$note->id}", [
            'content' => 'Conteúdo actualizado.',
        ])->assertRedirect();

        $this->assertDatabaseHas('notes', [
            'id'      => $note->id,
            'content' => 'Conteúdo actualizado.',
        ]);
    }

    public function test_member_cannot_update_others_note(): void
    {
        $note = Note::create([
            'tenant_id' => $this->tenant->id,
            'user_id'   => $this->admin->id,
            'content'   => 'Nota do admin.',
        ]);

        $this->actingAs($this->member)->put("/notes/{$note->id}", [
            'content' => 'Tentativa.',
        ])->assertForbidden();
    }

    // ─── Destroy ──────────────────────────────────────────────────────────────

    public function test_user_can_delete_own_note(): void
    {
        $note = Note::create([
            'tenant_id' => $this->tenant->id,
            'user_id'   => $this->member->id,
            'content'   => 'Para apagar.',
        ]);

        $this->actingAs($this->member)->delete("/notes/{$note->id}")
            ->assertRedirect('/notes');

        $this->assertSoftDeleted('notes', ['id' => $note->id]);
    }

    public function test_member_cannot_delete_others_note(): void
    {
        $note = Note::create([
            'tenant_id' => $this->tenant->id,
            'user_id'   => $this->admin->id,
            'content'   => 'Nota do admin.',
        ]);

        $this->actingAs($this->member)->delete("/notes/{$note->id}")
            ->assertForbidden();
    }

    // ─── Tenant Isolation ─────────────────────────────────────────────────────

    public function test_user_cannot_view_note_from_another_tenant(): void
    {
        $this->otherTenant->makeCurrent();
        $otherUser = User::factory()->create(['tenant_id' => $this->otherTenant->id]);
        $otherUser->assignRole('admin');

        $otherNote = Note::create([
            'tenant_id' => $this->otherTenant->id,
            'user_id'   => $otherUser->id,
            'content'   => 'Nota de outro tenant.',
        ]);

        $this->tenant->makeCurrent();

        $this->actingAs($this->admin)->get("/notes/{$otherNote->id}")
            ->assertNotFound();
    }

    public function test_notes_index_only_shows_own_tenant_notes(): void
    {
        Note::create(['tenant_id' => $this->tenant->id, 'user_id' => $this->admin->id, 'content' => 'Minha nota.']);

        $this->otherTenant->makeCurrent();
        $otherUser = User::factory()->create(['tenant_id' => $this->otherTenant->id]);
        $otherUser->assignRole('admin');
        Note::create(['tenant_id' => $this->otherTenant->id, 'user_id' => $otherUser->id, 'content' => 'Nota outro.']);
        $this->tenant->makeCurrent();

        $response = $this->actingAs($this->admin)->get('/notes');
        $response->assertOk();

        // Only notes for this tenant are visible (TenantScope applies globally)
        $this->assertEquals(1, Note::count());
    }
}
