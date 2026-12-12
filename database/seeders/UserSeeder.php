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
            ['email' => 'admin@gestrh.test'],
            [
                'name' => 'Nadia El Amrani',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'job_title' => 'Directrice des Ressources Humaines',
            ]
        );

        User::updateOrCreate(
            ['email' => 'manager@gestrh.test'],
            [
                'name' => 'Karim Ouazzani',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'job_title' => 'Chargé de recrutement',
            ]
        );
    }
}
