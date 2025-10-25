<?php

namespace App\Http\Controllers;

use App\Models\Salary;
use App\Models\SalaryPeriod; // If using defined periods
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon; // For date calculations

class SalaryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        // $this->middleware(['permission:view salaries'])->only(['index', 'show']);
        // $this->middleware(['permission:manage salaries'])->only(['calculate', 'store']);
    }

    /**
     * Display a listing of the resource (e.g., all salary periods or users with salaries).
     */
    public function index()
    {
        // Example: List salary periods
        // $periods = SalaryPeriod::withCount('salaries')->get();
        // return view('salaries.index_periods', compact('periods'));

        // Or list users
        $users = User::with('latestSalary')->get(); // Define latestSalary relationship in User model
        return view('salaries.index_users', compact('users')); // Create this view
    }

    /**
     * Display the specified salary record.
     */
    public function show(Salary $salary)
    {
        // $this->authorize('view', $salary); // Example policy check
        $salary->load('user', 'salaryPeriod'); // Eager load relationships
        return view('salaries.show', compact('salary')); // Create this view
    }

    /**
     * Show the form for calculating salary for a user/period.
     */
    public function create(Request $request)
    {
        // $this->authorize('create', Salary::class); // Example policy check

        $users = User::all(); // Or filter based on role
        // If using periods
        // $periods = SalaryPeriod::where('is_closed', false)->get();
        return view('salaries.create', compact('users' /* , 'periods' */)); // Create this view
    }

    /**
     * Calculate and store a salary record.
     * This is a complex method that performs the core salary logic.
     */
    public function store(Request $request)
    {
        // $this->authorize('create', Salary::class); // Example policy check

        $validatedData = $request->validate([
            'user_id' => 'required|exists:users,id',
            // If using periods
            // 'salary_period_id' => 'required|exists:salary_periods,id,is_closed,false',
            // Or using date range
            'start_date' => 'required|date|before_or_equal:end_date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'hourly_rate' => 'required|numeric|min:0',
            // 'overtime_multiplier' => 'sometimes|numeric|min:1', // e.g., 1.5
        ]);

        $userId = $validatedData['user_id'];
        $startDate = Carbon::parse($validatedData['start_date']);
        $endDate = Carbon::parse($validatedData['end_date']);
        $hourlyRate = $validatedData['hourly_rate'];
        // $overtimeMultiplier = $validatedData['overtime_multiplier'] ?? 1.5;

        // --- Perform Calculations ---
        $attendances = \App\Models\Attendance::where('user_id', $userId)
            ->where('date', '>=', $startDate)
            ->where('date', '<=', $endDate)
            ->where('is_completed', true)
            ->get();

        $totalStandardMinutes = 0;
        $totalOvertimeMinutes = 0;
        $totalLatePenaltyPercentage = 0;

        foreach ($attendances as $attendance) {
            $totalStandardMinutes += $attendance->total_worked_minutes;
            $totalOvertimeMinutes += $attendance->overtime_minutes_approved;

            // Aggregate late penalties (assuming they are stored/calculated)
            // This assumes late reports are linked and validated
            if ($attendance->is_late_validated && $attendance->late_arrival_report) {
                 $totalLatePenaltyPercentage += $attendance->late_arrival_report->penalty_percentage;
            }
        }

        $totalStandardHours = $totalStandardMinutes / 60;
        $totalOvertimeHours = $totalOvertimeMinutes / 60;

        // --- Calculate Pay ---
        $grossPay = ($totalStandardHours * $hourlyRate) + ($totalOvertimeHours * $hourlyRate /* * $overtimeMultiplier */); // Add multiplier logic if needed

        // Apply late arrival penalty to gross pay
        $penaltyAmount = ($totalLatePenaltyPercentage / 100) * $grossPay;
        $netPay = $grossPay - $penaltyAmount;

        // --- Store Salary Record ---
        $salaryData = [
            'user_id' => $userId,
            'salary_period_id' => $validatedData['salary_period_id'] ?? null, // If using periods
            'hourly_rate' => $hourlyRate,
            'total_standard_hours' => $totalStandardHours,
            'total_overtime_hours' => $totalOvertimeHours,
            'total_late_penalty_percentage' => $totalLatePenaltyPercentage,
            'gross_pay' => $grossPay,
            'deductions' => 0, // Placeholder
            'net_pay' => $netPay,
            'calculation_notes' => json_encode([
                'attendances_count' => $attendances->count(),
                'total_standard_minutes' => $totalStandardMinutes,
                'total_overtime_minutes' => $totalOvertimeMinutes,
                // Add more details as needed
            ]),
        ];

        $salary = Salary::create($salaryData);

        return response()->json(['success' => true, 'message' => 'Salary calculated and stored successfully.', 'salary' => $salary]);
    }


    // Add methods for viewing reports, exporting, etc.
    // public function report(Request $request) { ... }
}