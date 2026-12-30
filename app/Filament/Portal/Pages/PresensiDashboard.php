<?php

namespace App\Filament\Portal\Pages;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\SchoolSetting;
use App\Models\Submission;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Notifications\Notification;
use Filament\Panel;
use Filament\Pages\Page;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Url;

class PresensiDashboard extends Page
{
    // protected string $view = 'filament.portal.pages.presensi-dashboard';
    protected string $view = 'filament.pages.presensi-dashboard';

    protected static ?string $title = 'Dashboard';

    // protected static string $layout = 'filament-panels::components.layout.base';

    protected static bool $shouldRegisterNavigation = false;

    // jendela waktu pengajuan WFH
    protected const WFH_WINDOWS = [
        'start' => ['06:30', '07:30'],
        'end'   => ['16:30', '17:30'],
    ];

    #[Url(as: 'tab')]
    public string $tab = 'home';

    public string $reportMonth = '';

    public ?Attendance $attendance = null;

    public static function getRoutePath(Panel $panel): string
    {
        return '/';
    }

    public function getHeading(): string|Htmlable
    {
        return '';
    }

    public function mount(): void
    {
        
        $this->reportMonth = now()->format('Y-m');
        $this->tab = array_key_exists($this->tab, $this->getTabs()) ? $this->tab : 'home';
        $this->loadAttendance();
    }

    // =====================================================
    //  Role dan tab
    // =====================================================

    public function isTeacher(): bool
    {
        return auth()->user()?->hasRole('teacher') ?? false;
    }

    public function isStudent(): bool
    {
        return auth()->user()?->hasRole('student') ?? false;
    }

    public function getTabs(): array
    {
        $tabs = ['home' => ['Beranda', 'heroicon-o-home']];

        if ($this->isTeacher()) {
            $tabs['verifikasi'] = ['Verifikasi', 'heroicon-o-clipboard-document-check'];
        }

        $tabs['notifikasi'] = ['Notifikasi', 'heroicon-o-bell'];
        $tabs['profil'] = ['Profil', 'heroicon-o-user'];

        return $tabs;
    }
    public function setTab(string $tab): void
    {
        $this->tab = array_key_exists($tab, $this->getTabs()) ? $tab : 'home';

        if ($this->tab === 'notifikasi') {
            Submission::where('user_id', auth()->id())
                ->where('status', '!=', 'pending')
                ->whereNull('seen_at')
                ->update(['seen_at' => now()]);
        }
    }

    // =====================================================
    //  Data tampilan
    // =====================================================

    public function loadAttendance(): void
    {
        // $this->attendance = Attendance::where(
        //     'user_id',
        //      auth()->id()
        // )->whereDate(
        //     'attendance_date',
        //      today()
        // )->first();

        $this->attendance = Attendance::where(
            'user_id',
            auth()->id()
        )->whereDate(
            'attendance_date',
            today()
        )->first();
    }
    
    protected function currentClass(): ?SchoolClass
    {
        return auth()->user()->schoolClasses()
            ->whereHas('academicYear', fn ($q) => $q->where('is_active', true))
            ->with('teacher')
            ->first()
        ;
    }

    public function getSubtitle(): string
    {
       $user = auth()->user();

        $label = match (true) {
            $user->hasRole('student') => $this->currentClass()?->name ?? 'Belum ada kelas',
            $user->hasRole('teacher') => 'Guru',
            default                   => 'Admin',
        };

        return collect([$user->number_identity, $label])->filter()->implode(' · ');
    }

    public function getHomeroomLabel(): string
    {
        $user = auth()->user();

        $classes = $user->homeroomClasses()
            ->whereHas('academicYear', fn ($q) => $q->where('is_active', true))
            ->pluck('name')
            ->implode(', ');

        return ($classes ?: 'Belum menjadi wali kelas').' · '.$user->name;
    }

    public function getSummary(): array
    {
        $base = Attendance::where('user_id', auth()->id())
            ->whereBetween('attendance_date', [
                today()->startOfMonth()->toDateString(),
                today()->endOfMonth()->toDateString(),
            ]);

        return [
            'present' => (clone $base)->count(),
            'late'    => (clone $base)->where('status', 'late')->count(),
            'minutes' => (int) (clone $base)->sum('late_minutes'),
        ];
    }

    public function getProfileRows(): array
    {
        $user = auth()->user();

        if ($this->isTeacher()) {
            return [
                ['NIP', $user->number_identity ?: '—', 'heroicon-o-identification'],
                ['Email', $user->email, 'heroicon-o-envelope'],
                ['No. HP', $user->phone ?: '—', 'heroicon-o-phone'],
                ['Kelas yang diwalikan', trim(explode(' · ', $this->getHomeroomLabel())[0]), 'heroicon-o-book-open'],
            ];
        }

        $class = $this->currentClass();
        $name = $class?->name;
        [$level, $room] = $name && str_contains($name, ' ')
            ? explode(' ', $name, 2)
            : [$name ?? '—', $name ?? '—'];

        return [
            ['NIS', $user->number_identity ?: '—', 'heroicon-o-identification'],
            ['Jenjang Kelas', $level, 'heroicon-o-building-library'],
            ['Nama Kelas', $room, 'heroicon-o-book-open'],
            ['Wali Kelas', $class?->teacher?->name ?? '—', 'heroicon-o-user'],
            ['Email', $user->email, 'heroicon-o-envelope'],
        ];
    }

    public function getProfileSubtitle(): string
    {
        if ($this->isTeacher()) {
            return 'Guru';
        }

        return 'Siswa · '.($this->currentClass()?->name ?? 'Belum ada kelas');
    }

    // ---------- Notifikasi ----------


    public function getNotifications()
    {
        return Submission::with('reviewer')
            ->where('user_id', auth()->id())
            ->latest()
            ->limit(30)
            ->get();
    }

    public function getUnreadCount(): int
    {
        return Submission::where('user_id', auth()->id())
            ->where('status', '!=', 'pending')
            ->whereNull('seen_at')
            ->count();
    }

    // ---------- Verifikasi (wali kelas) ----------

    protected function verifiableQuery(): Builder
    {
        return Submission::query()->whereHas(
            'user.classStudents.schoolClass',
            fn ($q) => $q
                ->where('user_id', auth()->id())
                ->whereHas('academicYear', fn ($a) => $a->where('is_active', true))
        );
    }

    public function getVerifyStats(): array
    {
        return [
            'pending'  => $this->verifiableQuery()->where('status', 'pending')->count(),
            'approved' => $this->verifiableQuery()->where('status', 'approved')->count(),
            'rejected' => $this->verifiableQuery()->where('status', 'rejected')->count(),
        ];
    }

    public function getPendingSubmissions()
    {
        return $this->verifiableQuery()->with('user')
            ->where('status', 'pending')->oldest()->get();
    }

    public function getProcessedSubmissions()
    {
        return $this->verifiableQuery()->with('user')
            ->where('status', '!=', 'pending')->latest('reviewed_at')->limit(20)->get();
    }

    protected function review(int $id, bool $approve, ?string $note = null): void
    {
        $submission = $this->verifiableQuery()->where('status', 'pending')->find($id);

        if (! $submission) {
            $this->notify('Pengajuan tidak ditemukan atau sudah diproses.', false);
            return;
        }

        try {
            $approve
                ? $submission->approve(auth()->user())
                : $submission->reject(auth()->user(), $note);
        } catch (\RuntimeException $e) {
            $this->notify($e->getMessage(), false);
            return;
        }

        $this->notify($approve ? 'Pengajuan disetujui.' : 'Pengajuan ditolak.', true);
    }

    // ---------- Laporan ----------

    public function getMonthOptions(): array
    {
        return collect(range(0, 11))
            ->mapWithKeys(fn ($i) => [
                now()->subMonthsNoOverflow($i)->format('Y-m') => now()->subMonthsNoOverflow($i)->translatedFormat('F Y'),
            ])
            ->all();
    }

    public function getReportRows(): array
    {
        $month = now()->startOfMonth();

        if (preg_match('/^\d{4}-\d{2}$/', $this->reportMonth)) {
            try {
                $month = Carbon::createFromFormat('Y-m-d', $this->reportMonth.'-01')->startOfMonth();
            } catch (\Throwable) {
                // pakai bulan ini
            }
        }

        $from = $month->toDateString();
        $to = $month->copy()->endOfMonth()->toDateString();
        $userId = auth()->id();

        $att = fn () => Attendance::where('user_id', $userId)->whereBetween('attendance_date', [$from, $to]);

        $approved = Submission::where('user_id', $userId)
            ->where('status', 'approved')
            ->whereBetween('date', [$from, $to])
            ->get();

        $days = fn ($rows) => $rows->sum(fn (Submission $s) => $s->dayValue());

        $rows = [
            ['Hadir', $att()->count(), 'hari'],
            ['Terlambat', $att()->where('status', 'late')->count(), 'kali'],
            ['Menit terlambat', (int) $att()->sum('late_minutes'), 'menit'],
            ['Pulang lebih awal', $att()->where('early_leave_minutes', '>', 0)->count(), 'kali'],
            ['Sakit', $days($approved->where('type', 'leave')->where('option', 'sick')), 'hari'],
            ['Izin', $days($approved->where('type', 'leave')->where('option', '!=', 'sick')), 'hari'],
            ['WFH', $approved->where('type', 'wfh')->where('option', 'start')->count(), 'hari'],
        ];

        $rows[] = $this->isTeacher()
            ? ['Dinas luar', $days($approved->where('type', 'official_duty')), 'hari']
            : ['Izin pulang cepat', $approved->where('type', 'early_leave')->count(), 'kali'];

        return array_map(fn ($r) => [$r[0], $this->formatNumber($r[1]), $r[2]], $rows);
    }

    protected function formatNumber(float|int $n): string
    {
        return rtrim(rtrim(number_format((float) $n, 1, ',', '.'), '0'), ',');
    }

    // =====================================================
    //  Absen datang dan pulang
    // =====================================================

    public function clockIn(float $latitude, float $longitude): void
    {
        $shift = auth()->user()->resolveShift();

        if (! $shift) {
            $this->notify('Jadwal shift untuk akunmu belum diatur. Hubungi admin.', false);
            return;
        }

        if (! $this->withinRadius($latitude, $longitude)) {
            $this->notify('Kamu berada di luar radius sekolah.', false);
            return;
        }

        if ($this->attendance) {
            $this->notify('Kamu sudah absen datang hari ini.', false);
            return;
        }

        $now   = now();
        $start = $now->copy()->setTimeFromTimeString($shift->clock_in_time);
        $late  = $now->greaterThan($start) ? (int) ceil($start->diffInMinutes($now)) : 0;

        Attendance::create([
            'user_id'         => auth()->id(),
            'shift_id'        => $shift->id,
            'attendance_date' => $now->toDateString(),
            'date_clock_in'   => $now,
            'latitude_in'     => $latitude,
            'longitude_in'    => $longitude,
            'status'          => $late > 0 ? 'late' : 'present',
            'late_minutes'    => $late,
        ]);

        $this->loadAttendance();
        $this->notify('Absen datang berhasil.', true);
    
    }

    public function clockOut(float $latitude, float $longitude): void
    {
        if (! $this->attendance) {
            $this->notify('Kamu belum absen datang hari ini.', false);
            return;
        }

        if ($this->attendance->date_clock_out) {
            $this->notify('Kamu sudah absen pulang hari ini.', false);
            return;
        }

        if (! $this->withinRadius($latitude, $longitude)) {
            $this->notify('Kamu berada di luar radius sekolah.', false);
            return;
        }

        $now   = now();
        $end   = $now->copy()->setTimeFromTimeString($this->attendance->shift->clock_out_time);
        $early = $now->lessThan($end) ? (int) ceil($now->diffInMinutes($end)) : 0;

        $this->attendance->update([
            'date_clock_out'      => $now,
            'latitude_out'        => $latitude,
            'longitude_out'       => $longitude,
            'early_leave_minutes' => $early,
        ]);

        $this->loadAttendance();
        $this->notify('Absen pulang berhasil.', true);
    }

    // =====================================================
    //  Modal pengajuan (Filament Actions)
    // =====================================================

    protected function attachmentField(): FileUpload
    {
        return FileUpload::make('attachment')
            ->label('Dokumen (opsional)')
            ->disk('public')
            ->directory('pengajuan')
            ->visibility('public')
            ->maxSize(4096)
            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png']);
    }

    protected function saveSubmission(string $type, array $attributes): void
    {
        Submission::create(array_merge([
            'user_id' => auth()->id(),
            'type'    => $type,
            'status'  => 'pending',
        ], $attributes));

        $this->notify('Pengajuan terkirim dan menunggu verifikasi.', true);
    }

    // WFH: dipanggil setelah lokasi didapat (argumen latitude & longitude)
    public function wfhAction(): Action
    {
        return Action::make('wfh')
            ->modalHeading('Pengajuan WFH')
            ->modalDescription(fn (array $arguments): string => isset($arguments['latitude'])
                ? 'Lokasi terdeteksi: '.round((float) $arguments['latitude'], 5).', '.round((float) $arguments['longitude'], 5)
                  .'. Waktu dicatat saat dikirim. Waktu awal 06.30–07.30, waktu akhir 16.30–17.30.'
                : 'Lokasi belum terdeteksi.')
            ->modalWidth('md')
            ->modalSubmitActionLabel('Kirim')
            ->schema([
                Radio::make('option')
                    ->label('Jenis')
                    ->options(['start' => 'Waktu Awal', 'end' => 'Waktu Akhir'])
                    ->required(),
            ])
            ->action(function (array $data, array $arguments): void {
                if (! isset($arguments['latitude'], $arguments['longitude'])) {
                    $this->notify('Lokasi belum terdeteksi. Coba lagi.', false);
                    return;
                }

                [$from, $to] = self::WFH_WINDOWS[$data['option']];
                $now = now()->format('H:i');

                if ($now < $from || $now > $to) {
                    $this->notify("WFH ini hanya bisa diajukan pukul {$from}–{$to}.", false);
                    return;
                }

                $exists = Submission::where('user_id', auth()->id())
                    ->where('type', 'wfh')
                    ->where('option', $data['option'])
                    ->whereDate('date', today())
                    ->whereIn('status', ['pending', 'approved'])
                    ->exists();

                if ($exists) {
                    $this->notify('Kamu sudah mengajukan WFH ini hari ini.', false);
                    return;
                }

                $this->saveSubmission('wfh', [
                    'option'    => $data['option'],
                    'date'      => today()->toDateString(),
                    'time'      => now()->format('H:i:s'),
                    'latitude'  => $arguments['latitude'],
                    'longitude' => $arguments['longitude'],
                ]);
            });
    }

    public function izinAction(): Action
    {
        $student = $this->isStudent();

        return Action::make('izin')
            ->modalHeading('Pengajuan Izin')
            ->modalWidth('md')
            ->modalSubmitActionLabel('Kirim')
            ->schema([
                Radio::make('option')
                    ->label('Jenis izin')
                    ->options($student
                        ? ['sick' => 'Sakit', 'errand' => 'Keperluan']
                        : [
                            'half_day_start' => 'Setengah hari awal',
                            'half_day_end'   => 'Setengah hari akhir',
                            'full_day'       => 'Satu hari penuh',
                        ])
                    ->required(),
                DatePicker::make('date')->label('Tanggal')->default(today())->required(),
                Textarea::make('reason')->label('Keterangan')->rows(3)->maxLength(500)->required(),
                $this->attachmentField(),
            ])
            ->action(fn (array $data) => $this->saveSubmission('leave', [
                'option'     => $data['option'],
                'date'       => $data['date'],
                'reason'     => $data['reason'],
                'attachment' => $data['attachment'] ?? null,
            ]));
    }

    public function dinasAction(): Action
    {
        return Action::make('dinas')
            ->visible(fn () => $this->isTeacher())
            ->modalHeading('Pengajuan Dinas Luar')
            ->modalWidth('md')
            ->modalSubmitActionLabel('Kirim')
            ->schema([
                Radio::make('option')
                    ->label('Jenis')
                    ->options([
                        'start'    => 'Waktu awal',
                        'end'      => 'Waktu akhir',
                        'full_day' => 'Satu hari penuh',
                    ])
                    ->required(),
                DatePicker::make('date')->label('Tanggal')->default(today())->required(),
                Textarea::make('reason')->label('Keterangan')->rows(3)->maxLength(500)->required(),
                $this->attachmentField(),
            ])
            ->action(fn (array $data) => $this->saveSubmission('official_duty', [
                'option'     => $data['option'],
                'date'       => $data['date'],
                'reason'     => $data['reason'],
                'attachment' => $data['attachment'] ?? null,
            ]));
    }

    public function pulangCepatAction(): Action
    {
        return Action::make('pulangCepat')
            ->visible(fn () => $this->isStudent())
            ->modalHeading('Pengajuan Pulang Cepat')
            ->modalWidth('md')
            ->modalSubmitActionLabel('Kirim')
            ->schema([
                DatePicker::make('date')->label('Tanggal')->default(today())->required(),
                TimePicker::make('time')->label('Jam pulang')->seconds(false)->required(),
                Textarea::make('reason')->label('Keterangan')->rows(3)->maxLength(500)->required(),
            ])
            ->action(fn (array $data) => $this->saveSubmission('early_leave', [
                'date'   => $data['date'],
                'time'   => $data['time'],
                'reason' => $data['reason'],
            ]));
    }

    public function ubahDataAction(): Action
    {
        return Action::make('ubahData')
            ->modalHeading('Pengajuan Ubah Data')
            ->modalWidth('md')
            ->modalSubmitActionLabel('Kirim')
            ->schema([
                Select::make('field')
                    ->label('Data yang diubah')
                    ->options(Submission::DATA_FIELDS)
                    ->required()
                    ->live(),
                TextInput::make('new_value')
                    ->label('Nilai baru')
                    ->required()
                    ->maxLength(255)
                    ->helperText(fn (Get $get) => $get('field') === 'gender' ? 'Isi L atau P.' : null)
                    ->rules(fn (Get $get): array => match ($get('field')) {
                        'email' => ['email', Rule::unique('users', 'email')->ignore(auth()->id())],
                        'number_identity' => [Rule::unique('users', 'number_identity')->ignore(auth()->id())],
                        'gender' => [Rule::in(['L', 'P', 'l', 'p'])],
                        default => [],
                    }),
            ])
            ->action(function (array $data): void {
                $value = $data['field'] === 'gender' ? strtoupper($data['new_value']) : $data['new_value'];

                $this->saveSubmission('data_change', [
                    'option'  => $data['field'],
                    'date'    => today()->toDateString(),
                    'payload' => [
                        'field' => $data['field'],
                        'old'   => auth()->user()->{$data['field']},
                        'new'   => $value,
                    ],
                ]);
            });
    }

    public function laporanAction(): Action
    {
        return Action::make('laporan')
            ->modalHeading('Laporan Kehadiran')
            ->modalWidth('lg')
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Tutup')
            ->modalContent(fn () => view('filament.pages.partials.laporan', [
                'months' => $this->getMonthOptions(),
                'rows'   => $this->getReportRows(),
            ]));
    }

    // ---------- Aksi verifikasi (wali kelas) ----------

    public function approveAction(): Action
    {
        return Action::make('approve')
            ->visible(fn () => $this->isTeacher())
            ->color('success')
            ->requiresConfirmation()
            ->modalHeading('Setujui pengajuan?')
            ->modalSubmitActionLabel('Setujui')
            ->action(fn (array $arguments) => $this->review((int) $arguments['id'], true));
    }

    public function rejectAction(): Action
    {
        return Action::make('reject')
            ->visible(fn () => $this->isTeacher())
            ->color('danger')
            ->modalHeading('Tolak pengajuan')
            ->modalWidth('md')
            ->modalSubmitActionLabel('Tolak')
            ->schema([
                Textarea::make('note')->label('Alasan penolakan')->rows(3)->maxLength(300)->required(),
            ])
            ->action(fn (array $data, array $arguments) => $this->review((int) $arguments['id'], false, $data['note']));
    }

    // =====================================================
    //  Helper
    // =====================================================

    private function withinRadius(float $lat, float $lng): bool
    {
        $school = SchoolSetting::first();

        if (! $school) {
            return true;
        }

        $schoolLat = (float) $school->latitude;
        $schoolLng = (float) $school->longitude;

        $dLat = deg2rad($lat - $schoolLat);
        $dLng = deg2rad($lng - $schoolLng);
        $a    = sin($dLat / 2) ** 2
              + cos(deg2rad($schoolLat)) * cos(deg2rad($lat)) * sin($dLng / 2) ** 2;

        return 2 * 6371000 * asin(sqrt($a)) <= $school->radius_m;
    }

    private function notify(string $message, bool $success): void
    {
        $n = Notification::make()->title($message);
        $success ? $n->success()->send() : $n->danger()->send();
    }
    
}
