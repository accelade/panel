<?php

declare(strict_types=1);

namespace Accelade\Panel\Themes;

use Accelade\Panel\Contracts\ThemeInterface;

/**
 * Filament v4 Theme - Matches the official FilamentPHP v4 design system.
 */
class FilamentTheme implements ThemeInterface
{
    public function getId(): string
    {
        return 'filament';
    }

    public function getName(): string
    {
        return 'Filament v4';
    }

    /**
     * @return array<string, mixed>
     */
    public function getThemeConfig(): array
    {
        return [
            'radius' => '0.5rem',
            'sidebar-width' => '16rem',
            'sidebar-collapsed-width' => '4rem',
            'sidebar-mobile-width' => '18rem',
            'header-height' => '4rem',
            'card-shadow' => 'sm',
            'border-style' => 'subtle',
        ];
    }

    public function getLayoutComponent(): string
    {
        return 'panel::themes.filament.layouts.app';
    }

    public function getNavigationComponent(): string
    {
        return 'panel::themes.filament.components.navigation';
    }

    public function getHeaderComponent(): string
    {
        return 'panel::themes.filament.components.header';
    }

    public function getFooterComponent(): string
    {
        return 'panel::themes.filament.components.footer';
    }

    /**
     * @return array<string, string>
     */
    public function getViewOverrides(): array
    {
        return [
            'panel::components.card' => 'panel::themes.filament.components.card',
            'panel::components.button' => 'panel::themes.filament.components.button',
            'panel::components.input' => 'panel::themes.filament.components.input',
            'panel::components.modal' => 'panel::themes.filament.components.modal',
            'panel::components.dropdown' => 'panel::themes.filament.components.dropdown',
            'panel::components.badge' => 'panel::themes.filament.components.badge',
            'panel::components.stats-card' => 'panel::themes.filament.components.stats-card',
            'panel::components.table' => 'panel::themes.filament.components.table',
        ];
    }

    /**
     * Filament v4 uses a purple/indigo primary color.
     *
     * @return array<string, mixed>
     */
    public function getColors(): array
    {
        return [
            // Primary: Filament's signature amber/orange (configurable)
            'primary' => '#f59e0b',
            'primary-50' => '#fffbeb',
            'primary-100' => '#fef3c7',
            'primary-200' => '#fde68a',
            'primary-300' => '#fcd34d',
            'primary-400' => '#fbbf24',
            'primary-500' => '#f59e0b',
            'primary-600' => '#d97706',
            'primary-700' => '#b45309',
            'primary-800' => '#92400e',
            'primary-900' => '#78350f',
            'primary-950' => '#451a03',
            // Secondary/Gray scale
            'secondary' => '#64748b',
            'success' => '#10b981',
            'warning' => '#f59e0b',
            'danger' => '#ef4444',
            'info' => '#3b82f6',
            // Gray scale matching Filament
            'gray' => [
                '50' => '#f9fafb',
                '100' => '#f3f4f6',
                '200' => '#e5e7eb',
                '300' => '#d1d5db',
                '400' => '#9ca3af',
                '500' => '#6b7280',
                '600' => '#4b5563',
                '700' => '#374151',
                '800' => '#1f2937',
                '900' => '#111827',
                '950' => '#030712',
            ],
        ];
    }

    public function supportsDarkMode(): bool
    {
        return true;
    }

    /**
     * @return array<string, string>
     */
    public function getDarkColors(): array
    {
        return [
            'primary' => '#fbbf24',
            'secondary' => '#94a3b8',
            'success' => '#34d399',
            'warning' => '#fbbf24',
            'danger' => '#f87171',
            'info' => '#60a5fa',
        ];
    }
}
