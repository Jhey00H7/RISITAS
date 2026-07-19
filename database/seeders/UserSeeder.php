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
            ['email' => 'admin@risitas.local'],
            [
                'name' => 'Admin RISITAS',
                'password' => Hash::make('Risitas1234!'),
                'is_admin' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'cliente@risitas.local'],
            [
                'name' => 'Cliente RISITAS',
                'password' => Hash::make('Cliente123!'),
                'is_admin' => false,
            ]
        );
    }
}
