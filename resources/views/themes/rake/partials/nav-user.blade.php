@php
    $isAuthenticated = $user !== null;
    $userName = $user?->name ?? 'Guest';
    $userEmail = $user?->email ?? '';
@endphp

{{-- Rake Theme User Menu - Uses navigation::sidebar.user-menu base component --}}
<x-navigation::sidebar.user-menu
    :user="$user"
    :show-email="true"
    :show-avatar="true"
    :show-chevron="true"
    class="
        [&_[data-slot=sidebar-user-menu]]:w-full

        [&_[data-slot=sidebar-user-menu-trigger]]:flex
        [&_[data-slot=sidebar-user-menu-trigger]]:w-full
        [&_[data-slot=sidebar-user-menu-trigger]]:items-center
        [&_[data-slot=sidebar-user-menu-trigger]]:gap-2
        [&_[data-slot=sidebar-user-menu-trigger]]:overflow-hidden
        [&_[data-slot=sidebar-user-menu-trigger]]:rounded-md
        [&_[data-slot=sidebar-user-menu-trigger]]:p-2
        [&_[data-slot=sidebar-user-menu-trigger]]:text-left
        [&_[data-slot=sidebar-user-menu-trigger]]:text-sm
        [&_[data-slot=sidebar-user-menu-trigger]]:outline-none
        [&_[data-slot=sidebar-user-menu-trigger]]:ring-sidebar-ring
        [&_[data-slot=sidebar-user-menu-trigger]]:transition-colors
        [&_[data-slot=sidebar-user-menu-trigger]:hover]:bg-sidebar-accent
        [&_[data-slot=sidebar-user-menu-trigger]:hover]:text-sidebar-accent-foreground
        [&_[data-slot=sidebar-user-menu-trigger]:focus-visible]:ring-2
        [&_[data-slot=sidebar-user-menu-trigger][data-state=open]]:bg-sidebar-accent
        [&_[data-slot=sidebar-user-menu-trigger][data-state=open]]:text-sidebar-accent-foreground

        [&_[data-slot=sidebar-user-menu-avatar]]:relative
        [&_[data-slot=sidebar-user-menu-avatar]]:flex
        [&_[data-slot=sidebar-user-menu-avatar]]:size-8
        [&_[data-slot=sidebar-user-menu-avatar]]:shrink-0
        [&_[data-slot=sidebar-user-menu-avatar]]:items-center
        [&_[data-slot=sidebar-user-menu-avatar]]:justify-center
        [&_[data-slot=sidebar-user-menu-avatar]]:overflow-hidden
        [&_[data-slot=sidebar-user-menu-avatar]]:rounded-lg
        [&_[data-slot=sidebar-user-menu-avatar]]:bg-sidebar-accent
        [&_[data-slot=sidebar-user-menu-avatar]]:text-sm
        [&_[data-slot=sidebar-user-menu-avatar]]:font-medium
        [&_[data-slot=sidebar-user-menu-avatar]]:text-sidebar-accent-foreground
        [&_[data-slot=sidebar-user-menu-avatar]_img]:size-full
        [&_[data-slot=sidebar-user-menu-avatar]_img]:object-cover

        [&_[data-slot=sidebar-user-menu-info]]:grid
        [&_[data-slot=sidebar-user-menu-info]]:flex-1
        [&_[data-slot=sidebar-user-menu-info]]:text-left
        [&_[data-slot=sidebar-user-menu-info]]:text-sm
        [&_[data-slot=sidebar-user-menu-info]]:leading-tight

        [&_[data-slot=sidebar-user-menu-name]]:truncate
        [&_[data-slot=sidebar-user-menu-name]]:font-medium

        [&_[data-slot=sidebar-user-menu-email]]:truncate
        [&_[data-slot=sidebar-user-menu-email]]:text-xs
        [&_[data-slot=sidebar-user-menu-email]]:text-sidebar-foreground/70

        [&_[data-slot=sidebar-user-menu-chevron]]:ml-auto
        [&_[data-slot=sidebar-user-menu-chevron]]:shrink-0
        [&_[data-slot=sidebar-user-menu-chevron]]:text-sidebar-foreground/50
        [&_[data-slot=sidebar-user-menu-chevron]_svg]:size-4

        [&_[data-slot=sidebar-user-menu-content]]:rounded-lg
        [&_[data-slot=sidebar-user-menu-content]]:border
        [&_[data-slot=sidebar-user-menu-content]]:border-sidebar-border
        [&_[data-slot=sidebar-user-menu-content]]:bg-sidebar
        [&_[data-slot=sidebar-user-menu-content]]:shadow-lg
    "
>
    {{-- User Info Header --}}
    @if($isAuthenticated)
        <div class="border-b border-sidebar-border px-3 py-2">
            <p class="text-sm font-medium">{{ $userName }}</p>
            <p class="text-xs text-sidebar-foreground/70">{{ $userEmail }}</p>
        </div>
    @endif

    {{-- Menu Items --}}
    <div class="p-1">
        {{-- Theme Toggle using navigation component --}}
        <x-navigation::theme-toggle
            :show-system="false"
            store="appearance"
            class="
                flex
                w-full
                items-center
                gap-2
                rounded-md
                px-2
                py-1.5
                text-sm
                transition-colors
                hover:bg-sidebar-accent
                hover:text-sidebar-accent-foreground

                [&_[data-theme-icon]]:flex
                [&_[data-theme-icon]]:items-center
                [&_[data-theme-icon]_svg]:size-4
                [&_[data-theme-icon]_svg]:text-sidebar-foreground/70
            "
        >
            <span class="flex-1 text-left" a-text="$get('theme') === 'dark' ? 'Light mode' : 'Dark mode'">Theme</span>
        </x-navigation::theme-toggle>

        {{-- Settings Link (only if authenticated and route exists) --}}
        @if($isAuthenticated && $panel && Route::has($panel->getId() . '.profile.edit'))
            <x-accelade::link
                :href="route($panel->getId() . '.profile.edit')"
                class="flex w-full items-center gap-2 rounded-md px-2 py-1.5 text-sm transition-colors hover:bg-sidebar-accent hover:text-sidebar-accent-foreground"
            >
                {{-- Settings Icon --}}
                <svg class="size-4 text-sidebar-foreground/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>Settings</span>
            </x-accelade::link>
        @endif
    </div>

    {{-- Logout (only if authenticated) --}}
    @if($isAuthenticated)
        @php
            $logoutRoute = $panel ? $panel->getId() . '.logout' : 'logout';
            $hasLogoutRoute = Route::has($logoutRoute) || Route::has('logout');
        @endphp
        @if($hasLogoutRoute)
            <div class="border-t border-sidebar-border p-1">
                <form method="POST" action="{{ route(Route::has($logoutRoute) ? $logoutRoute : 'logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="flex w-full items-center gap-2 rounded-md px-2 py-1.5 text-sm transition-colors hover:bg-sidebar-accent hover:text-sidebar-accent-foreground"
                    >
                        {{-- Logout Icon --}}
                        <svg class="size-4 text-sidebar-foreground/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Log out</span>
                    </button>
                </form>
            </div>
        @endif
    @endif
</x-navigation::sidebar.user-menu>
