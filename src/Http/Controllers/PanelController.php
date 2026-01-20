<?php

declare(strict_types=1);

namespace Accelade\Panel\Http\Controllers;

use Accelade\Pages\Pages\Dashboard;
use Accelade\Panel\PanelManager;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PanelController extends Controller
{
    public function __construct(
        protected PanelManager $panelManager,
    ) {}

    /**
     * Show the panel dashboard.
     */
    public function dashboard(Request $request, string $panelId)
    {
        $this->panelManager->setCurrent($panelId);

        $panel = $this->panelManager->getCurrent();

        if (! $panel) {
            abort(404, "Panel [{$panelId}] not found.");
        }

        $dashboardPage = $this->getDashboardPage($panel);

        return $dashboardPage->render();
    }

    /**
     * Get the dashboard page instance.
     */
    protected function getDashboardPage($panel): Dashboard
    {
        return new Dashboard;
    }
}
