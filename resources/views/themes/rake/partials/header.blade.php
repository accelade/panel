@php
    $brandName = $panel?->getBrandName() ?? config('app.name', 'Laravel');
    $hasGlobalSearch = $panel && method_exists($panel, 'hasGlobalSearch') ? $panel->hasGlobalSearch() : false;
@endphp

<header class="flex h-16 shrink-0 items-center gap-2 border-b border-border px-4 transition-[width,height] ease-linear group-has-[[data-collapsible=icon]]/sidebar-wrapper:h-12">
    {{-- Mobile Sidebar Trigger --}}
    <x-navigation::sidebar.trigger class="md:hidden -ml-1 inline-flex size-9 items-center justify-center rounded-md text-sidebar-foreground/70 hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
        <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <span class="sr-only">Toggle Sidebar</span>
    </x-navigation::sidebar.trigger>

    {{-- Desktop Sidebar Collapse Trigger --}}
    <x-navigation::sidebar.trigger class="hidden md:inline-flex -ml-1 size-9 items-center justify-center rounded-md text-sidebar-foreground/70 hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
        <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <span class="sr-only">Toggle Sidebar</span>
    </x-navigation::sidebar.trigger>

    {{-- Separator --}}
    <div class="h-4 w-px bg-border mx-2 hidden md:block"></div>

    {{-- Breadcrumbs --}}
    @if(isset($breadcrumbs) && count($breadcrumbs ?? []) > 0)
        <x-navigation::breadcrumb
            :items="$breadcrumbs"
            :show-home="false"
            class="flex items-center text-sm
                [&_[data-slot=breadcrumb-list]]:flex
                [&_[data-slot=breadcrumb-list]]:items-center
                [&_[data-slot=breadcrumb-list]]:gap-1.5
                [&_[data-slot=breadcrumb-link]]:text-muted-foreground
                [&_[data-slot=breadcrumb-link]]:transition-colors
                [&_[data-slot=breadcrumb-link]:hover]:text-foreground
                [&_[data-slot=breadcrumb-page]]:font-medium
                [&_[data-slot=breadcrumb-page]]:text-foreground
                [&_[data-slot=breadcrumb-separator]]:text-muted-foreground
                [&_[data-slot=breadcrumb-separator]_svg]:size-3.5"
        />
    @else
        {{-- Page Title --}}
        @if($title)
            <h1 class="text-sm font-medium text-foreground">{{ $title }}</h1>
        @endif
    @endif

    {{-- Spacer --}}
    <div class="flex-1"></div>

    {{-- Right Side Actions --}}
    <div class="flex items-center gap-2">
        {{-- Global Search Button --}}
        @if($hasGlobalSearch)
            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-md border border-input bg-background px-3 py-1.5 text-sm text-muted-foreground shadow-sm transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                onclick="window.dispatchEvent(new CustomEvent('open-command-palette'))"
            >
                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <span class="hidden sm:inline">Search...</span>
                <kbd class="hidden sm:inline-flex h-5 select-none items-center gap-1 rounded border border-border bg-muted px-1.5 font-mono text-[10px] font-medium text-muted-foreground">
                    <span class="text-xs">⌘</span>K
                </kbd>
            </button>
        @endif

        {{-- Custom Header Actions Stack --}}
        @stack('header-actions')

        {{-- Notifications (if enabled) --}}
        @if($panel && method_exists($panel, 'hasDatabaseNotifications') && $panel->hasDatabaseNotifications())
            <button
                type="button"
                class="relative inline-flex size-9 items-center justify-center rounded-md text-muted-foreground hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                onclick="window.dispatchEvent(new CustomEvent('open-notifications'))"
            >
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <span class="sr-only">Notifications</span>
                {{-- Notification Badge (conditionally shown) --}}
                <span class="absolute right-1 top-1 flex size-2">
                    <span class="absolute inline-flex size-full animate-ping rounded-full bg-primary opacity-75"></span>
                    <span class="relative inline-flex size-2 rounded-full bg-primary"></span>
                </span>
            </button>
        @endif
    </div>
</header>
