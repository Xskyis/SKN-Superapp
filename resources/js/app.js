import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('notificationBtn');
    const menu = document.getElementById('notificationMenu');
    const badge = document.getElementById('notificationBadge');
    const list = document.getElementById('notificationList');
    const markAllBtn = document.getElementById('markAllReadBtn');

    if (!btn || !menu) return;

    let notificationsOpen = false;

    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        notificationsOpen = !notificationsOpen;
        if (notificationsOpen) {
            menu.classList.remove('opacity-0', 'invisible', 'scale-95');
            menu.classList.add('opacity-100', 'visible', 'scale-100');
            loadNotifications();
        } else {
            menu.classList.add('opacity-0', 'invisible', 'scale-95');
            menu.classList.remove('opacity-100', 'visible', 'scale-100');
        }
    });

    document.addEventListener('click', (e) => {
        if (notificationsOpen && !menu.contains(e.target)) {
            notificationsOpen = false;
            menu.classList.add('opacity-0', 'invisible', 'scale-95');
            menu.classList.remove('opacity-100', 'visible', 'scale-100');
        }
    });

    function loadNotifications() {
        fetch('/api/notifications')
            .then(res => res.json())
            .then(data => {
                if (data.unread_count > 0) {
                    badge.classList.remove('hidden');
                    markAllBtn.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                    markAllBtn.classList.add('hidden');
                }

                list.innerHTML = '';
                if (data.notifications.data.length === 0) {
                    list.innerHTML = '<div class="p-4 text-center text-sm text-muted">Belum ada notifikasi.</div>';
                    return;
                }

                data.notifications.data.forEach(notif => {
                    const isUnread = notif.read_at === null;
                    const el = document.createElement('div');
                    el.className = `p-3 border-b border-hairline hover:bg-canvas transition-colors cursor-pointer ${isUnread ? 'bg-brand-50/50' : ''}`;
                    el.innerHTML = `
                        <div class="flex gap-3">
                            <div class="flex-1">
                                <div class="font-semibold text-sm ${isUnread ? 'text-brand-700' : 'text-ink'}">${notif.title}</div>
                                <div class="text-xs text-muted mt-1 leading-relaxed">${notif.message}</div>
                            </div>
                        </div>
                    `;
                    el.addEventListener('click', () => {
                        if (isUnread) {
                            fetch(`/api/notifications/${notif.id}/read`, {
                                method: 'PATCH',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                    'Accept': 'application/json'
                                }
                            }).then(() => loadNotifications());
                        }
                    });
                    list.appendChild(el);
                });
            });
    }

    markAllBtn.addEventListener('click', () => {
        fetch('/api/notifications/read-all', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        }).then(() => loadNotifications());
    });

    fetch('/api/notifications')
        .then(res => res.json())
        .then(data => {
            if (data.unread_count > 0) {
                badge.classList.remove('hidden');
            }
        });
});
