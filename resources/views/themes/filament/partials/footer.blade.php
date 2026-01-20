{{-- Filament v4-style Footer --}}
<footer class="flex items-center justify-between px-4 py-4 lg:px-8">
    <p class="text-sm" style="color: var(--fi-text-muted);">
        &copy; {{ date('Y') }} {{ $panel?->getBrandName() ?? config('app.name', 'Laravel') }}. All rights reserved.
    </p>

    <div class="flex items-center gap-4">
        <a
            href="https://github.com"
            target="_blank"
            rel="noopener noreferrer"
            class="text-sm transition-colors"
            style="color: var(--fi-text-muted);"
            onmouseover="this.style.color='var(--fi-text)'"
            onmouseout="this.style.color='var(--fi-text-muted)'"
        >
            GitHub
        </a>
        <a
            href="#"
            class="text-sm transition-colors"
            style="color: var(--fi-text-muted);"
            onmouseover="this.style.color='var(--fi-text)'"
            onmouseout="this.style.color='var(--fi-text-muted)'"
        >
            Documentation
        </a>
    </div>
</footer>
