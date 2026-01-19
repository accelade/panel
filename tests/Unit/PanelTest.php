<?php

declare(strict_types=1);

use Accelade\Panel\Navigation\NavigationGroup;
use Accelade\Panel\Navigation\NavigationItem;
use Accelade\Panel\Panel;
use Accelade\Panel\Themes\RakeTheme;

it('can create a panel with an id', function () {
    $panel = Panel::make('admin');

    expect($panel->getId())->toBe('admin');
});

it('can set panel path', function () {
    $panel = Panel::make('admin')->path('dashboard');

    expect($panel->getPath())->toBe('dashboard');
});

it('can set panel domain', function () {
    $panel = Panel::make('admin')->domain('admin.example.com');

    expect($panel->getDomain())->toBe('admin.example.com');
});

it('can set brand name and logo', function () {
    $panel = Panel::make('admin')
        ->brandName('My App')
        ->brandLogo('/images/logo.png', '/images/logo-dark.png');

    expect($panel->getBrandName())->toBe('My App');
    expect($panel->getBrandLogo())->toBe('/images/logo.png');
    expect($panel->getBrandLogoDark())->toBe('/images/logo-dark.png');
});

it('can set a theme', function () {
    $theme = new RakeTheme;
    $panel = Panel::make('admin')->theme($theme);

    expect($panel->getTheme())->toBe($theme);
    expect($panel->getTheme()->getId())->toBe('rake');
});

it('can set navigation items', function () {
    $panel = Panel::make('admin')->navigation([
        NavigationItem::make('Dashboard')->icon('home'),
        NavigationGroup::make('Content')->items([
            NavigationItem::make('Posts')->icon('document'),
        ]),
    ]);

    expect($panel->getNavigation())->toHaveCount(2);
});

it('can set resources and pages', function () {
    $panel = Panel::make('admin')
        ->resources(['App\\Panel\\Resources\\PostResource'])
        ->pages(['App\\Panel\\Pages\\Dashboard']);

    expect($panel->getResources())->toContain('App\\Panel\\Resources\\PostResource');
    expect($panel->getPages())->toContain('App\\Panel\\Pages\\Dashboard');
});

it('can enable spa mode', function () {
    $panel = Panel::make('admin')->spa(true);

    expect($panel->isSpa())->toBeTrue();
});

it('can enable top navigation', function () {
    $panel = Panel::make('admin')->topNavigation();

    expect($panel->hasTopNavigation())->toBeTrue();
});

it('can set custom colors', function () {
    $panel = Panel::make('admin')->colors([
        'primary' => '#8b5cf6',
        'secondary' => '#64748b',
    ]);

    $colors = $panel->getColors();
    expect($colors)->toHaveKey('primary');
    expect($colors['primary'])->toBe('#8b5cf6');
});

it('can convert panel to array', function () {
    $panel = Panel::make('admin')
        ->path('admin')
        ->brandName('My App')
        ->spa(true);

    $array = $panel->toArray();

    expect($array)->toHaveKeys(['id', 'path', 'brandName', 'spa']);
    expect($array['id'])->toBe('admin');
    expect($array['path'])->toBe('admin');
    expect($array['spa'])->toBeTrue();
});
