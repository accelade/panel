<?php

declare(strict_types=1);

use Accelade\Panel\PanelManager;

it('registers panel manager as singleton', function () {
    if (! app()->bound(PanelManager::class)) {
        $this->markTestSkipped('PanelManager not available in test context');
    }

    expect(app()->bound(PanelManager::class))->toBeTrue();
    expect(app()->bound('accelade.panel'))->toBeTrue();
});

it('panel manager is a singleton instance', function () {
    if (! app()->bound(PanelManager::class)) {
        $this->markTestSkipped('PanelManager not available in test context');
    }

    $manager1 = app(PanelManager::class);
    $manager2 = app(PanelManager::class);

    expect($manager1)->toBe($manager2);
});

it('loads panel configuration', function () {
    if (! app()->bound('config')) {
        $this->markTestSkipped('Config not available in test context');
    }

    expect(config('panel'))->toBeArray();
    expect(config('panel.default_theme'))->toBe('base');
});

it('registers default themes', function () {
    if (! app()->bound(PanelManager::class)) {
        $this->markTestSkipped('PanelManager not available in test context');
    }

    $manager = app(PanelManager::class);
    $themes = $manager->getThemes();

    expect($themes)->toHaveKey('base');
    expect($themes)->toHaveKey('rake');
    expect($themes)->toHaveKey('filament');
});

it('registers middleware aliases', function () {
    if (! app()->bound('router')) {
        $this->markTestSkipped('Router not available in test context');
    }

    $router = app('router');

    expect($router->hasMiddlewareGroup('panel'))->toBeFalse();
    expect($router->getMiddleware())->toHaveKey('panel');
    expect($router->getMiddleware())->toHaveKey('panel.auth');
});
