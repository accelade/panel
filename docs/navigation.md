# Navigation

Panel uses the `accelade/navigation` package for building navigation menus. All navigation classes come from this package.

## Basic Navigation

### Single Items

```php
use Accelade\Navigation\NavigationItem;

Panel::make('admin')
    ->navigation([
        NavigationItem::make('Dashboard')
            ->icon('heroicon-o-home')
            ->route('admin.dashboard'),

        NavigationItem::make('Users')
            ->icon('heroicon-o-users')
            ->url('/admin/users')
            ->badge('5', 'danger'),
    ]);
```

### Navigation Groups

```php
use Accelade\Navigation\NavigationGroup;
use Accelade\Navigation\NavigationItem;

Panel::make('admin')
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

        NavigationGroup::make('Settings')
            ->icon('heroicon-o-cog-6-tooth')
            ->collapsed()
            ->items([
                NavigationItem::make('General')
                    ->route('admin.settings.general'),
                NavigationItem::make('Users')
                    ->route('admin.settings.users'),
            ]),
    ]);
```

## Builder Pattern

Use the fluent builder API:

```php
use Accelade\Navigation\NavigationBuilder;

Panel::make('admin')
    ->navigation(function (NavigationBuilder $nav) {
        return $nav
            ->item('Dashboard')
                ->icon('heroicon-o-home')
                ->route('admin.dashboard')
            ->group('Content')
                ->icon('heroicon-o-document-text')
                ->items([
                    NavigationItem::make('Posts')->icon('heroicon-o-newspaper'),
                    NavigationItem::make('Pages')->icon('heroicon-o-document'),
                ])
            ->getItems();
    });
```

## Navigation Item Options

### Icons

```php
NavigationItem::make('Dashboard')
    ->icon('heroicon-o-home')           // Outline icon
    ->activeIcon('heroicon-s-home');    // Solid when active
```

### URLs vs Routes

```php
// Using named routes
NavigationItem::make('Dashboard')
    ->route('admin.dashboard');

// Using direct URLs
NavigationItem::make('Documentation')
    ->url('https://docs.example.com')
    ->openInNewTab();
```

### Badges

```php
NavigationItem::make('Orders')
    ->badge('12')                       // Default color
    ->badge('New', 'success')           // With color
    ->badge(fn () => Order::count());   // Dynamic
```

Badge colors: `primary`, `success`, `warning`, `danger`, `info`, `gray`

### Visibility

```php
NavigationItem::make('Admin Panel')
    ->visible(fn () => auth()->user()?->isAdmin());

NavigationItem::make('Debug')
    ->hidden(! app()->isLocal());
```

### Sorting

```php
NavigationItem::make('Dashboard')->sort(0);
NavigationItem::make('Users')->sort(10);
NavigationItem::make('Settings')->sort(100);
```

## Group Options

### Collapsible Groups

```php
NavigationGroup::make('Settings')
    ->collapsible()         // Enable collapse
    ->collapsed()           // Start collapsed
    ->items([...]);
```

### Group Visibility

```php
NavigationGroup::make('Admin')
    ->visible(fn () => auth()->user()?->hasRole('admin'))
    ->items([...]);
```

## User Menu

Add items to the user dropdown:

```php
Panel::make('admin')
    ->userMenuItems(fn ($user) => [
        NavigationItem::make('Profile')
            ->icon('heroicon-o-user')
            ->route('admin.profile'),

        NavigationItem::make('Settings')
            ->icon('heroicon-o-cog-6-tooth')
            ->route('admin.settings'),
    ]);
```

## Panel Components

Panel provides themed navigation components:

```blade
{{-- Panel-styled nav item --}}
<x-panel::nav-item
    label="Dashboard"
    href="/admin"
    icon="heroicon-o-home"
    :badge="5"
/>

{{-- Panel-styled nav group --}}
<x-panel::nav-group label="Settings" icon="heroicon-o-cog-6-tooth">
    <x-panel::nav-item label="General" href="/admin/settings" />
    <x-panel::nav-item label="Users" href="/admin/users" />
</x-panel::nav-group>
```

These extend the base navigation components with panel-specific styling.
