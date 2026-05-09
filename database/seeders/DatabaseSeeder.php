<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
        ]);

        // Create the Sapientia demo tenant
        $tenant = Tenant::firstOrCreate(
            ['slug' => 'sapientia'],
            [
                'name'      => 'Sapientia',
                'domain'    => 'sapientia.localhost',
                'subdomain' => 'sapientia',
                'plan'      => 'enterprise',
                'is_active' => true,
                'modules'   => Tenant::DEFAULT_MODULES['enterprise'],
            ]
        );

        $tenant->makeCurrent();

        // Create super-admin user (SaaS owner)
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@sapientia.com'],
            [
                'name'      => 'Admin',
                'password'  => bcrypt('password'),
                'tenant_id' => $tenant->id,
            ]
        );
        $superAdmin->syncRoles(['super-admin']);

        // Create a regular member user
        $user = User::firstOrCreate(
            ['email' => 'user@sapientia.com'],
            [
                'name'      => 'Demo User',
                'password'  => bcrypt('password'),
                'tenant_id' => $tenant->id,
            ]
        );
        $user->syncRoles(['member']);

        $this->call([
            KnowledgeSeeder::class,
            StudySeeder::class,
        ]);
    }
}

