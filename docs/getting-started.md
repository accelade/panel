# Panel Overview

The Accelade Panel package provides a complete admin panel framework with dynamic theming support. Build beautiful dashboards using familiar Laravel patterns while enjoying modern SPA-like navigation.

## Features

- **Dynamic Theming**: Switch between themes (Base, Rake UI, Filament v4)
- **Navigation Integration**: Uses `accelade/navigation` for menus and sidebars
- **Pages Integration**: Uses `accelade/pages` for layout and page components
- **SPA Navigation**: Accelade-powered smooth page transitions
- **Resource Management**: CRUD operations with minimal configuration
- **Widget System**: Customizable dashboard widgets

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

Use the artisan command:

```bash
php artisan accelade:panel admin
```

Or create a panel provider manually:

```php
use Accelade\Navigation\NavigationGroup;
use Accelade\Navigation\NavigationItem;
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
                ->navigation([
                    NavigationItem::make('Dashboard')
                        ->icon('heroicon-o-home')
                        ->route('admin.dashboard'),

                    NavigationGroup::make('Content')
                        ->icon('heroicon-o-document-text')
                        ->items([
                            NavigationItem::make('Posts')
                                ->icon('heroicon-o-newspaper')
                                ->route('admin.posts.index'),
                            NavigationItem::make('Pages')
                                ->icon('heroicon-o-document')
                                ->route('admin.pages.index'),
                        ]),
                ])
        );
    }
}
```

### Using Themes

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

```php
Panel::make('admin')
    ->theme(new RakeTheme())
    ->colors([
        'primary' => '#8b5cf6',
        'secondary' => '#64748b',
        'danger' => '#ef4444',
    ]);
```

## Layouts & Accelade Integration

Panel layouts automatically include Accelade framework directives for SPA-like navigation:

```blade
{{-- Panel layouts include these automatically --}}
@acceladeStyles   {{-- In <head> --}}
@acceladeScripts  {{-- Before </body> --}}
```

### Available Layouts

| Layout | Use Case |
|--------|----------|
| `panel::components.layouts.app` | Full panel with sidebar and header |
| `panel::components.layouts.simple` | Centered card (login, register) |
| `panel::components.layouts.empty` | Minimal layout (no chrome) |

### Accessing the Panel

The main panel page is served at the panel path directly:
- `/admin` - Opens the dashboard (not `/admin/dashboard`)
- Route name: `{panel-id}.dashboard`

## Package Integration

Panel integrates with these Accelade packages:

| Package | Purpose |
|---------|---------|
| `accelade/navigation` | Navigation components and builder |
| `accelade/pages` | Page layouts and components |
| `accelade/schemas` | Form and infolist schemas |
| `accelade/forms` | Form components |
| `accelade/tables` | Table components |
| `accelade/actions` | Action buttons and modals |
| `accelade/widgets` | Dashboard widgets |

## Next Steps

- [Themes](themes.md) - Customizing themes
- [Navigation](navigation.md) - Building navigation menus
- [Pages](pages.md) - Custom page components
- [Resources](resources.md) - Creating CRUD resources
