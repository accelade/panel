<?php

declare(strict_types=1);

namespace Accelade\Panel\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class Badge extends Component
{
    public function __construct(
        public string $color = 'gray',
        public string $size = 'md',
        public ?string $icon = null,
        public bool $outlined = false
    ) {}

    public function render(): View
    {
        return view('panel::components.badge');
    }
}
