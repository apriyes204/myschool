<?php

namespace App\Filament\Resources\Submissions\Tables;

use App\Models\Submission;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SubmissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->whereHas('user.roles', fn ($roles) => $roles->where('name', 'teacher')))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('user.name')->label('Guru')->searchable(),
                TextColumn::make('jenis')->label('Jenis')->state(fn (Submission $record) => $record->title()),
                TextColumn::make('date')->label('Tanggal')->date('d M Y'),
                TextColumn::make('reason')->label('Keterangan')->limit(40)->placeholder('-'),
                TextColumn::make('status')->badge()->color(fn (string $state) => match ($state) {
                    'approved' => 'success',
                    'rejected' => 'danger',
                    default => 'warning',
                }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'])
                    ->default('pending'),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Setujui')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Submission $record) => $record->status === 'pending')
                    ->action(function (Submission $record): void {
                        try {
                            $record->approve(auth()->user());
                            Notification::make()->title('Pengajuan disetujui')->success()->send();
                        } catch (\RuntimeException $e) {
                            Notification::make()->title($e->getMessage())->danger()->send();
                        }
                    }),

                Action::make('reject')
                    ->label('Tolak')
                    ->color('danger')
                    ->visible(fn (Submission $record) => $record->status === 'pending')
                    ->schema([Textarea::make('note')->label('Alasan penolakan')->required()])
                    ->action(function (Submission $record, array $data): void {
                        $record->reject(auth()->user(), $data['note']);
                        Notification::make()->title('Pengajuan ditolak')->success()->send();
                    }),
            ]);
    }
}