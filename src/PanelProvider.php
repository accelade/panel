<?php

declare(strict_types=1);

namespace Accelade\Panel;

use Accelade\Panel\Http\Controllers\PanelController;
use Illuminate\Support\ServiceProvider;

abstract class PanelProvider extends ServiceProvider
{
    /**
     * Get the panel identifier.
     */
    abstract public function getId(): string;

    /**
     * Configure the panel.
     */
    abstract public function panel(Panel $panel): Panel;

    /**
     * Register services.
     */
    public function register(): void
    {
        // Override in subclass to register additional services
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $panel = Panel::make($this->getId());
        $panel = $this->panel($panel);

        // Register the panel
        app(PanelManager::class)->register($panel);

        // Auto-register routes for the panel
        $this->registerPanelRoutes($panel);
    }

    /**
     * Auto-register routes for the panel based on pages and resources.
     */
    protected function registerPanelRoutes(Panel $panel): void
    {
        $panelId = $panel->getId();
        $panelPath = $panel->getPath();
        $middleware = $panel->getMiddleware();
        $pages = $panel->getPages();
        $resources = $panel->getResources();

        $this->app['router']
            ->prefix($panelPath)
            ->name($panelId.'.')
            ->middleware($middleware)
            ->group(function () use ($panelId, $pages, $resources) {
                // Register main dashboard at panel root (e.g., /admin)
                // Uses controller action instead of closure for route caching compatibility
                $this->app['router']
                    ->get('/', [PanelController::class, 'dashboard'])
                    ->defaults('panelId', $panelId)
                    ->name('dashboard');

                // Register pages routes (from pages package)
                foreach ($pages as $pageClass) {
                    if (method_exists($pageClass, 'routes')) {
                        $pageClass::routes($this->app['router']);
                    }
                }

                // Register resources routes (from resources package)
                foreach ($resources as $resourceClass) {
                    if (method_exists($resourceClass, 'routes')) {
                        $resourceClass::routes($this->app['router']);
                    }
                }
            });
    }
}
