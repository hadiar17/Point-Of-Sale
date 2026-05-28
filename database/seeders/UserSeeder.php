<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Administrator',
                'email'    => 'admin@poscafe.com',
                'password' => Hash::make('password'),
                'phone'    => '081200000001',
                'role'     => 'admin',
            ],
            [
                'name'     => 'Owner Cafe',
                'email'    => 'owner@poscafe.com',
                'password' => Hash::make('password'),
                'phone'    => '081200000002',
                'role'     => 'owner',
            ],
            [
                'name'     => 'Kasir 1',
                'email'    => 'kasir@poscafe.com',
                'password' => Hash::make('password'),
                'phone'    => '081200000003',
                'role'     => 'kasir',
            ],
            [
                'name'     => 'Waiter 1',
                'email'    => 'waiter@poscafe.com',
                'password' => Hash::make('password'),
                'phone'    => '081200000004',
                'role'     => 'waiter',
            ],
            [
                'name'     => 'Dapur 1',
                'email'    => 'dapur@poscafe.com',
                'password' => Hash::make('password'),
                'phone'    => '081200000005',
                'role'     => 'dapur',
            ],
        ];

        foreach ($users as $userData) {
            $role = $userData['role'];
            unset($userData['role']);
            $user = User::create($userData);
            $user->assignRole($role);
        }
    }
}