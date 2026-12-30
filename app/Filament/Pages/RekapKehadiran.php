<?php

namespace App\Filament\Pages;

use App\Filament\Exports\RekapKehadiranExporter;
use App\Models\User;
use App\Support\AttendanceRecap;
use BackedEnum;
use Filament\Actions\ExportAction;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RekapKehadiran extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Rekap Kehadiran';

    protected static ?string $title = 'Rekap Kehadiran';

    protected string $view = 'filament.pages.rekap-kehadiran';

    protected function selectedMonth(): string
    {
        return $this->tableFilters['month']['value'] ?? now()->format('Y-m');
    }

    protected function stat(User $record, string $key): string
    {
        return AttendanceRecap::fmt(AttendanceRecap::forUser($record, $this->selectedMonth())[$key]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => User::query()
                ->whereHas('roles', fn ($roles) => $roles->whereIn('name', ['student', 'teacher'])))
            ->defaultSort('name')
            ->headerActions([
                ExportAction::make()
                    ->label('Unduh Rekap')
                    ->exporter(RekapKehadiranExporter::class),
            ])
            ->columns([
                TextColumn::make('number_identity')->label('NIP / NIS')->searchable(),
                TextColumn::make('name')->label('Nama')->searchable()->sortable(),
                TextColumn::make('peran')->label('Peran')->badge()
                    ->state(fn (User $record) => $record->hasRole('teacher') ? 'Guru' : 'Siswa'),
                TextColumn::make('kelas')->label('Kelas')
                    ->state(fn (User $record) => AttendanceRecap::className($record)),
                TextColumn::make('present')->label('Hadir')->state(fn (User $record) => $this->stat($record, 'present')),
                TextColumn::make('late')->label('Terlambat')->state(fn (User $record) => $this->stat($record, 'late')),
                TextColumn::make('late_minutes')->label('Menit telat')->state(fn (User $record) => $this->stat($record, 'late_minutes')),
                TextColumn::make('sick')->label('Sakit')->state(fn (User $record) => $this->stat($record, 'sick')),
                TextColumn::make('leave')->label('Izin')->state(fn (User $record) => $this->stat($record, 'leave')),
                TextColumn::make('wfh')->label('WFH')->state(fn (User $record) => $this->stat($record, 'wfh')),
            ])
            ->filters([
                // filter bulan hanya menentukan periode rekap, tidak menyaring baris
                SelectFilter::make('month')
                    ->label('Bulan')
                    ->options(AttendanceRecap::monthOptions())
                    ->default(now()->format('Y-m'))
                    ->selectablePlaceholder(false)
                    ->query(fn (Builder $query) => $query),

                SelectFilter::make('role')
                    ->label('Peran')
                    ->options(['student' => 'Siswa', 'teacher' => 'Guru'])
                    ->query(fn (Builder $query, array $data) => filled($data['value'] ?? null)
                        ? $query->whereHas('roles', fn ($roles) => $roles->where('name', $data['value']))
                        : $query),

                SelectFilter::make('class')
                    ->label('Kelas')
                    ->relationship('schoolClasses', 'name'),
            ]);
    }
}