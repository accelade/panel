/**
 * Accelade Panel - Admin Panel Framework
 *
 * This module provides the core JavaScript functionality for the panel package.
 */

import { initSidebar } from './sidebar';
import { initGlobalSearch } from './global-search';
import { initTheme } from './theme';
import { initNotifications } from './notifications';

export interface PanelConfig {
    spa?: boolean;
    theme?: string;
    sidebarCollapsed?: boolean;
    globalSearchEnabled?: boolean;
    notificationsEnabled?: boolean;
    notificationsPollingInterval?: number;
}

const defaultConfig: PanelConfig = {
    spa: true,
    theme: 'base',
    sidebarCollapsed: false,
    globalSearchEnabled: true,
    notificationsEnabled: false,
    notificationsPollingInterval: 30000,
};

class Panel {
    private config: PanelConfig;
    private initialized = false;

    constructor(config: Partial<PanelConfig> = {}) {
        this.config = { ...defaultConfig, ...config };
    }

    init(): void {
        if (this.initialized) return;

        // Initialize theme
        initTheme(this.config.theme || 'base');

        // Initialize sidebar
        initSidebar(this.config.sidebarCollapsed || false);

        // Initialize global search
        if (this.config.globalSearchEnabled) {
            initGlobalSearch();
        }

        // Initialize notifications
        if (this.config.notificationsEnabled) {
            initNotifications(this.config.notificationsPollingInterval || 30000);
        }

        this.initialized = true;
        console.log('[Panel] Initialized');
    }

    getConfig(): PanelConfig {
        return { ...this.config };
    }

    setTheme(theme: string): void {
        this.config.theme = theme;
        initTheme(theme);
    }

    toggleSidebar(): void {
        const sidebar = document.querySelector('[data-panel-sidebar]');
        if (sidebar) {
            sidebar.classList.toggle('collapsed');
            this.config.sidebarCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('panel-sidebar-collapsed', String(this.config.sidebarCollapsed));
        }
    }
}

// Auto-initialize when DOM is ready
const panel = new Panel(window.__PANEL_CONFIG__ || {});

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => panel.init());
} else {
    panel.init();
}

// Export for external use
export { Panel };
export default panel;

// Add to window for global access
declare global {
    interface Window {
        __PANEL_CONFIG__?: Partial<PanelConfig>;
        Panel: Panel;
    }
}

window.Panel = panel;
