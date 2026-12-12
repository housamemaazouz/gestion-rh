<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Shift;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $weekStart = $today->copy()->startOfWeek();
        $weekEnd = $today->copy()->endOfWeek();

        $stats = [
            'total' => Employee::count(),
            'active' => Employee::where('status', 'actif')->count(),
            'inactive' => Employee::where('status', 'inactif')->count(),
            'suspended' => Employee::where('status', 'suspendu')->count(),
            'on_leave' => LeaveRequest::approved()->covering($today)->count(),
            'pending_leaves' => LeaveRequest::pending()->count(),
            'present' => Attendance::whereDate('date', $today)->whereIn('status', ['present', 'retard', 'teletravail'])->count(),
            'absent' => Attendance::whereDate('date', $today)->where('status', 'absent')->count(),
            'departments' => Department::count(),
            'shifts_week' => Shift::between($weekStart->toDateString(), $weekEnd->toDateString())
                ->where('type', '!=', 'Repos')->count(),
        ];

        $onLeave = LeaveRequest::with(['employee.department'])
            ->approved()
            ->covering($today)
            ->orderBy('end_date')
            ->get();

        $pending = LeaveRequest::with('employee')
            ->pending()
            ->orderBy('start_date')
            ->limit(6)
            ->get();

        $upcomingShifts = Shift::with(['employee'])
            ->where('date', '>=', $today->toDateString())
            ->where('date', '<=', $today->copy()->addDays(7)->toDateString())
            ->where('type', '!=', 'Repos')
            ->orderBy('date')
            ->orderBy('start_time')
            ->limit(8)
            ->get();

        $departments = Department::withCount([
            'employees',
            'activeEmployees',
        ])->orderByDesc('employees_count')->get();

        $contracts = Employee::select('contract_type', DB::raw('count(*) as total'))
            ->groupBy('contract_type')
            ->orderByDesc('total')
            ->pluck('total', 'contract_type');

        $recentHires = Employee::with('department')
            ->orderByDesc('hire_date')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'stats', 'onLeave', 'pending', 'upcomingShifts', 'departments', 'contracts', 'recentHires', 'today'
        ));
    }
}
