<?php

namespace App\Filament\Resources\SchoolSettings\Schemas;

use Darkclow4\FilamentMapPicker\Forms\Components\MapPicker;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;


use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class SchoolSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('School Name')
                    ->required()
                    ->columnSpanFull()
                ,
                TextArea::make('address')
                    ->label('Address')
                    ->required()
                    ->columnSpanFull()
                ,
                TextInput::make('radius_m')
                    ->label('Radius (m)')
                    ->required()
                    ->numeric()
                    ->minValue(30)
                    ->default(100)
                    ->suffix('meter')
                    // ->live(debounce: 500)
                    // ->id('input-radius-m')
                    // ->extraInputAttributes([
                    //     'x-on:input.debounce.300ms' => '$el.dispatchEvent(new Event("change", { bubbles: true }))',
                    // ])
                ,
                // MapPicker::make('location')
                //     ->label('Location School')
                //     ->columnSpanFull()
                //     ->zoom(15)
                //     ->minZoom(5)
                //     ->maxZoom(20)
                //     ->dehydrated(false)
                //     ->defaultLocation(latitude: -6.2000000, longitude: 106.8166660)
                //     ->draggable()
                //     ->clickable(true)
                //     ->showMarker(true)
                //     ->showMyLocationButton()
                //     ->showZoomControl()
                //     ->showFullscreenControl()
                //     ->tilesUrl('https://tile.openstreetmap.de/{z}/{x}/{y}.png')
                //     ->detectRetina()
                //     ->rangeSelectField('radius_m')
                //     ->setFilledColor('#3b82f6')
                //     ->afterStateHydrated(function ($state, $record, Set $set, $livewire): void {
                //         if ($record && $record->latitude && $record->longitude) {
                //             $set('location', [
                //                 'lat' => (float) $record->latitude, // ✅ Pastikan di-cast ke (float)
                //                 'lng' => (float) $record->longitude, // ✅ Pastikan di-cast ke (float)
                //             ]);

                //             // ✅ Paksa peta melakukan sinkronisasi ulang setelah koordinat database dimuat
                //             $livewire->dispatch('refreshMap');
                //         }
                //     })
                //     ->afterStateUpdated(function (?array $state, Set $set): void {
                //         $set('latitude', $state['lat'] ?? null);
                //         $set('longitude', $state['lng'] ?? null);
                //     })
                //     // ✅ Trik pemaksa: Setelah Livewire selesai hydration (sekitar 800ms-1200ms),
                //     // paksa elemen radius_m memicu event 'change' dan 'input' agar lingkaran digambar ulang dan tetap bertahan
                //     ->extraAttributes([
                //         'x-init' => '
                //             setTimeout(() => {
                //                 let radiusInput = document.getElementById("input-radius-m");
                //                 if (radiusInput && radiusInput.value) {
                //                     radiusInput.dispatchEvent(new Event("input", { bubbles: true }));
                //                     radiusInput.dispatchEvent(new Event("change", { bubbles: true }));
                //                 }
                //             }, 1200);
                //         ',
                //     ])
                // ,
                TextInput::make('latitude')
                    ->required()
                    ->readOnly()
                    ->numeric()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, Get $get, Set $set) => $set('location', [
                        'lat' => (float) $state,
                        'lng' => (float) $get('longitude'),
                    ]))
                ,
                TextInput::make('longitude')
                    ->required()
                    ->readOnly()
                    ->numeric()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, Get $get, Set $set) => $set('location', [
                        'lat' => (float) $get('latitude'),
                        'lng' => (float) $state,
                    ]))
                ,
                MapPicker::make('location')
                    ->label('Location School')
                    ->columnSpanFull()
                    ->mode('click')
                    ->searchable()
                    ->defaultLocation(
                        -6.2000000, 106.8166660
                    )
                    ->zoom(16)
                    ->height(420)
                    ->live()
                    ->dehydrated(false)
                    ->afterStateHydrated(function (MapPicker $component, ?Model $record): void {
                        if ($record?->latitude && $record?->longitude) {
                            $component->state([
                                'lat' => (float) $record->latitude,
                                'lng' => (float) $record->longitude,
                            ]);
                        }
                    })
                    ->afterStateUpdated(function (?array $state, Set $set): void {
                        $set('latitude', $state['lat'] ?? null);
                        $set('longitude', $state['lng'] ?? null);
                    })
                ,
            ])
        ->columns(2);
    }
}
