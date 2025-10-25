<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OvertimeRequest extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'attendance_id',
        'date',
        'requested_from',
        'requested_to',
        'requested_minutes',
        'reason',
        'status', // 'pending', 'approved', 'denied'
        'processed_by',
        'processed_at',
        'admin_note',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'date',
        'requested_from' => 'datetime:H:i:s',
        'requested_to' => 'datetime:H:i:s',
        'requested_minutes' => 'decimal:2',
        'processed_at' => 'datetime',
        // 'created_at' => 'datetime',
        // 'updated_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}