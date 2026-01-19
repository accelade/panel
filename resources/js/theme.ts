/**
 * Theme management for Accelade Panel
 */

const THEME_STORAGE_KEY = 'panel-color-mode';

export type ColorMode = 'light' | 'dark' | 'system';

export function initTheme(defaultTheme = 'base'): void {
    // Initialize color mode
    initColorMode();

    // Apply theme-specific styles
    applyTheme(defaultTheme);

    // Listen for system preference changes
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
        const stored = localStorage.getItem(THEME_STORAGE_KEY) as ColorMode | null;
        if (stored === 'system' || !stored) {
            setColorMode(e.matches ? 'dark' : 'light', false);
        }
    });
}

function initColorMode(): void {
    const stored = localStorage.getItem(THEME_STORAGE_KEY) as ColorMode | null;

    if (stored === 'dark') {
        document.documentElement.classList.add('dark');
    } else if (stored === 'light') {
        document.documentElement.classList.remove('dark');
    } else {
        // System preference
        if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.documentElement.classList.add('dark');
        }
    }
}

export function setColorMode(mode: ColorMode, persist = true): void {
    if (mode === 'dark') {
        document.documentElement.classList.add('dark');
    } else if (mode === 'light') {
        document.documentElement.classList.remove('dark');
    } else {
        // System
        if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    }

    if (persist) {
        localStorage.setItem(THEME_STORAGE_KEY, mode);
    }

    // Dispatch event
    window.dispatchEvent(
        new CustomEvent('panel:color-mode-changed', {
            detail: { mode },
        })
    );
}

export function getColorMode(): ColorMode {
    const stored = localStorage.getItem(THEME_STORAGE_KEY) as ColorMode | null;
    return stored || 'system';
}

export function toggleColorMode(): ColorMode {
    const current = getColorMode();
    const next: ColorMode = current === 'light' ? 'dark' : current === 'dark' ? 'system' : 'light';
    setColorMode(next);
    return next;
}

function applyTheme(theme: string): void {
    // Remove existing theme classes
    document.documentElement.classList.forEach((cls) => {
        if (cls.startsWith('theme-')) {
            document.documentElement.classList.remove(cls);
        }
    });

    // Add new theme class
    document.documentElement.classList.add(`theme-${theme}`);

    // Store theme preference
    localStorage.setItem('panel-theme', theme);

    // Dispatch event
    window.dispatchEvent(
        new CustomEvent('panel:theme-changed', {
            detail: { theme },
        })
    );
}

export function getTheme(): string {
    return localStorage.getItem('panel-theme') || 'base';
}

export function setTheme(theme: string): void {
    applyTheme(theme);
}
