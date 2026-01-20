@php
    $isAuthenticated = $user !== null;
    $userName = $user?->name ?? 'Guest';
    $userEmail = $user?->email ?? '';
@endphp

{{-- Filament v4 User Menu - Uses navigation::sidebar.user-menu base component --}}
<x-navigation::sidebar.user-menu
    :user="$user"
    :show-email="true"
    :show-avatar="true"
    :show-chevron="true"
    class="
        fi-user-menu

        [&_[data-slot=sidebar-user-menu]]:relative
        [&_[data-slot=sidebar-user-menu]]:w-full

        [&_[data-slot=sidebar-user-menu-trigger]]:fi-user-menu-trigger
        [&_[data-slot=sidebar-user-menu-trigger]]:flex
        [&_[data-slot=sidebar-user-menu-trigger]]:w-full
        [&_[data-slot=sidebar-user-menu-trigger]]:items-center
        [&_[data-slot=sidebar-user-menu-trigger]]:gap-x-3
        [&_[data-slot=sidebar-user-menu-trigger]]:rounded-lg
        [&_[data-slot=sidebar-user-menu-trigger]]:p-2
        [&_[data-slot=sidebar-user-menu-trigger]]:text-left
        [&_[data-slot=sidebar-user-menu-trigger]]:outline-none
        [&_[data-slot=sidebar-user-menu-trigger]]:transition-colors
        [&_[data-slot=sidebar-user-menu-trigger]]:text-[var(--fi-sidebar-item-label)]
        [&_[data-slot=sidebar-user-menu-trigger]:hover]:bg-[var(--fi-sidebar-item-hover-bg)]
        [&_[data-slot=sidebar-user-menu-trigger][data-state=open]]:bg-[var(--fi-sidebar-item-hover-bg)]

        [&_[data-slot=sidebar-user-menu-avatar]]:fi-avatar
        [&_[data-slot=sidebar-user-menu-avatar]]:relative
        [&_[data-slot=sidebar-user-menu-avatar]]:flex
        [&_[data-slot=sidebar-user-menu-avatar]]:size-8
        [&_[data-slot=sidebar-user-menu-avatar]]:shrink-0
        [&_[data-slot=sidebar-user-menu-avatar]]:items-center
        [&_[data-slot=sidebar-user-menu-avatar]]:justify-center
        [&_[data-slot=sidebar-user-menu-avatar]]:overflow-hidden
        [&_[data-slot=sidebar-user-menu-avatar]]:rounded-full
        [&_[data-slot=sidebar-user-menu-avatar]]:text-xs
        [&_[data-slot=sidebar-user-menu-avatar]]:font-medium
        [&_[data-slot=sidebar-user-menu-avatar]]:bg-[var(--fi-primary)]
        [&_[data-slot=sidebar-user-menu-avatar]]:text-[var(--fi-primary-text)]
        [&_[data-slot=sidebar-user-menu-avatar]_img]:h-full
        [&_[data-slot=sidebar-user-menu-avatar]_img]:w-full
        [&_[data-slot=sidebar-user-menu-avatar]_img]:object-cover

        [&_[data-slot=sidebar-user-menu-info]]:grid
        [&_[data-slot=sidebar-user-menu-info]]:flex-1
        [&_[data-slot=sidebar-user-menu-info]]:text-sm
        [&_[data-slot=sidebar-user-menu-info]]:leading-tight

        [&_[data-slot=sidebar-user-menu-name]]:truncate
        [&_[data-slot=sidebar-user-menu-name]]:font-semibold
        [&_[data-slot=sidebar-user-menu-name]]:text-[var(--fi-text)]

        [&_[data-slot=sidebar-user-menu-email]]:truncate
        [&_[data-slot=sidebar-user-menu-email]]:text-xs
        [&_[data-slot=sidebar-user-menu-email]]:text-[var(--fi-text-muted)]

        [&_[data-slot=sidebar-user-menu-chevron]]:fi-user-menu-chevron
        [&_[data-slot=sidebar-user-menu-chevron]]:shrink-0
        [&_[data-slot=sidebar-user-menu-chevron]]:text-[var(--fi-sidebar-item-icon)]
        [&_[data-slot=sidebar-user-menu-chevron]_svg]:size-5

        [&_[data-slot=sidebar-user-menu-content]]:fi-dropdown
        [&_[data-slot=sidebar-user-menu-content]]:w-full
        [&_[data-slot=sidebar-user-menu-content]]:min-w-[12rem]
        [&_[data-slot=sidebar-user-menu-content]]:overflow-hidden
        [&_[data-slot=sidebar-user-menu-content]]:rounded-lg
        [&_[data-slot=sidebar-user-menu-content]]:shadow-lg
        [&_[data-slot=sidebar-user-menu-content]]:ring-1
        [&_[data-slot=sidebar-user-menu-content]]:bg-[var(--fi-card-bg)]
        [&_[data-slot=sidebar-user-menu-content]]:ring-[var(--fi-card-border)]
    "
>
    {{-- User Header --}}
    @if($isAuthenticated)
        <div class="fi-dropdown-header border-b px-3 py-3" style="border-color: var(--fi-card-border);">
            <p class="truncate text-sm font-medium" style="color: var(--fi-text);">{{ $userName }}</p>
            <p class="truncate text-xs" style="color: var(--fi-text-muted);">{{ $userEmail }}</p>
        </div>
    @endif

    <div class="fi-dropdown-list p-1">
        {{-- Theme Toggle using navigation component --}}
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

        {{-- Profile Link --}}
        @if($isAuthenticated && $panel && Route::has($panel->getId() . '.profile.edit'))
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

        {{-- Logout --}}
        @if($isAuthenticated)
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
        @endif
    </div>
</x-navigation::sidebar.user-menu>
