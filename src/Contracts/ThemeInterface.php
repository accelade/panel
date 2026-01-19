<?php

declare(strict_types=1);

namespace Accelade\Panel\Contracts;

interface ThemeInterface
{
    /**
     * Get the theme identifier.
     */
    public function getId(): string;

    /**
     * Get the theme name.
     */
    public function getName(): string;

    /**
     * Get the theme's CSS variables/Tailwind config.
     *
     * @return array<string, mixed>
     */
    public function getThemeConfig(): array;

    /**
     * Get the layout component name.
     */
    public function getLayoutComponent(): string;

    /**
     * Get the navigation component name.
     */
    public function getNavigationComponent(): string;

    /**
     * Get the header component name.
     */
    public function getHeaderComponent(): string;

    /**
     * Get the footer component name.
     */
    public function getFooterComponent(): string;

    /**
     * Get theme-specific view overrides.
     *
     * @return array<string, string>
     */
    public function getViewOverrides(): array;

    /**
     * Get the theme's color palette.
     *
     * @return array<string, string>
     */
    public function getColors(): array;

    /**
     * Check if dark mode is supported.
     */
    public function supportsDarkMode(): bool;
}
