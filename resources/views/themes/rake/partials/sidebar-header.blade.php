@php
    $brandName = $panel?->getBrandName() ?? config('app.name', 'Laravel');
    $brandLogo = $panel?->getBrandLogo();
    $dashboardUrl = $panel ? route($panel->getId() . '.dashboard') : '/';

    // Get initials from brand name
    $initials = collect(explode(' ', $brandName))->map(fn($n) => strtoupper(substr($n, 0, 1)))->take(2)->join('');

    // Check if team switching is enabled (optional feature) - safely check if method exists
    $hasTeamSwitcher = $panel && method_exists($panel, 'hasTeamSwitcher') ? $panel->hasTeamSwitcher() : false;
    $teams = $hasTeamSwitcher && method_exists($panel, 'getTeams') ? ($panel->getTeams() ?? []) : [];
    $currentTeam = $hasTeamSwitcher && method_exists($panel, 'getCurrentTeam') ? ($panel->getCurrentTeam() ?? null) : null;
@endphp

{{-- Brand Header with Optional Team Switcher --}}
<x-navigation::sidebar.menu class="flex w-full min-w-0 flex-col gap-1">
    <x-navigation::sidebar.menu-item class="group/menu-item relative">
        @if($hasTeamSwitcher && count($teams) > 0)
            {{-- Team Switcher Dropdown --}}
            <x-accelade::toggle>
                <button
                    type="button"
                    @click="toggle()"
                    a-data-state="toggled ? 'open' : 'closed'"
                    class="flex w-full items-center gap-2 overflow-hidden rounded-md p-2 text-left text-sm outline-none ring-sidebar-ring transition-[width,height,padding] hover:bg-sidebar-accent hover:text-sidebar-accent-foreground focus-visible:ring-2 active:bg-sidebar-accent active:text-sidebar-accent-foreground disabled:pointer-events-none disabled:opacity-50 group-data-[collapsible=icon]:!size-8 group-data-[collapsible=icon]:!p-2 h-12"
                >
                    {{-- Brand Logo --}}
                    <div class="flex aspect-square size-8 items-center justify-center rounded-md bg-sidebar-primary text-sidebar-primary-foreground">
                        @if($brandLogo)
                            <img src="{{ $brandLogo }}" alt="{{ $brandName }}" class="size-4 object-contain" />
                        @else
                            <span class="text-xs font-semibold">{{ $initials }}</span>
                        @endif
                    </div>

                    {{-- Brand Name & Team --}}
                    <div class="grid flex-1 text-left text-sm leading-tight">
                        <span class="truncate font-medium">{{ $brandName }}</span>
                        @if($currentTeam)
                            <span class="truncate text-xs text-sidebar-foreground/70">{{ $currentTeam['name'] ?? '' }}</span>
                        @endif
                    </div>

                    {{-- Chevron --}}
                    <svg class="ml-auto size-4 shrink-0 text-sidebar-foreground/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                    </svg>
                </button>

                {{-- Team Switcher Dropdown Menu --}}
                <x-accelade::transition
                    enter="transition ease-out duration-100"
                    enter-start="opacity-0 scale-95"
                    enter-end="opacity-100 scale-100"
                    leave="transition ease-in duration-75"
                    leave-start="opacity-100 scale-100"
                    leave-end="opacity-0 scale-95"
                >
                    <div
                        a-show="toggled"
                        @click.outside="$set('toggled', false)"
                        class="absolute left-2 right-2 top-full z-50 mt-1 min-w-56 rounded-lg border border-sidebar-border bg-sidebar p-1 shadow-lg"
                    >
                        @foreach($teams as $team)
                            <a
                                href="{{ $team['url'] ?? '#' }}"
                                class="flex items-center gap-2 rounded-sm px-2 py-1.5 text-sm transition-colors hover:bg-sidebar-accent hover:text-sidebar-accent-foreground"
                            >
                                <div class="flex size-6 items-center justify-center rounded bg-sidebar-primary text-sidebar-primary-foreground">
                                    <span class="text-xs font-medium">{{ substr($team['name'] ?? '', 0, 2) }}</span>
                                </div>
                                <span class="truncate">{{ $team['name'] ?? '' }}</span>
                                @if(($currentTeam['id'] ?? null) === ($team['id'] ?? null))
                                    <svg class="ml-auto size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </x-accelade::transition>
            </x-accelade::toggle>
        @else
            {{-- Simple Brand Link (No Team Switcher) --}}
            <x-navigation::sidebar.menu-button
                :href="$dashboardUrl"
                size="lg"
                class="flex w-full items-center gap-2 overflow-hidden rounded-md p-2 text-left text-sm outline-none ring-sidebar-ring transition-[width,height,padding] hover:bg-sidebar-accent hover:text-sidebar-accent-foreground focus-visible:ring-2 active:bg-sidebar-accent active:text-sidebar-accent-foreground disabled:pointer-events-none disabled:opacity-50 group-data-[collapsible=icon]:!size-8 group-data-[collapsible=icon]:!p-2 [&>span:last-child]:truncate [&>svg]:size-4 [&>svg]:shrink-0 h-12"
            >
                {{-- Brand Logo --}}
                <div class="flex aspect-square size-8 items-center justify-center rounded-md bg-sidebar-primary text-sidebar-primary-foreground">
                    @if($brandLogo)
                        <img src="{{ $brandLogo }}" alt="{{ $brandName }}" class="size-4 object-contain" />
                    @else
                        <span class="text-xs font-semibold">{{ $initials }}</span>
                    @endif
                </div>

                {{-- Brand Name --}}
                <div class="grid flex-1 text-left text-sm leading-tight">
                    <span class="truncate font-medium">{{ $brandName }}</span>
                </div>
            </x-navigation::sidebar.menu-button>
        @endif
    </x-navigation::sidebar.menu-item>
</x-navigation::sidebar.menu>
