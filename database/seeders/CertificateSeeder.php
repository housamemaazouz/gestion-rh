<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;

class CertificateSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $requests = [
            ['Hicham', 'Guerraoui', 'Ouverture de compte bancaire', 18],
            ['Younes', 'Lahlou', 'Dossier de location', 42],
            ['Fatima Zahra', 'Idrissi', 'Demarche administrative', 6],
        ];

        foreach ($requests as [$firstName, $lastName, $purpose, $daysAgo]) {
            $employee = Employee::where('first_name', $firstName)->where('last_name', $lastName)->first();

            if (! $employee) {
                continue;
            }

            $issuedOn = now()->subDays($daysAgo)->toDateString();

            Certificate::updateOrCreate(
                ['employee_id' => $employee->id, 'purpose' => $purpose],
                [
                    'reference' => 'CERT-'.now()->year.'-'.str_pad((string) ($employee->id), 4, '0', STR_PAD_LEFT),
                    'issued_on' => $issuedOn,
                    'issued_by' => $admin?->id,
                ]
            );
        }
    }
}
