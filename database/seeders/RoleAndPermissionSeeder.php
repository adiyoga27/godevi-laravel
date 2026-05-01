<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'view-users', 'create-users', 'edit-users', 'delete-users',
            'view-events', 'create-events', 'edit-events', 'delete-events',
            'view-homestay', 'create-homestay', 'edit-homestay', 'delete-homestay',
            'view-packages', 'create-packages', 'edit-packages', 'delete-packages',
            'view-blog', 'create-blog', 'edit-blog', 'delete-blog', 'publish-blog',
            'view-all-bookings', 'view-own-bookings', 'confirm-bookings', 'cancel-bookings',
            'view-reports', 'export-reports',
            'manage-settings',
        ];

        foreach ($permissions as $perm) {
            Permission::create(['name' => $perm]);
        }

        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        $villager = Role::create(['name' => 'villager']);
        $villager->givePermissionTo([
            'view-events', 'create-events', 'edit-events', 'delete-events',
            'view-homestay', 'create-homestay', 'edit-homestay', 'delete-homestay',
            'view-packages', 'create-packages', 'edit-packages', 'delete-packages',
            'view-blog', 'create-blog', 'edit-blog', 'delete-blog', 'publish-blog',
            'view-own-bookings',
        ]);

        $customer = Role::create(['name' => 'customer']);
        $customer->givePermissionTo(['view-own-bookings']);
    }
}
