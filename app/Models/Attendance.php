<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'clock_in_time',
        'clock_out_time',
        'break_start_time',
        'break_end_time',
        'total_worked_minutes',
        'break_duration_minutes',
        'overtime_minutes_approved',
        'late_arrival_minutes',
        'is_clocked_in',
        'is_on_break',
        'is_completed',
        'is_overtime_requested',
        'is_late_validated',
        'overtime_request_id',
        'late_arrival_report_id',
    ];

    protected $casts = [
        'date' => 'date',
        'clock_in_time' => 'datetime:H:i:s',
        'clock_out_time' => 'datetime:H:i:s',
        'break_start_time' => 'datetime:H:i:s',
        'break_end_time' => 'datetime:H:i:s',
        'total_worked_minutes' => 'decimal:2',
        'break_duration_minutes' => 'decimal:2',
        'overtime_minutes_approved' => 'decimal:2',
        'late_arrival_minutes' => 'decimal:2',
        'is_clocked_in' => 'boolean',
        'is_on_break' => 'boolean',
        'is_completed' => 'boolean',
        'is_overtime_requested' => 'boolean',
        'is_late_validated' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function overtimeRequest()
    {
        return $this->belongsTo(OvertimeRequest::class); // If you create this model
    }

    public function lateArrivalReport()
    {
        return $this->belongsTo(LateArrivalReport::class); // If you create this model
    }
}