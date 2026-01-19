<?php

declare(strict_types=1);

namespace Accelade\Panel\Components;

use Closure;
use Illuminate\View\Component;
use Illuminate\View\View;

class NavItem extends Component
{
    public bool $isActive;

    public function __construct(
        public string $label,
        public ?string $href = null,
        public ?string $route = null,
        /** @var array<string, mixed> */
        public array $routeParams = [],
        public ?string $icon = null,
        public ?string $activeIcon = null,
        public ?string $badge = null,
        public ?string $badgeColor = null,
        public bool $external = false,
        public ?Closure $isActiveUsing = null
    ) {
        $this->isActive = $this->determineIfActive();
    }

    protected function determineIfActive(): bool
    {
        if ($this->isActiveUsing !== null) {
            return ($this->isActiveUsing)();
        }

        $url = $this->getUrl();

        if ($url === null) {
            return false;
        }

        return request()->fullUrlIs($url.'*') || request()->fullUrlIs($url);
    }

    public function getUrl(): ?string
    {
        if ($this->href !== null) {
            return $this->href;
        }

        if ($this->route !== null) {
            return route($this->route, $this->routeParams);
        }

        return null;
    }

    public function getCurrentIcon(): ?string
    {
        return $this->isActive
            ? ($this->activeIcon ?? $this->icon)
            : $this->icon;
    }

    public function render(): View
    {
        return view('panel::components.nav-item');
    }
}
