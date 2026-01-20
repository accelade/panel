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

    {{-- Fonts - Inter for body, DM Sans for headings --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    {{-- Filament v4 Theme CSS Variables - Matches Official FilamentPHP --}}
    <style>
        :root {
            /* Layout dimensions */
            --sidebar-width: {{ $themeConfig['sidebar-width'] ?? '16rem' }};
            --sidebar-width-icon: {{ $themeConfig['sidebar-collapsed-width'] ?? '4rem' }};
            --sidebar-width-mobile: {{ $themeConfig['sidebar-mobile-width'] ?? '18rem' }};
            --header-height: {{ $themeConfig['header-height'] ?? '4rem' }};
            --radius: {{ $themeConfig['radius'] ?? '0.5rem' }};

            /* ===== LIGHT MODE - FilamentPHP v4 Colors ===== */
            /* Main background */
            --fi-body-bg: #f9fafb;

            /* Sidebar */
            --fi-sidebar-bg: #ffffff;
            --fi-sidebar-border: #e5e7eb;
            --fi-sidebar-item-label: #374151;
            --fi-sidebar-item-icon: #9ca3af;
            --fi-sidebar-item-hover-bg: #f3f4f6;
            --fi-sidebar-item-active-bg: rgba(245, 158, 11, 0.1);
            --fi-sidebar-item-active-label: #92400e;
            --fi-sidebar-item-active-icon: #f59e0b;
            --fi-sidebar-group-label: #6b7280;

            /* Header */
            --fi-header-bg: #ffffff;
            --fi-header-border: #e5e7eb;

            /* Cards */
            --fi-card-bg: #ffffff;
            --fi-card-border: #e5e7eb;
            --fi-card-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);

            /* Typography */
            --fi-text: #111827;
            --fi-text-muted: #6b7280;
            --fi-text-subtle: #9ca3af;

            /* Brand/Primary */
            --fi-primary: #f59e0b;
            --fi-primary-hover: #d97706;
            --fi-primary-text: #ffffff;
            --fi-primary-50: #fffbeb;
            --fi-primary-600: #d97706;

            /* Semantic colors */
            --fi-success: #10b981;
            --fi-success-bg: rgba(16, 185, 129, 0.1);
            --fi-danger: #ef4444;
            --fi-danger-bg: rgba(239, 68, 68, 0.1);
            --fi-warning: #f59e0b;
            --fi-info: #3b82f6;

            /* Input fields */
            --fi-input-bg: #ffffff;
            --fi-input-border: #d1d5db;
            --fi-input-focus-border: #f59e0b;
            --fi-input-focus-ring: rgba(245, 158, 11, 0.2);

            /* Badges */
            --fi-badge-primary-bg: rgba(245, 158, 11, 0.1);
            --fi-badge-primary-text: #92400e;
            --fi-badge-gray-bg: #f3f4f6;
            --fi-badge-gray-text: #374151;

            /* Map to Navigation package variables */
            --nav-sidebar-width: var(--sidebar-width);
            --nav-sidebar-width-icon: var(--sidebar-width-icon);
            --nav-sidebar-width-mobile: var(--sidebar-width-mobile);
            --nav-sidebar-bg: var(--fi-sidebar-bg);
            --nav-sidebar-border: var(--fi-sidebar-border);
        }

        .dark {
            /* ===== DARK MODE - FilamentPHP v4 Colors ===== */
            /* Main background */
            --fi-body-bg: #111827;

            /* Sidebar */
            --fi-sidebar-bg: #1f2937;
            --fi-sidebar-border: #374151;
            --fi-sidebar-item-label: #e5e7eb;
            --fi-sidebar-item-icon: #9ca3af;
            --fi-sidebar-item-hover-bg: #374151;
            --fi-sidebar-item-active-bg: rgba(251, 191, 36, 0.1);
            --fi-sidebar-item-active-label: #fbbf24;
            --fi-sidebar-item-active-icon: #fbbf24;
            --fi-sidebar-group-label: #9ca3af;

            /* Header */
            --fi-header-bg: #1f2937;
            --fi-header-border: #374151;

            /* Cards */
            --fi-card-bg: #1f2937;
            --fi-card-border: #374151;
            --fi-card-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.3), 0 1px 2px -1px rgb(0 0 0 / 0.3);

            /* Typography */
            --fi-text: #f9fafb;
            --fi-text-muted: #9ca3af;
            --fi-text-subtle: #6b7280;

            /* Brand/Primary */
            --fi-primary: #fbbf24;
            --fi-primary-hover: #f59e0b;
            --fi-primary-text: #111827;
            --fi-primary-50: rgba(251, 191, 36, 0.1);
            --fi-primary-600: #f59e0b;

            /* Semantic colors */
            --fi-success: #34d399;
            --fi-success-bg: rgba(52, 211, 153, 0.1);
            --fi-danger: #f87171;
            --fi-danger-bg: rgba(248, 113, 113, 0.1);
            --fi-warning: #fbbf24;
            --fi-info: #60a5fa;

            /* Input fields */
            --fi-input-bg: #1f2937;
            --fi-input-border: #4b5563;
            --fi-input-focus-border: #fbbf24;
            --fi-input-focus-ring: rgba(251, 191, 36, 0.2);

            /* Badges */
            --fi-badge-primary-bg: rgba(251, 191, 36, 0.1);
            --fi-badge-primary-text: #fbbf24;
            --fi-badge-gray-bg: #374151;
            --fi-badge-gray-text: #e5e7eb;

            /* Map to Navigation package variables */
            --nav-sidebar-bg: var(--fi-sidebar-bg);
            --nav-sidebar-border: var(--fi-sidebar-border);
        }

        /* Filament navigation item hover effect */
        .fi-sidebar-item:not(.fi-sidebar-item-active):hover {
            background-color: var(--fi-sidebar-item-hover-bg);
        }

        /* Filament brand italic style */
        .fi-brand-name {
            font-style: italic;
            font-weight: 700;
            letter-spacing: -0.025em;
        }

        /* Filament search input style */
        .fi-global-search-input {
            background-color: var(--fi-input-bg);
            border: 1px solid var(--fi-input-border);
            border-radius: var(--radius);
        }

        .fi-global-search-input:focus {
            border-color: var(--fi-input-focus-border);
            box-shadow: 0 0 0 3px var(--fi-input-focus-ring);
            outline: none;
        }

        /* Filament badge styles */
        .fi-badge {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.125rem 0.5rem;
            border-radius: 9999px;
        }

        .fi-badge-primary {
            background-color: var(--fi-badge-primary-bg);
            color: var(--fi-badge-primary-text);
        }

        .fi-badge-gray {
            background-color: var(--fi-badge-gray-bg);
            color: var(--fi-badge-gray-text);
        }

        /* Filament stat card */
        .fi-stat-card {
            background-color: var(--fi-card-bg);
            border-radius: var(--radius);
            box-shadow: var(--fi-card-shadow);
        }

        /* Filament table */
        .fi-table {
            background-color: var(--fi-card-bg);
            border-radius: var(--radius);
            box-shadow: var(--fi-card-shadow);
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
<body class="min-h-full font-sans antialiased" style="background-color: var(--fi-body-bg); color: var(--fi-text);">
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

        {{-- Sidebar Provider with Layout --}}
        <x-navigation::sidebar.provider
            :default-open="true"
            class="flex min-h-svh w-full"
            style="--sidebar-width: {{ $themeConfig['sidebar-width'] ?? '16rem' }}; --sidebar-width-icon: {{ $themeConfig['sidebar-collapsed-width'] ?? '4rem' }}; --sidebar-width-mobile: {{ $themeConfig['sidebar-mobile-width'] ?? '18rem' }};"
        >
            @if($hasSidebar)
                {{-- Filament v4 Sidebar --}}
                <x-navigation::sidebar.sidebar
                    collapsible="icon"
                    mobile-class="w-[var(--sidebar-width-mobile)]"
                    desktop-class="flex h-full w-full flex-col border-r"
                    style="background-color: var(--fi-sidebar-bg); border-color: var(--fi-sidebar-border);"
                >
                    {{-- Sidebar Header (Brand) --}}
                    <x-navigation::sidebar.header class="flex h-16 shrink-0 items-center border-b px-4" style="border-color: var(--fi-sidebar-border);">
                        @include('panel::themes.filament.partials.sidebar-header', ['panel' => $panel])
                    </x-navigation::sidebar.header>

                    {{-- Sidebar Content (Navigation) --}}
                    <x-navigation::sidebar.content class="flex min-h-0 flex-1 flex-col overflow-y-auto overflow-x-hidden py-4">
                        @include('panel::themes.filament.partials.nav-main', ['panel' => $panel])
                    </x-navigation::sidebar.content>

                    {{-- Sidebar Footer (User Menu) --}}
                    <x-navigation::sidebar.footer class="mt-auto border-t px-3 py-3" style="border-color: var(--fi-sidebar-border);">
                        @include('panel::themes.filament.partials.nav-user', ['user' => $user, 'panel' => $panel])
                    </x-navigation::sidebar.footer>
                </x-navigation::sidebar.sidebar>
            @endif

            {{-- Main Content Area --}}
            <x-navigation::sidebar.inset class="relative flex min-h-svh flex-1 flex-col" style="background-color: var(--fi-body-bg);">
                {{-- Header --}}
                @if($hasHeader)
                    @include('panel::themes.filament.partials.header', ['title' => $title, 'panel' => $panel])
                @endif

                {{-- Page Content --}}
                <main class="flex-1 px-4 py-6 lg:px-6">
                    {{ $slot }}
                </main>

                {{-- Footer --}}
                @if($hasFooter)
                    @include('panel::themes.filament.partials.footer', ['panel' => $panel])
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
