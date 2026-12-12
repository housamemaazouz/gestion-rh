<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::where('status', 'actif')->get();
        $start = Carbon::today()->startOfMonth();
        $today = Carbon::today();

        foreach ($employees as $employee) {
            $cursor = $start->copy();

            while ($cursor->lessThanOrEqualTo($today)) {
                if (! $cursor->isWeekend()) {
                    $onLeave = LeaveRequest::where('employee_id', $employee->id)
                        ->where('status', 'approuve')
                        ->whereDate('start_date', '<=', $cursor->toDateString())
                        ->whereDate('end_date', '>=', $cursor->toDateString())
                        ->exists();

                    $seed = crc32($employee->id.'-'.$cursor->toDateString()) % 100;

                    if ($onLeave) {
                        $status = 'conge';
                        $checkIn = null;
                        $checkOut = null;
                    } elseif ($seed < 5) {
                        $status = 'absent';
                        $checkIn = null;
                        $checkOut = null;
                    } elseif ($seed < 14) {
                        $status = 'retard';
                        $checkIn = sprintf('09:%02d:00', 20 + ($seed % 30));
                        $checkOut = sprintf('17:%02d:00', 10 + ($seed % 40));
                    } elseif ($seed < 20) {
                        $status = 'teletravail';
                        $checkIn = '08:55:00';
                        $checkOut = '17:05:00';
                    } else {
                        $status = 'present';
                        $checkIn = sprintf('08:%02d:00', 35 + ($seed % 20));
                        $checkOut = sprintf('17:%02d:00', ($seed % 25));
                    }

                    Attendance::updateOrCreate(
                        ['employee_id' => $employee->id, 'date' => $cursor->toDateString()],
                        [
                            'check_in' => $checkIn,
                            'check_out' => $checkOut,
                            'status' => $status,
                            'notes' => $status === 'absent' ? 'Absence non justifiée.' : null,
                        ]
                    );
                }

                $cursor->addDay();
            }
        }
    }
}
