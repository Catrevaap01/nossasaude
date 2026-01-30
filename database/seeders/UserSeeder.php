<?php

namespace Database\Seeders;

use App\Models\User;               
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{


public function run()
{
    User::updateOrCreate(
        ['email' => 'admin@hospital.com'],
        [
            'name' => 'Administrador',
            'password' => Hash::make('admin210930'),
            'role' => 'admin',
            'professional_id' => 'ADM001',
            'department' => 'Administração',
        ]
    );

    // outros usuários, se houver...
}

}
