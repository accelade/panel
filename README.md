# Accelade Panel

[![Latest Version on Packagist](https://img.shields.io/packagist/v/accelade/panel.svg?style=flat-square)](https://packagist.org/packages/accelade/panel)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/accelade/panel/tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/accelade/panel/actions?query=workflow%3Atests+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/accelade/panel.svg?style=flat-square)](https://packagist.org/packages/accelade/panel)

Admin panel framework with dynamic theming for Accelade. Build beautiful dashboards using familiar Laravel patterns with multiple theme options.

## Features

- **Dynamic Theming** - Switch between Base, Rake UI (shadcn-style), and Filament v4 themes
- **Blade Components** - Everything is a Blade component for maximum flexibility
- **Navigation Builder** - Fluent API for building sidebars and menus
- **SPA Navigation** - Accelade-powered smooth page transitions
- **Dark Mode** - Full dark mode support across all themes
- **Resource Management** - CRUD operations with minimal configuration
- **Widget System** - Customizable dashboard widgets

## Installation

```bash
composer require accelade/panel
```

Publish the configuration:

```bash
php artisan vendor:publish --tag="panel-config"
```

## Quick Start

```php
use Accelade\Panel\Panel;
use Accelade\Panel\Facades\Panel as PanelManager;
use Accelade\Panel\Themes\RakeTheme;
use Accelade\Panel\Navigation\NavigationItem;
use Accelade\Panel\Navigation\NavigationGroup;

// Register a panel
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
```

## Available Themes

| Theme | Description |
|-------|-------------|
| `BaseTheme` | Clean, minimal default theme |
| `RakeTheme` | Modern shadcn/ui-inspired design |
| `FilamentTheme` | Filament v4 inspired design |

## Blade Components

All panel UI elements are Blade components:

```blade
<x-panel::layout title="Dashboard">
    <x-panel::card title="Welcome">
        <p>Hello, World!</p>
    </x-panel::card>

    <x-panel::button variant="primary" icon="heroicon-o-plus">
        Create New
    </x-panel::button>
</x-panel::layout>
```

### Available Components

| Component | Description |
|-----------|-------------|
| `<x-panel::layout>` | Main layout wrapper |
| `<x-panel::sidebar>` | Navigation sidebar |
| `<x-panel::header>` | Top header bar |
| `<x-panel::nav-item>` | Single navigation item |
| `<x-panel::nav-group>` | Navigation group with items |
| `<x-panel::card>` | Content card |
| `<x-panel::button>` | Button with variants |
| `<x-panel::badge>` | Status badge |
| `<x-panel::avatar>` | User avatar |
| `<x-panel::breadcrumbs>` | Breadcrumb navigation |
| `<x-panel::user-menu>` | User dropdown menu |
| `<x-panel::global-search>` | Global search input |

## Documentation

- [Overview](docs/getting-started.md) - Installation and basic usage
- [Themes](docs/themes.md) - Theme customization
- [Navigation](docs/navigation.md) - Building navigation menus
- [Resources](docs/resources.md) - Creating CRUD resources
- [Pages](docs/pages.md) - Custom page components

## Testing

```bash
composer test
composer test:coverage
composer format
composer mago
```

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
