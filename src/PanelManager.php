<?php

declare(strict_types=1);

namespace Accelade\Panel;

use Accelade\Panel\Contracts\ThemeInterface;
use Accelade\Panel\Themes\BaseTheme;
use Accelade\Panel\Themes\FilamentTheme;
use Accelade\Panel\Themes\RakeTheme;
use InvalidArgumentException;

class PanelManager
{
    /** @var array<string, Panel> */
    protected array $panels = [];

    protected ?string $currentPanelId = null;

    protected ?string $defaultPanelId = null;

    /** @var array<string, class-string<ThemeInterface>> */
    protected array $themes = [];

    public function __construct()
    {
        $this->registerDefaultThemes();
    }

    protected function registerDefaultThemes(): void
    {
        $this->themes = [
            'base' => BaseTheme::class,
            'rake' => RakeTheme::class,
            'filament' => FilamentTheme::class,
        ];
    }

    public function register(Panel $panel): static
    {
        $this->panels[$panel->getId()] = $panel;

        if ($this->defaultPanelId === null) {
            $this->defaultPanelId = $panel->getId();
        }

        return $this;
    }

    public function get(string $id): ?Panel
    {
        return $this->panels[$id] ?? null;
    }

    /**
     * @return array<string, Panel>
     */
    public function all(): array
    {
        return $this->panels;
    }

    public function setDefault(string $id): static
    {
        if (! isset($this->panels[$id])) {
            throw new InvalidArgumentException("Panel '{$id}' is not registered.");
        }

        $this->defaultPanelId = $id;

        return $this;
    }

    public function getDefault(): ?Panel
    {
        if ($this->defaultPanelId === null) {
            return null;
        }

        return $this->panels[$this->defaultPanelId] ?? null;
    }

    public function setCurrent(string $id): static
    {
        if (! isset($this->panels[$id])) {
            throw new InvalidArgumentException("Panel '{$id}' is not registered.");
        }

        $this->currentPanelId = $id;

        return $this;
    }

    public function getCurrent(): ?Panel
    {
        if ($this->currentPanelId !== null) {
            return $this->panels[$this->currentPanelId] ?? null;
        }

        return $this->getDefault();
    }

    public function getCurrentId(): ?string
    {
        return $this->currentPanelId ?? $this->defaultPanelId;
    }

    /**
     * @param  class-string<ThemeInterface>  $themeClass
     */
    public function registerTheme(string $id, string $themeClass): static
    {
        $this->themes[$id] = $themeClass;

        return $this;
    }

    public function getTheme(string $id): ?ThemeInterface
    {
        if (! isset($this->themes[$id])) {
            return null;
        }

        return new $this->themes[$id];
    }

    /**
     * @return array<string, class-string<ThemeInterface>>
     */
    public function getThemes(): array
    {
        return $this->themes;
    }

    /**
     * Find which panel matches the current request.
     */
    public function resolvePanel(): ?Panel
    {
        $request = request();
        $host = $request->getHost();
        $path = $request->path();

        foreach ($this->panels as $panel) {
            // Check domain match
            if ($panel->getDomain() !== null && $panel->getDomain() !== $host) {
                continue;
            }

            // Check path prefix
            if (str_starts_with($path, $panel->getPath())) {
                return $panel;
            }
        }

        return null;
    }

    public function hasPanel(string $id): bool
    {
        return isset($this->panels[$id]);
    }

    public function forgetPanel(string $id): static
    {
        unset($this->panels[$id]);

        if ($this->defaultPanelId === $id) {
            $this->defaultPanelId = array_key_first($this->panels);
        }

        if ($this->currentPanelId === $id) {
            $this->currentPanelId = null;
        }

        return $this;
    }
}
