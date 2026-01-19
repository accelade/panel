<?php

declare(strict_types=1);

namespace Accelade\Panel\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class Button extends Component
{
    public function __construct(
        public string $type = 'button',
        public string $variant = 'primary',
        public string $size = 'md',
        public ?string $icon = null,
        public ?string $iconPosition = 'left',
        public ?string $href = null,
        public bool $disabled = false,
        public bool $loading = false,
        public bool $outlined = false,
        public bool $block = false
    ) {}

    public function render(): View
    {
        return view('panel::components.button');
    }
}
