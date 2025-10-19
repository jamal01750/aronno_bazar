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
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        // Register the Filament Admin Panel
        return $panel
        ->default()
        ->id('admin')
        ->path('admin')
        ->login()   // Filament’s login page
        ->colors([
            'primary' => Color::Amber,
        ])
        ->brandLogo(asset('images/aronno.png'))
        ->brandLogoHeight('3.5rem') // Adjust the height of the brand logo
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
            VerifyCsrfToken::class,
            SubstituteBindings::class,
            DisableBladeIconComponents::class,
            DispatchServingFilamentEvent::class,
        ])
        ->authMiddleware([
            Authenticate::class,
            \Spatie\Permission\Middleware\RoleMiddleware::class.':admin|moderator|manager',
        ]);  
        // ->viteTheme('resources/css/filament/admin/theme.css');

    }
}

// Create an admin user manually
// php artisan tinker (bash)
// > $user = new App\Models\User(['name' => 'Aronno Bazar', 'email' => 'aronnobazar@email.com', 'password' => bcrypt('aronnobazar@123')]);
// = App\Models\User {#7011
//     name: "Aronno Bazar",
//     email: "aronnobazar@email.com",
//     #password: "$2y$12$nkK1yHJpLslUs5LAu3VTAuyvQiTk9ZfNJf6t2JjudLBJ4C4wTQZvC",
//   }

// > $user->assignRole('admin');
// = App\Models\User {#7011
//     name: "Aronno Bazar",
//     email: "aronnobazar@email.com",
//     #password: "$2y$12$nkK1yHJpLslUs5LAu3VTAuyvQiTk9ZfNJf6t2JjudLBJ4C4wTQZvC",
//   }

// > $user->save();
// = true