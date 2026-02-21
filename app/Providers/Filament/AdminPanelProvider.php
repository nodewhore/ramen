<?php

namespace App\Providers\Filament;

use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')

            // ✅ ВАЖНО: встроенный логин Filament (/admin/login)
            ->login()

            // ✅ ВАЖНО: отдельный guard, чтобы не требовался route('login')
            ->authGuard('filament')

            ->brandName('Админка Ванми Рамэн')
            ->renderHook(
                PanelsRenderHook::HEAD_START,
                fn (): string => '<title>Админка — Ванми Рамэн</title>'
            )

            ->colors([
                'primary' => Color::Amber,
                'gray' => Color::Zinc,
            ])

            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')

            ->middleware([
                \Illuminate\Cookie\Middleware\EncryptCookies::class,
                \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
                \Illuminate\Session\Middleware\StartSession::class,
                \Illuminate\View\Middleware\ShareErrorsFromSession::class,
                \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
                \Illuminate\Routing\Middleware\SubstituteBindings::class,
            ])

            ->authMiddleware([
                \Filament\Http\Middleware\Authenticate::class,
            ]);
    }
}