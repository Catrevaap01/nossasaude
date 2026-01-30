<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserSeeder::class,
            PatientSeeder::class,
            ShiftSeeder::class,
          // MedicalRecordSeeder::class, // 
         // NotificationSeeder::class, // 
            ChatSeeder::class,
            
        ]);
    }
}
