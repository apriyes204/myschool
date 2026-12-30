<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use App\Exceptions\AttendanceException;
use App\Models\Attendance;
use App\Services\AttendanceService;

class PresensiController extends Controller
{
    public function home(AttendanceService $service): View
    {
        $user = auth()->user();
        $attendance = $service->today($user);

        $subtitle = $user->hasRole('student')
            ? $user->number_identity.' · '.($user->currentClass()?->name ?? 'Belum ada kelas')
            : $user->number_identity.' · Guru';

        $inText = 'Belum absen';
        if ($attendance?->date_clock_in) {
            $inText = $attendance->date_clock_in->format('H.i').' · '.(
                $attendance->late_minutes > 0
                    ? "Terlambat {$attendance->late_minutes} menit"
                    : 'Tepat waktu'
            );
        }

        $outText = 'Belum absen';
        if ($attendance?->date_clock_out) {
            $outText = $attendance->date_clock_out->format('H.i').' · '.(
                $attendance->early_leave_minutes > 0
                    ? "Lebih awal {$attendance->early_leave_minutes} menit"
                    : 'Tepat waktu'
            );
        }

        return view('app.home', [
            'user' => $user,
            'subtitle' => $subtitle,
            'shift' => $user->resolveShift(),
            'attendance' => $attendance,
            'inText' => $inText,
            'outText' => $outText,
            'history' => Attendance::where('user_id', $user->id)
                ->latest('attendance_date')
                ->limit(7)
                ->get(),
        ]);
    }

    public function clockIn(Request $request, AttendanceService $service): JsonResponse
    {
        $data = $this->validated($request);

        try {
            $attendance = $service->clockIn($request->user(), $data['latitude'], $data['longitude']);
        } catch (AttendanceException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => $attendance->late_minutes > 0
                ? "Absen datang tercatat. Terlambat {$attendance->late_minutes} menit."
                : 'Absen datang tercatat. Tepat waktu!',
        ]);
    }

    public function clockOut(Request $request, AttendanceService $service): JsonResponse
    {
        $data = $this->validated($request);

        try {
            $attendance = $service->clockOut($request->user(), $data['latitude'], $data['longitude']);
        } catch (AttendanceException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => $attendance->early_leave_minutes > 0
                ? "Absen pulang tercatat. Lebih awal {$attendance->early_leave_minutes} menit."
                : 'Absen pulang tercatat. Hati-hati di jalan!',
        ]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        return [
            'latitude' => (float) $data['latitude'],
            'longitude' => (float) $data['longitude'],
        ];
    }
}
