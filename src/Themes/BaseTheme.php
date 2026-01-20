<?php

declare(strict_types=1);

namespace Accelade\Panel\Themes;

use Accelade\Panel\Contracts\ThemeInterface;

/**
 * Base theme for Accelade Panel.
 *
 * If the themes package (accelade/themes) is installed, panel themes can extend
 * from Accelade\Themes\Themes\BaseTheme for shared functionality.
 */
class BaseTheme implements ThemeInterface
{
    protected string $id = 'base';

    protected string $name = 'Base Theme';

    protected string $description = 'Default Accelade Panel theme';

    protected string $version = '1.0.0';

    protected string $author = 'Accelade';

    /** @var array<string> */
    protected array $features = ['dark-mode', 'sidebar'];

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getVersion(): string
    {
        return $this->version;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }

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

    public function getViewOverrides(): array
    {
        return [];
    }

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

    public function getDarkColors(): array
    {
        return [
            'primary' => '#60a5fa',
            'secondary' => '#94a3b8',
            'success' => '#4ade80',
            'warning' => '#fbbf24',
            'danger' => '#f87171',
            'info' => '#22d3ee',
        ];
    }

    public function supportsDarkMode(): bool
    {
        return in_array('dark-mode', $this->features, true);
    }

    public function supports(string $feature): bool
    {
        return in_array($feature, $this->features, true);
    }

    public function getSupportedFeatures(): array
    {
        return $this->features;
    }

    public function getFonts(): array
    {
        return [
            'sans' => 'Inter, ui-sans-serif, system-ui, sans-serif',
            'mono' => 'ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace',
        ];
    }

    public function getLayout(): string
    {
        return $this->getLayoutComponent();
    }

    public function getLayoutsPath(): string
    {
        return '';
    }

    public function getPartialsPath(): string
    {
        return '';
    }

    public function getComponentsPath(): string
    {
        return '';
    }

    public function getLogoPath(): ?string
    {
        return null;
    }

    public function getDarkLogoPath(): ?string
    {
        return null;
    }

    public function getFaviconPath(): ?string
    {
        return null;
    }

    public function getCssVariables(): array
    {
        return [];
    }

    public function getDarkCssVariables(): array
    {
        return [];
    }

    public function getStylesheets(): array
    {
        return [];
    }

    public function getScripts(): array
    {
        return [];
    }
}
