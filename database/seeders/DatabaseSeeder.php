<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\SchoolSetting;
use App\Models\Shift;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedRoles();
        $shifts = $this->seedShifts();
        $this->seedSchoolSetting();
        $year = $this->seedAcademicYear();
        $admin = $this->seedAdmin();
        $teachers = $this->seedTeachers();
        $this->seedClassesAndStudents($year, $shifts, $teachers);

        if (app()->environment('local')) {
            $this->seedDemoActivity();
        }

        $this->setupShield($admin);
    }

    // ------------------------------------------------------------------

    private function seedRoles(): void
    {
        foreach (['student', 'teacher'] as $name) {
            Role::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }
    }

    private function seedShifts(): array
    {
        $make = fn (string $name, string $in, string $out, bool $default = false) => Shift::updateOrCreate(
            ['name' => $name],
            ['clock_in_time' => $in, 'clock_out_time' => $out, 'is_active' => true, 'is_default' => $default]
        );

        return [
            'teacher'   => $make('Guru & Staf', '07:05:00', '16:00:00', true),
            'morning'   => $make('Pagi (Kelas 10 & 12)', '06:50:00', '12:00:00'),
            'afternoon' => $make('Siang (Kelas 11)', '11:30:00', '16:40:00'),
        ];
    }

    private function seedSchoolSetting(): void
    {
        if (SchoolSetting::count() > 0) {
            return;
        }

        // GANTI lewat menu School Settings (map picker) dengan koordinat sekolah yang sebenarnya
        SchoolSetting::create([
            'name'      => 'Sekolah',
            'latitude'  => -6.2000000,
            'longitude' => 106.8166660,
            'radius_m'  => 100,
            'address'   => '-',
        ]);
    }

    private function seedAcademicYear(): AcademicYear
    {
        $year = AcademicYear::updateOrCreate(
            ['name' => '2026/2027'],
            ['start_date' => '2026-07-13', 'end_date' => '2027-06-26', 'is_active' => true]
        );

        // hanya satu tahun ajaran aktif
        AcademicYear::where('id', '!=', $year->id)->update(['is_active' => false]);

        return $year;
    }

    private function seedAdmin(): User
    {
        return User::firstOrCreate(
            ['email' => 'admin@sekolah.id'],
            [
                'name'            => 'Admin',
                'number_identity' => 'ADMIN',
                'password'        => Hash::make('password'),
                'is_active'       => true,
            ]
        );
    }

    private function seedTeachers(): array
    {
        $data = [
            ['guru@sekolah.id',  'Guru Contoh',        '198001012005011001', 'L'],
            ['guru2@sekolah.id', 'Dwi Lestari, S.Pd.', '198203152006042002', 'P'],
            ['guru3@sekolah.id', 'Budi Santoso, S.Pd.', '197905202003121003', 'L'],
            ['guru4@sekolah.id', 'Rina Wulandari, M.Pd.', '198511082010012004', 'P'],
            ['guru5@sekolah.id', 'Agus Prasetyo, S.Kom.', '199002142015031005', 'L'], // bukan wali kelas
        ];

        $teachers = [];

        foreach ($data as [$email, $name, $nip, $gender]) {
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name'            => $name,
                    'number_identity' => $nip,
                    'gender'          => $gender,
                    'password'        => Hash::make('password'),
                    'is_active'       => true,
                ]
            );
            $user->assignRole('teacher');
            $teachers[$email] = $user;
        }

        return $teachers;
    }

    private function seedClassesAndStudents(AcademicYear $year, array $shifts, array $teachers): void
    {
        // [nama kelas, email wali kelas, shift]
        $classes = [
            ['X IPA 1',   'guru@sekolah.id',  'morning'],
            ['XI IPA 1',  'guru2@sekolah.id', 'afternoon'],
            ['XII IPA 1', 'guru3@sekolah.id', 'morning'],
            ['X IPS 1',   'guru4@sekolah.id', 'morning'],
        ];

        // [nama, gender]; siswa pertama adalah akun demo
        $students = [
            ['Siswa Contoh', 'L'], ['Aisyah Putri', 'P'], ['Bagas Pratama', 'L'], ['Citra Ayu', 'P'], ['Dimas Saputra', 'L'],
            ['Eka Rahmawati', 'P'], ['Fajar Nugroho', 'L'], ['Gita Permata', 'P'], ['Hendra Wijaya', 'L'], ['Intan Maharani', 'P'],
            ['Joko Susilo', 'L'], ['Kartika Sari', 'P'], ['Lukman Hakim', 'L'], ['Maya Anggraini', 'P'], ['Nanda Kurniawan', 'L'],
            ['Olivia Putri', 'P'], ['Pandu Wibowo', 'L'], ['Qori Amalia', 'P'], ['Rizky Ramadhan', 'L'], ['Sinta Dewi', 'P'],
        ];

        $perClass = intdiv(count($students), count($classes));
        $n = 0;

        foreach ($classes as $i => [$className, $teacherEmail, $shiftKey]) {
            $class = SchoolClass::firstOrCreate(
                ['academic_year_id' => $year->id, 'name' => $className],
                ['user_id' => $teachers[$teacherEmail]->id, 'shift_id' => $shifts[$shiftKey]->id]
            );

            $ids = [];

            foreach (array_slice($students, $i * $perClass, $perClass) as [$name, $gender]) {
                $n++;
                $isDemo = $n === 1;

                $student = User::firstOrCreate(
                    ['email' => $isDemo ? 'siswa@sekolah.id' : "siswa{$n}@sekolah.id"],
                    [
                        'name'            => $name,
                        'number_identity' => $isDemo ? '20001234' : sprintf('2026%04d', $n),
                        'gender'          => $gender,
                        'password'        => Hash::make('password'),
                        'is_active'       => true,
                    ]
                );
                $student->assignRole('student');
                $ids[] = $student->id;
            }

            $class->students()->syncWithoutDetaching($ids);
        }
    }

    // ------------------------------------------------------------------
    //  Data contoh (hanya di environment local)
    // ------------------------------------------------------------------

    private function seedDemoActivity(): void
    {
        $school = SchoolSetting::first();
        $lat = $school?->latitude ?? -6.2;
        $lng = $school?->longitude ?? 106.816666;

        // absensi 7 hari terakhir (hari kerja)
        foreach (User::whereIn('email', ['siswa@sekolah.id', 'guru@sekolah.id'])->get() as $user) {
            $shift = $user->resolveShift();

            if (! $shift) {
                continue;
            }

            foreach (range(1, 7) as $i) {
                $day = today()->subDays($i);

                if ($day->isWeekend()) {
                    continue;
                }

                $late = $i % 3 === 0 ? 12 : 0;

                Attendance::updateOrCreate(
                    ['user_id' => $user->id, 'attendance_date' => $day->toDateString()],
                    [
                        'shift_id'            => $shift->id,
                        'date_clock_in'       => $day->copy()->setTimeFromTimeString($shift->clock_in_time)->addMinutes($late),
                        'date_clock_out'      => $day->copy()->setTimeFromTimeString($shift->clock_out_time),
                        'latitude_in'         => $lat,
                        'longitude_in'        => $lng,
                        'latitude_out'        => $lat,
                        'longitude_out'       => $lng,
                        'status'              => $late > 0 ? 'late' : 'present',
                        'late_minutes'        => $late,
                        'early_leave_minutes' => 0,
                    ]
                );
            }
        }

        // pengajuan contoh
        $siswa = User::where('email', 'siswa@sekolah.id')->first();
        $guru = User::where('email', 'guru@sekolah.id')->first();

        if (! $siswa || ! $guru) {
            return;
        }

        $items = [
            [$siswa, [
                'type' => 'leave', 'option' => 'errand', 'date' => today()->addDay()->toDateString(),
                'reason' => 'Mengurus surat domisili di kelurahan', 'status' => 'pending',
            ]],
            [$siswa, [
                'type' => 'leave', 'option' => 'sick', 'date' => today()->subDays(10)->toDateString(),
                'reason' => 'Demam', 'status' => 'approved',
                'reviewed_by' => $guru->id, 'reviewed_at' => now()->subDays(9),
            ]],
            [$siswa, [
                'type' => 'early_leave', 'option' => null, 'date' => today()->subDays(5)->toDateString(),
                'time' => '10:30:00', 'reason' => 'Kontrol ke dokter', 'status' => 'rejected',
                'reviewed_by' => $guru->id, 'reviewed_at' => now()->subDays(5),
                'review_note' => 'Mohon lampirkan surat dari orang tua.',
            ]],
            [$guru, [
                'type' => 'leave', 'option' => 'half_day_start', 'date' => today()->addDays(2)->toDateString(),
                'reason' => 'Keperluan keluarga', 'status' => 'pending',
            ]],
        ];

        foreach ($items as [$user, $attrs]) {
            Submission::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'type'    => $attrs['type'],
                    'option'  => $attrs['option'] ?? null,
                    'date'    => $attrs['date'],
                ],
                Arr::except($attrs, ['type', 'option', 'date'])
            );
        }
    }

    // ------------------------------------------------------------------

    private function setupShield(User $admin): void
    {
        Artisan::call('shield:super-admin', [
            '--user'  => $admin->id,
            '--panel' => 'admin',
        ]);

        Artisan::call('shield:generate', [
            '--all'    => true,
            '--panel'  => 'admin',
            '--option' => 'policies_and_permissions',
        ]);
    }
    // public function run(): void
    // {
    //     // User::factory(10)->create();
    //     // Reset cache role & permission Spatie sebelum seeding
    //     app()[PermissionRegistrar::class]->forgetCachedPermissions();

    //     // 1. Buat role dasar terlebih dahulu
    //     Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
    //     Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);
    //     Role::firstOrCreate(['name' => 'teacher', 'guard_name' => 'web']);

    //     // (Opsional) Jika Anda juga butuh role super_admin / admin:
    //     // $adminRole = Role::firstOrCreate(['name' => 'admin']);

    //     // 2. Jalankan perintah make:filament-user jika user admin belum ada
    //     // if (User::where('email', 'admin@sekolah.id')->doesntExist()) {
    //     //     Artisan::call('make:filament-user', [
    //     //         '--name' => 'Admin',
    //     //         '--email' => 'admin@sekolah.id',
    //     //         '--password' => 'password',
    //     //     ]);
    //     // }

    //     // $admin = User::where('email', 'admin@sekolah.id')->first();

    //     $admin = User::updateOrCreate(
    //         ['email' => 'admin@sekolah.id'],
    //         [
    //             'name' => 'Admin',
    //             'password' => Hash::make('password'),
    //             'is_active' => true,
    //         ]
    //     );

    //     // $admin->assignRole('super_admin');

    //     $teacher = User::firstOrCreate(
    //         [
    //             'email' => 'teacher@sekolah.id'
    //         ],
    //         [
    //             'name' => 'Teacher Demo',
    //             'number_identity' => '198001012005011001',
    //             'password' => Hash::make('password'),
    //         ],
    //     );

    //     $teacher->assignRole('teacher');

    //     $student = User::firstOrCreate(
    //         ['email' => 'student@sekolah.id'],
    //         [
    //             'name' => 'Student Demo',
    //             'number_identity' => '20001234',
    //             'password' => Hash::make('password'),
    //         ]
    //     );

    //     $student->assignRole('student');

    //     // 2. Menjalankan shield:super-admin (panel: admin, user: $admin->id)
    //     Artisan::call('shield:generate', [
    //         '--all' => true,
    //         '--panel' => 'admin',
    //         '--option' => 'policies_and_permissions',
    //     ]);

    //     Artisan::call('shield:super-admin', [
    //         '--user' => $admin->id,
    //         '--panel' => 'admin',
    //     ]);
    // }

}