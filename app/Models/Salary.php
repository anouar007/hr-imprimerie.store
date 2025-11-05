<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'salary_period_id',
        'hourly_rate',
        'total_standard_hours',
        'total_overtime_hours',
        'total_late_penalty_percentage',
        'gross_pay',
        'deductions',
        'net_pay',
        'calculation_notes', // JSON or text log
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'hourly_rate' => 'decimal:2',
        'total_standard_hours' => 'decimal:2',
        'total_overtime_hours' => 'decimal:2',
        'total_late_penalty_percentage' => 'decimal:2',
        'gross_pay' => 'decimal:2',
        'deductions' => 'decimal:2',
        'net_pay' => 'decimal:2',
        // 'created_at' => 'datetime',
        // 'updated_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function salaryPeriod()
    {
        return $this->belongsTo(SalaryPeriod::class);
    }

    public function attendances()
    {
        return $this->belongsToMany(Attendance::class, 'attendance_salary');
    }
}