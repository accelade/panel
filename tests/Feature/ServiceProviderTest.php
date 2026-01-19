<?php

declare(strict_types=1);

use Accelade\Panel\PanelManager;

it('registers panel manager as singleton', function () {
    expect(app()->bound(PanelManager::class))->toBeTrue();
    expect(app()->bound('accelade.panel'))->toBeTrue();
});

it('panel manager is a singleton instance', function () {
    $manager1 = app(PanelManager::class);
    $manager2 = app(PanelManager::class);

    expect($manager1)->toBe($manager2);
});

it('loads panel configuration', function () {
    expect(config('panel'))->toBeArray();
    expect(config('panel.default_theme'))->toBe('base');
});

it('registers default themes', function () {
    $manager = app(PanelManager::class);
    $themes = $manager->getThemes();

    expect($themes)->toHaveKey('base');
    expect($themes)->toHaveKey('rake');
    expect($themes)->toHaveKey('filament');
});

it('registers middleware aliases', function () {
    $router = app('router');

    expect($router->hasMiddlewareGroup('panel'))->toBeFalse();
    expect($router->getMiddleware())->toHaveKey('panel');
    expect($router->getMiddleware())->toHaveKey('panel.auth');
});
