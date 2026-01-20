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
    $user = auth($panel?->getAuthGuard())->user();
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

    {{-- Fonts - Inter for Laravel Starter Kit look --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    {{-- Laravel Starter Kit inspired CSS Variables --}}
    <style>
        :root {
            /* Sidebar dimensions */
            --sidebar-width: {{ $themeConfig['sidebar-width'] ?? '16rem' }};
            --sidebar-width-icon: {{ $themeConfig['sidebar-collapsed-width'] ?? '3rem' }};
            --sidebar-width-mobile: {{ $themeConfig['sidebar-mobile-width'] ?? '18rem' }};
            --header-height: {{ $themeConfig['header-height'] ?? '3.5rem' }};
            --radius: {{ $themeConfig['radius'] ?? '0.5rem' }};

            /* Light theme colors */
            --background: 248 250 252;
            --foreground: 15 23 42;
            --card: 255 255 255;
            --card-foreground: 15 23 42;
            --popover: 255 255 255;
            --popover-foreground: 15 23 42;
            --primary: 15 23 42;
            --primary-foreground: 248 250 252;
            --secondary: 241 245 249;
            --secondary-foreground: 15 23 42;
            --muted: 241 245 249;
            --muted-foreground: 100 116 139;
            --accent: 241 245 249;
            --accent-foreground: 15 23 42;
            --destructive: 239 68 68;
            --destructive-foreground: 248 250 252;
            --border: 226 232 240;
            --input: 226 232 240;
            --ring: 15 23 42;

            /* Sidebar specific */
            --sidebar-background: 255 255 255;
            --sidebar-foreground: 15 23 42;
            --sidebar-border: 226 232 240;
            --sidebar-primary: 15 23 42;
            --sidebar-primary-foreground: 248 250 252;
            --sidebar-accent: 241 245 249;
            --sidebar-accent-foreground: 15 23 42;
            --sidebar-ring: 15 23 42;
        }

        .dark {
            --background: 2 8 23;
            --foreground: 248 250 252;
            --card: 15 23 42;
            --card-foreground: 248 250 252;
            --popover: 15 23 42;
            --popover-foreground: 248 250 252;
            --primary: 248 250 252;
            --primary-foreground: 15 23 42;
            --secondary: 30 41 59;
            --secondary-foreground: 248 250 252;
            --muted: 30 41 59;
            --muted-foreground: 148 163 184;
            --accent: 30 41 59;
            --accent-foreground: 248 250 252;
            --destructive: 127 29 29;
            --destructive-foreground: 248 250 252;
            --border: 30 41 59;
            --input: 30 41 59;
            --ring: 203 213 225;

            /* Sidebar specific - dark */
            --sidebar-background: 15 23 42;
            --sidebar-foreground: 248 250 252;
            --sidebar-border: 30 41 59;
            --sidebar-primary: 248 250 252;
            --sidebar-primary-foreground: 15 23 42;
            --sidebar-accent: 30 41 59;
            --sidebar-accent-foreground: 248 250 252;
            --sidebar-ring: 203 213 225;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Panel Styles --}}
    @panelStyles

    {{-- Accelade Styles --}}
    @if(class_exists(\Accelade\Accelade\AcceladeServiceProvider::class))
        @acceladeStyles
    @endif

    @stack('styles')
</head>
<body class="min-h-full font-sans antialiased bg-background text-foreground">
    {{-- Dark Mode Handler --}}
    <x-accelade::data
        :default="['darkMode' => false]"
        store="appearance"
        persist="darkMode"
    >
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

        {{-- Sidebar Provider with Layout - Laravel Starter Kit structure --}}
        <x-navigation::sidebar.provider
            :default-open="true"
            class="flex min-h-svh w-full bg-sidebar"
            style="--sidebar-width: {{ $themeConfig['sidebar-width'] ?? '16rem' }}; --sidebar-width-icon: {{ $themeConfig['sidebar-collapsed-width'] ?? '3rem' }}; --sidebar-width-mobile: {{ $themeConfig['sidebar-mobile-width'] ?? '18rem' }};"
        >
            @if($hasSidebar)
                {{-- Sidebar with Inset Variant (Laravel Starter Kit style) --}}
                <x-navigation::sidebar.sidebar
                    collapsible="icon"
                    variant="inset"
                    mobile-class="w-[var(--sidebar-width-mobile)] bg-sidebar text-sidebar-foreground"
                    desktop-class="bg-transparent"
                >
                    {{-- Inner Sidebar Container with border and shadow --}}
                    <div class="flex h-full w-full flex-col bg-sidebar text-sidebar-foreground">
                        {{-- Sidebar Header --}}
                        <x-navigation::sidebar.header class="flex flex-col gap-2 p-2">
                            @include('panel::themes.rake.partials.sidebar-header', ['panel' => $panel])
                        </x-navigation::sidebar.header>

                        {{-- Sidebar Content (Navigation) --}}
                        <x-navigation::sidebar.content class="flex min-h-0 flex-1 flex-col gap-2 overflow-auto group-data-[collapsible=icon]:overflow-hidden">
                            @include('panel::themes.rake.partials.nav-main', ['panel' => $panel])
                        </x-navigation::sidebar.content>

                        {{-- Sidebar Footer --}}
                        <x-navigation::sidebar.footer class="flex flex-col gap-2 p-2 mt-auto">
                            @include('panel::themes.rake.partials.nav-user', ['user' => $user, 'panel' => $panel])
                        </x-navigation::sidebar.footer>
                    </div>
                </x-navigation::sidebar.sidebar>
            @endif

            {{-- Main Content Area (Inset) --}}
            <x-navigation::sidebar.inset class="relative flex min-h-svh flex-1 flex-col bg-background peer-data-[variant=inset]:min-h-[calc(100svh-theme(spacing.4))] md:peer-data-[variant=inset]:m-2 md:peer-data-[variant=inset]:ml-0 md:peer-data-[variant=inset]:rounded-xl md:peer-data-[variant=inset]:shadow-sm md:peer-data-[variant=inset]:ring-1 md:peer-data-[variant=inset]:ring-border">
                {{-- Header --}}
                @if($hasHeader)
                    @include('panel::themes.rake.partials.header', ['title' => $title, 'panel' => $panel])
                @endif

                {{-- Page Content --}}
                <main class="flex-1 p-4 lg:p-6">
                    {{ $slot }}
                </main>

                {{-- Footer --}}
                @if($hasFooter)
                    @include('panel::themes.rake.partials.footer', ['panel' => $panel])
                @endif
            </x-navigation::sidebar.inset>
        </x-navigation::sidebar.provider>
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
