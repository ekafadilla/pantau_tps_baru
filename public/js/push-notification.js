document.addEventListener('DOMContentLoaded', async () => {
    const button = document.getElementById('enable-push');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
        if (button) {
            button.disabled = true;
            button.innerHTML = '<i class="bi bi-bell"></i>';
            button.title = 'Browser tidak mendukung notifikasi';
        }
        return;
    }

    let registration;
    let activeSubscription = null;

    function updateButton(active) {
        if (!button) return;
        button.disabled = false;

        if (active) {
            button.innerHTML = '<i class="bi bi-bell-fill"></i>';
            button.title = 'Nonaktifkan Notifikasi';

            button.classList.remove('btn-outline-success');
            button.classList.add('btn-success');
        } else {
            button.innerHTML = '<i class="bi bi-bell"></i>';
            button.title = 'Aktifkan Notifikasi';

            button.classList.remove('btn-success');
            button.classList.add('btn-outline-success');
        }
    }

    async function syncSubscriptionToServer(sub) {
        if (!sub || !csrfToken) return;
        try {
            await fetch('/push/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(sub.toJSON())
            });
        } catch (err) {
            console.error('Sync subscription error:', err);
        }
    }

    async function checkSubscription() {
        try {
            registration = await navigator.serviceWorker.register('/sw.js');
            activeSubscription = await registration.pushManager.getSubscription();

            if (activeSubscription) {
                // Otomatis perbarui pemilik perangkat di server sesuai user yang sedang login
                await syncSubscriptionToServer(activeSubscription);
            }

            updateButton(!!activeSubscription);
        } catch (error) {
            console.error('Subscription check error:', error);
            updateButton(false);
        }
    }

    await checkSubscription();

    if (!button) return;

    button.addEventListener('click', async () => {
        try {
            button.disabled = true;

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
                    throw new Error('Gagal menghapus subscription dari server.');
                }

                await activeSubscription.unsubscribe();
                activeSubscription = null;
                updateButton(false);
                alert('Notifikasi Pantau TPS berhasil dinonaktifkan.');
                return;
            }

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
            const padding = '='.repeat((4 - publicKey.length % 4) % 4);
            const applicationServerKey = Uint8Array.from(
                atob(publicKey.replace(/-/g, '+').replace(/_/g, '/') + padding),
                char => char.charCodeAt(0)
            );

            activeSubscription = await registration.pushManager.getSubscription();

            if (!activeSubscription) {
                activeSubscription = await registration.pushManager.subscribe({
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
                throw new Error('Gagal menyimpan subscription ke server.');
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