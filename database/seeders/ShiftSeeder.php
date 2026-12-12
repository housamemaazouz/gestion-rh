<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Shift;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::with('department')->where('status', 'actif')->get();
        $start = Carbon::today()->startOfWeek();

        foreach ($employees as $index => $employee) {
            $isProduction = $employee->department?->code === 'PROD';

            for ($day = 0; $day < 14; $day++) {
                $date = $start->copy()->addDays($day);
                $isWeekend = $date->isWeekend();

                if ($isProduction) {
                    // Rotation 3x8 sur l'atelier, week-end en repos une semaine sur deux.
                    if ($isWeekend && ($day < 7)) {
                        $type = 'Repos';
                    } else {
                        $rotation = ($day + $index) % 3;
                        $type = ['Matin', 'Apres-midi', 'Nuit'][$rotation];
                    }
                    $times = [
                        'Matin' => ['06:00', '14:00'],
                        'Apres-midi' => ['14:00', '22:00'],
                        'Nuit' => ['22:00', '06:00'],
                    ];
                } else {
                    $type = $isWeekend ? 'Repos' : (($index + $day) % 5 === 0 ? 'Apres-midi' : 'Matin');
                    $times = [
                        'Matin' => ['09:00', '17:00'],
                        'Apres-midi' => ['13:00', '21:00'],
                    ];
                }

                Shift::updateOrCreate(
                    ['employee_id' => $employee->id, 'date' => $date->toDateString()],
                    [
                        'type' => $type,
                        'start_time' => $type === 'Repos' ? null : $times[$type][0],
                        'end_time' => $type === 'Repos' ? null : $times[$type][1],
                        'location' => $isProduction ? 'Atelier - site de Berrechid' : 'Siège - Casablanca',
                    ]
                );
            }
        }
    }
}
