<?php

namespace App\Services;

use App\Exceptions\AttendanceException;
use App\Models\Attendance;
use App\Models\SchoolSetting;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;

class AttendanceService
{
    public function today(User $user): ?Attendance
    {
        return Attendance::where('user_id', $user->id)
            ->whereDate('attendance_date', today())
            ->first();
    }

    public function clockIn(User $user, float $lat, float $lng): Attendance
    {
        $shift = $user->resolveShift()
            ?? throw new AttendanceException('Jadwal shift untuk akunmu belum diatur. Hubungi admin.');

        $this->assertWithinRadius($lat, $lng);

        if ($this->today($user)) {
            throw new AttendanceException('Kamu sudah absen datang hari ini.');
        }

        $now = now();
        $start = $now->copy()->setTimeFromTimeString($shift->clock_in_time);
        $late = $now->greaterThan($start) ? (int) ceil($start->diffInMinutes($now)) : 0;

        try {
            return Attendance::create([
                'user_id' => $user->id,
                'shift_id' => $shift->id,
                'attendance_date' => $now->toDateString(),
                'date_clock_in' => $now,
                'latitude_in' => $lat,
                'longitude_in' => $lng,
                'status' => $late > 0 ? 'late' : 'present',
                'late_minutes' => $late,
            ]);
        } catch (UniqueConstraintViolationException) {
            throw new AttendanceException('Kamu sudah absen datang hari ini.');
        }
    }

    public function clockOut(User $user, float $lat, float $lng): Attendance
    {
        $attendance = $this->today($user)
            ?? throw new AttendanceException('Kamu belum absen datang hari ini.');

        if ($attendance->date_clock_out) {
            throw new AttendanceException('Kamu sudah absen pulang hari ini.');
        }

        $this->assertWithinRadius($lat, $lng);

        $now = now();
        $end = $now->copy()->setTimeFromTimeString($attendance->shift->clock_out_time);
        $early = $now->lessThan($end) ? (int) ceil($now->diffInMinutes($end)) : 0;

        $attendance->update([
            'date_clock_out' => $now,
            'latitude_out' => $lat,
            'longitude_out' => $lng,
            'early_leave_minutes' => $early,
        ]);

        return $attendance;
    }

    private function assertWithinRadius(float $lat, float $lng): void
    {
        $school = SchoolSetting::first();

        if (! $school) {
            return; // lokasi sekolah belum diatur, lewati pengecekan
        }

        $schoolLat = (float) $school->latitude;
        $schoolLng = (float) $school->longitude;

        $dLat = deg2rad($lat - $schoolLat);
        $dLng = deg2rad($lng - $schoolLng);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($schoolLat)) * cos(deg2rad($lat)) * sin($dLng / 2) ** 2;
        $distance = 2 * 6371000 * asin(sqrt($a)); // meter

        if ($distance > $school->radius_m) {
            throw new AttendanceException('Kamu berada di luar radius sekolah ('.round($distance).' m).');
        }
    }
}