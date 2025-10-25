<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'credit_limit',
        'current_credit',
        'total_spent',
        'created_by',
        'updated_by',
        'membership_date',
        'image',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'credit_limit' => 'decimal:2',
        'current_credit' => 'decimal:2',
        'total_spent' => 'decimal:2',
        // 'created_at' => 'datetime',
        // 'updated_at' => 'datetime',
        // 'deleted_at' => 'datetime',
    ];

    // ---- Relationships ----

    /**
     * Get the user who created the client.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the client.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get all sales associated with this client.
     * (Assuming you have a Sale model)
     */
    // public function sales()
    // {
    //     return $this->hasMany(Sale::class);
    // }

    /**
     * Get all payments made by this client.
     * (Assuming you create a Payment model)
     */
    // public function payments()
    // {
    //     return $this->hasMany(Payment::class);
    // }

    // ---- Accessors / Mutators (Optional) ----

    /**
     * Get the client's credit status.
     * (Example: 'Good', 'Warning', 'Over Limit')
     */
    // public function getCreditStatusLabelAttribute()
    // {
    //     if ($this->current_credit >= $this->credit_limit) {
    //         return 'Over Limit';
    //     } elseif ($this->current_credit >= $this->credit_limit * 0.8) {
    //         return 'Warning';
    //     } else {
    //         return 'Good';
    //     }
    // }
}