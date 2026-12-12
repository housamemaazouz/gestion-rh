<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $departments = Department::pluck('id', 'code');

        $employees = [
            ['Youssef', 'Berrada', 'Directeur général', 'DIR', 'CDI', '2014-03-03', 'actif', 45000, '1976-05-14'],
            ['Abdelhak', 'Rmiki', 'Agent de sécurité', 'DIR', 'CDI', '2016-08-22', 'suspendu', 5200, '1984-11-02'],
            ['Nadia', 'El Amrani', 'Directrice des ressources humaines', 'RH', 'CDI', '2016-01-11', 'actif', 28000, '1982-02-19'],
            ['Karim', 'Ouazzani', 'Chargé de recrutement', 'RH', 'CDI', '2019-09-02', 'actif', 14500, '1991-07-08'],
            ['Salma', 'Bennis', 'Assistante RH', 'RH', 'CDD', '2023-04-17', 'actif', 9000, '1998-03-25'],
            ['Zineb', 'Fadili', 'Chargée de formation', 'RH', 'CDI', '2022-01-17', 'inactif', 11000, '1990-09-30'],
            ['Mehdi', 'Tazi', 'Responsable informatique', 'IT', 'CDI', '2018-02-05', 'actif', 22000, '1985-06-21'],
            ['Imane', 'Chraibi', 'Développeuse full-stack', 'IT', 'CDI', '2021-06-14', 'actif', 16000, '1994-12-04'],
            ['Anas', 'El Fassi', 'Administrateur systèmes', 'IT', 'CDI', '2020-11-03', 'actif', 15500, '1992-01-16'],
            ['Hajar', 'Bennani', 'Développeuse mobile', 'IT', 'CDD', '2024-01-08', 'actif', 13000, '1997-08-11'],
            ['Omar', 'Sbai', 'Directeur commercial', 'COM', 'CDI', '2017-05-22', 'actif', 26000, '1981-04-27'],
            ['Fatima Zahra', 'Idrissi', 'Chargée de clientèle', 'COM', 'CDI', '2019-03-18', 'actif', 12000, '1993-10-09'],
            ['Yassine', 'Kabbaj', 'Commercial terrain', 'COM', 'CDI', '2021-10-04', 'actif', 11500, '1995-02-13'],
            ['Ilyas', 'Bouhaddou', 'Commercial terrain', 'COM', 'CDI', '2023-05-15', 'inactif', 11000, '1996-06-06'],
            ['Rim', 'Alaoui', 'Responsable marketing', 'MKT', 'CDI', '2020-08-24', 'actif', 19000, '1989-11-19'],
            ['Amine', 'Belkadi', 'Community manager', 'MKT', 'CDD', '2024-02-12', 'actif', 9500, '1999-05-03'],
            ['Soukaina', 'Naciri', 'Chef de production', 'PROD', 'CDI', '2015-09-07', 'actif', 21000, '1983-07-30'],
            ['Rachid', 'Amrani', 'Opérateur de production', 'PROD', 'CDI', '2016-04-19', 'actif', 7500, '1979-12-15'],
            ['Khadija', 'Moutaouakil', 'Opératrice de production', 'PROD', 'CDI', '2018-07-16', 'actif', 7200, '1988-03-08'],
            ['Brahim', 'Chafik', 'Technicien de maintenance', 'PROD', 'CDI', '2019-12-02', 'actif', 9800, '1987-09-23'],
            ['Mustapha', 'Douiri', 'Opérateur de production', 'PROD', 'Interim', '2025-06-02', 'inactif', 6000, '1995-01-29'],
            ['Latifa', 'Bouzidi', 'Responsable logistique', 'LOG', 'CDI', '2018-06-25', 'actif', 18500, '1986-05-17'],
            ['Nabil', 'Sekkat', 'Magasinier', 'LOG', 'CDI', '2017-11-13', 'actif', 7000, '1982-10-21'],
            ['Hicham', 'Guerraoui', 'Chauffeur livreur', 'LOG', 'CDD', '2022-09-05', 'actif', 6500, '1990-04-12'],
            ['Sanaa', 'Berrada', 'Contrôleuse de gestion', 'FIN', 'CDI', '2019-02-11', 'actif', 20000, '1985-08-24'],
            ['Younes', 'Lahlou', 'Comptable', 'FIN', 'CDI', '2020-03-30', 'actif', 13000, '1992-07-05'],
            ['Ghita', 'Slaoui', 'Assistante comptable', 'FIN', 'Stage', '2025-09-01', 'actif', 3500, '2002-02-28'],
        ];

        $cities = ['Casablanca', 'Rabat', 'Berrechid', 'Mohammedia', 'Settat'];
        $streets = ['rue Ibn Battouta', 'avenue Hassan II', 'boulevard Zerktouni', 'rue Al Massira', 'avenue des FAR', 'rue Oued Sebou'];

        foreach ($employees as $index => $row) {
            [$firstName, $lastName, $position, $deptCode, $contract, $hireDate, $status, $salary, $birthDate] = $row;
            $number = $index + 1;

            Employee::updateOrCreate(
                ['matricule' => 'EMP-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT)],
                [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => strtolower(str_replace([' ', "'"], ['', ''], $this->ascii($firstName).'.'.$this->ascii($lastName))).'@atlas-industries.ma',
                    'phone' => '+212 6'.str_pad((string) (61234567 + $number * 137), 8, '0', STR_PAD_LEFT),
                    'position' => $position,
                    'department_id' => $departments[$deptCode] ?? null,
                    'contract_type' => $contract,
                    'hire_date' => $hireDate,
                    'status' => $status,
                    'annual_leave_days' => 18,
                    'salary' => $salary,
                    'birth_date' => $birthDate,
                    'address' => ($number * 3 + 5).', '.$streets[$number % count($streets)].', '.$cities[$number % count($cities)],
                ]
            );
        }
    }

    private function ascii(string $value): string
    {
        return strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', iconv('UTF-8', 'ASCII//TRANSLIT', $value)), '-'));
    }
}
