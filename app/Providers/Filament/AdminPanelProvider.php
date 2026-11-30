<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Support\Enums\Width;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            // ->login()
            ->darkMode(false)
            ->colors([
                // 'primary' => Color::hex('#e4600b'), // Tu color naranja institucional
                'primary' => Color::Amber,
            ])
            ->font('Poppins') // Fuente Poppins aplicada de forma nativa por Filament
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            
            ->maxContentWidth(Width::Full) // Contenedor al ancho completo
            ->topNavigation() //Navegación arriba (topbar)
            // ->footer('Copyright © ' . date('Y') . ' - Mi Empresa') // Pie de página personalizado
            ->favicon(asset('favicon.ico')) // Favicon personalizado
            ->brandName('SNTE | Sección 56') // Nombre de la marca
            ->brandLogo(asset('images/logosnte56@4x-8.png')) // Logo personalizado
            ->brandLogoHeight('6rem') // Altura del logo
            ->renderHook('panels::head.end', fn () => '
                    <style>
                        .fi-logo {
                            padding: 0.75rem 0;
                        }
                    </style>
                ')
            ->profile()            
            ;
    }
}