@props([
    'title' => null,
    'hasHeader' => true,
    'hasSidebar' => true,
    'hasFooter' => true,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title . ' - ' : '' }}{{ $panel?->getBrandName() ?? config('app.name') }}</title>

    @if($panel?->getFavicon())
        <link rel="icon" href="{{ $panel->getFavicon() }}">
    @endif

    {{-- Panel Colors --}}
    <style>
        :root {
            @foreach($panel?->getColors() ?? [] as $name => $value)
                @if(is_array($value))
                    @foreach($value as $shade => $color)
                        --panel-{{ $name }}-{{ $shade }}: {{ $color }};
                    @endforeach
                @else
                    --panel-{{ $name }}: {{ $value }};
                @endif
            @endforeach
        }
    </style>

    {{ $styles ?? '' }}
</head>
<body class="h-full bg-gray-50 dark:bg-gray-900 antialiased">
    <div
        class="min-h-screen flex"
        x-data="{
            sidebarOpen: false,
            sidebarCollapsed: {{ $panel?->isSidebarCollapsibleOnDesktop() ? 'false' : 'true' }}
        }"
    >
        {{-- Sidebar --}}
        @if($hasSidebar)
            <x-panel::sidebar />
        @endif

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Header --}}
            @if($hasHeader)
                <x-panel::header />
            @endif

            {{-- Page Content --}}
            <main class="flex-1 p-6">
                {{ $slot }}
            </main>

            {{-- Footer --}}
            @if($hasFooter)
                <footer class="border-t border-gray-200 dark:border-gray-700 px-6 py-4">
                    <div class="text-sm text-gray-500 dark:text-gray-400">
                        {{ $footer ?? '© ' . date('Y') . ' ' . ($panel?->getBrandName() ?? config('app.name')) }}
                    </div>
                </footer>
            @endif
        </div>
    </div>

    {{ $scripts ?? '' }}
</body>
</html>
