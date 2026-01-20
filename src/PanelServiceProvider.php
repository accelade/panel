<?php

declare(strict_types=1);

namespace Accelade\Panel;

use Accelade\Panel\Http\Middleware\Authenticate;
use Accelade\Panel\Http\Middleware\SetCurrentPanel;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class PanelServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/panel.php',
            'panel'
        );

        // Register Panel Manager as singleton
        $this->app->singleton(PanelManager::class);
        $this->app->alias(PanelManager::class, 'accelade.panel');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Load views
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'panel');

        // Load translations
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'panel');

        // Load routes
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

        // Register documentation after all service providers are booted
        $this->app->booted(function () {
            $this->registerDocs();
        });

        if ($this->app->runningInConsole()) {
            // Register commands
            $this->commands([
                Commands\MakePanelCommand::class,
            ]);

            // Publish config
            $this->publishes([
                __DIR__.'/../config/panel.php' => config_path('panel.php'),
            ], 'panel-config');

            // Publish views
            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/panel'),
            ], 'panel-views');

            // Publish assets
            $this->publishes([
                __DIR__.'/../resources/css' => public_path('vendor/panel/css'),
                __DIR__.'/../resources/js' => public_path('vendor/panel/js'),
            ], 'panel-assets');
        }

        // Register middleware aliases
        $this->app['router']->aliasMiddleware('panel', SetCurrentPanel::class);
        $this->app['router']->aliasMiddleware('panel.auth', Authenticate::class);

        // Register Blade directives
        $this->registerBladeDirectives();
    }

    /**
     * Register documentation.
     */
    protected function registerDocs(): void
    {
        if (! $this->app->bound('accelade.docs')) {
            return;
        }

        $docs = $this->app->make('accelade.docs');

        // Register Panel package path
        $docs->registerPackage('panel', __DIR__.'/../docs');

        // Register navigation group
        $docs->registerGroup('panel', 'Panel', 'squares-2x2', 70);

        // Register sections
        $docs->section('panel-overview')
            ->label('Overview')
            ->markdown('getting-started.md')
            ->package('panel')
            ->icon('🎛️')
            ->inGroup('panel')
            ->register();

        $docs->section('panel-themes')
            ->label('Themes')
            ->markdown('themes.md')
            ->package('panel')
            ->icon('🎨')
            ->inGroup('panel')
            ->register();

        $docs->section('panel-navigation')
            ->label('Navigation')
            ->markdown('navigation.md')
            ->package('panel')
            ->icon('🧭')
            ->inGroup('panel')
            ->register();

        $docs->section('panel-resources')
            ->label('Resources')
            ->markdown('resources.md')
            ->package('panel')
            ->icon('📋')
            ->inGroup('panel')
            ->register();

        $docs->section('panel-pages')
            ->label('Pages')
            ->markdown('pages.md')
            ->package('panel')
            ->icon('📄')
            ->inGroup('panel')
            ->register();
    }

    protected function registerBladeDirectives(): void
    {
        Blade::directive('panelStyles', function () {
            return "<?php
                \$__panel = app('accelade.panel')->getCurrent();
                \$__theme = \$__panel?->getTheme();
                if (\$__theme && method_exists(\$__theme, 'getStylesheet')) {
                    echo \$__theme->getStylesheet();
                }
            ?>";
        });

        Blade::directive('panelScripts', function () {
            return "<?php
                \$__panel = app('accelade.panel')->getCurrent();
                \$__theme = \$__panel?->getTheme();
                if (\$__theme && method_exists(\$__theme, 'getScripts')) {
                    echo \$__theme->getScripts();
                }
            ?>";
        });

        Blade::directive('panelColors', function () {
            return "<?php echo view('panel::partials.colors', ['panel' => app('accelade.panel')->getCurrent()])->render(); ?>";
        });
    }
}
