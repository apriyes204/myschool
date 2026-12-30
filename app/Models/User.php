<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;


// #[Fillable(['name', 'email', 'password'])]
// #[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    protected $fillable = [
        'name',
        'email',
        'password',
        'number_identity',
        'gender',
        'address',
        'phone',
        'is_active',
        'shift_id'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if (!$this->is_active) {
            return false;
        }

        return match($panel->getId()) {
            // 'admin'     => $this->hasRole('super_admin'),
            // 'portal'    => $this->hasAnyRole(['teacher', 'student']),
            // default     => false,
            'admin'     => $this->hasRole('super_admin'),
            'portal'    => $this->hasAnyRole([
                'teacher',
                'student'
            ]),
            default => false,
        };
        // return $this->hasRole('admin') && (bool) $this->is_active;
        // return $this->is_active;
        // $onlyStudent = $this->hasRole('student') && $this->roles->count() === 1;
    }

    public function roResponse($request): RedirectResponse|Redirector
    {
        $user = Auth::user();
        if ($user?->hasRole('super_admin')) {
            return redirect()->to('/admin');
        }

        if ($user?->hasAnyRole(['teacher', 'student'])) {
            return redirect()->to('/portal');
        }

        return redirect()->to('/');
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function classStudents(): HasMany
    {
        return $this->hasMany(ClassStudent::class);
    }

    public function schoolClasses(): BelongsToMany
    {
        return $this->belongsToMany(SchoolClass::class, 'class_students', 'user_id', 'class_id')
            ->withTimestamps();
        ;
    }

    public function homeroomClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'user_id');
    }

    public function resolveShift(): ?Shift
    {
        // 1. Pengecualian Pribadi (Jika diisi admin)
        if ($this->shift_id)  {
            return $this->shift;
        }

        // 2. siswwa: ikut shift kelas di tahun ajaran aktif
        if ($this->hasRole('student')) {
            return SchoolClass::query()
                ->whereHas('academicYear', fn ($q) => $q->where('is_active', true))
                ->whereHas('classStudents', fn ($q) => $q->where('user_id', $this->id))
                ->with('shift')
                ->first()
                ?->shift;
            ;
        }

        // 3. guru / staf : shift default
        return Shift::where('is_default', true)->first();
    }

    public function currentClass(): ?SchoolClass
    {
        return SchoolClass::query()
            ->whereHas('academicYear', fn ($q) => $q->where('is_active', true))
            ->whereHas('students', fn ($q) => $q->whereKey($this->id))
            ->with('shift')
            ->first()
        ;
    }
}
