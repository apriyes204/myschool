<?php

namespace App\Support;

use App\Models\Attendance;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Carbon;

class AttendanceRecap
{
    public static function month(?string $value): Carbon
    {
        if ($value && preg_match('/^\d{4}-\d{2}$/', $value)) {
            try {
                return Carbon::createFromFormat('Y-m-d', $value.'-01')->startOfMonth();
            } catch (\Throwable) {
                // pakai bulan ini
            }
        }

        return now()->startOfMonth();
    }

    public static function forUser(User $user, ?string $month): array
    {
        $m = self::month($month);

        // hasil disimpan di objek user agar tidak dihitung ulang untuk tiap kolom
        $key = 'recap_'.$m->format('Ym');

        if (! isset($user->$key)) {
            $user->setAttribute($key, self::compute($user, $m));
        }

        return $user->getAttribute($key);
    }

    protected static function compute(User $user, Carbon $m): array
    {
        $from = $m->toDateString();
        $to = $m->copy()->endOfMonth()->toDateString();

        $att = fn () => Attendance::where('user_id', $user->id)->whereBetween('attendance_date', [$from, $to]);

        $subs = Submission::where('user_id', $user->id)
            ->where('status', 'approved')
            ->whereBetween('date', [$from, $to])
            ->get();

        $days = fn ($rows) => (float) $rows->sum(fn (Submission $s) => $s->dayValue());

        return [
            'present'            => $att()->count(),
            'late'               => $att()->where('status', 'late')->count(),
            'late_minutes'       => (int) $att()->sum('late_minutes'),
            'early_leave'        => $att()->where('early_leave_minutes', '>', 0)->count(),
            'sick'               => $days($subs->where('type', 'leave')->where('option', 'sick')),
            'leave'              => $days($subs->where('type', 'leave')->where('option', '!=', 'sick')),
            'wfh'                => $subs->where('type', 'wfh')->where('option', 'start')->count(),
            'official_duty'      => $days($subs->where('type', 'official_duty')),
            'early_leave_permit' => $subs->where('type', 'early_leave')->count(),
        ];
    }

    public static function className(User $user): string
    {
        if ($user->hasRole('teacher')) {
            return 'Guru';
        }

        return $user->schoolClasses()
            ->whereHas('academicYear', fn ($q) => $q->where('is_active', true))
            ->first()?->name ?? '-';
    }

    public static function fmt(float|int $n): string
    {
        return rtrim(rtrim(number_format((float) $n, 1, ',', '.'), '0'), ',');
    }

    public static function monthOptions(): array
    {
        return collect(range(0, 11))
            ->mapWithKeys(fn ($i) => [
                now()->subMonthsNoOverflow($i)->format('Y-m') => now()->subMonthsNoOverflow($i)->translatedFormat('F Y'),
            ])
            ->all();
    }
}