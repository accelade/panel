/**
 * Notifications functionality for Accelade Panel
 */

export interface Notification {
    id: string;
    title: string;
    body?: string;
    icon?: string;
    type?: 'info' | 'success' | 'warning' | 'error';
    read: boolean;
    readAt?: string;
    createdAt: string;
    url?: string;
}

let pollingInterval: ReturnType<typeof setInterval> | null = null;

export function initNotifications(interval = 30000): void {
    // Initial fetch
    fetchNotifications();

    // Start polling
    if (interval > 0) {
        pollingInterval = setInterval(fetchNotifications, interval);
    }
}

export function stopPolling(): void {
    if (pollingInterval) {
        clearInterval(pollingInterval);
        pollingInterval = null;
    }
}

export async function fetchNotifications(): Promise<Notification[]> {
    try {
        const response = await fetch('/panel/notifications', {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) {
            throw new Error(`Failed to fetch notifications: ${response.statusText}`);
        }

        const data = await response.json();
        const notifications = data.notifications || [];

        // Update UI
        updateNotificationBadge(notifications.filter((n: Notification) => !n.read).length);

        // Dispatch event
        window.dispatchEvent(
            new CustomEvent('panel:notifications-updated', {
                detail: { notifications },
            })
        );

        return notifications;
    } catch (error) {
        console.error('[Panel] Failed to fetch notifications:', error);
        return [];
    }
}

export async function markAsRead(id: string): Promise<void> {
    try {
        await fetch(`/panel/notifications/${id}/read`, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': getCsrfToken(),
            },
        });

        // Refetch to update badge
        await fetchNotifications();
    } catch (error) {
        console.error('[Panel] Failed to mark notification as read:', error);
    }
}

export async function markAllAsRead(): Promise<void> {
    try {
        await fetch('/panel/notifications/mark-all-read', {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': getCsrfToken(),
            },
        });

        // Refetch to update badge
        await fetchNotifications();
    } catch (error) {
        console.error('[Panel] Failed to mark all notifications as read:', error);
    }
}

function updateNotificationBadge(count: number): void {
    const badges = document.querySelectorAll('[data-notification-badge]');

    badges.forEach((badge) => {
        if (count > 0) {
            badge.textContent = count > 99 ? '99+' : String(count);
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }
    });
}

function getCsrfToken(): string {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta?.getAttribute('content') || '';
}
