<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceRecord;
use App\Models\OvertimeRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index()
    {
        return view('attendance.index');
    }

    public function getData()
    {
        // Ensure this is an authenticated request returning JSON
        if (!request()->ajax()) {
            abort(404);
        }

        // Fetch attendances with eager-loaded user
        $attendances = Attendance::with('user')->select('attendances.*');

        return DataTables::of($attendances)
            ->addColumn('user_name', function ($attendance) {
                return $attendance->user ? $attendance->user->name : '—';
            })
            ->addColumn('date', function ($attendance) {
                return $attendance->date->format('Y-m-d');
            })
            ->addColumn('clock_in_time', function ($attendance) {
                return $attendance->clock_in_time ? Carbon::parse($attendance->clock_in_time)->format('H:i:s') : '—';
            })
            ->addColumn('clock_out_time', function ($attendance) {
                return $attendance->clock_out_time ? Carbon::parse($attendance->clock_out_time)->format('H:i:s') : '—';
            })
            ->addColumn('break_duration', function ($attendance) {
                $hours = floor($attendance->break_duration_minutes / 60);
                $minutes = $attendance->break_duration_minutes % 60;
                return "{$hours}h {$minutes}m";
            })
            ->addColumn('total_worked', function ($attendance) {
                $hours = floor($attendance->total_worked_minutes / 60);
                $minutes = $attendance->total_worked_minutes % 60;
                return "{$hours}h {$minutes}m";
            })
            ->addColumn('status_badge', function ($attendance) {
                if ($attendance->is_completed) {
                    return '<span class="badge badge-sm bg-gradient-secondary">Completed</span>';
                } elseif ($attendance->is_on_break) {
                    return '<span class="badge badge-sm bg-gradient-warning">On Break</span>';
                } elseif ($attendance->is_clocked_in) {
                    return '<span class="badge badge-sm bg-gradient-success">Clocked In</span>';
                } else {
                    return '<span class="badge badge-sm bg-gradient-info">Not Clocked In</span>';
                }
            })
            ->addColumn('actions', function ($attendance) {
                // You can add action buttons here if needed
                return '';
            })
            ->rawColumns(['status_badge', 'actions'])
            ->make(true);
    }

    /**
     * Handle clock-in action.
     */
    public function clockIn(Request $request)
    {
        $userId = auth()->id();
        $res = $this->handleClockIn($userId);

        if ($res['status']) {
            return response()->json(['success' => true, 'message' => $res['message']]);
        }

        return response()->json(['success' => false, 'message' => $res['message']], 400);
    }

    /**
     * Unified clock-in logic used by both web and AJAX endpoints.
     */
    protected function handleClockIn(int $userId)
    {
        $today = Carbon::today()->toDateString();

        $attendance = Attendance::firstOrCreate(
            ['user_id' => $userId, 'date' => $today],
            [
                'clock_in_time' => Carbon::now()->toTimeString(),
                'is_clocked_in' => true,
            ]
        );

        if ($attendance->wasRecentlyCreated) {
            $attendance->records()->create([
                'action' => 'clock_in',
                'timestamp' => now(),
                'created_by' => $userId,
            ]);

            return ['status' => true, 'message' => 'Clocked in successfully.', 'attendance' => $attendance];
        }

        if (!$attendance->is_clocked_in) {
            $attendance->update([
                'clock_in_time' => Carbon::now()->toTimeString(),
                'is_clocked_in' => true,
                'is_on_break' => false,
                'updated_at' => now(),
            ]);

            $attendance->records()->create([
                'action' => 'clock_in',
                'timestamp' => now(),
                'created_by' => $userId,
            ]);

            return ['status' => true, 'message' => 'Clocked in again.', 'attendance' => $attendance];
        }

        return ['status' => false, 'message' => 'You are already clocked in.'];
    }

    /**
     * Handle start break action.
     */
    public function startBreak(Request $request)
    {
        $userId = auth()->id();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $userId)->where('date', $today)->where('is_clocked_in', true)->where('is_completed', false)->first();

        if (!$attendance) {
            return response()->json(['success' => false, 'message' => 'You are not clocked in or your day is already completed.'], 400);
        }

        if ($attendance->is_on_break) {
             return response()->json(['success' => false, 'message' => 'You are already on break.'], 400);
        }

        $attendance->update([
            'break_start_time' => Carbon::now()->toTimeString(),
            'is_on_break' => true,
            'updated_at' => now(),
        ]);

        // Log the break start action
        $attendance->records()->create([
            'action' => 'break_start',
            'timestamp' => now(),
            'created_by' => $userId,
        ]);

        return response()->json(['success' => true, 'message' => 'Break started.']);
    }

     /**
     * Handle end break action.
     */
    public function endBreak(Request $request)
    {
        $userId = auth()->id();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $userId)
                                ->where('date', $today)
                                ->where('is_clocked_in', true)
                                ->where('is_on_break', true)
                                ->where('is_completed', false)
                                ->first();

        if (!$attendance) {
            return response()->json(['success' => false, 'message' => 'You are not on break or your day is not active.'], 400);
        }

        if (empty($attendance->break_start_time)) {
            // Defensive: if break_start_time missing, set minimal duration 0
            $breakDurationMinutes = 0;
            $breakEnd = Carbon::now();
        } else {
            $breakStart = Carbon::parse($attendance->break_start_time);
            $breakEnd = Carbon::now();
            $breakDurationMinutes = max(0, $breakStart->diffInMinutes($breakEnd));
        }

        $attendance->update([
            'break_end_time' => $breakEnd->toTimeString(),
            'break_duration_minutes' => ($attendance->break_duration_minutes ?? 0) + $breakDurationMinutes,
            'is_on_break' => false,
            'updated_at' => now(),
        ]);

        $attendance->records()->create([
            'action' => 'break_end',
            'timestamp' => now(),
            'created_by' => $userId,
        ]);

        return response()->json(['success' => true, 'message' => 'Break ended.']);
    }


    /**
     * Handle clock-out action.
     * This should also finalize the day's calculations.
     */
    public function clockOut(Request $request)
    {
        $userId = auth()->id();
        $today = Carbon::today();

        // Find the active attendance record
        $attendance = Attendance::where('user_id', $userId)->where('date', $today)->where('is_clocked_in', true)->where('is_completed', false)->first();

        if (!$attendance) {
            return response()->json(['success' => false, 'message' => 'You are not clocked in or your day is already completed.'], 400);
        }

        // --- Perform Clock-Out Calculations ---
        $clockInTime = Carbon::parse($attendance->clock_in_time);
        $clockOutTime = Carbon::now();
        $totalMinutesWorked = $clockInTime->diffInMinutes($clockOutTime);

        // Subtract break time
        $netMinutesWorked = $totalMinutesWorked - $attendance->break_duration_minutes;

        // Calculate lateness (compared to 9:00 AM)
        $nineAM = Carbon::createFromTime(9, 0, 0)->toTimeString();
        $latenessMinutes = 0;
        if ($attendance->clock_in_time > $nineAM) {
            $latenessMinutes = Carbon::parse($nineAM)->diffInMinutes(Carbon::parse($attendance->clock_in_time));
        }

        // Update the attendance record
        $attendance->update([
            'clock_out_time' => $clockOutTime->toTimeString(),
            'total_worked_minutes' => $netMinutesWorked,
            'late_arrival_minutes' => $latenessMinutes,
            'is_clocked_in' => false,
            'is_completed' => true, // Mark day as finalized
            'updated_at' => now(),
        ]);

        // Log the clock-out action
        $attendance->records()->create([
            'action' => 'clock_out',
            'timestamp' => now(),
            'created_by' => $userId,
        ]);

        // --- Trigger Late Arrival Check ---
        // This could dispatch a job or call a service class
        // if ($latenessMinutes > 120) {
        //     // Dispatch event or job to create LateArrivalReport
        // }

        return response()->json(['success' => true, 'message' => 'Clocked out successfully. Your day is finalized.']);
    }


    // --- Admin Actions (Protected by permissions) ---

    /**
     * Manually adjust a user's clock-in time.
     */
    public function adjustClockIn(Request $request, Attendance $attendance)
    {
        // Add authorization check
        // $this->authorize('adjust-attendance', $attendance);

        $request->validate([
            'new_clock_in_time' => 'required|date_format:H:i:s',
        ]);

        $oldTime = $attendance->clock_in_time;
        $attendance->update([
            'clock_in_time' => $request->new_clock_in_time,
            'updated_at' => now(),
        ]);

        // Log the manual adjustment
        $attendance->records()->create([
            'action' => 'manual_adjustment',
            'timestamp' => now(),
            'note' => "Adjusted clock-in time from {$oldTime} to {$request->new_clock_in_time}",
            'created_by' => auth()->id(),
        ]);

         return response()->json(['success' => true, 'message' => 'Clock-in time adjusted.']);
    }

        /**
     * Get the current user's attendance status for today.
     * This is called via AJAX by the dashboard widget.
     */
    public function getStatus()
    {
        $userId = auth()->id();
        $today = Carbon::today();
        $startOfWeek = $today->copy()->startOfWeek(); // Monday
        $endOfWeek = $today->copy()->endOfWeek();   // Sunday

        $attendance = Attendance::where('user_id', $userId)
                                ->where('date', $today)
                                ->first();

        if (!$attendance) {
            // User has not clocked in today
            return response()->json([
                'status' => 'not_clocked_in',
            ]);
        }

        // --- Today's Data ---
        $clockInTimeFormatted = $attendance->clock_in_time ? Carbon::parse($attendance->clock_in_time)->format('H:i:s') : '—';
        $breakStartTimeFormatted = $attendance->break_start_time ? Carbon::parse($attendance->break_start_time)->format('H:i:s') : null;
        $breakEndTimeFormatted = $attendance->break_end_time ? Carbon::parse($attendance->break_end_time)->format('H:i:s') : null;
        $clockOutTimeFormatted = $attendance->clock_out_time ? Carbon::parse($attendance->clock_out_time)->format('H:i:s') : null;

        $totalWorkedFormatted = '0h 0m';
        if (floatval($attendance->total_worked_minutes) > 0) {
            $hours = floor($attendance->total_worked_minutes / 60);
            $minutes = intval($attendance->total_worked_minutes % 60);
            $totalWorkedFormatted = "{$hours}h {$minutes}m";
        }

        // Calculate break duration
        $breakDurationFormatted = '0h 0m';
        if (floatval($attendance->break_duration_minutes) > 0) {
            $hours = floor($attendance->break_duration_minutes / 60);
            $minutes = intval($attendance->break_duration_minutes % 60);
            $breakDurationFormatted = "{$hours}h {$minutes}m";
        }

        // --- Weekly Data ---
        $weeklyAttendances = Attendance::where('user_id', $userId)
                                    ->whereBetween('date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
                                    ->get();

        $weeklyMinutes = 0;
        foreach ($weeklyAttendances as $day) {
            $weeklyMinutes += floatval($day->total_worked_minutes ?? 0);
        }

        $weeklyHoursFormatted = '0h 0m';
        if ($weeklyMinutes > 0) {
            $hours = floor($weeklyMinutes / 60);
            $minutes = intval($weeklyMinutes % 60);
            $weeklyHoursFormatted = "{$hours}h {$minutes}m";
        }

        $hourlyRate = auth()->user()->hourly_rate ?? 10.00;
        $estimatedWeeklySalary = ($weeklyMinutes / 60) * $hourlyRate;

        return response()->json([
            'status' => $attendance->is_completed ? 'completed' : ($attendance->is_on_break ? 'on_break' : 'clocked_in'),
            'clock_in_time' => $clockInTimeFormatted,
            'break_start_time' => $breakStartTimeFormatted,
            'break_end_time' => $breakEndTimeFormatted,
            'clock_out_time' => $clockOutTimeFormatted,
            'total_worked_formatted' => $totalWorkedFormatted,
            'break_duration_formatted' => $breakDurationFormatted,
            'late_arrival_minutes' => $attendance->late_arrival_minutes ?? 0,
            'weekly_hours_formatted' => $weeklyHoursFormatted,
            'estimated_weekly_salary' => number_format($estimatedWeeklySalary, 2, '.', ''),
            'attendance_id' => $attendance->id, // Make sure this is included
        ]);
    }

    /**
     * Handle clock-in action via AJAX.
     */
    public function ajaxClockIn(Request $request)
    {
        return $this->clockIn($request);
    }

    /**
     * Handle start break action via AJAX.
     */
    public function ajaxStartBreak(Request $request)
    {
        $userId = auth()->id();
        $today = Carbon::today();

        $attendance = \App\Models\Attendance::where('user_id', $userId)->where('date', $today)->where('is_clocked_in', true)->where('is_completed', false)->first();

        if (!$attendance) {
            return response()->json(['success' => false, 'message' => 'You are not clocked in or your day is already completed.'], 400);
        }

        if ($attendance->is_on_break) {
             return response()->json(['success' => false, 'message' => 'You are already on break.'], 400);
        }

        $attendance->update([
            'break_start_time' => Carbon::now()->toTimeString(),
            'is_on_break' => true,
            'updated_at' => now(),
        ]);

        // Log the break start action
        $attendance->records()->create([
            'action' => 'break_start',
            'timestamp' => now(),
            'created_by' => $userId,
        ]);

        return response()->json(['success' => true, 'message' => 'Break started.']);
    }

     /**
     * Handle end break action via AJAX.
     */
    public function ajaxEndBreak(Request $request)
    {
        $userId = auth()->id();
        $today = Carbon::today();

        $attendance = \App\Models\Attendance::where('user_id', $userId)->where('date', $today)->where('is_clocked_in', true)->where('is_on_break', true)->where('is_completed', false)->first();

        if (!$attendance) {
            return response()->json(['success' => false, 'message' => 'You are not on break or your day is not active.'], 400);
        }

        $breakStart = Carbon::parse($attendance->break_start_time);
        $breakEnd = Carbon::now();
        $breakDurationMinutes = $breakStart->diffInMinutes($breakEnd);

        $attendance->update([
            'break_end_time' => $breakEnd->toTimeString(),
            'break_duration_minutes' => $attendance->break_duration_minutes + $breakDurationMinutes, // Accumulate breaks
            'is_on_break' => false,
            'updated_at' => now(),
        ]);

        // Log the break end action
        $attendance->records()->create([
            'action' => 'break_end',
            'timestamp' => now(),
            'created_by' => $userId,
        ]);

        return response()->json(['success' => true, 'message' => 'Break ended.']);
    }


    /**
     * Handle clock-out action via AJAX.
     * This should also finalize the day's calculations.
     */
        public function ajaxClockOut(Request $request)
    {
        $userId = auth()->id();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $userId)
                                ->where('date', $today)
                                ->where('is_clocked_in', true)
                                ->where('is_completed', false)
                                ->first();

        if (!$attendance) {
            return response()->json(['success' => false, 'message' => 'You are not clocked in or your day is already completed.'], 400);
        }

        return DB::transaction(function () use ($attendance, $userId) {
            $clockInTime = Carbon::parse($attendance->clock_in_time);
            $clockOutTime = Carbon::now();
            $totalMinutesWorked = $clockInTime->diffInMinutes($clockOutTime);

            // Subtract break time (ensure numeric)
            $breakDuration = floatval($attendance->break_duration_minutes ?? 0);
            $netMinutesWorked = max(0, $totalMinutesWorked - $breakDuration);

            // Calculate lateness (compared to 9:00 AM)
            $nineAM = Carbon::createFromTime(9, 0, 0);
            $clockInCarbon = Carbon::parse($attendance->clock_in_time);
            $latenessMinutes = $clockInCarbon->gt($nineAM) ? $nineAM->diffInMinutes($clockInCarbon) : 0;

            $attendance->update([
                'clock_out_time' => $clockOutTime->toTimeString(),
                'total_worked_minutes' => $netMinutesWorked,
                'late_arrival_minutes' => $latenessMinutes,
                'is_clocked_in' => false,
                'is_completed' => true,
                'updated_at' => now(),
            ]);

            $attendance->records()->create([
                'action' => 'clock_out',
                'timestamp' => now(),
                'created_by' => $userId,
            ]);

            // Optionally dispatch late arrival jobs here...

            return response()->json(['success' => true, 'message' => 'Clocked out successfully. Your day is finalized.']);
        });
    }

    // --- End Dashboard Widget Methods ---

    // --- Request More Time ---
    public function requestMoreTime(Request $request)
    {
        $request->validate([
            'additional_minutes' => 'required|integer|min:1|max:240',
            'reason' => 'required|string|max:500',
        ]);

        $userId = auth()->id();
        $today = Carbon::today();

        // Get today's attendance record
        $attendance = Attendance::where('user_id', $userId)
                                ->where('date', $today)
                                ->first();

        if (!$attendance) {
            return response()->json([
                'success' => false,
                'message' => 'No attendance record found for today.'
            ], 400);
        }

        // Ensure additional_minutes is an integer
        $additionalMinutes = (int) $request->additional_minutes;

        // Calculate requested time range
        $currentTime = Carbon::now();
        $requestedFrom = $currentTime->format('H:i:s');
        $requestedTo = $currentTime->copy()->addMinutes($additionalMinutes)->format('H:i:s');

        try {
            // Create the overtime request - Make sure it's OvertimeRequest (capital O)
            $overtimeRequest = OvertimeRequest::create([
                'user_id' => $userId,
                'attendance_id' => $attendance->id,
                'date' => $today,
                'requested_from' => $requestedFrom,
                'requested_to' => $requestedTo,
                'requested_minutes' => $additionalMinutes,
                'reason' => $request->reason,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Log the request
            \Log::info('Time extension request created', [
                'user_id' => $userId,
                'overtime_request_id' => $overtimeRequest->id,
                'additional_minutes' => $additionalMinutes,
                'reason' => $request->reason,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Your request for additional time has been submitted successfully.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to create overtime request: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit request. Please try again.'
            ], 500);
        }
    }
    // --- End Request More Time ---

    /**
     * Get attendance statistics
     */
    public function getStats()
    {
        $userId = auth()->id();
        $today = Carbon::today();
        $startOfMonth = $today->copy()->startOfMonth();
        $hourlyRate = auth()->user()->hourly_rate ?? 10.00;
        
        $stats = [
            'total_days' => Attendance::where('user_id', $userId)->count(),
            'avg_hours' => '0h 0m',
            'late_days' => 0,
            'total_earnings' => '0.00'
        ];

        // This month's data
        $monthAttendances = Attendance::where('user_id', $userId)
            ->whereBetween('date', [$startOfMonth, $today])
            ->get();

        if ($monthAttendances->count() > 0) {
            // Average hours
            $totalMinutes = $monthAttendances->sum('total_worked_minutes');
            $avgMinutes = $totalMinutes / $monthAttendances->count();
            $avgHours = floor($avgMinutes / 60);
            $avgMins = $avgMinutes % 60;
            $stats['avg_hours'] = "{$avgHours}h {$avgMins}m";

            // Late days
            $stats['late_days'] = $monthAttendances->where('late_arrival_minutes', '>', 0)->count();
        }

        // Calculate total earnings (all time)
        $allAttendances = Attendance::where('user_id', $userId)
            ->where('is_completed', true)
            ->get();

        $totalEarnings = 0;
        foreach ($allAttendances as $attendance) {
            if ($attendance->total_worked_minutes > 0) {
                $hours = $attendance->total_worked_minutes / 60;
                $totalEarnings += $hours * $hourlyRate;
            }
        }

        $stats['total_earnings'] = number_format($totalEarnings, 2, '.', '');

        return response()->json(['success' => true, ...$stats]);
    }

    /**
     * Get attendance data for DataTables with filters
     */
    public function getAttendanceData(Request $request)
    {
        $userId = auth()->id();
        $hourlyRate = auth()->user()->hourly_rate ?? 10.00;
        
        $attendances = Attendance::where('user_id', $userId)
            ->select(['id', 'date', 'clock_in_time', 'clock_out_time', 'total_worked_minutes', 
                    'break_duration_minutes', 'late_arrival_minutes', 'is_clocked_in', 
                    'is_on_break', 'is_completed', 'created_at']);

        // Apply date range filter
        if ($request->has('date_range') && $request->date_range !== 'all') {
            $today = Carbon::today();
            
            switch ($request->date_range) {
                case 'today':
                    $attendances->where('date', $today);
                    break;
                case 'week':
                    $attendances->whereBetween('date', [
                        $today->copy()->startOfWeek(),
                        $today->copy()->endOfWeek()
                    ]);
                    break;
                case 'month':
                    $attendances->whereBetween('date', [
                        $today->copy()->startOfMonth(),
                        $today->copy()->endOfMonth()
                    ]);
                    break;
                case 'last_month':
                    $attendances->whereBetween('date', [
                        $today->copy()->subMonth()->startOfMonth(),
                        $today->copy()->subMonth()->endOfMonth()
                    ]);
                    break;
                case 'custom':
                    if ($request->has('start_date') && $request->start_date && $request->has('end_date') && $request->end_date) {
                        $attendances->whereBetween('date', [
                            Carbon::parse($request->start_date)->startOfDay(),
                            Carbon::parse($request->end_date)->endOfDay()
                        ]);
                    }
                    break;
            }
        }

        // Apply status filter
        if ($request->has('status') && $request->status) {
            switch ($request->status) {
                case 'completed':
                    $attendances->where('is_completed', true);
                    break;
                case 'clocked_in':
                    $attendances->where('is_clocked_in', true)->where('is_completed', false);
                    break;
                case 'on_break':
                    $attendances->where('is_on_break', true);
                    break;
                case 'not_clocked_in':
                    $attendances->where('is_clocked_in', false)->where('is_completed', false);
                    break;
            }
        }

        return DataTables::of($attendances)
            ->addColumn('date_formatted', function ($attendance) {
                return $attendance->date->format('Y-m-d');
            })
            ->addColumn('clock_in_time_formatted', function ($attendance) {
                return $attendance->clock_in_time ? Carbon::parse($attendance->clock_in_time)->format('H:i') : '—';
            })
            ->addColumn('clock_out_time_formatted', function ($attendance) {
                return $attendance->clock_out_time ? Carbon::parse($attendance->clock_out_time)->format('H:i') : '—';
            })
            ->addColumn('earnings', function ($attendance) use ($hourlyRate) {
                if (!$attendance->total_worked_minutes || $attendance->total_worked_minutes <= 0) {
                    return 0;
                }
                $hours = $attendance->total_worked_minutes / 60;
                return number_format($hours * $hourlyRate, 2, '.', '');
            })
            ->filter(function ($query) use ($request) {
                if ($request->has('search') && $request->search['value']) {
                    $search = $request->search['value'];
                    $query->where(function ($q) use ($search) {
                        $q->where('date', 'like', "%{$search}%")
                        ->orWhere('clock_in_time', 'like', "%{$search}%")
                        ->orWhere('clock_out_time', 'like', "%{$search}%");
                    });
                }
            })
            ->toJson();
    }
}