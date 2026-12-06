
self.addEventListener('push', function (event) {
    if (!event.data) {
        return;
    }

    let data = {};

    try {
        data = event.data.json();
    } catch (error) {
        data = {
            title: 'Pantau TPS',
            body: event.data.text(),
        };
    }

    const title = data.title || 'Pantau TPS';

    const options = {
        body: data.body || 'Ada informasi terbaru.',
        icon: '/images/logo.png',
        badge: '/images/logo.png',
        data: {
            url: data.url || '/',
        },
        vibrate: [200, 100, 200],
        tag: data.tag || 'pantau-tps-notification',
        renotify: true,
    };

    event.waitUntil(
        self.registration.showNotification(title, options)
    );
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();

    const targetUrl = new URL(
        event.notification.data.url || '/',
        self.location.origin
    ).href;

    event.waitUntil(
        clients.matchAll({
            type: 'window',
            includeUncontrolled: true,
        }).then(function (clientList) {
            for (const client of clientList) {
                if (client.url === targetUrl && 'focus' in client) {
                    return client.focus();
                }
            }

            return clients.openWindow(targetUrl);
        })
    );
});
