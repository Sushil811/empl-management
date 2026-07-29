<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]
            ->forgetCachedPermissions();

        // Permissions
        $permissions = [
            'view employees',
            'manage employees',
            'manage departments',
            'approve leaves',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
            ]);
        }

        // Roles
        $employeeRole = Role::firstOrCreate([
            'name' => 'Employee',
        ]);

        $employeeRole->syncPermissions([
            'view employees',
        ]);

        $managerRole = Role::firstOrCreate([
            'name' => 'Manager',
        ]);

        $managerRole->syncPermissions([
            'view employees',
            'approve leaves',
        ]);

        $hrRole = Role::firstOrCreate([
            'name' => 'HR',
        ]);

        $hrRole->syncPermissions([
            'view employees',
            'manage employees',
            'manage departments',
        ]);

        $adminRole = Role::firstOrCreate([
            'name' => 'Admin',
        ]);

        $adminRole->syncPermissions(
            Permission::all()
        );

        // Default Admin User
        $adminUser = User::firstOrCreate(
            [
                'email' => 'admin@enterprise.com',
            ],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password123'),
            ]
        );

        $adminUser->syncRoles([
            'Admin',
        ]);
    }
}
