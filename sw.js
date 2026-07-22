const CACHE_NAME = 'hikkikomori-v1';
const urlsToCache = [
    '/localhost/',
    '/localhost/index.html',
    '/localhost/team.html',
    '/localhost/matches.html',
    '/localhost/about.html',
    '/localhost/contact.html',
    '/localhost/todos.html',
    '/localhost/css/style.css',
    '/localhost/imagees/hikkikomori.jpg'
];

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => cache.addAll(urlsToCache))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames.map(cacheName => {
                    if (cacheName !== CACHE_NAME) {
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
});

self.addEventListener('fetch', event => {
    event.respondWith(
        caches.match(event.request)
            .then(response => {
                return response || fetch(event.request);
            })
    );
});