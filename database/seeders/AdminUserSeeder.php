<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@hospital.com'],
            [
                'name' => 'Administrador',
                'email' => 'admin@hospital.com',
                'password' => Hash::make('admin210930'),
                'role' => 'admin', // se você tiver um campo de 'role'
            ]
        );
    }
}
