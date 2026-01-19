@props([
    'label',
    'href' => null,
    'route' => null,
    'routeParams' => [],
    'icon' => null,
    'activeIcon' => null,
    'badge' => null,
    'badgeColor' => null,
    'external' => false,
])

@php
    $url = $href ?? ($route ? route($route, $routeParams) : null);
    $isActive = $url && (request()->fullUrlIs($url . '*') || request()->fullUrlIs($url));
    $currentIcon = $isActive ? ($activeIcon ?? $icon) : $icon;

    $badgeColors = [
        'primary' => 'bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300',
        'success' => 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
        'warning' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300',
        'danger' => 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
        'info' => 'bg-cyan-100 text-cyan-700 dark:bg-cyan-900 dark:text-cyan-300',
        'gray' => 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
    ];
@endphp

<x-accelade::link
    :href="$url"
    :external="$external"
    @class([
        'group flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors',
        'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white' => $isActive,
        'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50' => !$isActive,
    ])
>
    {{-- Icon --}}
    @if($currentIcon)
        <span @class([
            'flex-shrink-0 w-5 h-5',
            'text-gray-900 dark:text-white' => $isActive,
            'text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300' => !$isActive,
        ])>
            <x-dynamic-component :component="$currentIcon" class="w-5 h-5" />
        </span>
    @endif

    {{-- Label --}}
    <span x-show="!sidebarCollapsed" class="flex-1 truncate">
        {{ $label }}
    </span>

    {{-- Badge --}}
    @if($badge)
        <span
            x-show="!sidebarCollapsed"
            @class([
                'inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium',
                $badgeColors[$badgeColor ?? 'gray'],
            ])
        >
            {{ $badge }}
        </span>
    @endif
</x-accelade::link>
