<?php

declare(strict_types=1);

namespace Accelade\Panel\Themes;

use Accelade\Panel\Contracts\ThemeInterface;

/**
 * Rake UI Theme - Modern, clean design inspired by shadcn/ui.
 */
class RakeTheme implements ThemeInterface
{
    public function getId(): string
    {
        return 'rake';
    }

    public function getName(): string
    {
        return 'Rake UI';
    }

    /**
     * @return array<string, mixed>
     */
    public function getThemeConfig(): array
    {
        return [
            'radius' => '0.5rem',
            'sidebar-width' => '16rem',
            'sidebar-collapsed-width' => '3.5rem',
            'header-height' => '3.5rem',
            'card-shadow' => 'none',
            'border-style' => 'solid',
        ];
    }

    public function getLayoutComponent(): string
    {
        return 'panel::themes.rake.layouts.app';
    }

    public function getNavigationComponent(): string
    {
        return 'panel::themes.rake.components.navigation';
    }

    public function getHeaderComponent(): string
    {
        return 'panel::themes.rake.components.header';
    }

    public function getFooterComponent(): string
    {
        return 'panel::themes.rake.components.footer';
    }

    /**
     * @return array<string, string>
     */
    public function getViewOverrides(): array
    {
        return [
            'panel::components.card' => 'panel::themes.rake.components.card',
            'panel::components.button' => 'panel::themes.rake.components.button',
            'panel::components.input' => 'panel::themes.rake.components.input',
            'panel::components.modal' => 'panel::themes.rake.components.modal',
            'panel::components.dropdown' => 'panel::themes.rake.components.dropdown',
            'panel::components.badge' => 'panel::themes.rake.components.badge',
            'panel::components.avatar' => 'panel::themes.rake.components.avatar',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function getColors(): array
    {
        return [
            'background' => '#ffffff',
            'foreground' => '#0f172a',
            'card' => '#ffffff',
            'card-foreground' => '#0f172a',
            'popover' => '#ffffff',
            'popover-foreground' => '#0f172a',
            'primary' => '#0f172a',
            'primary-foreground' => '#f8fafc',
            'secondary' => '#f1f5f9',
            'secondary-foreground' => '#0f172a',
            'muted' => '#f1f5f9',
            'muted-foreground' => '#64748b',
            'accent' => '#f1f5f9',
            'accent-foreground' => '#0f172a',
            'destructive' => '#ef4444',
            'destructive-foreground' => '#f8fafc',
            'border' => '#e2e8f0',
            'input' => '#e2e8f0',
            'ring' => '#0f172a',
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
            'background' => '#0f172a',
            'foreground' => '#f8fafc',
            'card' => '#1e293b',
            'card-foreground' => '#f8fafc',
            'popover' => '#1e293b',
            'popover-foreground' => '#f8fafc',
            'primary' => '#f8fafc',
            'primary-foreground' => '#0f172a',
            'secondary' => '#1e293b',
            'secondary-foreground' => '#f8fafc',
            'muted' => '#1e293b',
            'muted-foreground' => '#94a3b8',
            'accent' => '#1e293b',
            'accent-foreground' => '#f8fafc',
            'destructive' => '#7f1d1d',
            'destructive-foreground' => '#f8fafc',
            'border' => '#1e293b',
            'input' => '#1e293b',
            'ring' => '#cbd5e1',
        ];
    }
}
