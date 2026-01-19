<?php

declare(strict_types=1);

namespace Accelade\Panel\Themes;

use Accelade\Panel\Contracts\ThemeInterface;

class BaseTheme implements ThemeInterface
{
    public function getId(): string
    {
        return 'base';
    }

    public function getName(): string
    {
        return 'Base Theme';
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
            'header-height' => '4rem',
        ];
    }

    public function getLayoutComponent(): string
    {
        return 'panel::layouts.app';
    }

    public function getNavigationComponent(): string
    {
        return 'panel::components.navigation';
    }

    public function getHeaderComponent(): string
    {
        return 'panel::components.header';
    }

    public function getFooterComponent(): string
    {
        return 'panel::components.footer';
    }

    /**
     * @return array<string, string>
     */
    public function getViewOverrides(): array
    {
        return [];
    }

    /**
     * @return array<string, string>
     */
    public function getColors(): array
    {
        return [
            'primary' => '#3b82f6',
            'secondary' => '#64748b',
            'success' => '#22c55e',
            'warning' => '#f59e0b',
            'danger' => '#ef4444',
            'info' => '#06b6d4',
        ];
    }

    public function supportsDarkMode(): bool
    {
        return true;
    }
}
