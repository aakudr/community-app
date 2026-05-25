<button
    type="button"
    class="d-none hidden inline-flex items-center justify-center rounded-sm border border-black bg-black px-4 py-2 text-sm font-medium text-white"
    data-pwa-install-button
>
    Install App
</button>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const installButton = document.querySelector('[data-pwa-install-button]');

        if (!installButton) {
            return;
        }

        const showButton = () => {
            installButton.classList.remove('d-none', 'hidden');
        };

        const hideButton = () => {
            installButton.classList.add('d-none', 'hidden');
        };

        if (window.deferredPrompt) {
            showButton();
        }

        window.addEventListener('pwa:installable', showButton);
        window.addEventListener('pwa:installed', hideButton);

        installButton.addEventListener('click', async () => {
            if (!window.deferredPrompt) {
                return;
            }

            window.deferredPrompt.prompt();
            await window.deferredPrompt.userChoice;
            window.deferredPrompt = null;
            hideButton();
        });
    });
</script>
