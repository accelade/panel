<?php

declare(strict_types=1);

namespace Accelade\Panel\Components;

use Accelade\Panel\Panel;
use Accelade\Panel\PanelManager;
use Illuminate\View\Component;
use Illuminate\View\View;

class Layout extends Component
{
    public ?Panel $panel;

    public function __construct(
        public ?string $title = null,
        public bool $hasHeader = true,
        public bool $hasSidebar = true,
        public bool $hasFooter = true
    ) {
        $this->panel = app(PanelManager::class)->getCurrent();
    }

    public function render(): View
    {
        $theme = $this->panel?->getTheme();

        return view($theme?->getLayoutComponent() ?? 'panel::components.layout');
    }
}
