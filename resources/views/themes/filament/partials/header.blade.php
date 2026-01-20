@php
    $panelManager = app()->bound('accelade.panel') ? app('accelade.panel') : null;
    $panel = $panelManager?->getCurrent();
    $user = auth($panel?->getAuthGuard())->user();
    $userName = $user?->name ?? 'Guest';
    $userAvatar = $user && method_exists($user, 'getAvatarUrl') ? $user->getAvatarUrl() : ($user?->avatar ?? null);
    $initials = $user
        ? collect(explode(' ', $userName))->map(fn($n) => strtoupper(substr($n, 0, 1)))->take(2)->join('')
        : 'G';

    // Build breadcrumb items for navigation component
    $breadcrumbItems = [];
    if ($panel?->hasBreadcrumbs()) {
        $breadcrumbItems['Dashboard'] = route($panel->getId() . '.dashboard');
        if ($title) {
            $breadcrumbItems[$title] = null; // Current page (no link)
        }
    }
@endphp

{{-- Filament v4 Header --}}
<header
    class="fi-header sticky top-0 z-20 flex h-16 shrink-0 items-center gap-x-4 border-b px-4 shadow-sm lg:px-6"
    style="background-color: var(--fi-header-bg); border-color: var(--fi-header-border);"
>
    {{-- Mobile Sidebar Toggle --}}
    <x-navigation::sidebar.trigger class="lg:hidden">
        <button
            type="button"
            class="fi-icon-btn flex size-10 items-center justify-center rounded-lg outline-none transition-colors"
            style="color: var(--fi-text-muted);"
            onmouseenter="this.style.backgroundColor='var(--fi-sidebar-item-hover-bg)'"
            onmouseleave="this.style.backgroundColor='transparent'"
        >
            <svg class="size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
            <span class="sr-only">Toggle navigation</span>
        </button>
    </x-navigation::sidebar.trigger>

    {{-- Breadcrumbs (Desktop) - Using navigation::breadcrumb component --}}
    @if($panel?->hasBreadcrumbs() && count($breadcrumbItems) > 0)
        <x-navigation::breadcrumb
            :items="$breadcrumbItems"
            :show-home="true"
            home-url="{{ route($panel->getId() . '.dashboard') }}"
            class="
                fi-breadcrumbs
                hidden
                items-center
                gap-x-2
                text-sm
                lg:flex

                [&_[data-slot=breadcrumb-list]]:flex
                [&_[data-slot=breadcrumb-list]]:items-center
                [&_[data-slot=breadcrumb-list]]:gap-x-2

                [&_[data-slot=breadcrumb-home]]:fi-breadcrumbs-item
                [&_[data-slot=breadcrumb-home]]:transition-colors
                [&_[data-slot=breadcrumb-home]]:text-[var(--fi-text-muted)]
                [&_[data-slot=breadcrumb-home]:hover]:text-[var(--fi-text)]
                [&_[data-slot=breadcrumb-home]_svg]:size-5

                [&_[data-slot=breadcrumb-link]]:fi-breadcrumbs-item
                [&_[data-slot=breadcrumb-link]]:transition-colors
                [&_[data-slot=breadcrumb-link]]:text-[var(--fi-text-muted)]
                [&_[data-slot=breadcrumb-link]:hover]:text-[var(--fi-text)]

                [&_[data-slot=breadcrumb-page]]:fi-breadcrumbs-item
                [&_[data-slot=breadcrumb-page]]:font-medium
                [&_[data-slot=breadcrumb-page]]:text-[var(--fi-text)]

                [&_[data-slot=breadcrumb-separator]]:fi-breadcrumbs-separator
                [&_[data-slot=breadcrumb-separator]]:shrink-0
                [&_[data-slot=breadcrumb-separator]]:text-[var(--fi-text-subtle)]
                [&_[data-slot=breadcrumb-separator]_svg]:size-5
            "
        />
    @endif

    {{-- Spacer --}}
    <div class="flex-1"></div>

    {{-- Global Search --}}
    @if($panel?->hasGlobalSearch())
        <div class="fi-global-search hidden lg:block">
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg class="size-5" style="color: var(--fi-text-muted);" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                    </svg>
                </div>
                <input
                    type="search"
                    placeholder="Search"
                    class="fi-global-search-input block w-64 rounded-lg py-2 pl-10 pr-3 text-sm outline-none transition-shadow focus:ring-2"
                    style="background-color: var(--fi-input-bg); border-color: var(--fi-input-border); color: var(--fi-text);"
                />
            </div>
        </div>
    @endif

    {{-- Header Actions --}}
    <div class="fi-header-actions flex items-center gap-x-3">
        {{-- Theme Toggle - Using navigation::theme-toggle component --}}
        <x-navigation::theme-toggle
            :show-system="false"
            store="appearance"
            class="
                fi-icon-btn
                relative
                flex
                size-10
                items-center
                justify-center
                rounded-lg
                outline-none
                transition-colors
                text-[var(--fi-text-muted)]
                hover:bg-[var(--fi-sidebar-item-hover-bg)]

                [&_[data-theme-icon]]:flex
                [&_[data-theme-icon]]:items-center
                [&_[data-theme-icon]]:justify-center
                [&_[data-theme-icon]_svg]:size-5
            "
        >
            <span class="sr-only" a-text="$get('theme') === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'">Toggle theme</span>
        </x-navigation::theme-toggle>

        {{-- Notifications --}}
        <button
            type="button"
            class="fi-icon-btn relative flex size-10 items-center justify-center rounded-lg outline-none transition-colors"
            style="color: var(--fi-text-muted);"
            onmouseenter="this.style.backgroundColor='var(--fi-sidebar-item-hover-bg)'"
            onmouseleave="this.style.backgroundColor='transparent'"
        >
            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 2a6 6 0 00-6 6c0 1.887-.454 3.665-1.257 5.234a.75.75 0 00.515 1.076 32.91 32.91 0 003.256.508 3.5 3.5 0 006.972 0 32.903 32.903 0 003.256-.508.75.75 0 00.515-1.076A11.448 11.448 0 0116 8a6 6 0 00-6-6zM8.05 14.943a33.54 33.54 0 003.9 0 2 2 0 01-3.9 0z" clip-rule="evenodd" />
            </svg>
            {{-- Notification badge (when there are unread notifications) --}}
            {{-- <span class="absolute right-1 top-1 flex size-2">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full opacity-75" style="background-color: var(--fi-danger);"></span>
                <span class="relative inline-flex size-2 rounded-full" style="background-color: var(--fi-danger);"></span>
            </span> --}}
            <span class="sr-only">Notifications</span>
        </button>

        {{-- User Avatar (Header User Menu) - Using navigation::user-menu component --}}
        @if($user)
            <x-navigation::user-menu
                :user="$user"
                :show-email="false"
                :show-avatar="true"
                position="bottom-end"
                class="
                    fi-user-menu

                    [&_[data-slot=user-menu]]:relative

                    [&_[data-slot=user-menu-trigger]]:fi-avatar
                    [&_[data-slot=user-menu-trigger]]:relative
                    [&_[data-slot=user-menu-trigger]]:flex
                    [&_[data-slot=user-menu-trigger]]:size-9
                    [&_[data-slot=user-menu-trigger]]:shrink-0
                    [&_[data-slot=user-menu-trigger]]:items-center
                    [&_[data-slot=user-menu-trigger]]:justify-center
                    [&_[data-slot=user-menu-trigger]]:overflow-hidden
                    [&_[data-slot=user-menu-trigger]]:rounded-full
                    [&_[data-slot=user-menu-trigger]]:text-sm
                    [&_[data-slot=user-menu-trigger]]:font-medium
                    [&_[data-slot=user-menu-trigger]]:outline-none
                    [&_[data-slot=user-menu-trigger]]:ring-2
                    [&_[data-slot=user-menu-trigger]]:ring-transparent
                    [&_[data-slot=user-menu-trigger]]:transition-all
                    [&_[data-slot=user-menu-trigger]:hover]:ring-2
                    [&_[data-slot=user-menu-trigger]]:bg-[var(--fi-primary)]
                    [&_[data-slot=user-menu-trigger]]:text-[var(--fi-primary-text)]
                    [&_[data-slot=user-menu-trigger]:hover]:ring-[var(--fi-primary-50)]

                    [&_[data-slot=user-menu-avatar]]:flex
                    [&_[data-slot=user-menu-avatar]]:size-full
                    [&_[data-slot=user-menu-avatar]]:items-center
                    [&_[data-slot=user-menu-avatar]]:justify-center
                    [&_[data-slot=user-menu-avatar]_img]:h-full
                    [&_[data-slot=user-menu-avatar]_img]:w-full
                    [&_[data-slot=user-menu-avatar]_img]:object-cover

                    [&_[data-slot=user-menu-content]]:fi-dropdown
                    [&_[data-slot=user-menu-content]]:w-52
                    [&_[data-slot=user-menu-content]]:overflow-hidden
                    [&_[data-slot=user-menu-content]]:rounded-lg
                    [&_[data-slot=user-menu-content]]:shadow-lg
                    [&_[data-slot=user-menu-content]]:ring-1
                    [&_[data-slot=user-menu-content]]:bg-[var(--fi-card-bg)]
                    [&_[data-slot=user-menu-content]]:ring-[var(--fi-card-border)]
                "
            >
                <div class="fi-dropdown-header border-b px-4 py-3" style="border-color: var(--fi-card-border);">
                    <p class="truncate text-sm font-semibold" style="color: var(--fi-text);">{{ $userName }}</p>
                    <p class="truncate text-xs" style="color: var(--fi-text-muted);">{{ $user->email ?? '' }}</p>
                </div>

                <div class="fi-dropdown-list p-1">
                    {{-- Profile --}}
                    @if($panel && Route::has($panel->getId() . '.profile.edit'))
                        <x-accelade::link
                            :href="route($panel->getId() . '.profile.edit')"
                            class="fi-dropdown-item flex w-full items-center gap-x-2 rounded-md px-3 py-2 text-sm outline-none transition-colors"
                            style="color: var(--fi-text);"
                            onmouseenter="this.style.backgroundColor='var(--fi-sidebar-item-hover-bg)'"
                            onmouseleave="this.style.backgroundColor='transparent'"
                        >
                            <svg class="size-5" style="color: var(--fi-sidebar-item-icon);" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 8a3 3 0 100-6 3 3 0 000 6zM3.465 14.493a1.23 1.23 0 00.41 1.412A9.957 9.957 0 0010 18c2.31 0 4.438-.784 6.131-2.1.43-.333.604-.903.408-1.41a7.002 7.002 0 00-13.074.003z" />
                            </svg>
                            Profile
                        </x-accelade::link>
                    @endif

                    {{-- Theme Toggle in dropdown --}}
                    <x-navigation::theme-toggle
                        :show-system="false"
                        store="appearance"
                        class="
                            fi-dropdown-item
                            flex
                            w-full
                            items-center
                            gap-x-2
                            rounded-md
                            px-3
                            py-2
                            text-sm
                            outline-none
                            transition-colors
                            text-[var(--fi-text)]
                            hover:bg-[var(--fi-sidebar-item-hover-bg)]

                            [&_[data-theme-icon]]:flex
                            [&_[data-theme-icon]]:items-center
                            [&_[data-theme-icon]_svg]:size-5
                            [&_[data-theme-icon]_svg]:text-[var(--fi-sidebar-item-icon)]
                        "
                    >
                        <span a-text="$get('theme') === 'dark' ? 'Light mode' : 'Dark mode'">Dark mode</span>
                    </x-navigation::theme-toggle>

                    {{-- Sign out --}}
                    @php
                        $logoutRoute = $panel ? $panel->getId() . '.logout' : 'logout';
                        $hasLogoutRoute = Route::has($logoutRoute) || Route::has('logout');
                    @endphp
                    @if($hasLogoutRoute)
                        <div class="my-1 border-t" style="border-color: var(--fi-card-border);"></div>

                        <form method="POST" action="{{ route(Route::has($logoutRoute) ? $logoutRoute : 'logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="fi-dropdown-item flex w-full items-center gap-x-2 rounded-md px-3 py-2 text-sm outline-none transition-colors"
                                style="color: var(--fi-danger);"
                                onmouseenter="this.style.backgroundColor='var(--fi-danger-bg)'"
                                onmouseleave="this.style.backgroundColor='transparent'"
                            >
                                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M3 4.25A2.25 2.25 0 015.25 2h5.5A2.25 2.25 0 0113 4.25v2a.75.75 0 01-1.5 0v-2a.75.75 0 00-.75-.75h-5.5a.75.75 0 00-.75.75v11.5c0 .414.336.75.75.75h5.5a.75.75 0 00.75-.75v-2a.75.75 0 011.5 0v2A2.25 2.25 0 0110.75 18h-5.5A2.25 2.25 0 013 15.75V4.25z" clip-rule="evenodd" />
                                    <path fill-rule="evenodd" d="M19 10a.75.75 0 00-.75-.75H8.704l1.048-.943a.75.75 0 10-1.004-1.114l-2.5 2.25a.75.75 0 000 1.114l2.5 2.25a.75.75 0 101.004-1.114l-1.048-.943h9.546A.75.75 0 0019 10z" clip-rule="evenodd" />
                                </svg>
                                Sign out
                            </button>
                        </form>
                    @endif
                </div>
            </x-navigation::user-menu>
        @endif
    </div>
</header>
