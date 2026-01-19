<?php

declare(strict_types=1);

namespace Accelade\Panel\Contracts;

interface HasPanels
{
    /**
     * Get the panels for the application.
     *
     * @return array<Panel>
     */
    public function panels(): array;
}
