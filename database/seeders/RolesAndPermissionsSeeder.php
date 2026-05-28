<?php
// database/seeders/RolesAndPermissionsSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Dashboard
            'view dashboard',

            // Users
            'view users', 'create users', 'edit users', 'delete users',

            // Categories
            'view categories', 'create categories', 'edit categories', 'delete categories',

            // Products
            'view products', 'create products', 'edit products', 'delete products',

            // Tables
            'view tables', 'create tables', 'edit tables', 'delete tables',

            // Orders
            'view orders', 'create orders', 'edit orders', 'cancel orders',
            'view all orders',

            // Kitchen
            'view kitchen', 'update kitchen status',

            // Payments
            'process payments', 'view payments',

            // Reports
            'view reports', 'export reports',

            // Settings
            'view settings', 'edit settings',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Role Admin — akses penuh
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        // Role Owner — lihat semua + laporan, tidak bisa ubah operasional
        $owner = Role::create(['name' => 'owner']);
        $owner->givePermissionTo([
            'view dashboard',
            'view users',
            'view categories', 'view products',
            'view tables', 'view orders', 'view all orders',
            'view payments', 'view reports', 'export reports',
            'view settings',
        ]);

        // Role Kasir
        $kasir = Role::create(['name' => 'kasir']);
        $kasir->givePermissionTo([
            'view dashboard',
            'view categories', 'view products',
            'view tables',
            'view orders', 'create orders', 'edit orders', 'cancel orders',
            'process payments', 'view payments',
        ]);

        // Role Waiter
        $waiter = Role::create(['name' => 'waiter']);
        $waiter->givePermissionTo([
            'view dashboard',
            'view categories', 'view products',
            'view tables',
            'view orders', 'create orders', 'edit orders',
        ]);

        // Role Dapur
        $dapur = Role::create(['name' => 'dapur']);
        $dapur->givePermissionTo([
            'view kitchen', 'update kitchen status',
        ]);
    }
}