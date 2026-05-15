<?php

namespace Tests\Feature;

use App\Models\Concept;
use App\Models\Domain;
use App\Models\LearningPath;
use App\Models\LearningPathItem;
use App\Models\Subdomain;
use App\Models\Tenant;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearningPathTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;
    private Tenant $otherTenant;
    private User $admin;
    private User $member;
    private Concept $concept;
    private Concept $concept2;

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

        $domain        = Domain::create(['tenant_id' => $this->tenant->id, 'name' => 'Filosofia', 'priority' => 3, 'is_active' => true]);
        $subdomain     = Subdomain::create(['tenant_id' => $this->tenant->id, 'domain_id' => $domain->id, 'name' => 'Antiga', 'order' => 1]);
        $topic         = Topic::create(['tenant_id' => $this->tenant->id, 'subdomain_id' => $subdomain->id, 'name' => 'Platão', 'order' => 1, 'is_skipped' => false]);
        $this->concept = Concept::create(['tenant_id' => $this->tenant->id, 'topic_id' => $topic->id, 'name' => 'A República', 'difficulty' => 3, 'weight' => 1.00, 'order' => 1, 'is_skipped' => false]);
        $this->concept2 = Concept::create(['tenant_id' => $this->tenant->id, 'topic_id' => $topic->id, 'name' => 'Alegoria da Caverna', 'difficulty' => 2, 'weight' => 1.00, 'order' => 2, 'is_skipped' => false]);
    }

    // ─── Index ────────────────────────────────────────────────────────────────

    public function test_learning_paths_index_accessible(): void
    {
        $this->actingAs($this->admin)->get('/learning-paths')
            ->assertOk()
            ->assertInertia(fn ($p) => $p->component('Planning/Index'));
    }

    public function test_learning_paths_index_requires_auth(): void
    {
        $this->get('/learning-paths')->assertRedirect('/login');
    }

    // ─── Store ────────────────────────────────────────────────────────────────

    public function test_admin_can_create_learning_path(): void
    {
        $this->actingAs($this->admin)->post('/learning-paths', [
            'name'        => 'Filosofia Clássica',
            'description' => 'Do início ao fim.',
        ])->assertRedirect();

        $this->assertDatabaseHas('learning_paths', [
            'user_id'   => $this->admin->id,
            'tenant_id' => $this->tenant->id,
            'name'      => 'Filosofia Clássica',
            'is_active' => false,
        ]);
    }

    public function test_new_path_is_not_active_by_default(): void
    {
        $this->actingAs($this->admin)->post('/learning-paths', ['name' => 'Nova Trilha']);

        $path = LearningPath::where('user_id', $this->admin->id)->first();
        $this->assertFalse($path->is_active);
    }

    public function test_name_is_required(): void
    {
        $this->actingAs($this->admin)->post('/learning-paths', ['name' => ''])
            ->assertSessionHasErrors(['name']);
    }

    // ─── Show ─────────────────────────────────────────────────────────────────

    public function test_admin_can_view_own_path(): void
    {
        $path = LearningPath::create([
            'tenant_id' => $this->tenant->id,
            'user_id'   => $this->admin->id,
            'name'      => 'Minha Trilha',
            'is_active' => false,
        ]);

        $this->actingAs($this->admin)->get("/learning-paths/{$path->id}")
            ->assertOk()
            ->assertInertia(fn ($p) => $p->component('Planning/Show'));
    }

    // ─── Update ───────────────────────────────────────────────────────────────

    public function test_admin_can_update_path_name(): void
    {
        $path = LearningPath::create([
            'tenant_id' => $this->tenant->id,
            'user_id'   => $this->admin->id,
            'name'      => 'Original',
            'is_active' => false,
        ]);

        $this->actingAs($this->admin)->put("/learning-paths/{$path->id}", [
            'name' => 'Atualizado',
        ])->assertRedirect();

        $this->assertDatabaseHas('learning_paths', ['id' => $path->id, 'name' => 'Atualizado']);
    }

    public function test_member_cannot_update_others_path(): void
    {
        $path = LearningPath::create([
            'tenant_id' => $this->tenant->id,
            'user_id'   => $this->admin->id,
            'name'      => 'Trilha do Admin',
            'is_active' => false,
        ]);

        $this->actingAs($this->member)->put("/learning-paths/{$path->id}", [
            'name' => 'Tentativa',
        ])->assertForbidden();
    }

    // ─── Destroy ──────────────────────────────────────────────────────────────

    public function test_admin_can_delete_own_path(): void
    {
        $path = LearningPath::create([
            'tenant_id' => $this->tenant->id,
            'user_id'   => $this->admin->id,
            'name'      => 'Para Apagar',
            'is_active' => false,
        ]);

        $this->actingAs($this->admin)->delete("/learning-paths/{$path->id}")
            ->assertRedirect('/learning-paths');

        $this->assertSoftDeleted('learning_paths', ['id' => $path->id]);
    }

    // ─── Activate / Deactivate ────────────────────────────────────────────────

    public function test_activate_sets_path_as_active_and_deactivates_others(): void
    {
        $path1 = LearningPath::create([
            'tenant_id' => $this->tenant->id, 'user_id' => $this->admin->id,
            'name' => 'Trilha 1', 'is_active' => true,
        ]);
        $path2 = LearningPath::create([
            'tenant_id' => $this->tenant->id, 'user_id' => $this->admin->id,
            'name' => 'Trilha 2', 'is_active' => false,
        ]);

        $this->actingAs($this->admin)->post("/learning-paths/{$path2->id}/activate")
            ->assertRedirect();

        $this->assertDatabaseHas('learning_paths', ['id' => $path1->id, 'is_active' => false]);
        $this->assertDatabaseHas('learning_paths', ['id' => $path2->id, 'is_active' => true]);
    }

    public function test_deactivate_removes_active_flag(): void
    {
        $path = LearningPath::create([
            'tenant_id' => $this->tenant->id, 'user_id' => $this->admin->id,
            'name' => 'Trilha Activa', 'is_active' => true,
        ]);

        $this->actingAs($this->admin)->post("/learning-paths/{$path->id}/deactivate")
            ->assertRedirect();

        $this->assertDatabaseHas('learning_paths', ['id' => $path->id, 'is_active' => false]);
    }

    // ─── Add / Remove Concept ─────────────────────────────────────────────────

    public function test_add_concept_creates_item_with_auto_order(): void
    {
        $path = LearningPath::create([
            'tenant_id' => $this->tenant->id, 'user_id' => $this->admin->id,
            'name' => 'Trilha', 'is_active' => false,
        ]);

        $this->actingAs($this->admin)->post("/learning-paths/{$path->id}/concepts", [
            'concept_id' => $this->concept->id,
        ])->assertRedirect();

        $this->assertDatabaseHas('learning_path_items', [
            'learning_path_id' => $path->id,
            'concept_id'       => $this->concept->id,
            'order'            => 1,
        ]);
    }

    public function test_add_second_concept_gets_next_order(): void
    {
        $path = LearningPath::create([
            'tenant_id' => $this->tenant->id, 'user_id' => $this->admin->id,
            'name' => 'Trilha', 'is_active' => false,
        ]);

        $this->actingAs($this->admin)->post("/learning-paths/{$path->id}/concepts", ['concept_id' => $this->concept->id]);
        $this->actingAs($this->admin)->post("/learning-paths/{$path->id}/concepts", ['concept_id' => $this->concept2->id]);

        $this->assertDatabaseHas('learning_path_items', ['concept_id' => $this->concept2->id, 'order' => 2]);
    }

    public function test_remove_concept_deletes_item(): void
    {
        $path = LearningPath::create([
            'tenant_id' => $this->tenant->id, 'user_id' => $this->admin->id,
            'name' => 'Trilha', 'is_active' => false,
        ]);
        $item = LearningPathItem::create([
            'learning_path_id' => $path->id,
            'concept_id'       => $this->concept->id,
            'order'            => 1,
        ]);

        $this->actingAs($this->admin)->delete("/learning-paths/{$path->id}/concepts/{$item->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('learning_path_items', ['id' => $item->id]);
    }

    // ─── Reorder ──────────────────────────────────────────────────────────────

    public function test_reorder_updates_item_orders(): void
    {
        $path = LearningPath::create([
            'tenant_id' => $this->tenant->id, 'user_id' => $this->admin->id,
            'name' => 'Trilha', 'is_active' => false,
        ]);
        $item1 = LearningPathItem::create(['learning_path_id' => $path->id, 'concept_id' => $this->concept->id, 'order' => 1]);
        $item2 = LearningPathItem::create(['learning_path_id' => $path->id, 'concept_id' => $this->concept2->id, 'order' => 2]);

        $this->actingAs($this->admin)->put("/learning-paths/{$path->id}/reorder", [
            'items' => [
                ['id' => $item1->id, 'order' => 2],
                ['id' => $item2->id, 'order' => 1],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('learning_path_items', ['id' => $item1->id, 'order' => 2]);
        $this->assertDatabaseHas('learning_path_items', ['id' => $item2->id, 'order' => 1]);
    }

    // ─── Tenant Isolation ─────────────────────────────────────────────────────

    public function test_user_cannot_view_path_from_another_tenant(): void
    {
        $this->otherTenant->makeCurrent();
        $otherUser = User::factory()->create(['tenant_id' => $this->otherTenant->id]);
        $otherUser->assignRole('admin');
        $otherPath = LearningPath::create([
            'tenant_id' => $this->otherTenant->id,
            'user_id'   => $otherUser->id,
            'name'      => 'Trilha de outro tenant',
            'is_active' => false,
        ]);
        $this->tenant->makeCurrent();

        $this->actingAs($this->admin)->get("/learning-paths/{$otherPath->id}")
            ->assertNotFound();
    }
}
