<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
       
        $roles = [
            'super_admin',
            'employee',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

       
        $entities = [
            'users' => ['view', 'create', 'edit', 'delete'],
            // 'transactions' => ['view', 'approve', 'reject'],
        ];

        // Create permissions dynamically
        foreach ($entities as $entity => $actions) {
            foreach ($actions as $action) {
                Permission::firstOrCreate(['name' => "{$action}_{$entity}"]);
            }
        }

       
        $super_admin = Role::where('name', 'super_admin')->first();
        $employee = Role::where('name', 'employee')->first();

        // Admin gets everything
        $super_admin->syncPermissions(Permission::all());

        // Manager example
        $employee->syncPermissions([
            'view_users',
        ]);
    }
}
