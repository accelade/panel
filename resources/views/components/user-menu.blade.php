@php
    $user = auth()->user();
    $userName = $user?->name ?? 'Guest';
    $userEmail = $user?->email ?? '';
    $userAvatar = $user?->avatar ?? null;
@endphp

<div x-data="{ open: false }" class="relative">
    {{-- Trigger --}}
    <button
        @click="open = !open"
        class="flex items-center gap-2 p-1 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
    >
        <x-panel::avatar
            :src="$userAvatar"
            :alt="$userName"
            size="sm"
        />
        <span class="hidden sm:block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ $userName }}
        </span>
        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    {{-- Dropdown --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.outside="open = false"
        class="absolute right-0 mt-2 w-56 origin-top-right bg-white dark:bg-gray-800 rounded-lg shadow-lg ring-1 ring-black/5 dark:ring-white/10 divide-y divide-gray-100 dark:divide-gray-700 z-50"
    >
        {{-- User Info --}}
        <div class="px-4 py-3">
            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                {{ $userName }}
            </p>
            @if($userEmail)
                <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                    {{ $userEmail }}
                </p>
            @endif
        </div>

        {{-- Menu Items --}}
        @if(!empty($items))
            <div class="py-1">
                @foreach($items as $item)
                    <x-accelade::link
                        :href="$item->getUrl()"
                        class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
                    >
                        @if($item->getIcon())
                            <x-dynamic-component :component="$item->getIcon()" class="w-4 h-4" />
                        @endif
                        {{ $item->getLabel() }}
                    </x-accelade::link>
                @endforeach
            </div>
        @endif

        {{-- Logout --}}
        <div class="py-1">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="flex items-center gap-2 w-full px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    {{ __('Log Out') }}
                </button>
            </form>
        </div>
    </div>
</div>
