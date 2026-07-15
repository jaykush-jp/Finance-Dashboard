<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage banks', 'manage transactions', 'manage transfers',
            'manage budgets', 'manage goals', 'manage emis',
            'manage bills', 'manage investments', 'view reports', 'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $user  = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        $admin->syncPermissions(Permission::all());

        $user->syncPermissions([
            'manage banks', 'manage transactions', 'manage transfers',
            'manage budgets', 'manage goals', 'manage emis',
            'manage bills', 'manage investments', 'view reports',
        ]);
    }
}
