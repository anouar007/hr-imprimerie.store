<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Product;
use App\Models\Sale; // Assuming you have a Sale model
use App\Models\Attendance; // Assuming you have an Attendance model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // --- Real Stats from Database ---
        $stats = [
            'today_money' => Sale::whereDate('created_at', $today)->sum('total_amount'),
            'today_users' => Client::whereDate('created_at', $today)->count(),
            'new_clients' => Client::whereDate('created_at', $today)->count(),
            'sales_total' => Sale::sum('total_amount'),

            // Example placeholders - replace with actual logic
            'products_count' => Product::count(),
            'clients_count' => Client::count(),
            'sales_count' => Sale::count(),
            'staff_present' => Attendance::whereDate('date', $today)->where('is_clocked_in', true)->count(),
        ];

        return view('dashboard.index', compact('stats'));
    }

    /**
     * Get the current user's attendance status for today.
     * This is called via AJAX by the dashboard widget.
     */
    public function getAttendanceStatus()
    {
        $userId = auth()->id();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $userId)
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

    // ... (rest of your controller methods like clockIn, startBreak, etc.)
}