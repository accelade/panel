<?php

declare(strict_types=1);

use Accelade\Panel\Themes\BaseTheme;
use Accelade\Panel\Themes\FilamentTheme;
use Accelade\Panel\Themes\RakeTheme;

it('base theme has correct id and name', function () {
    $theme = new BaseTheme;

    expect($theme->getId())->toBe('base');
    expect($theme->getName())->toBe('Base Theme');
});

it('rake theme has correct id and name', function () {
    $theme = new RakeTheme;

    expect($theme->getId())->toBe('rake');
    expect($theme->getName())->toBe('Rake UI');
});

it('filament theme has correct id and name', function () {
    $theme = new FilamentTheme;

    expect($theme->getId())->toBe('filament');
    expect($theme->getName())->toBe('Filament v4');
});

it('themes provide layout components', function () {
    $base = new BaseTheme;
    $rake = new RakeTheme;
    $filament = new FilamentTheme;

    expect($base->getLayoutComponent())->toBe('panel::layouts.app');
    expect($rake->getLayoutComponent())->toBe('panel::themes.rake.layouts.app');
    expect($filament->getLayoutComponent())->toBe('panel::themes.filament.layouts.app');
});

it('themes provide colors', function () {
    $theme = new BaseTheme;
    $colors = $theme->getColors();

    expect($colors)->toBeArray();
    expect($colors)->toHaveKey('primary');
    expect($colors)->toHaveKey('secondary');
    expect($colors)->toHaveKey('success');
    expect($colors)->toHaveKey('warning');
    expect($colors)->toHaveKey('danger');
});

it('themes support dark mode', function () {
    $base = new BaseTheme;
    $rake = new RakeTheme;
    $filament = new FilamentTheme;

    expect($base->supportsDarkMode())->toBeTrue();
    expect($rake->supportsDarkMode())->toBeTrue();
    expect($filament->supportsDarkMode())->toBeTrue();
});

it('rake theme provides dark colors', function () {
    $theme = new RakeTheme;

    expect(method_exists($theme, 'getDarkColors'))->toBeTrue();

    $darkColors = $theme->getDarkColors();
    expect($darkColors)->toBeArray();
    expect($darkColors)->toHaveKey('background');
    expect($darkColors)->toHaveKey('foreground');
});

it('themes provide view overrides', function () {
    $rake = new RakeTheme;
    $overrides = $rake->getViewOverrides();

    expect($overrides)->toBeArray();
    expect($overrides)->toHaveKey('panel::components.card');
    expect($overrides)->toHaveKey('panel::components.button');
});
