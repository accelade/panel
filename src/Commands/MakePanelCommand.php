<?php

declare(strict_types=1);

namespace Accelade\Panel\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\select;
use function Laravel\Prompts\text;

class MakePanelCommand extends Command
{
    protected $signature = 'accelade:panel
                            {name? : The name of the panel}
                            {--path= : The path prefix for the panel}
                            {--theme= : The theme to use (base, rake, filament)}';

    protected $description = 'Create a new Accelade Panel';

    public function __construct(
        protected Filesystem $files
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $name = $this->getPanelName();
        if (! $name) {
            $this->error('Panel name is required.');

            return self::FAILURE;
        }

        $studlyName = Str::studly($name);
        $kebabName = Str::kebab($name);

        // Get path
        $path = $this->option('path') ?? $this->askForPath($kebabName);

        // Get theme
        $theme = $this->option('theme') ?? $this->askForTheme();

        // Create the panel provider
        $providerPath = app_path("Providers/{$studlyName}PanelProvider.php");

        if ($this->files->exists($providerPath)) {
            $this->error("Panel provider already exists: {$providerPath}");

            return self::FAILURE;
        }

        $this->info("Creating {$studlyName} Panel...");

        // Generate provider content
        $content = $this->generateProviderContent($studlyName, $kebabName, $path, $theme);

        // Write the file
        $this->files->ensureDirectoryExists(dirname($providerPath));
        $this->files->put($providerPath, $content);

        $this->info("Panel provider created: {$providerPath}");

        // Register in bootstrap/providers.php
        if (confirm('Register the panel provider in bootstrap/providers.php?', true)) {
            $this->registerProvider($studlyName);
        }

        // Create demo dashboard page
        if (confirm('Create a demo Dashboard page?', true)) {
            $this->createDashboardPage($studlyName, $kebabName);
        }

        $this->newLine();
        $this->info('Panel created successfully!');
        $this->newLine();
        $this->line("Access your panel at: <comment>/{$path}</comment>");

        return self::SUCCESS;
    }

    protected function getPanelName(): ?string
    {
        if ($this->argument('name')) {
            return $this->argument('name');
        }

        return text(
            label: 'Panel name',
            placeholder: 'E.g., Admin, Dashboard, BackOffice',
            required: true
        );
    }

    protected function askForPath(string $default): string
    {
        return text(
            label: 'Panel URL path',
            default: $default,
            hint: 'The URL prefix for your panel (e.g., "admin" for /admin)'
        );
    }

    protected function askForTheme(): string
    {
        return select(
            label: 'Select a theme',
            options: [
                'rake' => 'Rake UI - Modern shadcn/ui-inspired design (Recommended)',
                'filament' => 'Filament v4 - Filament-inspired design',
                'base' => 'Base - Clean, minimal default theme',
            ],
            default: 'rake'
        );
    }

    protected function generateProviderContent(string $studlyName, string $kebabName, string $path, string $theme): string
    {
        $themeClass = match ($theme) {
            'rake' => 'RakeTheme',
            'filament' => 'FilamentTheme',
            default => 'BaseTheme',
        };

        return <<<PHP
<?php

declare(strict_types=1);

namespace App\Providers;

use Accelade\Navigation\NavigationGroup;
use Accelade\Navigation\NavigationItem;
use Accelade\Panel\Facades\Panel as PanelManager;
use Accelade\Panel\Panel;
use Accelade\Panel\Themes\{$themeClass};
use Illuminate\Support\ServiceProvider;

class {$studlyName}PanelProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        PanelManager::register(
            Panel::make('{$kebabName}')
                ->path('{$path}')
                ->brandName(config('app.name') . ' {$studlyName}')
                ->theme(new {$themeClass}())
                ->spa()
                ->globalSearch()
                ->breadcrumbs()
                ->sidebarCollapsibleOnDesktop()
                ->navigation([
                    NavigationItem::make('Dashboard')
                        ->icon('heroicon-o-home')
                        ->route('{$kebabName}.dashboard'),

                    NavigationGroup::make('Content')
                        ->icon('heroicon-o-document-text')
                        ->items([
                            NavigationItem::make('Posts')
                                ->icon('heroicon-o-newspaper')
                                ->url('/{$path}/posts'),
                            NavigationItem::make('Pages')
                                ->icon('heroicon-o-document')
                                ->url('/{$path}/pages'),
                        ]),

                    NavigationGroup::make('Settings')
                        ->icon('heroicon-o-cog-6-tooth')
                        ->collapsed()
                        ->items([
                            NavigationItem::make('General')
                                ->icon('heroicon-o-adjustments-horizontal')
                                ->url('/{$path}/settings'),
                            NavigationItem::make('Users')
                                ->icon('heroicon-o-users')
                                ->url('/{$path}/users'),
                        ]),
                ])
                ->pages([
                    // Add your page classes here
                ])
                ->resources([
                    // Add your resource classes here
                ])
                ->widgets([
                    // Add your widget classes here
                ])
        );

        // Register panel routes
        \$this->registerRoutes();
    }

    /**
     * Register panel routes.
     */
    protected function registerRoutes(): void
    {
        \$this->loadRoutesFrom(base_path('routes/{$kebabName}.php'));
    }
}

PHP;
    }

    protected function registerProvider(string $studlyName): void
    {
        $providersPath = base_path('bootstrap/providers.php');

        if (! $this->files->exists($providersPath)) {
            $this->warn('Could not find bootstrap/providers.php');

            return;
        }

        $content = $this->files->get($providersPath);

        // Check if already registered
        $providerClass = "App\\Providers\\{$studlyName}PanelProvider::class";
        if (str_contains($content, $providerClass)) {
            $this->info('Provider already registered.');

            return;
        }

        // Add provider to the array
        $pattern = '/return\s*\[\s*([\s\S]*?)\s*\];/';
        if (preg_match($pattern, $content, $matches)) {
            $existingProviders = trim($matches[1]);
            $newProviders = $existingProviders;

            if (! empty($existingProviders) && ! str_ends_with(trim($existingProviders), ',')) {
                $newProviders .= ',';
            }

            $newProviders .= "\n    {$providerClass},";

            $newContent = preg_replace(
                $pattern,
                "return [\n    {$newProviders}\n];",
                $content
            );

            $this->files->put($providersPath, $newContent);
            $this->info('Provider registered in bootstrap/providers.php');
        }
    }

    protected function createDashboardPage(string $studlyName, string $kebabName): void
    {
        // Create routes file
        $routesPath = base_path("routes/{$kebabName}.php");

        if (! $this->files->exists($routesPath)) {
            $routesContent = <<<PHP
<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| {$studlyName} Panel Routes
|--------------------------------------------------------------------------
*/

Route::prefix('{$kebabName}')
    ->name('{$kebabName}.')
    ->middleware(['web'])
    ->group(function () {
        // Main dashboard at panel root (e.g., /admin)
        Route::get('/', function () {
            return view('{$kebabName}.dashboard');
        })->name('dashboard');

        // Add more routes here
    });

PHP;

            $this->files->put($routesPath, $routesContent);
            $this->info("Routes file created: {$routesPath}");
        }

        // Create dashboard view
        $viewsPath = resource_path("views/{$kebabName}");
        $this->files->ensureDirectoryExists($viewsPath);

        $dashboardPath = "{$viewsPath}/dashboard.blade.php";

        if (! $this->files->exists($dashboardPath)) {
            $dashboardContent = <<<BLADE
<x-panel::layout title="Dashboard">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Dashboard
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Welcome to your {$studlyName} panel
                </p>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <x-panel::card>
                <div class="flex items-center gap-4">
                    <div class="flex-shrink-0 p-3 bg-blue-100 dark:bg-blue-900 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Users</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">1,234</p>
                    </div>
                </div>
            </x-panel::card>

            <x-panel::card>
                <div class="flex items-center gap-4">
                    <div class="flex-shrink-0 p-3 bg-green-100 dark:bg-green-900 rounded-lg">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Active Now</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">56</p>
                    </div>
                </div>
            </x-panel::card>

            <x-panel::card>
                <div class="flex items-center gap-4">
                    <div class="flex-shrink-0 p-3 bg-yellow-100 dark:bg-yellow-900 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Posts</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">89</p>
                    </div>
                </div>
            </x-panel::card>

            <x-panel::card>
                <div class="flex items-center gap-4">
                    <div class="flex-shrink-0 p-3 bg-purple-100 dark:bg-purple-900 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Page Views</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">12.5k</p>
                    </div>
                </div>
            </x-panel::card>
        </div>

        {{-- Main Content --}}
        <div class="grid gap-6 lg:grid-cols-2">
            <x-panel::card title="Recent Activity">
                <div class="space-y-4">
                    @for (\$i = 0; \$i < 5; \$i++)
                        <div class="flex items-center gap-4 pb-4 border-b border-gray-100 dark:border-gray-700 last:border-0 last:pb-0">
                            <x-panel::avatar alt="User {{ \$i + 1 }}" size="sm" />
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                    User {{ \$i + 1 }} performed an action
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ \$i + 1 }} hour{{ \$i > 0 ? 's' : '' }} ago
                                </p>
                            </div>
                        </div>
                    @endfor
                </div>
            </x-panel::card>

            <x-panel::card title="Quick Actions">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-panel::button variant="primary" icon="heroicon-o-plus" block>
                        Create Post
                    </x-panel::button>
                    <x-panel::button variant="secondary" icon="heroicon-o-users" block>
                        Manage Users
                    </x-panel::button>
                    <x-panel::button variant="secondary" icon="heroicon-o-cog-6-tooth" block>
                        Settings
                    </x-panel::button>
                    <x-panel::button variant="secondary" icon="heroicon-o-chart-bar" block>
                        View Reports
                    </x-panel::button>
                </div>
            </x-panel::card>
        </div>
    </div>
</x-panel::layout>
BLADE;

            $this->files->put($dashboardPath, $dashboardContent);
            $this->info("Dashboard view created: {$dashboardPath}");
        }
    }
}
