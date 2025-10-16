<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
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
            ->brandName('Мой Сайт')
            ->brandLogo(asset('images/header/logo.png'))
            ->brandLogoHeight('100px')
            ->navigationItems([
                NavigationItem::make()
                    ->label('Мой сайт')
                    ->url('127.0.0.1')
                    ->icon('heroicon-o-bookmark')
            ])
            ->navigationGroups([
                'Контент' => 'Контент',
                'Пользователи' => 'Пользователи',
                'Настройки' => 'Настройки',
                'Система' => 'Система',
            ])
            ->navigationGroups([
                NavigationGroup::make('Вопрос и ответ')
                    ->collapsed(),
                NavigationGroup::make('Настраиваем')
                    ->collapsed(),
                NavigationGroup::make('Восстанавливаем')
                    ->collapsed(),
                NavigationGroup::make('Помогаем')
                    ->collapsed(),
                NavigationGroup::make('Повышаем эффективность')
                    ->collapsed(),
                NavigationGroup::make('Заявки сайта')
                    ->collapsed(),
                NavigationGroup::make('Бухгалтерский учет')
                    ->collapsed(),
                NavigationGroup::make('Кадровый учет')
                    ->collapsed(),
                NavigationGroup::make('Восстанавливаем учет')
                    ->collapsed(),
                NavigationGroup::make('Консультация по вопросам налогообложения')
                    ->collapsed(),
                NavigationGroup::make('Юридические услуги')
                    ->collapsed(),
                NavigationGroup::make('Ликвидация ООО и ИП')
                    ->collapsed(),
            ])
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverClusters(in: app_path('Filament/Clusters'), for: 'App\Filament\Clusters')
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
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
