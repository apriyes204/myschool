<?php

namespace App\Filament\Resources\SchoolClasses\RelationManagers;

use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class StudentsRelationManager extends RelationManager
{
    protected static string $relationship = 'students';

    protected static ?string $inverseRelationship = 'schoolClasses';

    protected static ?string $title = 'List of Students';
    
    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return true;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('number_identity')
                    ->default(null),
                Select::make('gender')
                    ->options(['l' => 'L', 'p' => 'P'])
                    ->default(null),
                Textarea::make('address')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('phone')
                    ->tel()
                    ->default(null),
                Toggle::make('is_active')
                    ->required(),
                TextInput::make('shift_id')
                    ->numeric()
                    ->default(null),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {

        $academicYearId = $this->getOwnerRecord()->academic_year_id;

        return $table
            ->recordTitleAttribute('name')
            ->columns([
                // TextColumn::make('email')
                //     ->label('Email address')
                //     ->searchable(),
                TextColumn::make('number_identity')
                    ->searchable()
                    ->label('NIS')
                    ->sortable()
                ,
                TextColumn::make('name')
                    ->searchable()
                    ->label('Student Name')
                    ->sortable()
                ,
                TextColumn::make('gender')
                    ->badge()
                    ->label('L/P')
                ,
                TextColumn::make('phone')
                    ->searchable()
                    ->label('No. HP')
                ,
                // IconColumn::make('is_active')
                //     ->boolean(),
                // TextColumn::make('shift_id')
                //     ->numeric()
                //     ->sortable(),
                // TextColumn::make('email_verified_at')
                //     ->dateTime()
                //     ->sortable(),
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
                //
            ])
            ->headerActions([
                // CreateAction::make(),
                // AttachAction::make(),
                AttachAction::make()
                    ->label('Add Student')
                    ->multiple()
                    ->preloadRecordSelect()
                    ->recordSelectSearchColumns([
                        'name',
                        'number_identity'
                    ])
                    ->recordSelectOptionsQuery(
                        fn (Builder $query) => $query
                            ->role('student')
                            ->where('is_active', true)
                            ->whereDoesntHave(
                                'classStudents.schoolClass',
                                fn (Builder $q) => $q->where('academic_year_id', $academicYearId)
                            )
                    )
                ,
            ])
            ->recordActions([
                // EditAction::make(),
                // DetachAction::make(),
                // DeleteAction::make(),
                DetachAction::make()
                    ->label('Kick Student')
                ,
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DetachBulkAction::make('Kick Selected'),
                    // DeleteBulkAction::make(),
                ]),
            ]);
    }

}
