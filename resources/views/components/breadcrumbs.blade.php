@props([
    'items' => [],
    'separator' => null,
])

<nav aria-label="Breadcrumb">
    <ol class="flex items-center gap-2 text-sm">
        @foreach($items as $index => $item)
            <li class="flex items-center gap-2">
                @if($index > 0)
                    @if($separator)
                        <span class="text-gray-400 dark:text-gray-500">{{ $separator }}</span>
                    @else
                        <svg class="w-4 h-4 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    @endif
                @endif

                @if(isset($item['url']) && $index < count($items) - 1)
                    <x-accelade::link
                        :href="$item['url']"
                        class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 transition-colors"
                    >
                        @if(isset($item['icon']))
                            <x-dynamic-component :component="$item['icon']" class="w-4 h-4 mr-1" />
                        @endif
                        {{ $item['label'] }}
                    </x-accelade::link>
                @else
                    <span class="text-gray-900 dark:text-white font-medium">
                        @if(isset($item['icon']))
                            <x-dynamic-component :component="$item['icon']" class="w-4 h-4 mr-1" />
                        @endif
                        {{ $item['label'] }}
                    </span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
