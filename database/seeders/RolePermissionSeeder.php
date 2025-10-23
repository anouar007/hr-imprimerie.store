<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Define permissions
        $permissionNames = [
            'manage roles',
            'manage products',
            'manage clients',
            'manage attendance',
            'manage sales',
            'manage purchases',
            'view reports',
            'manage users'
        ];

        // Create permissions only if they don't exist
        foreach ($permissionNames as $name) {
            Permission::firstOrCreate([
                'name' => $name,
                'guard_name' => 'web'
            ]);
        }

        // Create roles and sync permissions
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions($permissionNames); // Safely assign all

        $librarian = Role::firstOrCreate(['name' => 'librarian', 'guard_name' => 'web']);
        $librarian->syncPermissions([
            'manage products',
            'manage clients',
            'manage sales',
            'manage purchases',
            'view reports'
        ]);

        $staff = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        $staff->syncPermissions([
            'manage sales',
            'view reports'
        ]);
        
        Role::firstOrCreate(['name' => 'client', 'guard_name' => 'web']);
    }
}