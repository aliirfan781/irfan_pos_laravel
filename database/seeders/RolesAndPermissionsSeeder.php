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
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Define all possible permissions in your system
        $permissions = [
            'view dashboard',
            'manage users',       // Can add/edit/delete users
            'manage roles',       // Can add/edit roles
            'process sales',      // Access POS
            'view reports',       // Access financial data
            'manage inventory',   // Products, Categories, Stock
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // 2. Create the Admin Role and give it ALL permissions
        $role = Role::create(['name' => 'admin']);
        $role->givePermissionTo(Permission::all());

        // 3. Create the First User (Admin)
        $user = User::create([
            'name' => 'System Admin',
            'email' => 'admin@system.local',
            'password' => Hash::make('password'),
        ]);

        $user->assignRole($role);
    }
}