<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class LeaveRequestSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $today = Carbon::today();

        $leaves = [
            ['Yassine', 'Kabbaj', 'Conge annuel', -1, 3, 'approuve', 'Congé annuel planifié de longue date.'],
            ['Khadija', 'Moutaouakil', 'Maladie', -2, 1, 'approuve', 'Arrêt de travail justifié par certificat médical.'],
            ['Imane', 'Chraibi', 'Conge annuel', 10, 17, 'approuve', 'Vacances en famille.'],
            ['Hicham', 'Guerraoui', 'Conge annuel', -20, -16, 'approuve', 'Congé annuel.'],
            ['Rim', 'Alaoui', 'Conge annuel', 5, 9, 'en_attente', 'Congé annuel demandé pour un déplacement personnel.'],
            ['Nabil', 'Sekkat', 'Sans solde', 3, 5, 'en_attente', 'Raisons familiales.'],
            ['Salma', 'Bennis', 'Conge annuel', 21, 25, 'en_attente', 'Congé annuel.'],
            ['Abdelhak', 'Rmiki', 'Exceptionnel', -30, -29, 'refuse', 'Demande tardive, planning de sécurité déjà validé.'],
        ];

        foreach ($leaves as [$firstName, $lastName, $type, $startOffset, $endOffset, $status, $reason]) {
            $employee = Employee::where('first_name', $firstName)->where('last_name', $lastName)->first();

            if (! $employee) {
                continue;
            }

            $start = $today->copy()->addDays($startOffset);
            $end = $today->copy()->addDays($endOffset);

            LeaveRequest::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'start_date' => $start->toDateString(),
                    'type' => $type,
                ],
                [
                    'end_date' => $end->toDateString(),
                    'days' => LeaveRequest::countDays($start->toDateString(), $end->toDateString()),
                    'reason' => $reason,
                    'status' => $status,
                    'decided_by' => $status === 'en_attente' ? null : $admin?->id,
                    'decided_at' => $status === 'en_attente' ? null : now()->subDays(2),
                    'decision_comment' => $status === 'refuse' ? 'Demande arrivée après la clôture du planning.' : null,
                ]
            );
        }
    }
}
