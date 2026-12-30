<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\SchoolClass;

class ClassStudent extends Model
{
    protected $fillable = [
        'class_id',
        'student_id',
    ];

    public function schoolclass(): BelongsTo
    {
        return $this->belongsTo(Schoolclass::class, 'class_id');
    }

    public function students(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
