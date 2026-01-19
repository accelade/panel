/**
 * Global Search functionality for Accelade Panel
 *
 * This module integrates with the AI package's global search component.
 * It provides keyboard shortcuts and event handling for panel-specific search.
 */

export interface PanelSearchOptions {
    useAiSearch?: boolean;
    fallbackEndpoint?: string;
}

const defaultOptions: PanelSearchOptions = {
    useAiSearch: true,
    fallbackEndpoint: '/panel/search',
};

export function initGlobalSearch(options: PanelSearchOptions = {}): void {
    const opts = { ...defaultOptions, ...options };

    // Register keyboard shortcut (Cmd/Ctrl + K)
    document.addEventListener('keydown', (e) => {
        if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
            e.preventDefault();
            openGlobalSearch(opts.useAiSearch);
        }
    });

    // Listen for AI search events if using AI package
    if (opts.useAiSearch) {
        window.addEventListener('ai:search-result-selected', ((e: CustomEvent) => {
            const { result } = e.detail;
            if (result?.url) {
                // Use Accelade navigation if available
                if (window.Accelade?.visit) {
                    window.Accelade.visit(result.url);
                } else {
                    window.location.href = result.url;
                }
            }
        }) as EventListener);
    }
}

function openGlobalSearch(useAiSearch = true): void {
    if (useAiSearch) {
        // Dispatch event to open AI global search modal
        window.dispatchEvent(new CustomEvent('ai:open-global-search'));

        // Fallback: try to find and focus the AI search input
        const aiSearch = document.querySelector('[data-ai-global-search]') as HTMLElement;
        if (aiSearch) {
            aiSearch.click();
            return;
        }
    }

    // Fallback to panel's built-in search
    const input = document.querySelector('[data-global-search-input]') as HTMLInputElement;
    if (input) {
        input.focus();
    }
}

/**
 * Register panel resources with AI global search
 */
export function registerPanelSearchables(resources: PanelSearchable[]): void {
    window.dispatchEvent(
        new CustomEvent('ai:register-searchables', {
            detail: { searchables: resources },
        })
    );
}

export interface PanelSearchable {
    type: string;
    label: string;
    icon?: string;
    searchEndpoint: string;
    resultMapper?: (item: unknown) => {
        title: string;
        description?: string;
        url: string;
        icon?: string;
    };
}

// Declare Accelade types for TypeScript
declare global {
    interface Window {
        Accelade?: {
            visit: (url: string, options?: object) => void;
        };
    }
}
