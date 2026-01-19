<?php

declare(strict_types=1);

namespace Accelade\Panel\Themes;

use Accelade\Panel\Contracts\ThemeInterface;

/**
 * Filament v4 Theme - Inspired by Filament's design system.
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
            'radius' => '0.75rem',
            'sidebar-width' => '17rem',
            'sidebar-collapsed-width' => '4.5rem',
            'header-height' => '4rem',
            'card-shadow' => 'sm',
            'border-style' => 'soft',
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
     * @return array<string, string>
     */
    public function getColors(): array
    {
        return [
            'primary' => '#f59e0b',
            'secondary' => '#64748b',
            'success' => '#10b981',
            'warning' => '#f59e0b',
            'danger' => '#ef4444',
            'info' => '#3b82f6',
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
