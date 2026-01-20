@php
    $brandName = $panel?->getBrandName() ?? config('app.name', 'Laravel');
    $year = date('Y');
@endphp

<footer class="border-t border-border px-4 py-3">
    <div class="flex items-center justify-between text-xs text-muted-foreground">
        <p>&copy; {{ $year }} {{ $brandName }}. All rights reserved.</p>
        @stack('footer-content')
    </div>
</footer>
