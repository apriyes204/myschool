<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'user_id', 'shift_id', 'attendance_date',
        'date_clock_in', 'date_clock_out',
        'latitude_in', 'longitude_in', 'latitude_out', 'longitude_out',
        'status', 'late_minutes', 'early_leave_minutes',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'date_clock_in' => 'datetime',
        'date_clock_out' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

}
