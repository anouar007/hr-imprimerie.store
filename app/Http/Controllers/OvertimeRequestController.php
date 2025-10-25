<?php

namespace App\Http\Controllers;

use App\Models\OvertimeRequest;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
// use App\Notifications\OvertimeRequested; // Create this notification
// use App\Notifications\OvertimeProcessed; // Create this notification

class OvertimeRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        // $this->middleware(['permission:manage overtime'])->only(['index', 'approve', 'deny']); // Example
    }

    /**
     * Display a listing of pending overtime requests (for admins).
     */
    public function index()
    {
        // $this->authorize('viewAny', OvertimeRequest::class); // Example policy check
        $requests = OvertimeRequest::with('user', 'attendance')->where('status', 'pending')->get();
        return view('overtime_requests.index', compact('requests')); // Create this view
    }

    /**
     * Show the form for creating a new overtime request.
     */
    public function create(Request $request)
    {
        // Pre-populate with today's date/time if coming from today's attendance
        $attendanceId = $request->query('attendance_id');
        $attendance = null;
        if ($attendanceId) {
            $attendance = Attendance::where('user_id', auth()->id())->where('id', $attendanceId)->first();
        }
        return view('overtime_requests.create', compact('attendance')); // Create this view
    }

    /**
     * Store a newly created overtime request in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'attendance_id' => 'required|exists:attendances,id,user_id,' . auth()->id(), // Ensure it belongs to the user
            'requested_from' => 'required|date_format:H:i:s|before:requested_to',
            'requested_to' => 'required|date_format:H:i:s|after:requested_from',
            'reason' => 'nullable|string|max:500',
        ]);

        // Calculate requested minutes
        $from = Carbon::createFromFormat('H:i:s', $validatedData['requested_from']);
        $to = Carbon::createFromFormat('H:i:s', $validatedData['requested_to']);
        $requestedMinutes = $from->diffInMinutes($to);

        $overtimeRequest = OvertimeRequest::create([
            'user_id' => auth()->id(),
            'attendance_id' => $validatedData['attendance_id'],
            'date' => Attendance::find($validatedData['attendance_id'])->date, // Get date from attendance
            'requested_from' => $validatedData['requested_from'],
            'requested_to' => $validatedData['requested_to'],
            'requested_minutes' => $requestedMinutes,
            'reason' => $validatedData['reason'],
            'status' => 'pending',
        ]);

        // Update the attendance record to mark request pending
        $attendance = $overtimeRequest->attendance;
        $attendance->update(['is_overtime_requested' => true, 'updated_at' => now()]);

        // --- Notify Admins ---
        // $admins = User::role('admin')->get(); // Or however you identify admins
        // Notification::send($admins, new OvertimeRequested($overtimeRequest));

        return response()->json(['success' => true, 'message' => 'Overtime request submitted successfully.']);
    }

    /**
     * Approve an overtime request (Admin only).
     */
    public function approve(OvertimeRequest $overtimeRequest)
    {
        // $this->authorize('update', $overtimeRequest); // Example policy check

        if ($overtimeRequest->status !== 'pending') {
             return response()->json(['success' => false, 'message' => 'Request is not pending.'], 400);
        }

        $overtimeRequest->update([
            'status' => 'approved',
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        // Update the linked Attendance record
        $attendance = $overtimeRequest->attendance;
        $attendance->update([
            'overtime_minutes_approved' => $overtimeRequest->requested_minutes,
            'overtime_request_id' => $overtimeRequest->id, // Link back
            'is_overtime_requested' => false, // Clear pending flag
            'updated_at' => now(),
        ]);

        // --- Notify Staff Member ---
        // Notification::send($overtimeRequest->user, new OvertimeProcessed($overtimeRequest, 'approved'));

        return response()->json(['success' => true, 'message' => 'Overtime request approved.']);
    }

    /**
     * Deny an overtime request (Admin only).
     */
    public function deny(Request $request, OvertimeRequest $overtimeRequest)
    {
        // $this->authorize('update', $overtimeRequest); // Example policy check

        if ($overtimeRequest->status !== 'pending') {
             return response()->json(['success' => false, 'message' => 'Request is not pending.'], 400);
        }

        $request->validate([
            'admin_note' => 'nullable|string|max:500',
        ]);

        $overtimeRequest->update([
            'status' => 'denied',
            'processed_by' => auth()->id(),
            'processed_at' => now(),
            'admin_note' => $request->admin_note,
        ]);

        // Update the linked Attendance record
        $attendance = $overtimeRequest->attendance;
        $attendance->update([
            'is_overtime_requested' => false, // Clear pending flag
            'updated_at' => now(),
        ]);

        // --- Notify Staff Member ---
        // Notification::send($overtimeRequest->user, new OvertimeProcessed($overtimeRequest, 'denied'));

         return response()->json(['success' => true, 'message' => 'Overtime request denied.']);
    }

    // Add methods for viewing user's own requests if needed
    // public function myRequests() { ... }
}