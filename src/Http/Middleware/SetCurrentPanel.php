<?php

declare(strict_types=1);

namespace Accelade\Panel\Http\Middleware;

use Accelade\Panel\PanelManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetCurrentPanel
{
    public function __construct(
        protected PanelManager $panelManager
    ) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, ?string $panelId = null): Response
    {
        if ($panelId !== null) {
            $this->panelManager->setCurrent($panelId);
        } else {
            $panel = $this->panelManager->resolvePanel();
            if ($panel !== null) {
                $this->panelManager->setCurrent($panel->getId());
            }
        }

        return $next($request);
    }
}
