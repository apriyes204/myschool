<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Illuminate\Database\Eloquent\Builder;
use Filament\Schemas\Schema;
use App\Models\Shift;
use Spatie\Permission\Models\Role;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                ,
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required()
                ,
                TextInput::make('number_identity')
                    ->label('NIS / NIP')
                    ->maxLength(15)
                    ->unique(ignoreRecord:true)
                    ->validationMessages([
                        'unique' => 'NIP / NIS is already'
                    ])
                    ->default(null)
                ,
                Select::make('gender')
                    ->options(['l' => 'L', 'p' => 'P'])
                    ->default(null)
                ,
                Textarea::make('address')
                    ->default(null)
                    ->columnSpanFull()
                ,
                TextInput::make('phone')
                    ->tel()
                    ->default(null)
                ,
                Select::make('roles')
                    ->label('Role')
                    ->relationship('roles', 'name')
                    ->preload()
                    // ->searchable()
                    ->live()
                    ->required()
                    ->afterStateUpdated(
                        fn ($set) => $set('shift_id, null')
                    )
                ,
                Select::make('shift_id')
                    ->label('Shift Operational')
                    ->relationship(
                        name: 'shift',
                        titleAttribute: 'name',
                        modifyQueryUsing: function (Builder $query, Get $get) {
                            $query->where('is_active', true);

                            $rroleIds = $get('roles');

                            if (! empty($roleIds)) {
                                $isAdmin = Role::whereIn('id', (array) $roleIds)
                                    ->whereRaw('LOWER(name) = ?', ['admin'])
                                    ->exists()
                                ;

                                if ($isAdmin) {
                                    $query->where('name', 'operational');
                                }
                            }
                            return $query;
                        }
                    )
                    ->default(
                        fn () => Shift::where('is_active', true)->value('id')
                    )
                    ->helperText('Operational Hours for Teacher or Staff')
                    ->preload()
                ,
                Toggle::make('is_active')
                    ->required()
                ,
                // DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->required(
                        fn (string $operation): bool => $operation === 'create'
                    )
                    ->dehydrateStateUsing(
                        fn (?string $state): ?string => filled($state) ? Hash::make($state) : null
                    )
                    ->dehydrated(
                        fn (?string $state): bool => filled($state)
                    )
                    ->confirmed()
                ,
                TextInput::make('password_confirmation')
                    ->label('Confirm Password')
                    ->password()
                    ->revealable()
                    ->required(
                        fn (string $operation): bool => $operation === 'create'
                    )
                    ->requiredWith('password')
                    ->dehydrated(false)
                ,
            ]);
    }
}
