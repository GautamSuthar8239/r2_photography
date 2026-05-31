<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Login;
use App\Filament\Pages\Dashboard;
use App\Filament\Pages\Profile;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\VisitsChart;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->colors([
                'primary' => Color::rgb('rgb(26, 77, 77)'),
                'gray' => Color::Slate,
                'warning' => Color::rgb('rgb(212, 175, 55)'),
            ])
            ->brandName('R2 Photography')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->profile(Profile::class)
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                StatsOverview::class,
                VisitsChart::class,
            ])

            ->renderHook(PanelsRenderHook::HEAD_END, fn() => Blade::render('
                <link rel="icon" type="image/svg+xml" href="/favicon.ico">
                <link rel="icon" type="image/png" sizes="32x32" href="/logo/favicon-32x32.png">
                <link rel="icon" type="image/png" sizes="16x16" href="/logo/favicon-16x16.png">
                <link rel="apple-touch-icon" href="/logo/apple-touch-icon.png">
                <style>
                    .fi-header-heading {
                        font-weight: 500 !important;
                        font-size: 24px !important;
                    }
                    .fi-logo {
                        display: inline-flex !important;
                        align-items: center !important;
                        gap: 0.5rem !important;
                    }
                    .fi-logo::before {
                        content: "" !important;
                        display: inline-block !important;
                        width: 45px !important;
                        height: 45px !important;
                        background-image: url("/logo/og-image.png") !important;
                        background-size: contain !important;
                        background-repeat: no-repeat !important;
                        background-position: center !important;
                        flex-shrink: 0 !important;
                    }
                    .fi-user-menu-trigger {
                        filter: drop-shadow(0 4px 6px rgb(0 0 0 / 0.15)) !important;
                        transition: filter 0.2s ease !important;
                    }
                    .fi-user-menu-trigger:hover {
                        filter: drop-shadow(0 6px 10px rgb(0 0 0 / 0.2)) !important;
                    }
                    .fi-user-menu-trigger .fi-avatar {
                        border: 2px solid rgb(26 77 77 / 0.2) !important;
                        border-radius: 9999px !important;
                        width: 45px !important;
                        height: 45px !important;
                        transition: border-color 0.2s ease !important;
                    }
                    .fi-user-menu-trigger:hover .fi-avatar {
                        border-color: rgb(26 77 77 / 0.4) !important;
                    }
                </style>
            '))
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
            ]);
    }
}
