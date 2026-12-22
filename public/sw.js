// Service worker mínimo: permite instalar la PWA y guarda los recursos estáticos.
// Las páginas y peticiones de Livewire van siempre a la red: los pedidos no se cachean aquí
// (el pedido pendiente de envío se guarda en la tableta desde el carrito, RNF-05).
const CACHE = 'erp-estaticos-v1';

self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k))))
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    const url = new URL(event.request.url);
    const esEstatico = event.request.method === 'GET' && (url.pathname.startsWith('/build/') || url.pathname.startsWith('/icons/'));
    if (!esEstatico) return;

    event.respondWith(
        caches.open(CACHE).then(async (cache) => {
            const enCache = await cache.match(event.request);
            if (enCache) return enCache;
            const respuesta = await fetch(event.request);
            if (respuesta.ok) cache.put(event.request, respuesta.clone());
            return respuesta;
        })
    );
});
