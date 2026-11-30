<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@cargotrace.com'],
            [
                'name' => 'CargoTrace Administrator',
                'password' => Hash::make('Admin12345'),
                'role' => 'administrator',
                'phone' => '081234567890',
            ]
        );
    }
}
