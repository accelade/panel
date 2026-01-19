<?php

declare(strict_types=1);

namespace Accelade\Panel\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class Avatar extends Component
{
    public function __construct(
        public ?string $src = null,
        public ?string $alt = null,
        public string $size = 'md',
        public bool $circular = true,
        public ?string $fallback = null
    ) {
        if ($this->fallback === null && $this->alt !== null) {
            $this->fallback = $this->getInitials($this->alt);
        }
    }

    protected function getInitials(string $name): string
    {
        $words = explode(' ', trim($name));
        $initials = '';

        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_strtoupper(mb_substr($word, 0, 1));
        }

        return $initials;
    }

    public function render(): View
    {
        return view('panel::components.avatar');
    }
}
