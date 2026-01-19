@props([
    'placeholder' => 'Search...',
    'debounce' => 300,
    'minCharacters' => 2,
])

<div
    x-data="{
        open: false,
        query: '',
        results: [],
        loading: false,
        selectedIndex: -1,
        search() {
            if (this.query.length < {{ $minCharacters }}) {
                this.results = [];
                this.open = false;
                return;
            }

            this.loading = true;
            this.open = true;

            // Replace with actual search endpoint
            fetch(`/panel/search?q=${encodeURIComponent(this.query)}`)
                .then(response => response.json())
                .then(data => {
                    this.results = data.results || [];
                    this.loading = false;
                    this.selectedIndex = -1;
                })
                .catch(() => {
                    this.results = [];
                    this.loading = false;
                });
        },
        close() {
            this.open = false;
            this.query = '';
            this.results = [];
            this.selectedIndex = -1;
        },
        navigate(e) {
            if (!this.open) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                this.selectedIndex = Math.min(this.selectedIndex + 1, this.results.length - 1);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                this.selectedIndex = Math.max(this.selectedIndex - 1, -1);
            } else if (e.key === 'Enter' && this.selectedIndex >= 0) {
                e.preventDefault();
                window.location.href = this.results[this.selectedIndex].url;
            } else if (e.key === 'Escape') {
                this.close();
            }
        }
    }"
    @keydown.window.cmd.k.prevent="$refs.searchInput.focus()"
    @keydown.window.ctrl.k.prevent="$refs.searchInput.focus()"
    class="relative"
>
    {{-- Search Input --}}
    <div class="relative">
        <input
            x-ref="searchInput"
            x-model.debounce.{{ $debounce }}ms="query"
            @input="search()"
            @focus="query.length >= {{ $minCharacters }} && (open = true)"
            @keydown="navigate($event)"
            @click.outside="open = false"
            type="text"
            placeholder="{{ $placeholder }}"
            class="w-48 md:w-64 pl-9 pr-4 py-2 text-sm bg-gray-100 dark:bg-gray-700 border-0 rounded-lg placeholder-gray-500 dark:placeholder-gray-400 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 transition-all"
        >
        <svg
            class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>

        {{-- Keyboard Shortcut Badge --}}
        <kbd class="hidden md:inline-flex absolute right-3 top-1/2 -translate-y-1/2 items-center gap-0.5 px-1.5 py-0.5 text-xs text-gray-400 bg-gray-200 dark:bg-gray-600 rounded">
            <span class="text-xs">⌘</span>K
        </kbd>
    </div>

    {{-- Results Dropdown --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute left-0 right-0 md:right-auto md:w-96 mt-2 bg-white dark:bg-gray-800 rounded-lg shadow-lg ring-1 ring-black/5 dark:ring-white/10 overflow-hidden z-50"
    >
        {{-- Loading State --}}
        <div x-show="loading" class="p-4 text-center">
            <svg class="animate-spin w-5 h-5 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>

        {{-- Results --}}
        <div x-show="!loading && results.length > 0" class="max-h-80 overflow-y-auto">
            <template x-for="(result, index) in results" :key="result.id || index">
                <a
                    :href="result.url"
                    :class="{
                        'bg-gray-100 dark:bg-gray-700': selectedIndex === index
                    }"
                    class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
                    @mouseenter="selectedIndex = index"
                >
                    <span
                        x-show="result.icon"
                        class="flex-shrink-0 w-8 h-8 flex items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400"
                        x-html="result.icon"
                    ></span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate" x-text="result.title"></p>
                        <p x-show="result.description" class="text-xs text-gray-500 dark:text-gray-400 truncate" x-text="result.description"></p>
                    </div>
                    <span x-show="result.type" class="text-xs text-gray-400 dark:text-gray-500" x-text="result.type"></span>
                </a>
            </template>
        </div>

        {{-- No Results --}}
        <div x-show="!loading && query.length >= {{ $minCharacters }} && results.length === 0" class="p-4 text-center text-sm text-gray-500 dark:text-gray-400">
            No results found for "<span x-text="query"></span>"
        </div>
    </div>
</div>
