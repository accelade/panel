@php
    $brandName = $panel?->getBrandName() ?? config('app.name', 'Laravel');
    $brandLogo = $panel?->getBrandLogo();
    $dashboardUrl = $panel ? route($panel->getId() . '.dashboard') : '/';
@endphp

{{-- Filament v4 Brand Header - Signature italic style --}}
<x-accelade::link
    :href="$dashboardUrl"
    class="flex items-center gap-x-3 outline-none transition-opacity hover:opacity-75 group-data-[collapsible=icon]:justify-center"
>
    @if($brandLogo)
        {{-- Custom Logo --}}
        <img
            src="{{ $brandLogo }}"
            alt="{{ $brandName }}"
            class="h-8 w-auto shrink-0"
        />
        <span class="fi-brand-name text-xl group-data-[collapsible=icon]:hidden" style="color: var(--fi-text);">
            {{ $brandName }}
        </span>
    @else
        {{-- Default Filament-style Brand (italic text) --}}
        <span class="fi-brand-name text-xl" style="color: var(--fi-text);">
            <span class="group-data-[collapsible=icon]:hidden">{{ $brandName }}</span>
            <span class="hidden group-data-[collapsible=icon]:inline">{{ substr($brandName, 0, 1) }}</span>
        </span>
    @endif
</x-accelade::link>
