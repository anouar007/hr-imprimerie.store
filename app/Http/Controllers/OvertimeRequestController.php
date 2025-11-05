<?php

namespace App\Http\Controllers;

use App\Models\OvertimeRequest;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class OvertimeRequestController extends Controller
{
    public function __construct()
    {
        // Apply auth and specific permission middleware
        $this->middleware(['auth']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('overtime_requests.index');
    }

    /**
     * Process datatables ajax request.
     */
    public function getData()
    {
        if (!request()->ajax()) {
            abort(404);
        }

        $requests = OvertimeRequest::with('user', 'attendance', 'processor')
                                   ->select('overtime_requests.*');

        return DataTables::of($requests)
            ->addColumn('user_name', function ($request) {
                return $request->user ? $request->user->name : '—';
            })
            ->addColumn('date', function ($request) {
                return $request->date->format('Y-m-d');
            })
            ->addColumn('requested_from', function ($request) {
                return $request->requested_from ? Carbon::parse($request->requested_from)->format('H:i') : '—';
            })
            ->addColumn('requested_to', function ($request) {
                return $request->requested_to ? Carbon::parse($request->requested_to)->format('H:i') : '—';
            })
            ->addColumn('duration', function ($request) {
                $minutes = $request->requested_minutes ?? 0;
                $hours = floor($minutes / 60);
                $remainingMinutes = $minutes % 60;
                return "{$hours}h {$remainingMinutes}m";
            })
            ->addColumn('status_badge', function ($request) {
                switch ($request->status) {
                    case 'pending':
                        return '<span class="badge badge-sm bg-gradient-warning">Pending</span>';
                    case 'approved':
                        return '<span class="badge badge-sm bg-gradient-success">Approved</span>';
                    case 'denied':
                        return '<span class="badge badge-sm bg-gradient-danger">Denied</span>';
                    default:
                        return '<span class="badge badge-sm bg-gradient-info">Unknown</span>';
                }
            })
            ->addColumn('processor_name', function ($request) {
                return $request->processor ? $request->processor->name : '—';
            })
            ->addColumn('actions', function ($request) {
                if ($request->status === 'pending') {
                    return '
                        <button class="btn btn-sm btn-success approve-btn" data-id="'.$request->id.'">
                            <i class="fas fa-check"></i>
                        </button>
                        <button class="btn btn-sm btn-danger deny-btn" data-id="'.$request->id.'">
                            <i class="fas fa-times"></i>
                        </button>
                    ';
                } else {
                    return '—';
                }
            })
            ->rawColumns(['status_badge', 'actions'])
            ->make(true);
    }

    /**
     * Approve an overtime request.
     */
    public function approve(OvertimeRequest $overtimeRequest)
    {
        if ($overtimeRequest->status !== 'pending') {
             return response()->json(['success' => false, 'message' => 'Request is not pending.'], 400);
        }

        $overtimeRequest->update([
            'status' => 'approved',
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        // Optional: Log activity or send notification
        // activity()->log("Approved overtime request for {$overtimeRequest->user->name}");

        return response()->json(['success' => true, 'message' => 'Overtime request approved.']);
    }

    /**
     * Deny an overtime request.
     */
    public function deny(Request $request, OvertimeRequest $overtimeRequest)
    {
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

        // Optional: Log activity or send notification
        // activity()->log("Denied overtime request for {$overtimeRequest->user->name}");

        return response()->json(['success' => true, 'message' => 'Overtime request denied.']);
    }

        /**
     * Store a newly created overtime request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'attendance_id' => 'required|exists:attendances,id',
            'date' => 'required|date',
            'requested_minutes' => 'required|integer|min:1|max:240',
            'reason' => 'required|string|max:500',
        ]);

        try {
            $overtimeRequest = OvertimeRequest::create([
                'user_id' => auth()->id(),
                'attendance_id' => $request->attendance_id,
                'date' => $request->date,
                'requested_from' => now()->format('H:i:s'),
                'requested_to' => now()->addMinutes($request->requested_minutes)->format('H:i:s'),
                'requested_minutes' => $request->requested_minutes,
                'reason' => $request->reason,
                'status' => 'pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Overtime request submitted successfully.',
                'data' => $overtimeRequest
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to store overtime request: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit overtime request.'
            ], 500);
        }
    }
}