<?php

declare(strict_types=1);

namespace Accelade\Panel\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class Card extends Component
{
    public function __construct(
        public ?string $title = null,
        public ?string $description = null,
        public bool $collapsible = false,
        public bool $collapsed = false
    ) {}

    public function render(): View
    {
        return view('panel::components.card');
    }
}
