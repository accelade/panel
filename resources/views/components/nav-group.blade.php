@props([
    'label',
    'icon' => null,
    'collapsible' => true,
    'collapsed' => false,
])

<div
    x-data="{ open: {{ $collapsed ? 'false' : 'true' }} }"
    class="space-y-1"
>
    {{-- Group Header --}}
    @if($collapsible)
        <button
            @click="open = !open"
            class="w-full flex items-center gap-3 px-3 py-2 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 transition-colors"
        >
            @if($icon)
                <span class="flex-shrink-0 w-4 h-4">
                    <x-dynamic-component :component="$icon" class="w-4 h-4" />
                </span>
            @endif
            <span x-show="!sidebarCollapsed" class="flex-1 text-left truncate">
                {{ $label }}
            </span>
            <svg
                x-show="!sidebarCollapsed"
                :class="{ 'rotate-90': open }"
                class="w-4 h-4 transition-transform"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>
    @else
        <div class="flex items-center gap-3 px-3 py-2 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
            @if($icon)
                <span class="flex-shrink-0 w-4 h-4">
                    <x-dynamic-component :component="$icon" class="w-4 h-4" />
                </span>
            @endif
            <span x-show="!sidebarCollapsed" class="flex-1 truncate">
                {{ $label }}
            </span>
        </div>
    @endif

    {{-- Group Items --}}
    <div
        x-show="open || sidebarCollapsed"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        class="space-y-1"
        :class="{ 'ml-4': !sidebarCollapsed }"
    >
        {{ $slot }}
    </div>
</div>
