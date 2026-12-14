<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName(config('shop.ad'))
            ->brandLogo(asset('img/mk-logo.png'))
            ->brandLogoHeight('2.2rem')
            ->favicon(asset('img/mk-logo-sm.png'))
            ->colors([
                /*
                 * TUZAK: Color::hex() KULLANMAYIN. Verilen renkten yalnızca
                 * hue'yu alıp kendi doygunluk/parlaklık rampasını kurar ve
                 * markanın altınını bambaşka bir sarıya çevirir.
                 *
                 * Aşağıdaki merdiven MK Butik logosundan ölçülen #C4A664 çevresinde elle
                 * yazıldı. 800 ve üstü metin tonlarıdır (beyaz üstünde
                 * okunaklı), 500 ve altı yüzey/çizgi tonlarıdır.
                 */
                'primary' => [
                    50 => '251, 247, 236',
                    100 => '246, 239, 220',
                    200 => '239, 226, 190',
                    300 => '223, 194, 126',
                    400 => '210, 180, 113',
                    500 => '196, 166, 100',
                    600 => '163, 138, 80',
                    700 => '136, 114, 68',
                    800 => '112, 93, 51',
                    900 => '97, 81, 46',
                    950 => '54, 45, 26',
                ],
            ])
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => view('filament.cipler-stil'))
            ->navigationGroups([
                'Katalog',
                'Satış',
                'Vitrin',
                'Ayarlar',
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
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
            ]);
    }
}
