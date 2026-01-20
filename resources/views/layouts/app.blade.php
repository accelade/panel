@props([
    'title' => null,
    'hasHeader' => true,
    'hasSidebar' => true,
    'hasFooter' => true,
])

@php
    $panelManager = app()->bound('accelade.panel') ? app('accelade.panel') : null;
    $panel = $panelManager?->getCurrent();
    $theme = $panel?->getTheme();
    $themeConfig = $theme?->getThemeConfig() ?? [];
@endphp

<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    class="h-full"
>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title . ' - ' : '' }}{{ $panel?->getBrandName() ?? config('app.name', 'Laravel') }}</title>

    @if($panel?->getFavicon())
        <link rel="icon" href="{{ $panel->getFavicon() }}">
    @endif

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    {{-- Theme CSS Variables --}}
    <style>
        :root {
            --panel-sidebar-width: {{ $themeConfig['sidebar-width'] ?? '16rem' }};
            --panel-sidebar-collapsed-width: {{ $themeConfig['sidebar-collapsed-width'] ?? '4rem' }};
            --panel-header-height: {{ $themeConfig['header-height'] ?? '4rem' }};
            --panel-radius: {{ $themeConfig['radius'] ?? '0.5rem' }};
        }
    </style>

    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}

    {{-- Panel Styles --}}
    @panelStyles

    {{-- Accelade Styles --}}
    @if(class_exists(\Accelade\Accelade\AcceladeServiceProvider::class))
        @acceladeStyles
    @endif

    @stack('styles')
</head>
<body class="min-h-full font-sans antialiased bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100">
    {{-- Panel Data Store --}}
    <x-accelade::data
        :default="[
            'darkMode' => false,
            'sidebarOpen' => false,
            'sidebarCollapsed' => false,
            'searchOpen' => false,
            'userMenuOpen' => false,
        ]"
        store="panel"
        persist="darkMode,sidebarCollapsed"
    >
        {{-- Dark Mode Handler --}}
        <x-accelade::script>
            // Initialize dark mode from localStorage or system preference
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const isDark = savedTheme === 'dark' || (!savedTheme && prefersDark);

            if (isDark) {
                document.documentElement.classList.add('dark');
                $set('darkMode', true);
            }

            // Watch for dark mode changes
            $watch('darkMode', (value) => {
                if (value) {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                }
            });
        </x-accelade::script>

        <div class="min-h-screen flex">
            {{-- Sidebar --}}
            @if($hasSidebar)
                <x-panel::sidebar />
            @endif

            {{-- Main Content Area --}}
            <div
                class="flex-1 flex flex-col min-h-screen transition-all duration-300"
                a-class="{
                    'lg:pl-[var(--panel-sidebar-width)]': {{ $hasSidebar ? 'true' : 'false' }} && !sidebarCollapsed,
                    'lg:pl-[var(--panel-sidebar-collapsed-width)]': {{ $hasSidebar ? 'true' : 'false' }} && sidebarCollapsed
                }"
            >
                {{-- Header --}}
                @if($hasHeader)
                    <x-panel::header :title="$title" />
                @endif

                {{-- Page Content --}}
                <main class="flex-1 p-4 lg:p-6">
                    {{ $slot }}
                </main>

                {{-- Footer --}}
                @if($hasFooter)
                    <x-panel::footer />
                @endif
            </div>
        </div>

        {{-- Mobile Sidebar Overlay --}}
        @if($hasSidebar)
            <div
                a-show="sidebarOpen"
                @click="$set('sidebarOpen', false)"
                class="fixed inset-0 z-40 bg-gray-900/50 lg:hidden"
            ></div>
        @endif
    </x-accelade::data>

    {{-- Notifications --}}
    @if(class_exists(\Accelade\Accelade\AcceladeServiceProvider::class))
        <x-accelade::notifications position="top-right" />
    @endif

    {{-- Accelade Scripts --}}
    @if(class_exists(\Accelade\Accelade\AcceladeServiceProvider::class))
        @acceladeScripts
    @endif

    {{-- Panel Scripts --}}
    @panelScripts

    @stack('scripts')
</body>
</html>
