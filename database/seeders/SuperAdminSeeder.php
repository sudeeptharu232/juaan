<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        // Create permissions if they don't exist
        $permissions = [
            'view_role',
            'view_any_role',
            'create_role',
            'update_role',
            'delete_role',
            'delete_any_role',
            'view_user',
            'view_any_user',
            'create_user',
            'update_user',
            'delete_user',
            'delete_any_user',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Give all permissions to super_admin role
        $superAdminRole->givePermissionTo(Permission::all());
        $adminRole->givePermissionTo([
            'view_user',
            'view_any_user',
            'create_user',
            'update_user',
            'delete_user',
            'delete_any_user',
        ]);

        // Create superadmin user
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@mskglobalconnect.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'), // Change this password!
            ]
        );

         $admin = User::firstOrCreate(
            ['email' => 'admin@mskglobalconnect.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('Q=19q!gsq|a9'), // Change this password!
            ]
        );

        // Assign super_admin role to the user
        $superAdmin->assignRole($superAdminRole);
        $admin->assignRole($adminRole);

        $this->command->info('Super Admin and Adming created successfully!');
    }
}
