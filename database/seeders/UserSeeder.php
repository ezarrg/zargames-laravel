<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@zargames.test'],
            [
                'name' => 'Admin Zar',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@zargames.test'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make('user1234'),
                'is_admin' => false,
            ]
        );
    }
}
