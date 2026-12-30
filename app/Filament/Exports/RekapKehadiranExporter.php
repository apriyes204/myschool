<?php

namespace App\Filament\Exports;

use App\Models\User;
use App\Support\AttendanceRecap;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Filament\Forms\Components\Select;

class RekapKehadiranExporter extends Exporter
{
    protected static ?string $model = User::class;

    public static function getOptionsFormComponents(): array
    {
        return [
            Select::make('month')
                ->label('Bulan')
                ->options(AttendanceRecap::monthOptions())
                ->default(now()->format('Y-m'))
                ->required(),
        ];
    }

    public static function getColumns(): array
    {
        $stat = fn (string $key) => fn (User $record, array $options) => AttendanceRecap::fmt(
            AttendanceRecap::forUser($record, $options['month'] ?? null)[$key]
        );

        return [
            ExportColumn::make('number_identity')->label('NIP / NIS'),
            ExportColumn::make('name')->label('Nama'),
            ExportColumn::make('peran')->label('Peran')
                ->state(fn (User $record) => $record->hasRole('teacher') ? 'Guru' : 'Siswa'),
            ExportColumn::make('kelas')->label('Kelas')
                ->state(fn (User $record) => AttendanceRecap::className($record)),
            ExportColumn::make('present')->label('Hadir (hari)')->state($stat('present')),
            ExportColumn::make('late')->label('Terlambat (kali)')->state($stat('late')),
            ExportColumn::make('late_minutes')->label('Menit terlambat')->state($stat('late_minutes')),
            ExportColumn::make('early_leave')->label('Pulang lebih awal (kali)')->state($stat('early_leave')),
            ExportColumn::make('sick')->label('Sakit (hari)')->state($stat('sick')),
            ExportColumn::make('leave')->label('Izin (hari)')->state($stat('leave')),
            ExportColumn::make('wfh')->label('WFH (hari)')->state($stat('wfh')),
            ExportColumn::make('official_duty')->label('Dinas luar (hari)')->state($stat('official_duty')),
            ExportColumn::make('early_leave_permit')->label('Izin pulang cepat (kali)')->state($stat('early_leave_permit')),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'Unduhan rekap kehadiran selesai: '.number_format($export->successful_rows).' baris berhasil diekspor.';
    }
}