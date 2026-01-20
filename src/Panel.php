<?php

declare(strict_types=1);

namespace Accelade\Panel;

use Accelade\Navigation\NavigationBuilder;
use Accelade\Navigation\NavigationGroup;
use Accelade\Navigation\NavigationItem;
use Accelade\Panel\Contracts\ThemeInterface;
use Accelade\Panel\Themes\BaseTheme;
use Closure;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Traits\Conditionable;
use Illuminate\Support\Traits\Macroable;

class Panel
{
    use Conditionable;
    use Macroable;

    protected string $id;

    protected string $path = 'admin';

    protected ?string $domain = null;

    protected string $brandName = 'Accelade';

    protected ?string $brandLogo = null;

    protected ?string $brandLogoDark = null;

    protected ?string $favicon = null;

    protected ThemeInterface $theme;

    protected ?string $themeId = null;

    protected bool $themeResolved = true;

    protected ?string $authGuard = null;

    protected ?string $loginRoute = null;

    protected ?string $homeRoute = null;

    protected ?Closure $userMenuItems = null;

    /** @var array<NavigationGroup|NavigationItem> */
    protected array $navigation = [];

    /** @var array<class-string> */
    protected array $pages = [];

    /** @var array<class-string> */
    protected array $resources = [];

    /** @var array<class-string> */
    protected array $widgets = [];

    /** @var array<string> */
    protected array $middleware = ['web'];

    protected bool $spa = true;

    protected bool $topNavigation = false;

    protected bool $sidebarCollapsibleOnDesktop = true;

    protected bool $breadcrumbs = true;

    protected bool $databaseNotifications = false;

    protected bool $globalSearch = true;

    /** @var array<string, mixed> */
    protected array $colors = [];

    public function __construct(string $id)
    {
        $this->id = $id;
        $this->theme = new BaseTheme;
    }

    public static function make(string $id): static
    {
        return new static($id);
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function path(string $path): static
    {
        $this->path = $path;

        return $this;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function domain(?string $domain): static
    {
        $this->domain = $domain;

        return $this;
    }

    public function getDomain(): ?string
    {
        return $this->domain;
    }

    public function brandName(string $name): static
    {
        $this->brandName = $name;

        return $this;
    }

    public function getBrandName(): string
    {
        return $this->brandName;
    }

    public function brandLogo(?string $logo, ?string $logoDark = null): static
    {
        $this->brandLogo = $logo;
        $this->brandLogoDark = $logoDark ?? $logo;

        return $this;
    }

    public function getBrandLogo(): ?string
    {
        return $this->brandLogo;
    }

    public function getBrandLogoDark(): ?string
    {
        return $this->brandLogoDark;
    }

    public function favicon(?string $favicon): static
    {
        $this->favicon = $favicon;

        return $this;
    }

    public function getFavicon(): ?string
    {
        return $this->favicon;
    }

    /**
     * Set the theme by instance or ID.
     *
     * @param  ThemeInterface|string  $theme  Theme instance or theme ID from ThemeManager
     */
    public function theme(ThemeInterface|string $theme): static
    {
        if (is_string($theme)) {
            // Defer resolution to allow lazy loading from ThemeManager
            $this->themeId = $theme;
            $this->themeResolved = false;
        } else {
            $this->theme = $theme;
            $this->themeResolved = true;
        }

        return $this;
    }

    /**
     * Get the current theme, resolving from ThemeManager if needed.
     */
    public function getTheme(): ThemeInterface
    {
        if (! $this->themeResolved && isset($this->themeId)) {
            $this->resolveTheme();
        }

        return $this->theme;
    }

    /**
     * Resolve the theme from ThemeManager by ID.
     */
    protected function resolveTheme(): void
    {
        if (app()->bound('accelade.themes')) {
            $manager = app('accelade.themes');
            if ($manager->has($this->themeId)) {
                $this->theme = $manager->get($this->themeId);
            }
        }
        $this->themeResolved = true;
    }

    public function authGuard(?string $guard): static
    {
        $this->authGuard = $guard;

        return $this;
    }

    public function getAuthGuard(): ?string
    {
        return $this->authGuard;
    }

    public function login(?string $route): static
    {
        $this->loginRoute = $route;

        return $this;
    }

    public function getLoginRoute(): ?string
    {
        return $this->loginRoute;
    }

    public function home(?string $route): static
    {
        $this->homeRoute = $route;

        return $this;
    }

    public function getHomeRoute(): ?string
    {
        return $this->homeRoute;
    }

    /**
     * @param  array<NavigationGroup|NavigationItem>|Closure  $navigation
     */
    public function navigation(array|Closure $navigation): static
    {
        if ($navigation instanceof Closure) {
            $builder = new NavigationBuilder;
            $navigation($builder);
            $this->navigation = $builder->getItems();
        } else {
            $this->navigation = $navigation;
        }

        return $this;
    }

    /**
     * @return array<NavigationGroup|NavigationItem>
     */
    public function getNavigation(): array
    {
        return $this->navigation;
    }

    /**
     * @param  array<class-string>  $pages
     */
    public function pages(array $pages): static
    {
        $this->pages = $pages;

        return $this;
    }

    /**
     * @return array<class-string>
     */
    public function getPages(): array
    {
        return $this->pages;
    }

    /**
     * @param  array<class-string>  $resources
     */
    public function resources(array $resources): static
    {
        $this->resources = $resources;

        return $this;
    }

    /**
     * @return array<class-string>
     */
    public function getResources(): array
    {
        return $this->resources;
    }

    /**
     * @param  array<class-string>  $widgets
     */
    public function widgets(array $widgets): static
    {
        $this->widgets = $widgets;

        return $this;
    }

    /**
     * @return array<class-string>
     */
    public function getWidgets(): array
    {
        return $this->widgets;
    }

    /**
     * @param  array<string>  $middleware
     */
    public function middleware(array $middleware): static
    {
        $this->middleware = $middleware;

        return $this;
    }

    /**
     * @return array<string>
     */
    public function getMiddleware(): array
    {
        return $this->middleware;
    }

    public function spa(bool $spa = true): static
    {
        $this->spa = $spa;

        return $this;
    }

    public function isSpa(): bool
    {
        return $this->spa;
    }

    public function topNavigation(bool $topNavigation = true): static
    {
        $this->topNavigation = $topNavigation;

        return $this;
    }

    public function hasTopNavigation(): bool
    {
        return $this->topNavigation;
    }

    public function sidebarCollapsibleOnDesktop(bool $collapsible = true): static
    {
        $this->sidebarCollapsibleOnDesktop = $collapsible;

        return $this;
    }

    public function isSidebarCollapsibleOnDesktop(): bool
    {
        return $this->sidebarCollapsibleOnDesktop;
    }

    public function breadcrumbs(bool $breadcrumbs = true): static
    {
        $this->breadcrumbs = $breadcrumbs;

        return $this;
    }

    public function hasBreadcrumbs(): bool
    {
        return $this->breadcrumbs;
    }

    public function databaseNotifications(bool $enabled = true): static
    {
        $this->databaseNotifications = $enabled;

        return $this;
    }

    public function hasDatabaseNotifications(): bool
    {
        return $this->databaseNotifications;
    }

    public function globalSearch(bool $enabled = true): static
    {
        $this->globalSearch = $enabled;

        return $this;
    }

    public function hasGlobalSearch(): bool
    {
        return $this->globalSearch;
    }

    /**
     * @param  array<string, mixed>  $colors
     */
    public function colors(array $colors): static
    {
        $this->colors = $colors;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function getColors(): array
    {
        return array_merge($this->theme->getColors(), $this->colors);
    }

    public function userMenuItems(Closure $callback): static
    {
        $this->userMenuItems = $callback;

        return $this;
    }

    /**
     * @return array<NavigationItem>
     */
    public function getUserMenuItems(?Authenticatable $user = null): array
    {
        if ($this->userMenuItems === null) {
            return [];
        }

        return ($this->userMenuItems)($user) ?? [];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'path' => $this->path,
            'domain' => $this->domain,
            'brandName' => $this->brandName,
            'brandLogo' => $this->brandLogo,
            'brandLogoDark' => $this->brandLogoDark,
            'favicon' => $this->favicon,
            'theme' => $this->theme->getId(),
            'authGuard' => $this->authGuard,
            'loginRoute' => $this->loginRoute,
            'homeRoute' => $this->homeRoute,
            'spa' => $this->spa,
            'topNavigation' => $this->topNavigation,
            'sidebarCollapsibleOnDesktop' => $this->sidebarCollapsibleOnDesktop,
            'breadcrumbs' => $this->breadcrumbs,
            'databaseNotifications' => $this->databaseNotifications,
            'globalSearch' => $this->globalSearch,
            'colors' => $this->getColors(),
        ];
    }
}
