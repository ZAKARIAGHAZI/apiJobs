<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Roles
        $admin = Role::create(['name' => 'admin']);
        $employer = Role::create(['name' => 'employer']);
        $candidate = Role::create(['name' => 'candidate']);

        // Permissions
        Permission::create(['name' => 'create job']);
        Permission::create(['name' => 'edit job']);
        Permission::create(['name' => 'delete job']);
        Permission::create(['name' => 'apply job']);
        Permission::create(['name' => 'manage users']);

        // Assign permissions to roles
        $admin->givePermissionTo(Permission::all());
        $employer->givePermissionTo(['create job', 'edit job', 'delete job']);
        $candidate->givePermissionTo(['apply job']);
    }
}
