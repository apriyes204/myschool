<?php

namespace App\Filament\Resources\SchoolClasses\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use App\Filament\Resources\SchoolClasses\SchoolClassResource;
use App\Models\SchoolClass;

class SchoolClassesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // TextColumn::make('academicYear.name')
                //     ->searchable(),
                TextColumn::make('name')
                    ->label('Class Name')
                    ->searchable()
                    ->sortable()
                ,
                TextColumn::make('teacher.name')
                    ->label('Homeroom')
                    // ->sortable()
                ,
                TextColumn::make('shift.name')
                    ->label('Schedule Time')
                ,
                TextColumn::make('students_count')
                    ->label('Total Students')
                    ->counts('students')
                ,
                // TextColumn::make('created_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                // TextColumn::make('updated_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('name')
            ->filters([
                SelectFilter::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'name')
                ,
                SelectFilter::make('shift_id')
                    ->label('Shift')
                    ->relationship('shift', 'name')
                ,
            ])
            ->recordUrl(
                fn (SchoolClass $record): string => SchoolClassResource::getUrl('edit', ['record' => $record])
            )
            ->recordActions([
                // EditAction::make(),
                // DeleteAction::make(),
                Action::make('edit')
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->url(
                        fn (SchoolClass $record): string => SchoolClassResource::getUrl('edit', ['record' => $record])
                    )
                ,
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
