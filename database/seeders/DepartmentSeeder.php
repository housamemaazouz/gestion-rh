<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'Direction', 'code' => 'DIR', 'manager_name' => 'Youssef Berrada', 'description' => 'Direction générale et fonctions support rattachées.'],
            ['name' => 'Ressources humaines', 'code' => 'RH', 'manager_name' => 'Nadia El Amrani', 'description' => 'Recrutement, paie, formation et relations sociales.'],
            ['name' => 'Informatique', 'code' => 'IT', 'manager_name' => 'Mehdi Tazi', 'description' => 'Développement, infrastructure et support utilisateurs.'],
            ['name' => 'Commercial', 'code' => 'COM', 'manager_name' => 'Omar Sbai', 'description' => 'Ventes, grands comptes et relation client.'],
            ['name' => 'Marketing', 'code' => 'MKT', 'manager_name' => 'Rim Alaoui', 'description' => 'Communication, marque et campagnes digitales.'],
            ['name' => 'Production', 'code' => 'PROD', 'manager_name' => 'Soukaina Naciri', 'description' => 'Atelier de fabrication, qualité et maintenance.'],
            ['name' => 'Logistique', 'code' => 'LOG', 'manager_name' => 'Latifa Bouzidi', 'description' => 'Entrepôt, transport et gestion des stocks.'],
            ['name' => 'Finance', 'code' => 'FIN', 'manager_name' => 'Sanaa Berrada', 'description' => 'Comptabilité, contrôle de gestion et trésorerie.'],
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(['code' => $department['code']], $department + ['is_active' => true]);
        }
    }
}
