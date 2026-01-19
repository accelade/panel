<?php

declare(strict_types=1);

use Accelade\Panel\Navigation\NavigationGroup;
use Accelade\Panel\Navigation\NavigationItem;

it('can create a navigation item', function () {
    $item = NavigationItem::make('Dashboard');

    expect($item->getLabel())->toBe('Dashboard');
});

it('can set navigation item properties', function () {
    $item = NavigationItem::make('Dashboard')
        ->icon('heroicon-o-home')
        ->activeIcon('heroicon-s-home')
        ->url('/dashboard')
        ->badge('5', 'danger')
        ->sort(10);

    expect($item->getIcon())->toBe('heroicon-o-home');
    expect($item->getActiveIcon())->toBe('heroicon-s-home');
    expect($item->getUrl())->toBe('/dashboard');
    expect($item->getBadge())->toBe('5');
    expect($item->getBadgeColor())->toBe('danger');
    expect($item->getSort())->toBe(10);
});

it('can set navigation item route', function () {
    $item = NavigationItem::make('Dashboard')
        ->route('admin.dashboard', ['tenant' => 1]);

    expect($item->getRoute())->toBe('admin.dashboard');
});

it('can set navigation item visibility', function () {
    $visible = NavigationItem::make('Dashboard')->visible(true);
    $hidden = NavigationItem::make('Dashboard')->visible(false);

    expect($visible->isVisible())->toBeTrue();
    expect($hidden->isVisible())->toBeFalse();
});

it('can open in new tab', function () {
    $item = NavigationItem::make('External')
        ->url('https://example.com')
        ->openInNewTab();

    expect($item->shouldOpenInNewTab())->toBeTrue();
});

it('can convert navigation item to array', function () {
    $item = NavigationItem::make('Dashboard')
        ->icon('home')
        ->url('/dashboard')
        ->badge('5');

    $array = $item->toArray();

    expect($array)->toHaveKeys(['label', 'icon', 'url', 'badge', 'sort']);
    expect($array['label'])->toBe('Dashboard');
});

it('can create a navigation group', function () {
    $group = NavigationGroup::make('Content');

    expect($group->getLabel())->toBe('Content');
});

it('can set navigation group properties', function () {
    $group = NavigationGroup::make('Content')
        ->icon('document')
        ->sort(5)
        ->collapsible()
        ->collapsed();

    expect($group->getIcon())->toBe('document');
    expect($group->getSort())->toBe(5);
    expect($group->isCollapsible())->toBeTrue();
    expect($group->isCollapsed())->toBeTrue();
});

it('can add items to navigation group', function () {
    $group = NavigationGroup::make('Content')
        ->items([
            NavigationItem::make('Posts')->icon('newspaper'),
            NavigationItem::make('Pages')->icon('document'),
        ]);

    expect($group->getItems())->toHaveCount(2);
});

it('filters out hidden items from group', function () {
    $group = NavigationGroup::make('Content')
        ->items([
            NavigationItem::make('Visible')->visible(true),
            NavigationItem::make('Hidden')->visible(false),
        ]);

    expect($group->getItems())->toHaveCount(1);
    expect($group->getItems()[0]->getLabel())->toBe('Visible');
});

it('sorts navigation items by sort value', function () {
    $group = NavigationGroup::make('Content')
        ->items([
            NavigationItem::make('Third')->sort(30),
            NavigationItem::make('First')->sort(10),
            NavigationItem::make('Second')->sort(20),
        ]);

    $items = $group->getItems();

    expect($items[0]->getLabel())->toBe('First');
    expect($items[1]->getLabel())->toBe('Second');
    expect($items[2]->getLabel())->toBe('Third');
});
