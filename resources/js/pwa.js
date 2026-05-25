let deferredPrompt = null;

window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();
    deferredPrompt = event;
    window.deferredPrompt = event;
    window.dispatchEvent(new CustomEvent('pwa:installable', { detail: event }));
});

window.addEventListener('appinstalled', () => {
    deferredPrompt = null;
    window.deferredPrompt = null;
    window.dispatchEvent(new Event('pwa:installed'));
    console.log('PWA installed successfully.');
});

if ('serviceWorker' in navigator) {
    window.addEventListener('load', async () => {
        try {
            const registration = await navigator.serviceWorker.register('/sw.js');
            console.log('Service worker registered successfully:', registration.scope);
        } catch (error) {
            console.error('Service worker registration failed:', error);
        }
    });
}

export { deferredPrompt };
