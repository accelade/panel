<?php

declare(strict_types=1);

namespace Accelade\Panel\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GlobalSearch extends Component
{
    public function __construct(
        public string $placeholder = 'Search...',
        public int $debounce = 300,
        public int $minCharacters = 2
    ) {}

    public function render(): View
    {
        return view('panel::components.global-search');
    }
}
