<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceRecord; // For logging actions
use Illuminate\Http\Request;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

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
        $today = Carbon::today();

        // Check if an attendance record already exists for today
        $attendance = Attendance::firstOrCreate(
            ['user_id' => $userId, 'date' => $today],
            [
                'clock_in_time' => Carbon::now()->toTimeString(),
                'is_clocked_in' => true,
                // 'created_at' and 'updated_at' are set automatically
            ]
        );

        if ($attendance->wasRecentlyCreated) {
            // Log the clock-in action
            $attendance->records()->create([
                'action' => 'clock_in',
                'timestamp' => now(),
                'created_by' => $userId,
            ]);
            return response()->json(['success' => true, 'message' => 'Clocked in successfully.']);
        } else if (!$attendance->is_clocked_in) {
            // Was clocked out, now clocking in again (e.g., after break)
             $attendance->update([
                'clock_in_time' => Carbon::now()->toTimeString(), // Potentially update clock-in time?
                'is_clocked_in' => true,
                'is_on_break' => false, // Implicitly end break if re-clocking in
                 'updated_at' => now(),
            ]);
            // Log the re-clock-in action
            $attendance->records()->create([
                'action' => 'clock_in', // Or 'break_end_and_clock_in'?
                'timestamp' => now(),
                'created_by' => $userId,
            ]);
             return response()->json(['success' => true, 'message' => 'Clocked in again.']);
        } else {
             return response()->json(['success' => false, 'message' => 'You are already clocked in.'], 400);
        }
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

        $attendance = Attendance::where('user_id', $userId)->where('date', $today)->where('is_clocked_in', true)->where('is_on_break', true)->where('is_completed', false)->first();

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

        $attendance = \App\Models\Attendance::where('user_id', $userId)
                                             ->where('date', $today)
                                             ->first();

        if (!$attendance) {
            // User has not clocked in today
            return response()->json([
                'status' => 'not_clocked_in',
            ]);
        }

        // Format times for display
        $clockInTimeFormatted = $attendance->clock_in_time ? Carbon::parse($attendance->clock_in_time)->format('H:i:s') : 'N/A';
        $breakStartTimeFormatted = $attendance->break_start_time ? Carbon::parse($attendance->break_start_time)->format('H:i:s') : null;
        $breakEndTimeFormatted = $attendance->break_end_time ? Carbon::parse($attendance->break_end_time)->format('H:i:s') : null;
        $clockOutTimeFormatted = $attendance->clock_out_time ? Carbon::parse($attendance->clock_out_time)->format('H:i:s') : null;

        // Calculate total worked time (simple version, consider breaks)
        $totalWorkedFormatted = '0h 0m';
        if ($attendance->total_worked_minutes > 0) {
            $hours = floor($attendance->total_worked_minutes / 60);
            $minutes = $attendance->total_worked_minutes % 60;
            $totalWorkedFormatted = "{$hours}h {$minutes}m";
        }

        return response()->json([
            'status' => $attendance->is_completed ? 'completed' : ($attendance->is_on_break ? 'on_break' : 'clocked_in'),
            'clock_in_time' => $clockInTimeFormatted,
            'break_start_time' => $breakStartTimeFormatted,
            'break_end_time' => $breakEndTimeFormatted,
            'clock_out_time' => $clockOutTimeFormatted,
            'total_worked_formatted' => $totalWorkedFormatted,
            'late_arrival_minutes' => $attendance->late_arrival_minutes ?? 0,
            // Add more data as needed for the widget
        ]);
    }

    /**
     * Handle clock-in action via AJAX.
     */
    public function ajaxClockIn(Request $request)
    {
        $userId = auth()->id();
        $today = Carbon::today();

        // Check if an attendance record already exists for today
        $attendance = \App\Models\Attendance::firstOrCreate(
            ['user_id' => $userId, 'date' => $today],
            [
                'clock_in_time' => Carbon::now()->toTimeString(),
                'is_clocked_in' => true,
                // 'created_at' and 'updated_at' are set automatically
            ]
        );

        if ($attendance->wasRecentlyCreated) {
            // Log the clock-in action
            $attendance->records()->create([
                'action' => 'clock_in',
                'timestamp' => now(),
                'created_by' => $userId,
            ]);
            return response()->json(['success' => true, 'message' => 'Clocked in successfully.']);
        } else if (!$attendance->is_clocked_in) {
            // Was clocked out, now clocking in again (e.g., after break)
             $attendance->update([
                'clock_in_time' => Carbon::now()->toTimeString(), // Potentially update clock-in time?
                'is_clocked_in' => true,
                'is_on_break' => false, // Implicitly end break if re-clocking in
                 'updated_at' => now(),
            ]);
            // Log the re-clock-in action
            $attendance->records()->create([
                'action' => 'clock_in', // Or 'break_end_and_clock_in'?
                'timestamp' => now(),
                'created_by' => $userId,
            ]);
             return response()->json(['success' => true, 'message' => 'Clocked in again.']);
        } else {
             return response()->json(['success' => false, 'message' => 'You are already clocked in.'], 400);
        }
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

        // Find the active attendance record
        $attendance = \App\Models\Attendance::where('user_id', $userId)->where('date', $today)->where('is_clocked_in', true)->where('is_completed', false)->first();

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

    // --- End Dashboard Widget Methods ---
}