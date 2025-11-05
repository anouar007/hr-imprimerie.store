<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Attendance;
use App\Models\Salary;
use App\Models\SalaryPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index');
    }

    /**
     * Display the specified user.
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('users.show', compact('user'));
    }

    public function getUsers()
    {
        return datatables()->of(User::query())
            ->addColumn('role_display', function ($user) {
                $colors = ['admin' => 'danger', 'librarian' => 'info', 'staff' => 'success'];
                $color = $colors[$user->role] ?? 'secondary';
                return "<span class='badge badge-sm bg-gradient-{$color}'>" . ucfirst($user->role) . "</span>";
            })
            ->addColumn('hourly_rate_display', fn($user) => number_format($user->hourly_rate, 2) . ' MAD')
            ->addColumn('pending_earnings', function ($user) {
                $earnings = $this->calculatePendingEarnings($user);
                return number_format($earnings, 2, '.', '');
            })
            ->addColumn('last_salary_date', function ($user) {
                $lastSalary = Salary::where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->first();
                return $lastSalary ? $lastSalary->created_at->toDateString() : null;
            })
            ->addColumn('actions', function ($user) {
                $buttons = '
                    <button class="btn btn-sm btn-warning edit-btn" data-id="'.$user->id.'">
                        <i class="fas fa-edit"></i> Edit
                    </button>';

                $pendingEarnings = $this->calculatePendingEarnings($user);
                if ($pendingEarnings > 0) {
                    $buttons .= '
                        <button class="btn btn-sm btn-success pay-btn" 
                                data-id="'.$user->id.'" 
                                data-name="'.$user->name.'" 
                                data-hourly-rate="'.$user->hourly_rate.'"
                                data-pending="'.$pendingEarnings.'">
                            <i class="fas fa-money-bill-wave"></i> Pay Salary
                        </button>';
                }

                if (auth()->id() !== $user->id) {
                    $buttons .= '
                        <button class="btn btn-sm btn-danger delete-btn" data-id="'.$user->id.'" data-name="'.$user->name.'">
                            <i class="fas fa-trash"></i> Delete
                        </button>';
                }
                return $buttons;
            })
            ->rawColumns(['role_display', 'actions'])
            ->make(true);
    }

    /**
     * Calculate pending earnings for a user (unpaid attendance records)
     */
    private function calculatePendingEarnings(User $user)
    {
        // Get all unpaid attendance records (those without a salary record for the period)
        $unpaidAttendances = Attendance::where('user_id', $user->id)
            ->where('is_completed', true)
            ->whereDoesntHave('salaries') // Assuming you add this relationship
            ->get();

        $totalEarnings = 0;
        foreach ($unpaidAttendances as $attendance) {
            if ($attendance->total_worked_minutes > 0) {
                $hours = $attendance->total_worked_minutes / 60;
                $totalEarnings += $hours * $user->hourly_rate;
            }
        }

        return $totalEarnings;
    }

    /**
     * Get earnings summary for the dashboard
     */
    public function getEarningsSummary()
    {
        $totalPending = 0;
        $monthEarnings = 0;
        $lastMonthEarnings = 0;
        $totalPaid = 0;

        $users = User::all();
        $currentMonth = Carbon::now()->month;
        $lastMonth = Carbon::now()->subMonth()->month;
        $currentYear = Carbon::now()->year;

        foreach ($users as $user) {
            // Total pending
            $totalPending += $this->calculatePendingEarnings($user);

            // This month earnings (both paid and unpaid)
            $monthAttendances = Attendance::where('user_id', $user->id)
                ->where('is_completed', true)
                ->whereMonth('date', $currentMonth)
                ->whereYear('date', $currentYear)
                ->get();

            foreach ($monthAttendances as $attendance) {
                if ($attendance->total_worked_minutes > 0) {
                    $hours = $attendance->total_worked_minutes / 60;
                    $monthEarnings += $hours * $user->hourly_rate;
                }
            }

            // Last month earnings
            $lastMonthAttendances = Attendance::where('user_id', $user->id)
                ->where('is_completed', true)
                ->whereMonth('date', $lastMonth)
                ->whereYear('date', $currentYear)
                ->get();

            foreach ($lastMonthAttendances as $attendance) {
                if ($attendance->total_worked_minutes > 0) {
                    $hours = $attendance->total_worked_minutes / 60;
                    $lastMonthEarnings += $hours * $user->hourly_rate;
                }
            }
        }

        // Total paid (sum of all salary payments)
        $totalPaid = Salary::sum('net_pay');

        return response()->json([
            'success' => true,
            'total_pending' => number_format($totalPending, 2),
            'month_earnings' => number_format($monthEarnings, 2),
            'last_month_earnings' => number_format($lastMonthEarnings, 2),
            'total_paid' => number_format($totalPaid, 2)
        ]);
    }

    /**
     * Get worked hours for a user in a specific period
     */
    public function getWorkedHours(User $user, $periodId)
    {
        $period = SalaryPeriod::findOrFail($periodId);
        
        $attendances = Attendance::where('user_id', $user->id)
            ->where('is_completed', true)
            ->whereBetween('date', [$period->start_date, $period->end_date])
            ->get();

        $totalHours = 0;
        foreach ($attendances as $attendance) {
            if ($attendance->total_worked_minutes > 0) {
                $totalHours += $attendance->total_worked_minutes / 60;
            }
        }

        return response()->json([
            'success' => true,
            'total_hours' => $totalHours
        ]);
    }

    /**
     * Process salary payment for a user
     */
    public function processSalary(Request $request, User $user)
    {
        try {
            $request->validate([
                'salary_period_id' => 'required|exists:salary_periods,id',
                'total_standard_hours' => 'required|numeric|min:0',
                'total_overtime_hours' => 'required|numeric|min:0',
                'total_late_penalty_percentage' => 'required|numeric|min:0|max:100',
                'deductions' => 'required|numeric|min:0',
                'net_pay' => 'required|numeric|min:0',
                'calculation_notes' => 'nullable|string'
            ]);

            // Check if salary already exists for this user and period
            $existingSalary = Salary::where('user_id', $user->id)
                ->where('salary_period_id', $request->salary_period_id)
                ->first();

            if ($existingSalary) {
                return response()->json([
                    'success' => false,
                    'errors' => ['salary_period_id' => ['Salary already processed for this period']]
                ], 422);
            }

            // Calculate gross pay
            $standardPay = $request->total_standard_hours * $user->hourly_rate;
            $overtimePay = $request->total_overtime_hours * $user->hourly_rate * 1.5;
            $grossPay = $standardPay + $overtimePay;

            // Apply late penalty
            if ($request->total_late_penalty_percentage > 0) {
                $grossPay = $grossPay * (1 - $request->total_late_penalty_percentage / 100);
            }

            // Create salary record
            $salary = Salary::create([
                'user_id' => $user->id,
                'salary_period_id' => $request->salary_period_id,
                'hourly_rate' => $user->hourly_rate,
                'total_standard_hours' => $request->total_standard_hours,
                'total_overtime_hours' => $request->total_overtime_hours,
                'total_late_penalty_percentage' => $request->total_late_penalty_percentage,
                'gross_pay' => $grossPay,
                'deductions' => $request->deductions,
                'net_pay' => $request->net_pay,
                'calculation_notes' => $request->calculation_notes,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Salary processed successfully!'
            ]);

        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        }
    }

    /**
     * Get active salary periods
     */
    public function getActiveSalaryPeriods()
    {
        $periods = SalaryPeriod::where('is_closed', false)
            ->orderBy('start_date', 'desc')
            ->get();

        return response()->json($periods);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'password' => 'required|string|min:8',
                'role' => 'required|in:admin,librarian,staff',
                'hourly_rate' => 'required|numeric|min:0'
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'hourly_rate' => $request->hourly_rate
            ]);

            $user->assignRole($request->role);

            return response()->json(['success' => true, 'message' => 'User created successfully!']);

        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        }
    }

    public function edit(User $user)
    {
        return response()->json($user);
    }

    public function update(Request $request, User $user)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'hourly_rate' => 'required|numeric|min:0',
            ]);

            if (Auth::id() !== $user->id) {
                $request->validate(['role' => 'required|in:admin,librarian,staff']);
                $user->role = $request->role;
                $user->syncRoles([$request->role]);
            }

            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'hourly_rate' => $request->hourly_rate,
            ]);

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
                $user->save();
            }

            return response()->json(['success' => true, 'message' => 'User updated successfully!']);

        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        }
    }

    public function destroy(User $user)
    {
        if (Auth::id() === $user->id) {
            return response()->json(['success' => false, 'message' => 'You cannot delete your own account.'], 403);
        }

        $user->delete();
        return response()->json(['success' => true, 'message' => 'User deleted successfully!']);
    }
}