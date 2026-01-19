/**
 * Sidebar functionality for Accelade Panel
 */

const STORAGE_KEY = 'panel-sidebar-collapsed';

export function initSidebar(defaultCollapsed = false): void {
    const sidebar = document.querySelector('[data-panel-sidebar]');
    if (!sidebar) return;

    // Restore collapsed state from localStorage
    const stored = localStorage.getItem(STORAGE_KEY);
    const isCollapsed = stored !== null ? stored === 'true' : defaultCollapsed;

    if (isCollapsed) {
        sidebar.classList.add('collapsed');
    }

    // Handle toggle buttons
    document.querySelectorAll('[data-panel-sidebar-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => toggleSidebar());
    });

    // Handle mobile close
    document.querySelectorAll('[data-panel-sidebar-close]').forEach((btn) => {
        btn.addEventListener('click', () => closeMobileSidebar());
    });

    // Handle mobile open
    document.querySelectorAll('[data-panel-sidebar-open]').forEach((btn) => {
        btn.addEventListener('click', () => openMobileSidebar());
    });

    // Close mobile sidebar on outside click
    document.addEventListener('click', (e) => {
        const target = e.target as HTMLElement;
        if (
            sidebar.classList.contains('mobile-open') &&
            !sidebar.contains(target) &&
            !target.closest('[data-panel-sidebar-open]')
        ) {
            closeMobileSidebar();
        }
    });

    // Handle nav group collapsible
    initNavGroups();

    // Handle keyboard navigation
    initKeyboardNav();
}

function toggleSidebar(): void {
    const sidebar = document.querySelector('[data-panel-sidebar]');
    if (!sidebar) return;

    sidebar.classList.toggle('collapsed');
    localStorage.setItem(STORAGE_KEY, String(sidebar.classList.contains('collapsed')));

    // Dispatch event for other components to react
    window.dispatchEvent(
        new CustomEvent('panel:sidebar-toggled', {
            detail: { collapsed: sidebar.classList.contains('collapsed') },
        })
    );
}

function openMobileSidebar(): void {
    const sidebar = document.querySelector('[data-panel-sidebar]');
    const overlay = document.querySelector('[data-panel-sidebar-overlay]');

    sidebar?.classList.add('mobile-open');
    overlay?.classList.remove('hidden');
    document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
}

function closeMobileSidebar(): void {
    const sidebar = document.querySelector('[data-panel-sidebar]');
    const overlay = document.querySelector('[data-panel-sidebar-overlay]');

    sidebar?.classList.remove('mobile-open');
    overlay?.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

function initNavGroups(): void {
    document.querySelectorAll('[data-nav-group]').forEach((group) => {
        const toggle = group.querySelector('[data-nav-group-toggle]');
        const content = group.querySelector('[data-nav-group-content]');

        if (!toggle || !content) return;

        toggle.addEventListener('click', () => {
            const isOpen = !content.classList.contains('hidden');

            if (isOpen) {
                content.classList.add('hidden');
                toggle.setAttribute('aria-expanded', 'false');
            } else {
                content.classList.remove('hidden');
                toggle.setAttribute('aria-expanded', 'true');
            }
        });
    });
}

function initKeyboardNav(): void {
    const sidebar = document.querySelector('[data-panel-sidebar]');
    if (!sidebar) return;

    const navItems = sidebar.querySelectorAll('a[href], button:not([disabled])');

    navItems.forEach((item, index) => {
        item.addEventListener('keydown', (e: Event) => {
            const keyEvent = e as KeyboardEvent;

            if (keyEvent.key === 'ArrowDown') {
                e.preventDefault();
                const next = navItems[index + 1] as HTMLElement;
                next?.focus();
            } else if (keyEvent.key === 'ArrowUp') {
                e.preventDefault();
                const prev = navItems[index - 1] as HTMLElement;
                prev?.focus();
            }
        });
    });
}

export { toggleSidebar, openMobileSidebar, closeMobileSidebar };
