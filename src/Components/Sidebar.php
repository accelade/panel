<?php

declare(strict_types=1);

namespace Accelade\Panel\Components;

use Accelade\Panel\Navigation\NavigationGroup;
use Accelade\Panel\Navigation\NavigationItem;
use Accelade\Panel\Panel;
use Accelade\Panel\PanelManager;
use Illuminate\View\Component;
use Illuminate\View\View;

class Sidebar extends Component
{
    public ?Panel $panel;

    /** @var array<NavigationGroup|NavigationItem> */
    public array $navigation = [];

    public bool $collapsible;

    public bool $collapsed;

    public function __construct(
        bool $collapsible = true,
        bool $collapsed = false
    ) {
        $this->panel = app(PanelManager::class)->getCurrent();
        $this->navigation = $this->panel?->getNavigation() ?? [];
        $this->collapsible = $collapsible;
        $this->collapsed = $collapsed;
    }

    public function render(): View
    {
        $theme = $this->panel?->getTheme();

        return view($theme?->getNavigationComponent() ?? 'panel::components.sidebar');
    }
}
