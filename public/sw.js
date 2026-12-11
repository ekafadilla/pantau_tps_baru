
const DEFAULT_ICON = '/images/logo-sipantau-tps.png';

self.addEventListener('push', function (event) {
    let data = {
        title: 'Pantau TPS',
        body: 'Ada informasi terbaru.',
        url: '/',
        tag: 'pantau-tps-notification'
    };

    if (event.data) {
        try {
            data = {
                ...data,
                ...event.data.json()
            };
        } catch (error) {
            data.body = event.data.text();
        }
    }

    const title = data.title || 'Pantau TPS';

    const options = {
        body: data.body || 'Ada informasi terbaru.',
        icon: DEFAULT_ICON,
        badge: DEFAULT_ICON,
        vibrate: [200, 100, 200],
        tag: data.tag || 'pantau-tps-notification',
        renotify: true,
        timestamp: Date.now(),
        data: {
            url: data.url || '/'
        }
    };

    event.waitUntil(
        self.registration.showNotification(title, options)
    );
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();

    event.waitUntil((async function () {
        let targetUrl = new URL(
            event.notification.data.url || '/',
            self.location.origin
        );

        // Pastikan tautan tetap berada di domain aplikasi.
        if (targetUrl.origin !== self.location.origin) {
            targetUrl = new URL('/', self.location.origin);
        }

        const windows = await clients.matchAll({
            type: 'window',
            includeUncontrolled: true
        });

        for (const client of windows) {
            if (new URL(client.url).origin === self.location.origin) {
                await client.navigate(targetUrl.href);
                return client.focus();
            }
        }

        return clients.openWindow(targetUrl.href);
    })());
});
