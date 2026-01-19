@props([
    'src' => null,
    'alt' => null,
    'size' => 'md',
    'circular' => true,
    'fallback' => null,
])

@php
    $sizeClasses = [
        'xs' => 'w-6 h-6 text-xs',
        'sm' => 'w-8 h-8 text-sm',
        'md' => 'w-10 h-10 text-sm',
        'lg' => 'w-12 h-12 text-base',
        'xl' => 'w-16 h-16 text-lg',
        '2xl' => 'w-20 h-20 text-xl',
    ];

    $initials = $fallback;
    if (!$initials && $alt) {
        $words = explode(' ', trim($alt));
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_strtoupper(mb_substr($word, 0, 1));
        }
    }

    $classes = implode(' ', [
        'inline-flex items-center justify-center overflow-hidden bg-gray-200 dark:bg-gray-700',
        $sizeClasses[$size] ?? $sizeClasses['md'],
        $circular ? 'rounded-full' : 'rounded-lg',
    ]);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if($src)
        <img
            src="{{ $src }}"
            alt="{{ $alt }}"
            class="w-full h-full object-cover"
        >
    @elseif($initials)
        <span class="font-medium text-gray-600 dark:text-gray-300">
            {{ $initials }}
        </span>
    @else
        <svg class="w-1/2 h-1/2 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
            <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
        </svg>
    @endif
</span>
