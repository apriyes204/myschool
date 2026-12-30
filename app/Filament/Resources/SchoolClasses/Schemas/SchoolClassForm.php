<?php

namespace App\Filament\Resources\SchoolClasses\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use App\Models\AcademicYear;
use App\Models\Shift;

class SchoolClassForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Class Name')
                    ->required(),
                Select::make('academic_year_id')
                    ->relationship('academicYear', 'name', fn (Builder $query) => $query->where('is_active', true))
                    ->default(fn () => AcademicYear::where('is_active', true)->value('id'))
                    ->preload()
                    ->label('Academic Year')
                    ->required(),
                Select::make('user_id')
                    ->label('Wali Kelas')
                    ->relationship('teacher', 'name', fn ($query) => $query->role('teacher'))
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('shift_id')
                    ->relationship('shift', 'name', fn (Builder $query) => $query->where('is_active', true))
                    ->default(fn () => Shift::where('is_active', true)->value('id'))
                    ->preload()
                    // ->default(null)
                ,
            ]);
    }
}
