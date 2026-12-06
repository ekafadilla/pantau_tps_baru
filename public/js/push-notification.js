
document.addEventListener('DOMContentLoaded', async () => {
    const button = document.getElementById('enable-push');

    if (!button) return;

    if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
        button.disabled = true;
        button.textContent = 'Browser tidak mendukung notifikasi';
        return;
    }

    let registration;
    let activeSubscription = null;

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    function updateButton(active) {
        button.disabled = false;

        if (active) {
            button.textContent = 'Nonaktifkan Notifikasi';
            button.classList.remove('btn-outline-success');
            button.classList.add('btn-success');
        } else {
            button.textContent = 'Aktifkan Notifikasi';
            button.classList.remove('btn-success');
            button.classList.add('btn-outline-success');
        }
    }

    async function checkSubscription() {
        try {
            registration = await navigator.serviceWorker.register('/sw.js');

            activeSubscription =
                await registration.pushManager.getSubscription();

            updateButton(!!activeSubscription);

        } catch (error) {
            console.error('Subscription check error:', error);
            updateButton(false);
        }
    }

    await checkSubscription();

    button.addEventListener('click', async () => {
        try {
            button.disabled = true;

            // JIKA SUDAH AKTIF: NONAKTIFKAN
            if (activeSubscription) {
                const response = await fetch('/push/unsubscribe', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        endpoint: activeSubscription.endpoint
                    })
                });

                if (!response.ok) {
                    throw new Error(
                        'Gagal menghapus subscription dari server.'
                    );
                }

                await activeSubscription.unsubscribe();

                activeSubscription = null;

                updateButton(false);

                alert('Notifikasi Pantau TPS berhasil dinonaktifkan.');

                return;
            }

            // JIKA BELUM AKTIF: AKTIFKAN
            let permission = Notification.permission;

            if (permission !== 'granted') {
                permission = await Notification.requestPermission();
            }

            if (permission !== 'granted') {
                throw new Error('Izin notifikasi belum diberikan.');
            }

            const keyResponse = await fetch('/push/public-key', {
                headers: { 'Accept': 'application/json' }
            });

            if (!keyResponse.ok) {
                throw new Error('Gagal mengambil VAPID Public Key.');
            }

            const { publicKey } = await keyResponse.json();

            const padding = '='.repeat(
                (4 - publicKey.length % 4) % 4
            );

            const applicationServerKey = Uint8Array.from(
                atob(
                    publicKey.replace(/-/g, '+').replace(/_/g, '/') + padding
                ),
                char => char.charCodeAt(0)
            );

            activeSubscription =
                await registration.pushManager.getSubscription();

            if (!activeSubscription) {
                activeSubscription =
                    await registration.pushManager.subscribe({
                        userVisibleOnly: true,
                        applicationServerKey
                    });
            }

            const response = await fetch('/push/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(activeSubscription.toJSON())
            });

            if (!response.ok) {
                throw new Error(
                    'Gagal menyimpan subscription ke server.'
                );
            }

            updateButton(true);

            alert('Notifikasi Pantau TPS berhasil diaktifkan.');

        } catch (error) {
            console.error('Push notification error:', error);

            alert(error.message || 'Terjadi kesalahan.');

            await checkSubscription();
        }
    });
});
