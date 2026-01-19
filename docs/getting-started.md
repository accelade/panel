# Panel Overview

The Accelade Panel package provides a complete admin panel framework with dynamic theming support. Build beautiful dashboards using familiar Laravel patterns while enjoying modern SPA-like navigation.

## Features

- **Dynamic Theming**: Switch between themes (Base, Rake UI, Filament v4) without changing code
- **Navigation Builder**: Fluent API for building sidebars and menus
- **SPA Navigation**: Accelade-powered smooth page transitions
- **Resource Management**: CRUD operations with minimal configuration
- **Widget System**: Customizable dashboard widgets
- **Authentication**: Built-in auth middleware with guard support

## Installation

```bash
composer require accelade/panel
```

Publish the configuration:

```bash
php artisan vendor:publish --tag="panel-config"
```

## Quick Start

### Creating a Panel

Create a panel provider in your application:

```php
use Accelade\Panel\Panel;
use Accelade\Panel\Facades\Panel as PanelManager;
use Accelade\Panel\Themes\RakeTheme;

class AdminPanelProvider extends ServiceProvider
{
    public function boot(): void
    {
        PanelManager::register(
            Panel::make('admin')
                ->path('admin')
                ->brandName('My App')
                ->theme(new RakeTheme())
                ->navigation(fn ($nav) => $nav
                    ->item('Dashboard')
                        ->icon('home')
                        ->route('admin.dashboard')
                        ->register()
                    ->group('Content')
                        ->icon('document')
                        ->items([
                            NavigationItem::make('Posts')
                                ->icon('newspaper')
                                ->route('admin.posts.index'),
                            NavigationItem::make('Pages')
                                ->icon('document-text')
                                ->route('admin.pages.index'),
                        ])
                        ->register()
                )
        );
    }
}
```

### Using Themes

Switch between built-in themes:

```php
use Accelade\Panel\Themes\RakeTheme;
use Accelade\Panel\Themes\FilamentTheme;
use Accelade\Panel\Themes\BaseTheme;

// Modern, shadcn/ui-inspired design
Panel::make('admin')->theme(new RakeTheme());

// Filament v4 inspired design
Panel::make('admin')->theme(new FilamentTheme());

// Simple, clean default
Panel::make('admin')->theme(new BaseTheme());
```

### Custom Colors

Override theme colors:

```php
Panel::make('admin')
    ->theme(new RakeTheme())
    ->colors([
        'primary' => '#8b5cf6',
        'secondary' => '#64748b',
        'danger' => '#ef4444',
    ]);
```

## Configuration

The panel configuration file (`config/panel.php`) includes:

- Default theme selection
- Authentication settings
- SPA mode toggle
- Global search configuration
- Notification settings
- Layout preferences

## Next Steps

- [Themes](themes.md) - Learn about customizing themes
- [Navigation](navigation.md) - Building navigation menus
- [Resources](resources.md) - Creating CRUD resources
- [Pages](pages.md) - Custom page components
