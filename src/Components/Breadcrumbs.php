<?php

declare(strict_types=1);

namespace Accelade\Panel\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class Breadcrumbs extends Component
{
    /**
     * @param  array<array{label: string, url?: string}>  $items
     */
    public function __construct(
        public array $items = [],
        public ?string $separator = null
    ) {}

    public function render(): View
    {
        return view('panel::components.breadcrumbs');
    }
}
