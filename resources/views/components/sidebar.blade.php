@props([
    'collapsible' => true,
    'collapsed' => false,
])

{{-- Mobile Sidebar Overlay --}}
<div
    x-show="sidebarOpen"
    x-transition:enter="transition-opacity ease-linear duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-linear duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-40 bg-gray-900/50 lg:hidden"
    @click="sidebarOpen = false"
></div>

{{-- Sidebar --}}
<aside
    :class="{
        'translate-x-0': sidebarOpen,
        '-translate-x-full lg:translate-x-0': !sidebarOpen,
        'lg:w-64': !sidebarCollapsed,
        'lg:w-16': sidebarCollapsed
    }"
    class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 transform transition-all duration-200 ease-in-out lg:relative lg:translate-x-0"
>
    <div class="flex flex-col h-full">
        {{-- Logo/Brand --}}
        <div class="flex items-center justify-between h-16 px-4 border-b border-gray-200 dark:border-gray-700">
            <x-accelade::link
                href="{{ $panel?->getHomeRoute() ? route($panel->getHomeRoute()) : url('/') }}"
                class="flex items-center gap-2"
            >
                @if($panel?->getBrandLogo())
                    <img
                        src="{{ $panel->getBrandLogo() }}"
                        alt="{{ $panel->getBrandName() }}"
                        class="h-8 w-auto dark:hidden"
                    >
                    @if($panel->getBrandLogoDark())
                        <img
                            src="{{ $panel->getBrandLogoDark() }}"
                            alt="{{ $panel->getBrandName() }}"
                            class="h-8 w-auto hidden dark:block"
                        >
                    @endif
                @else
                    <span
                        x-show="!sidebarCollapsed"
                        class="text-lg font-semibold text-gray-900 dark:text-white"
                    >
                        {{ $panel?->getBrandName() ?? config('app.name') }}
                    </span>
                @endif
            </x-accelade::link>

            {{-- Collapse Button (Desktop) --}}
            @if($collapsible)
                <button
                    x-show="window.innerWidth >= 1024"
                    @click="sidebarCollapsed = !sidebarCollapsed"
                    class="hidden lg:flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
                >
                    <svg
                        :class="{ 'rotate-180': sidebarCollapsed }"
                        class="w-5 h-5 transition-transform"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                    </svg>
                </button>
            @endif

            {{-- Close Button (Mobile) --}}
            <button
                @click="sidebarOpen = false"
                class="lg:hidden flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            @foreach($navigation as $item)
                @if($item instanceof \Accelade\Panel\Navigation\NavigationGroup)
                    <x-panel::nav-group
                        :label="$item->getLabel()"
                        :icon="$item->getIcon()"
                        :collapsible="$item->isCollapsible()"
                        :collapsed="$item->isCollapsed() && !$item->hasActiveItem()"
                    >
                        @foreach($item->getItems() as $navItem)
                            <x-panel::nav-item
                                :label="$navItem->getLabel()"
                                :href="$navItem->getUrl()"
                                :icon="$navItem->getIcon()"
                                :active-icon="$navItem->getActiveIcon()"
                                :badge="$navItem->getBadge()"
                                :badge-color="$navItem->getBadgeColor()"
                                :external="$navItem->shouldOpenInNewTab()"
                            />
                        @endforeach
                    </x-panel::nav-group>
                @elseif($item instanceof \Accelade\Panel\Navigation\NavigationItem)
                    <x-panel::nav-item
                        :label="$item->getLabel()"
                        :href="$item->getUrl()"
                        :icon="$item->getIcon()"
                        :active-icon="$item->getActiveIcon()"
                        :badge="$item->getBadge()"
                        :badge-color="$item->getBadgeColor()"
                        :external="$item->shouldOpenInNewTab()"
                    />
                @endif
            @endforeach
        </nav>

        {{-- Sidebar Footer --}}
        {{ $footer ?? '' }}
    </div>
</aside>
