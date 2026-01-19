<?php

declare(strict_types=1);

namespace Accelade\Panel\Components;

use Accelade\Panel\Panel;
use Accelade\Panel\PanelManager;
use Illuminate\View\Component;
use Illuminate\View\View;

class Header extends Component
{
    public ?Panel $panel;

    public ?string $brandName;

    public ?string $brandLogo;

    public bool $showSearch;

    public bool $showNotifications;

    public bool $showUserMenu;

    public function __construct(
        ?string $brandName = null,
        ?string $brandLogo = null,
        bool $showSearch = true,
        bool $showNotifications = true,
        bool $showUserMenu = true
    ) {
        $this->panel = app(PanelManager::class)->getCurrent();
        $this->brandName = $brandName ?? $this->panel?->getBrandName() ?? config('app.name');
        $this->brandLogo = $brandLogo ?? $this->panel?->getBrandLogo();
        $this->showSearch = $showSearch && ($this->panel?->hasGlobalSearch() ?? true);
        $this->showNotifications = $showNotifications;
        $this->showUserMenu = $showUserMenu;
    }

    public function render(): View
    {
        $theme = $this->panel?->getTheme();

        return view($theme?->getHeaderComponent() ?? 'panel::components.header');
    }
}
