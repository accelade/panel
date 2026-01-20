@php
    use Accelade\Navigation\NavigationGroup;
    use Accelade\Navigation\NavigationItem;

    $navigation = $panel?->getNavigation() ?? [];
@endphp

<x-navigation::sidebar.group class="relative flex w-full min-w-0 flex-col px-2 py-0">
    {{-- Platform Section Label --}}
    <div class="px-2 py-1">
        <span class="text-xs font-medium text-sidebar-foreground/50 uppercase tracking-wider group-data-[collapsible=icon]:hidden">
            Platform
        </span>
    </div>

    <x-navigation::sidebar.menu class="flex w-full min-w-0 flex-col gap-1">
        @foreach($navigation as $item)
            @if($item instanceof NavigationGroup)
                @if($item->isVisible())
                    {{-- Navigation Group with Collapsible --}}
                    <x-accelade::toggle :data="!$item->isCollapsed()">
                        <x-navigation::sidebar.menu-item class="group/menu-item relative">
                            {{-- Group Header Button --}}
                            <button
                                type="button"
                                @click.prevent="toggle()"
                                a-data-state="toggled ? 'open' : 'closed'"
                                class="flex w-full items-center gap-2 overflow-hidden rounded-md px-2 py-1.5 text-left text-sm font-medium outline-none ring-sidebar-ring transition-colors hover:bg-sidebar-accent hover:text-sidebar-accent-foreground focus-visible:ring-2 active:bg-sidebar-accent active:text-sidebar-accent-foreground disabled:pointer-events-none disabled:opacity-50 group-data-[collapsible=icon]:!size-8 group-data-[collapsible=icon]:justify-center group-data-[collapsible=icon]:!p-2"
                            >
                                @if($item->getIcon())
                                    <x-dynamic-component :component="$item->getIcon()" class="size-4 shrink-0 text-sidebar-foreground/70" />
                                @endif
                                <span class="flex-1 truncate group-data-[collapsible=icon]:hidden">{{ $item->getLabel() }}</span>
                                <svg
                                    a-class="{ 'rotate-90': toggled }"
                                    class="size-4 shrink-0 text-sidebar-foreground/50 transition-transform duration-200 group-data-[collapsible=icon]:hidden"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>

                            {{-- Group Sub Items --}}
                            <x-accelade::transition
                                enter="transition-all ease-out duration-200"
                                enter-start="opacity-0 max-h-0"
                                enter-end="opacity-100 max-h-[500px]"
                                leave="transition-all ease-in duration-150"
                                leave-start="opacity-100 max-h-[500px]"
                                leave-end="opacity-0 max-h-0"
                            >
                                <x-navigation::sidebar.menu-sub
                                    a-show="toggled"
                                    class="ml-4 flex min-w-0 flex-col gap-0.5 border-l border-sidebar-border pl-2 group-data-[collapsible=icon]:hidden"
                                >
                                    @foreach($item->getItems() as $subItem)
                                        @if($subItem->isVisible())
                                            <x-navigation::sidebar.menu-sub-item>
                                                <x-navigation::sidebar.menu-sub-button
                                                    :href="$subItem->getUrl()"
                                                    :is-active="$subItem->isActive()"
                                                    class="flex h-8 min-w-0 items-center gap-2 overflow-hidden rounded-md px-2 text-sm text-sidebar-foreground/80 outline-none ring-sidebar-ring transition-colors hover:bg-sidebar-accent hover:text-sidebar-accent-foreground focus-visible:ring-2 data-[active=true]:bg-sidebar-accent data-[active=true]:text-sidebar-accent-foreground data-[active=true]:font-medium"
                                                >
                                                    @if($subItem->getIcon())
                                                        <x-dynamic-component :component="$subItem->getIcon()" class="size-4 shrink-0" />
                                                    @endif
                                                    <span class="truncate">{{ $subItem->getLabel() }}</span>
                                                    @if($subItem->getBadge())
                                                        <span class="ml-auto rounded-md bg-sidebar-accent px-1.5 py-0.5 text-xs font-medium text-sidebar-foreground">
                                                            {{ $subItem->getBadge() }}
                                                        </span>
                                                    @endif
                                                </x-navigation::sidebar.menu-sub-button>
                                            </x-navigation::sidebar.menu-sub-item>
                                        @endif
                                    @endforeach
                                </x-navigation::sidebar.menu-sub>
                            </x-accelade::transition>
                        </x-navigation::sidebar.menu-item>
                    </x-accelade::toggle>
                @endif
            @elseif($item instanceof NavigationItem)
                @if($item->isVisible())
                    {{-- Regular Navigation Item --}}
                    <x-navigation::sidebar.menu-item class="group/menu-item relative">
                        <x-navigation::sidebar.menu-button
                            :href="$item->getUrl()"
                            :is-active="$item->isActive()"
                            :tooltip="$item->getLabel()"
                            class="flex w-full items-center gap-2 overflow-hidden rounded-md px-2 py-1.5 text-left text-sm font-medium outline-none ring-sidebar-ring transition-colors hover:bg-sidebar-accent hover:text-sidebar-accent-foreground focus-visible:ring-2 active:bg-sidebar-accent active:text-sidebar-accent-foreground disabled:pointer-events-none disabled:opacity-50 data-[active=true]:bg-sidebar-accent data-[active=true]:text-sidebar-accent-foreground group-data-[collapsible=icon]:!size-8 group-data-[collapsible=icon]:justify-center group-data-[collapsible=icon]:!p-2"
                        >
                            @if($item->getIcon())
                                <x-dynamic-component
                                    :component="$item->isActive() && $item->getActiveIcon() ? $item->getActiveIcon() : $item->getIcon()"
                                    class="size-4 shrink-0 {{ $item->isActive() ? 'text-sidebar-accent-foreground' : 'text-sidebar-foreground/70' }}"
                                />
                            @endif
                            <span class="truncate group-data-[collapsible=icon]:hidden">{{ $item->getLabel() }}</span>
                            @if($item->getBadge())
                                <span class="ml-auto rounded-md bg-sidebar-primary px-1.5 py-0.5 text-xs font-medium text-sidebar-primary-foreground group-data-[collapsible=icon]:hidden">
                                    {{ $item->getBadge() }}
                                </span>
                            @endif
                        </x-navigation::sidebar.menu-button>
                    </x-navigation::sidebar.menu-item>
                @endif
            @endif
        @endforeach
    </x-navigation::sidebar.menu>
</x-navigation::sidebar.group>
