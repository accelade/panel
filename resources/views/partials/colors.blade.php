@php
    $colors = $panel?->getColors() ?? [];
    $darkColors = $panel?->getTheme()->getDarkColors() ?? [];
@endphp

@if(count($colors) > 0)
<style>
    :root {
        @foreach($colors as $name => $value)
        --color-{{ $name }}: {{ $value }};
        @endforeach
    }

    @if(count($darkColors) > 0)
    .dark {
        @foreach($darkColors as $name => $value)
        --color-{{ $name }}: {{ $value }};
        @endforeach
    }
    @endif
</style>
@endif
