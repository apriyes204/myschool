<?php

namespace App\Providers\Filament;

// use App\Http\Middleware\RedirectToOwnPanel;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;

// use Filament\Pages\Dashboard;
// use App\Filament\Pages\PresensiDashboard;
use App\Filament\Portal\Pages\PresensiDashboard;

use Filament\Support\Enums\Width;

use Filament\Panel;
use Filament\PanelProvider;
// use Filament\Support\Enums\Width;
use Filament\Support\Colors\Color;
// use Filament\Widgets\AccountWidget;

// use Filament\Widgets\FilamentInfoWidget;

use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class PortalPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('portal')
            ->path('portal')
            ->login()
            ->profile()
            ->homeUrl('/portal')
            ->topbar(false)
            ->navigation(false)
            ->darkMode(false)
            ->font('Plus Jakarta Sans')
            ->maxContentWidth(Width::Full)
            ->colors(['primary' => Color::Teal,])
            // ->discoverResources(
            //     in: app_path(
            //         'Filament/Portal/Resources'
            //     ),
            //     for: 'App\Filament\Portal\Resources'
            // )
            // ->discoverPages(
            //     in: app_path(
            //         'Filament/Portal/Pages'
            //     ), 
            //     for: 'App\Filament\Portal\Pages'
            // )
            ->pages([
                PresensiDashboard::class,
            ])
            // ->discoverWidgets(in: app_path('Filament/Portal/Widgets'), for: 'App\Filament\Portal\Widgets')
            // ->widgets([
            //     AccountWidget::class,
            //     FilamentInfoWidget::class,
            // ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                DisableBladeIconComponents::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                // RedirectToOwnPanel::class,
                Authenticate::class,
            ])
            ;
    }
}
