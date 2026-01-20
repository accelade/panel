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
            // Base colors
            'background' => '#f8fafc',
            'foreground' => '#0f172a',
            'card' => '#ffffff',
            'card-foreground' => '#0f172a',
            'popover' => '#ffffff',
            'popover-foreground' => '#0f172a',
            // Primary - neutral slate for Laravel Starter Kit style
            'primary' => '#0f172a',
            'primary-foreground' => '#f8fafc',
            // Secondary
            'secondary' => '#f1f5f9',
            'secondary-foreground' => '#0f172a',
            // Muted
            'muted' => '#f1f5f9',
            'muted-foreground' => '#64748b',
            // Accent - subtle gray for hover states
            'accent' => '#f1f5f9',
            'accent-foreground' => '#0f172a',
            // Destructive
            'destructive' => '#ef4444',
            'destructive-foreground' => '#f8fafc',
            // Borders
            'border' => '#e2e8f0',
            'input' => '#e2e8f0',
            'ring' => '#0f172a',
            // Sidebar-specific colors (Laravel Starter Kit style)
            'sidebar' => '#ffffff',
            'sidebar-foreground' => '#0f172a',
            'sidebar-border' => '#e2e8f0',
            'sidebar-primary' => '#0f172a',
            'sidebar-primary-foreground' => '#f8fafc',
            'sidebar-accent' => '#f1f5f9',
            'sidebar-accent-foreground' => '#0f172a',
            'sidebar-ring' => '#0f172a',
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
            // Base colors - dark mode
            'background' => '#020817',
            'foreground' => '#f8fafc',
            'card' => '#0f172a',
            'card-foreground' => '#f8fafc',
            'popover' => '#0f172a',
            'popover-foreground' => '#f8fafc',
            // Primary
            'primary' => '#f8fafc',
            'primary-foreground' => '#0f172a',
            // Secondary
            'secondary' => '#1e293b',
            'secondary-foreground' => '#f8fafc',
            // Muted
            'muted' => '#1e293b',
            'muted-foreground' => '#94a3b8',
            // Accent
            'accent' => '#1e293b',
            'accent-foreground' => '#f8fafc',
            // Destructive
            'destructive' => '#7f1d1d',
            'destructive-foreground' => '#f8fafc',
            // Borders
            'border' => '#1e293b',
            'input' => '#1e293b',
            'ring' => '#cbd5e1',
            // Sidebar-specific colors - dark mode (Laravel Starter Kit style)
            'sidebar' => '#0f172a',
            'sidebar-foreground' => '#f8fafc',
            'sidebar-border' => '#1e293b',
            'sidebar-primary' => '#f8fafc',
            'sidebar-primary-foreground' => '#0f172a',
            'sidebar-accent' => '#1e293b',
            'sidebar-accent-foreground' => '#f8fafc',
            'sidebar-ring' => '#cbd5e1',
        ];
    }
}
