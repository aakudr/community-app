const STATIC_CACHE = 'community-static-v1';
const PAGE_CACHE = 'community-pages-v1';
const RUNTIME_CACHE = 'community-runtime-v1';
const FORM_QUEUE = 'community-form-queue';

const STATIC_ASSETS = [
    '/',
    '/manifest.json',
    '/offline.html',
    '/icons/icon-192x192.png',
    '/icons/icon-512x512.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(STATIC_CACHE).then((cache) => cache.addAll(STATIC_ASSETS))
    );

    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => Promise.all(
            keys
                .filter((key) => ![STATIC_CACHE, PAGE_CACHE, RUNTIME_CACHE].includes(key))
                .map((key) => caches.delete(key))
        ))
    );

    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    const { request } = event;

    if (request.method !== 'GET') {
        if (request.method === 'POST') {
            event.respondWith(handlePostRequest(request));
        }

        return;
    }

    const url = new URL(request.url);
    const acceptsHtml = request.headers.get('accept')?.includes('text/html');

    if (request.mode === 'navigate' || acceptsHtml) {
        event.respondWith(networkFirstPage(request));
        return;
    }

    if (
        request.destination === 'style'
        || request.destination === 'script'
        || request.destination === 'image'
        || url.pathname.startsWith('/storage/')
    ) {
        event.respondWith(cacheFirstAsset(request));
    }
});

self.addEventListener('sync', (event) => {
    if (event.tag === FORM_QUEUE) {
        event.waitUntil(replayQueuedForms());
    }
});

async function networkFirstPage(request) {
    const cache = await caches.open(PAGE_CACHE);

    try {
        const response = await fetch(request);

        if (response.ok) {
            cache.put(request, response.clone());
        }

        return response;
    } catch (error) {
        const cachedResponse = await cache.match(request);

        if (cachedResponse) {
            return cachedResponse;
        }

        const offlineResponse = await caches.match('/offline.html');

        return offlineResponse || Response.error();
    }
}

async function cacheFirstAsset(request) {
    const cachedResponse = await caches.match(request);

    if (cachedResponse) {
        return cachedResponse;
    }

    const response = await fetch(request);
    const cache = await caches.open(RUNTIME_CACHE);

    if (response.ok) {
        cache.put(request, response.clone());
    }

    return response;
}

async function handlePostRequest(request) {
    try {
        return await fetch(request.clone());
    } catch (error) {
        await queueFormRequest(request);

        if ('sync' in self.registration) {
            await self.registration.sync.register(FORM_QUEUE);
        }

        return new Response(
            JSON.stringify({ queued: true, offline: true }),
            {
                status: 202,
                headers: {
                    'Content-Type': 'application/json',
                },
            }
        );
    }
}

async function queueFormRequest(request) {
    const body = await request.clone().text();
    const queue = await getQueuedForms();

    queue.push({
        url: request.url,
        method: request.method,
        headers: Array.from(request.headers.entries()),
        body,
    });

    await saveQueuedForms(queue);
}

async function replayQueuedForms() {
    const queue = await getQueuedForms();

    if (!queue.length) {
        return;
    }

    const remaining = [];

    for (const entry of queue) {
        try {
            await fetch(entry.url, {
                method: entry.method,
                headers: new Headers(entry.headers),
                body: entry.body,
            });
        } catch (error) {
            remaining.push(entry);
        }
    }

    await saveQueuedForms(remaining);
}

async function getQueuedForms() {
    const cache = await caches.open(FORM_QUEUE);
    const response = await cache.match('/__queue__');

    if (!response) {
        return [];
    }

    return response.json();
}

async function saveQueuedForms(entries) {
    const cache = await caches.open(FORM_QUEUE);

    await cache.put(
        '/__queue__',
        new Response(JSON.stringify(entries), {
            headers: {
                'Content-Type': 'application/json',
            },
        })
    );
}
