<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions for all modules
        $modules = [
            'pharmaceutical-categories' => 'Pharmaceutical Categories',
            'pharmaceuticals' => 'Pharmaceuticals',
            'pharmacies' => 'Pharmacies',
            'blogs' => 'Blogs',
            'blog-categories' => 'Blog Categories',
        ];

        $actions = ['create', 'read', 'update', 'delete'];

        foreach ($modules as $moduleKey => $moduleName) {
            foreach ($actions as $action) {
                Permission::firstOrCreate([
                    'name' => "{$action} {$moduleKey}",
                    'guard_name' => 'web',
                ]);
            }
        }

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        // Assign all permissions to admin role
        $adminRole->givePermissionTo(Permission::all());

        $this->command->info('Roles and permissions created successfully!');
        $this->command->info('Admin role has been assigned all permissions.');
    }
}

