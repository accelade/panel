@php
    use Accelade\Navigation\NavigationGroup;
    use Accelade\Navigation\NavigationItem;

    $navigation = $panel?->getNavigation() ?? [];
@endphp

<nav class="fi-sidebar-nav flex flex-col gap-y-1 px-3">
    @foreach($navigation as $item)
        @if($item instanceof NavigationGroup)
            @if($item->isVisible())
                {{-- Filament v4 Navigation Group (Collapsible) --}}
                <x-accelade::toggle :data="!$item->isCollapsed()">
                    <div class="fi-sidebar-group">
                        {{-- Group Header --}}
                        <button
                            type="button"
                            @click.prevent="toggle()"
                            class="fi-sidebar-group-button flex w-full items-center gap-x-3 rounded-lg px-3 py-2 text-sm font-medium outline-none transition-colors hover:bg-gray-100 dark:hover:bg-gray-700 group-data-[collapsible=icon]:justify-center group-data-[collapsible=icon]:px-0"
                            style="color: var(--fi-sidebar-group-label);"
                        >
                            @if($item->getIcon())
                                <x-dynamic-component
                                    :component="$item->getIcon()"
                                    class="fi-sidebar-group-icon size-5 shrink-0"
                                    style="color: var(--fi-sidebar-item-icon);"
                                />
                            @endif

                            <span class="flex-1 truncate text-left group-data-[collapsible=icon]:hidden">
                                {{ $item->getLabel() }}
                            </span>

                            {{-- Chevron --}}
                            <svg
                                a-class="{ 'rotate-180': toggled }"
                                class="fi-sidebar-group-chevron size-5 shrink-0 transition-transform duration-200 group-data-[collapsible=icon]:hidden"
                                style="color: var(--fi-sidebar-item-icon);"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                            >
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        {{-- Group Items --}}
                        <x-accelade::transition
                            enter="transition-all ease-out duration-200"
                            enter-start="opacity-0 -translate-y-1"
                            enter-end="opacity-100 translate-y-0"
                            leave="transition-all ease-in duration-150"
                            leave-start="opacity-100 translate-y-0"
                            leave-end="opacity-0 -translate-y-1"
                        >
                            <ul
                                a-show="toggled"
                                class="fi-sidebar-group-items mt-1 flex flex-col gap-y-1 group-data-[collapsible=icon]:hidden"
                            >
                                @foreach($item->getItems() as $subItem)
                                    @if($subItem->isVisible())
                                        @php
                                            $isSubActive = $subItem->isActive();
                                        @endphp
                                        <li>
                                            <x-accelade::link
                                                :href="$subItem->getUrl()"
                                                @class([
                                                    'fi-sidebar-item flex items-center gap-x-3 rounded-lg px-3 py-2 text-sm outline-none transition-colors',
                                                    'fi-sidebar-item-active' => $isSubActive,
                                                    'hover:bg-gray-100 dark:hover:bg-gray-700' => !$isSubActive,
                                                ])
                                                :style="$isSubActive
                                                    ? 'background-color: var(--fi-sidebar-item-active-bg); color: var(--fi-sidebar-item-active-label);'
                                                    : 'color: var(--fi-sidebar-item-label);'"
                                            >
                                                @if($subItem->getIcon())
                                                    <x-dynamic-component
                                                        :component="$isSubActive && $subItem->getActiveIcon() ? $subItem->getActiveIcon() : $subItem->getIcon()"
                                                        class="fi-sidebar-item-icon size-5 shrink-0"
                                                        :style="$isSubActive ? 'color: var(--fi-sidebar-item-active-icon);' : 'color: var(--fi-sidebar-item-icon);'"
                                                    />
                                                @endif

                                                <span class="fi-sidebar-item-label flex-1 truncate">
                                                    {{ $subItem->getLabel() }}
                                                </span>

                                                @if($subItem->getBadge())
                                                    <span class="fi-badge fi-badge-gray">
                                                        {{ $subItem->getBadge() }}
                                                    </span>
                                                @endif
                                            </x-accelade::link>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        </x-accelade::transition>
                    </div>
                </x-accelade::toggle>
            @endif
        @elseif($item instanceof NavigationItem)
            @if($item->isVisible())
                @php
                    $isActive = $item->isActive();
                @endphp
                {{-- Filament v4 Navigation Item --}}
                <x-accelade::link
                    :href="$item->getUrl()"
                    @class([
                        'fi-sidebar-item flex items-center gap-x-3 rounded-lg px-3 py-2 text-sm font-medium outline-none transition-colors group-data-[collapsible=icon]:justify-center group-data-[collapsible=icon]:px-0',
                        'fi-sidebar-item-active' => $isActive,
                        'hover:bg-gray-100 dark:hover:bg-gray-700' => !$isActive,
                    ])
                    :style="$isActive
                        ? 'background-color: var(--fi-sidebar-item-active-bg); color: var(--fi-sidebar-item-active-label);'
                        : 'color: var(--fi-sidebar-item-label);'"
                >
                    @if($item->getIcon())
                        <x-dynamic-component
                            :component="$isActive && $item->getActiveIcon() ? $item->getActiveIcon() : $item->getIcon()"
                            class="fi-sidebar-item-icon size-5 shrink-0"
                            :style="$isActive ? 'color: var(--fi-sidebar-item-active-icon);' : 'color: var(--fi-sidebar-item-icon);'"
                        />
                    @endif

                    <span class="fi-sidebar-item-label truncate group-data-[collapsible=icon]:hidden">
                        {{ $item->getLabel() }}
                    </span>

                    @if($item->getBadge())
                        <span class="fi-badge fi-badge-gray group-data-[collapsible=icon]:hidden">
                            {{ $item->getBadge() }}
                        </span>
                    @endif
                </x-accelade::link>
            @endif
        @endif
    @endforeach
</nav>
