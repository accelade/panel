# Themes

The Panel package includes a powerful theming system that allows you to completely change the look and feel of your admin panel without modifying any application code.

## Built-in Themes

### Base Theme

The default theme with a clean, minimal design.

```php
use Accelade\Panel\Themes\BaseTheme;

Panel::make('admin')->theme(new BaseTheme());
```

### Rake UI Theme

Modern, shadcn/ui-inspired design with:
- Clean borders and subtle shadows
- Monochromatic color scheme
- Accessible focus states
- Dark mode support

```php
use Accelade\Panel\Themes\RakeTheme;

Panel::make('admin')->theme(new RakeTheme());
```

### Filament v4 Theme

Inspired by Filament's design system with:
- Amber/orange accent colors
- Rounded corners
- Rich shadows
- Familiar Filament look

```php
use Accelade\Panel\Themes\FilamentTheme;

Panel::make('admin')->theme(new FilamentTheme());
```

## Creating Custom Themes

Implement the `ThemeInterface` to create your own theme:

```php
use Accelade\Panel\Contracts\ThemeInterface;

class MyCustomTheme implements ThemeInterface
{
    public function getId(): string
    {
        return 'custom';
    }

    public function getName(): string
    {
        return 'My Custom Theme';
    }

    public function getThemeConfig(): array
    {
        return [
            'radius' => '0.75rem',
            'sidebar-width' => '18rem',
            'header-height' => '4rem',
        ];
    }

    public function getLayoutComponent(): string
    {
        return 'my-theme::layouts.app';
    }

    public function getNavigationComponent(): string
    {
        return 'my-theme::components.navigation';
    }

    public function getHeaderComponent(): string
    {
        return 'my-theme::components.header';
    }

    public function getFooterComponent(): string
    {
        return 'my-theme::components.footer';
    }

    public function getViewOverrides(): array
    {
        return [
            'panel::components.card' => 'my-theme::components.card',
            'panel::components.button' => 'my-theme::components.button',
        ];
    }

    public function getColors(): array
    {
        return [
            'primary' => '#6366f1',
            'secondary' => '#64748b',
            'success' => '#22c55e',
            'warning' => '#f59e0b',
            'danger' => '#ef4444',
        ];
    }

    public function supportsDarkMode(): bool
    {
        return true;
    }
}
```

## Registering Custom Themes

Register your theme with the panel manager:

```php
use Accelade\Panel\Facades\Panel;

Panel::registerTheme('custom', MyCustomTheme::class);

// Then use it
Panel::make('admin')->theme(Panel::getTheme('custom'));
```

## Customizing Colors

Override any theme's colors without creating a new theme:

```php
Panel::make('admin')
    ->theme(new RakeTheme())
    ->colors([
        'primary' => '#8b5cf6',      // Purple
        'secondary' => '#64748b',
        'success' => '#10b981',
        'warning' => '#f59e0b',
        'danger' => '#ef4444',
        'info' => '#06b6d4',
    ]);
```

## Dark Mode

All built-in themes support dark mode. Dark mode is automatically detected based on user preference or can be toggled manually.

```php
// Check if theme supports dark mode
$theme->supportsDarkMode();

// Get dark mode colors (if theme provides them)
if (method_exists($theme, 'getDarkColors')) {
    $darkColors = $theme->getDarkColors();
}
```

## CSS Variables

Themes expose their configuration as CSS variables that can be used in your custom styles:

```css
.my-component {
    border-radius: var(--panel-radius);
    background: var(--panel-primary);
}
```

Available variables:
- `--panel-radius`
- `--panel-sidebar-width`
- `--panel-header-height`
- `--panel-primary`
- `--panel-secondary`
- `--panel-success`
- `--panel-warning`
- `--panel-danger`
