<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions (only if they don't exist)
        $permissions = [
            'user-list',
            'user-create',
            'user-edit',
            'user-delete',
            'role-list',
            'role-create',
            'role-edit',
            'role-delete',
            'book-list',
            'book-create',
            'book-edit',
            'book-delete',
            'category-list',
            'category-create',
            'category-edit',
            'category-delete',
            'order-list',
            'order-view',
            'order-update',
            'order-delete',
            'dashboard-view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles (only if they don't exist)
        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $editorRole = Role::firstOrCreate(['name' => 'Editor', 'guard_name' => 'web']);
        $viewerRole = Role::firstOrCreate(['name' => 'Viewer', 'guard_name' => 'web']);

        // Sync permissions (this won't duplicate)
        $adminRole->syncPermissions(Permission::all());
        
        $editorRole->syncPermissions([
            'book-list', 'book-create', 'book-edit',
            'category-list', 'category-create', 'category-edit',
            'dashboard-view'
        ]);

        $viewerRole->syncPermissions([
            'book-list', 'category-list', 'order-list', 'dashboard-view'
        ]);

    }
}