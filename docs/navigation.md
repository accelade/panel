# Navigation

Build powerful navigation menus using the fluent navigation builder API.

## Basic Navigation

### Single Items

```php
use Accelade\Panel\Navigation\NavigationItem;

Panel::make('admin')
    ->navigation([
        NavigationItem::make('Dashboard')
            ->icon('home')
            ->route('admin.dashboard'),

        NavigationItem::make('Users')
            ->icon('users')
            ->route('admin.users.index')
            ->badge('5', 'danger'),
    ]);
```

### Navigation Groups

Group related items together:

```php
use Accelade\Panel\Navigation\NavigationGroup;
use Accelade\Panel\Navigation\NavigationItem;

Panel::make('admin')
    ->navigation([
        NavigationItem::make('Dashboard')
            ->icon('home')
            ->route('admin.dashboard'),

        NavigationGroup::make('Content')
            ->icon('document-text')
            ->items([
                NavigationItem::make('Posts')
                    ->icon('newspaper')
                    ->route('admin.posts.index'),
                NavigationItem::make('Pages')
                    ->icon('document')
                    ->route('admin.pages.index'),
                NavigationItem::make('Media')
                    ->icon('photo')
                    ->route('admin.media.index'),
            ]),

        NavigationGroup::make('Settings')
            ->icon('cog')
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

Use the closure-based builder for cleaner code:

```php
Panel::make('admin')
    ->navigation(fn ($nav) => $nav
        ->item('Dashboard')
            ->icon('home')
            ->route('admin.dashboard')
            ->register()

        ->group('Content')
            ->icon('document-text')
            ->items([
                NavigationItem::make('Posts')->icon('newspaper')->route('admin.posts.index'),
                NavigationItem::make('Pages')->icon('document')->route('admin.pages.index'),
            ])
            ->register()

        ->group('Settings')
            ->icon('cog')
            ->collapsed()
            ->items([
                NavigationItem::make('General')->route('admin.settings.general'),
                NavigationItem::make('Users')->route('admin.settings.users'),
            ])
            ->register()
    );
```

## Navigation Item Options

### Icons

```php
NavigationItem::make('Dashboard')
    ->icon('heroicon-o-home')           // Outline icon
    ->activeIcon('heroicon-s-home');    // Solid icon when active
```

### URLs vs Routes

```php
// Using named routes
NavigationItem::make('Dashboard')
    ->route('admin.dashboard', ['tenant' => $tenant]);

// Using direct URLs
NavigationItem::make('Documentation')
    ->url('https://docs.example.com', shouldOpenInNewTab: true);
```

### Badges

```php
NavigationItem::make('Orders')
    ->badge('12')                       // Default color
    ->badge('New', 'success')           // With color
    ->badge(fn () => Order::pending()->count(), 'warning');  // Dynamic
```

### Visibility

```php
NavigationItem::make('Admin Panel')
    ->visible(fn () => auth()->user()?->isAdmin());

NavigationItem::make('Debug')
    ->visible(app()->isLocal());
```

### Active State

```php
NavigationItem::make('Posts')
    ->route('admin.posts.index')
    ->isActiveWhen(fn () => request()->routeIs('admin.posts.*'));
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

## Top Navigation

Enable top navigation instead of sidebar:

```php
Panel::make('admin')
    ->topNavigation()
    ->navigation([...]);
```

## User Menu

Add items to the user dropdown menu:

```php
Panel::make('admin')
    ->userMenuItems(fn ($user) => [
        NavigationItem::make('Profile')
            ->icon('user')
            ->route('admin.profile'),

        NavigationItem::make('Settings')
            ->icon('cog')
            ->route('admin.settings'),
    ]);
```
