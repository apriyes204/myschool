<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Schoolclass extends Model
{
    protected $fillable = [
        'academic_year_id',
        'user_id',
        'shift_id',
        'name',
    ];

    public function academicYear():BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function classStudents(): HasMany
    {
        return $this->hasMany(ClassStudent::class, 'class_id');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(
                User::class,
                'class_students',
                'class_id',
                'user_id'
            )
            ->withTimestamps();
        ;
    }
}
