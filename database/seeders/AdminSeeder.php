<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@grupolapalma.com.co'],
            [
                'name' => 'Administrador La Palma',
                'password' => Hash::make('Admin2024*'),
                'active' => true,
            ]
        );
        $admin->assignRole('admin');
    }
}
