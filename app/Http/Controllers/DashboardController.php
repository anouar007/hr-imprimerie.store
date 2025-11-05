<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfWeek = $today->copy()->startOfWeek();
        $endOfWeek = $today->copy()->endOfWeek();

        $stats = [
            'today_money' => Sale::whereDate('created_at', $today)->sum('total_amount'),
            'today_users' => Client::whereDate('created_at', $today)->count(),
            'new_clients' => Client::whereDate('created_at', $today)->count(),
            'sales_total' => Sale::sum('total_amount'),
            'products_count' => Product::count(),
            'clients_count' => Client::count(),
            'sales_count' => Sale::count(),
            'staff_present' => Attendance::whereDate('date', $today)
                                        ->where('is_clocked_in', true)
                                        ->count(),
            'total_staff' => User::where('status', true)->count(),
            'online_users' => $this->getOnlineUsersCount(),
        ];

        return view('dashboard.index', compact('stats'));
    }

    /**
     * Get online users count
     */
    private function getOnlineUsersCount()
    {
        if (Schema::hasTable('sessions')) {
            return DB::table('sessions')
                    ->where('last_activity', '>=', now()->subMinutes(5)->timestamp)
                    ->distinct('user_id')
                    ->count('user_id');
        }
        
        return User::where('status', true)->count();
    }

    /**
     * Get real-time stats for AJAX updates
     */
    public function getStats(Request $request)
    {
        $today = Carbon::today();
        
        $stats = [
            'today_money' => Sale::whereDate('created_at', $today)->sum('total_amount'),
            'today_users' => Client::whereDate('created_at', $today)->count(),
            'staff_present' => Attendance::whereDate('date', $today)
                                        ->where('is_clocked_in', true)
                                        ->count(),
            'online_users' => $this->getOnlineUsersCount(),
            'products_count' => Product::count(),
            'clients_count' => Client::count(),
            'sales_count' => Sale::count(),
            'sales_total' => Sale::sum('total_amount'),
        ];

        return response()->json(['stats' => $stats]);
    }

    /**
     * Get current user's tracked time
     */
    public function getTrackedTime(Request $request)
    {
        $userId = auth()->id();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $userId)
                              ->whereDate('date', $today)
                              ->first();

        $trackedTime = '00:00:00';
        $isClockedIn = false;
        $isOnBreak = false;
        $clockInTime = null;
        $totalSeconds = 0;

        if ($attendance) {
            if ($attendance->is_clocked_in) {
                $isClockedIn = true;
                $clockInTime = Carbon::parse($attendance->clock_in_time);
                
                if ($attendance->is_on_break) {
                    $isOnBreak = true;
                    $breakStartTime = Carbon::parse($attendance->break_start_time);
                    $workedSeconds = $breakStartTime->diffInSeconds($clockInTime);
                } else {
                    $workedSeconds = now()->diffInSeconds($clockInTime);
                }
                
                $previousWorkedSeconds = $attendance->total_worked_minutes ? ($attendance->total_worked_minutes * 60) : 0;
                $totalSeconds = $workedSeconds + $previousWorkedSeconds;
                $totalSeconds = max(0, $totalSeconds);
                
                $hours = floor($totalSeconds / 3600);
                $minutes = floor(($totalSeconds % 3600) / 60);
                $seconds = $totalSeconds % 60;
                
                $trackedTime = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
            } else if ($attendance->total_worked_minutes) {
                $totalSeconds = max(0, $attendance->total_worked_minutes * 60);
                $hours = floor($totalSeconds / 3600);
                $minutes = floor(($totalSeconds % 3600) / 60);
                $seconds = $totalSeconds % 60;
                $trackedTime = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
            }
        }

        return response()->json([
            'tracked_time' => $trackedTime,
            'is_clocked_in' => $isClockedIn,
            'is_on_break' => $isOnBreak,
            'clock_in_time' => $clockInTime ? $clockInTime->format('H:i') : null,
            'total_seconds' => $totalSeconds
        ]);
    }

    /**
     * Get activity feed for dashboard
     */
    public function getActivityFeed(Request $request)
    {
        $activities = [];
        
        // Recent sales
        $recentSales = Sale::with('client')
                          ->orderBy('created_at', 'desc')
                          ->limit(5)
                          ->get();
        
        foreach ($recentSales as $sale) {
            $activities[] = [
                'message' => "New sale to {$sale->client->name} for MAD " . number_format($sale->total_amount, 2),
                'time' => $sale->created_at->diffForHumans(),
                'icon' => 'fa-shopping-cart',
                'type' => 'success',
                'is_new' => $sale->created_at->gt(now()->subMinutes(5))
            ];
        }

        // Recent clock-ins
        $recentClockIns = Attendance::with('user')
                                   ->whereDate('date', Carbon::today())
                                   ->whereNotNull('clock_in_time')
                                   ->orderBy('clock_in_time', 'desc')
                                   ->limit(3)
                                   ->get();
        
        foreach ($recentClockIns as $attendance) {
            $activities[] = [
                'message' => "{$attendance->user->name} clocked in",
                'time' => Carbon::parse($attendance->clock_in_time)->format('H:i'),
                'icon' => 'fa-user-clock',
                'type' => 'info',
                'is_new' => Carbon::parse($attendance->clock_in_time)->gt(now()->subMinutes(10))
            ];
        }

        // New clients
        $newClients = Client::whereDate('created_at', Carbon::today())
                           ->orderBy('created_at', 'desc')
                           ->limit(3)
                           ->get();
        
        foreach ($newClients as $client) {
            $activities[] = [
                'message' => "New client registered: {$client->name}",
                'time' => $client->created_at->diffForHumans(),
                'icon' => 'fa-user-plus',
                'type' => 'warning',
                'is_new' => $client->created_at->gt(now()->subMinutes(5))
            ];
        }

        // Sort activities by time (newest first)
        usort($activities, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });

        return response()->json(['activities' => array_slice($activities, 0, 8)]);
    }

    /**
     * Get weekly summary for current user
     */
    public function getWeeklySummary(Request $request)
    {
        $userId = auth()->id();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $weeklyAttendances = Attendance::where('user_id', $userId)
                                     ->whereBetween('date', [$startOfWeek, $endOfWeek])
                                     ->get();

        $weeklyMinutes = $weeklyAttendances->sum('total_worked_minutes');
        $weeklyHours = floor($weeklyMinutes / 60);
        $weeklyMinutesRemainder = $weeklyMinutes % 60;

        $hourlyRate = auth()->user()->hourly_rate ?? 10.00;
        $estimatedWeeklySalary = ($weeklyMinutes / 60) * $hourlyRate;

        return response()->json([
            'weekly_hours_formatted' => "{$weeklyHours}h {$weeklyMinutesRemainder}m",
            'estimated_weekly_salary' => number_format($estimatedWeeklySalary, 2),
            'days_worked' => $weeklyAttendances->count(),
            'average_daily_hours' => $weeklyAttendances->avg('total_worked_minutes') / 60
        ]);
    }

    /**
     * Live stats for real-time updates
     */
    public function getLiveStats(Request $request)
    {
        $today = Carbon::today();
        
        $stats = [
            'today_money' => Sale::whereDate('created_at', $today)->sum('total_amount'),
            'today_users' => Client::whereDate('created_at', $today)->count(),
            'staff_present' => Attendance::whereDate('date', $today)
                                        ->where('is_clocked_in', true)
                                        ->count(),
            'online_users' => $this->getOnlineUsersCount(),
        ];

        return response()->json(['stats' => $stats]);
    }
}