@props([
    'title' => null,
    'description' => null,
    'collapsible' => false,
    'collapsed' => false,
])

<div
    @if($collapsible) x-data="{ open: {{ $collapsed ? 'false' : 'true' }} }" @endif
    {{ $attributes->merge(['class' => 'bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden']) }}
>
    {{-- Card Header --}}
    @if($title || isset($header))
        <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700">
            @if(isset($header))
                {{ $header }}
            @else
                <div class="flex items-center justify-between">
                    <div>
                        @if($title)
                            <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                                {{ $title }}
                            </h3>
                        @endif
                        @if($description)
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                {{ $description }}
                            </p>
                        @endif
                    </div>

                    @if($collapsible)
                        <button
                            @click="open = !open"
                            class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
                        >
                            <svg
                                :class="{ 'rotate-180': !open }"
                                class="w-5 h-5 transition-transform"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    @endif

                    @if(isset($actions))
                        <div class="flex items-center gap-2">
                            {{ $actions }}
                        </div>
                    @endif
                </div>
            @endif
        </div>
    @endif

    {{-- Card Content --}}
    <div
        @if($collapsible)
            x-show="open"
            x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
        @endif
        class="px-4 py-4"
    >
        {{ $slot }}
    </div>

    {{-- Card Footer --}}
    @if(isset($footer))
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
            {{ $footer }}
        </div>
    @endif
</div>
