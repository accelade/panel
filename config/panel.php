<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Theme
    |--------------------------------------------------------------------------
    |
    | The default theme to use for panels. Available themes:
    | - base: Simple, clean default theme
    | - rake: Modern shadcn/ui-inspired theme
    | - filament: Filament v4 inspired theme
    |
    */
    'default_theme' => env('PANEL_DEFAULT_THEME', 'base'),

    /*
    |--------------------------------------------------------------------------
    | Authentication
    |--------------------------------------------------------------------------
    |
    | Default authentication settings for panels.
    |
    */
    'auth' => [
        'guard' => env('PANEL_AUTH_GUARD', 'web'),
        'login_route' => env('PANEL_LOGIN_ROUTE', 'login'),
    ],

    /*
    |--------------------------------------------------------------------------
    | SPA Mode
    |--------------------------------------------------------------------------
    |
    | Enable SPA-like navigation using Accelade's link component.
    |
    */
    'spa' => env('PANEL_SPA_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Assets
    |--------------------------------------------------------------------------
    |
    | Configure how panel assets are loaded.
    |
    */
    'assets' => [
        'vite' => env('PANEL_USE_VITE', true),
        'manifest' => 'vendor/panel/manifest.json',
    ],

    /*
    |--------------------------------------------------------------------------
    | Global Search
    |--------------------------------------------------------------------------
    |
    | Enable or disable the global search feature.
    |
    */
    'global_search' => [
        'enabled' => env('PANEL_GLOBAL_SEARCH_ENABLED', true),
        'debounce' => env('PANEL_GLOBAL_SEARCH_DEBOUNCE', 300),
        'min_characters' => env('PANEL_GLOBAL_SEARCH_MIN_CHARS', 2),
    ],

    /*
    |--------------------------------------------------------------------------
    | Notifications
    |--------------------------------------------------------------------------
    |
    | Configure the notification system.
    |
    */
    'notifications' => [
        'database' => env('PANEL_DATABASE_NOTIFICATIONS', false),
        'polling_interval' => env('PANEL_NOTIFICATIONS_POLLING', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    |
    | Default layout settings.
    |
    */
    'layout' => [
        'sidebar_collapsed' => env('PANEL_SIDEBAR_COLLAPSED', false),
        'top_navigation' => env('PANEL_TOP_NAVIGATION', false),
        'breadcrumbs' => env('PANEL_BREADCRUMBS', true),
        'footer' => env('PANEL_FOOTER', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Demo & Docs
    |--------------------------------------------------------------------------
    |
    | Enable or disable demo routes and documentation.
    |
    */
    'demo' => [
        'enabled' => env('PANEL_DEMO_ENABLED', false),
    ],

    'docs' => [
        'enabled' => env('PANEL_DOCS_ENABLED', true),
    ],
];
