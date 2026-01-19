@props([
    'color' => 'gray',
    'size' => 'md',
    'icon' => null,
    'outlined' => false,
])

@php
    $baseClasses = 'inline-flex items-center gap-1 font-medium rounded-full';

    $sizeClasses = [
        'xs' => 'px-1.5 py-0.5 text-xs',
        'sm' => 'px-2 py-0.5 text-xs',
        'md' => 'px-2.5 py-0.5 text-sm',
        'lg' => 'px-3 py-1 text-sm',
    ];

    $colorClasses = [
        'gray' => $outlined
            ? 'border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300'
            : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300',
        'primary' => $outlined
            ? 'border border-blue-300 dark:border-blue-600 text-blue-700 dark:text-blue-300'
            : 'bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300',
        'success' => $outlined
            ? 'border border-green-300 dark:border-green-600 text-green-700 dark:text-green-300'
            : 'bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300',
        'warning' => $outlined
            ? 'border border-yellow-300 dark:border-yellow-600 text-yellow-700 dark:text-yellow-300'
            : 'bg-yellow-100 dark:bg-yellow-900 text-yellow-700 dark:text-yellow-300',
        'danger' => $outlined
            ? 'border border-red-300 dark:border-red-600 text-red-700 dark:text-red-300'
            : 'bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300',
        'info' => $outlined
            ? 'border border-cyan-300 dark:border-cyan-600 text-cyan-700 dark:text-cyan-300'
            : 'bg-cyan-100 dark:bg-cyan-900 text-cyan-700 dark:text-cyan-300',
    ];

    $iconSizes = [
        'xs' => 'w-3 h-3',
        'sm' => 'w-3 h-3',
        'md' => 'w-4 h-4',
        'lg' => 'w-4 h-4',
    ];

    $classes = implode(' ', [
        $baseClasses,
        $sizeClasses[$size] ?? $sizeClasses['md'],
        $colorClasses[$color] ?? $colorClasses['gray'],
    ]);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if($icon)
        <x-dynamic-component :component="$icon" class="{{ $iconSizes[$size] }}" />
    @endif
    {{ $slot }}
</span>
