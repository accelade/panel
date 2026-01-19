<?php

declare(strict_types=1);

namespace Accelade\Panel\Components;

use Accelade\Panel\Navigation\NavigationItem;
use Accelade\Panel\Panel;
use Accelade\Panel\PanelManager;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\View\Component;
use Illuminate\View\View;

class UserMenu extends Component
{
    public ?Panel $panel;

    public ?Authenticatable $user;

    /** @var array<NavigationItem> */
    public array $items = [];

    public function __construct()
    {
        $this->panel = app(PanelManager::class)->getCurrent();
        $this->user = auth()->user();
        $this->items = $this->panel?->getUserMenuItems($this->user) ?? [];
    }

    public function render(): View
    {
        return view('panel::components.user-menu');
    }
}
