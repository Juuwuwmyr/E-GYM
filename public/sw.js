const CACHE_NAME = 'mgso-gymsched-pwa-v1';
const PRECACHE_URLS = [
    '/offline.html',
    '/images/logo.png',
    '/images/icons/icon-192.png',
    '/images/icons/icon-512.png',
    '/images/icons/apple-touch-icon.png',
    '/manifest.webmanifest',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(PRECACHE_URLS))
            .catch(() => Promise.resolve())
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(
                keys.filter((k) => k.startsWith('mgso-gymsched-pwa-') && k !== CACHE_NAME)
                    .map((k) => caches.delete(k))
            ))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return;

    let url;
    try {
        url = new URL(req.url);
    } catch (e) {
        return;
    }
    if (url.origin !== self.location.origin) return;

    if (url.pathname.indexOf('/live-sync') !== -1 || url.pathname.indexOf('/push/') !== -1) {
        return;
    }

    if (req.mode === 'navigate') {
        event.respondWith(
            fetch(req).catch(() => caches.match('/offline.html'))
        );
        return;
    }

    if (url.pathname.startsWith('/images/') || url.pathname === '/manifest.webmanifest') {
        event.respondWith(
            caches.match(req).then((cached) => {
                const netFetch = fetch(req).then((res) => {
                    if (res && res.status === 200) {
                        const copy = res.clone();
                        caches.open(CACHE_NAME).then((c) => c.put(req, copy));
                    }
                    return res;
                }).catch(() => cached);
                return cached || netFetch;
            })
        );
    }
});

self.addEventListener('push', (event) => {
    let data = {
        title: 'MGSO-GymSched',
        body: 'You have a new gymnasium schedule update.',
        url: '/',
        tag: 'mgso-gymsched-update',
        icon: '/images/icons/icon-192.png',
        badge: '/images/icons/icon-192.png',
    };

    if (event.data) {
        try {
            const parsed = event.data.json();
            if (parsed && typeof parsed === 'object') {
                data = Object.assign(data, parsed);
            }
        } catch (e) {
            const txt = event.data.text();
            if (txt) data.body = txt;
        }
    }

    event.waitUntil(
        self.registration.showNotification(data.title, {
            body: data.body,
            icon: data.icon || '/images/icons/icon-192.png',
            badge: data.badge || '/images/icons/icon-192.png',
            tag: data.tag || 'mgso-gymsched-update',
            renotify: true,
            vibrate: [200, 90, 200],
            data: { url: data.url || '/' },
        })
    );
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const targetUrl = (event.notification.data && event.notification.data.url) ? event.notification.data.url : '/';
    const resolvedUrl = new URL(targetUrl, self.location.origin).href;

    event.waitUntil(
        self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then((windowClients) => {
            for (let i = 0; i < windowClients.length; i++) {
                const client = windowClients[i];
                if (client.url && client.url.indexOf(self.location.origin) === 0) {
                    if ('navigate' in client) {
                        return client.navigate(resolvedUrl).then(() => client.focus());
                    }
                    return client.focus();
                }
            }
            if (self.clients.openWindow) {
                return self.clients.openWindow(resolvedUrl);
            }
        })
    );
});
