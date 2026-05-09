<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;
    private Tenant $otherTenant;
    private User $admin;
    private User $member;
    private User $viewer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->tenant = Tenant::create([
            'name'      => 'Tenant A', 'domain' => 'a.localhost',
            'subdomain' => 'a',        'slug'   => 'tenant-a',
            'plan'      => 'free',     'is_active' => true,
        ]);
        $this->otherTenant = Tenant::create([
            'name'      => 'Tenant B', 'domain' => 'b.localhost',
            'subdomain' => 'b',        'slug'   => 'tenant-b',
            'plan'      => 'free',     'is_active' => true,
        ]);

        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesAndPermissionsSeeder']);

        $this->tenant->makeCurrent();

        $this->admin  = User::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->admin->assignRole('admin');
        $this->member = User::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->member->assignRole('member');
        $this->viewer = User::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->viewer->assignRole('viewer');
    }

    public function test_books_index_accessible(): void
    {
        $this->actingAs($this->admin)->get('/books')->assertOk()
            ->assertInertia(fn ($p) => $p->component('Books/Index'));
    }

    public function test_books_index_requires_auth(): void
    {
        $this->get('/books')->assertRedirect('/login');
    }

    public function test_books_index_only_shows_current_tenant_books(): void
    {
        Book::create(['tenant_id' => $this->tenant->id, 'title' => 'Book A', 'author' => 'Auth A']);
        Book::create(['tenant_id' => $this->otherTenant->id, 'title' => 'Book B', 'author' => 'Auth B']);

        $this->actingAs($this->admin)->get('/books')
            ->assertInertia(fn ($p) => $p
                ->component('Books/Index')
                ->where('books.data.0.title', 'Book A')
                ->has('books.data', 1)
            );
    }

    public function test_admin_can_create_book(): void
    {
        $response = $this->actingAs($this->admin)->post('/books', [
            'title'  => 'Ética a Nicômaco',
            'author' => 'Aristóteles',
            'year'   => -350,
        ]);

        $response->assertRedirect('/books');
        $this->assertDatabaseHas('books', ['title' => 'Ética a Nicômaco', 'tenant_id' => $this->tenant->id]);
    }

    public function test_viewer_cannot_create_book(): void
    {
        $this->actingAs($this->viewer)->post('/books', [
            'title'  => 'Restricted Book',
            'author' => 'Someone',
        ])->assertForbidden();
    }

    public function test_admin_can_update_book(): void
    {
        $book = Book::create(['tenant_id' => $this->tenant->id, 'title' => 'Old Title', 'author' => 'Auth']);

        $this->actingAs($this->admin)->put("/books/{$book->id}", [
            'title'  => 'New Title',
            'author' => 'Auth',
        ])->assertRedirect('/books');

        $this->assertDatabaseHas('books', ['id' => $book->id, 'title' => 'New Title']);
    }

    public function test_admin_can_delete_book(): void
    {
        $book = Book::create(['tenant_id' => $this->tenant->id, 'title' => 'To Delete', 'author' => 'Auth']);

        $this->actingAs($this->admin)->delete("/books/{$book->id}")
            ->assertRedirect('/books');

        $this->assertSoftDeleted('books', ['id' => $book->id]);
    }

    public function test_cross_tenant_book_returns_404(): void
    {
        $otherBook = Book::create([
            'tenant_id' => $this->otherTenant->id,
            'title'     => 'Other',
            'author'    => 'Other',
        ]);

        $this->actingAs($this->admin)->get("/books/{$otherBook->id}")
            ->assertNotFound();
    }

    public function test_create_book_validates_required_fields(): void
    {
        $this->actingAs($this->admin)->post('/books', [])
            ->assertSessionHasErrors(['title']);
    }
}
