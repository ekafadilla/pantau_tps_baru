<?php

namespace App\Services;

use App\Models\PushSubscription;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class PushNotificationService
{
    /**
     * Kirim notifikasi ke satu pengguna.
     */
    public function sendToUser(
        int $userId,
        string $title,
        string $body,
        string $url = '/',
        ?string $tag = null
    ): array {
        $subscriptions = PushSubscription::where('user_id', $userId)->get();

        return $this->sendToSubscriptions(
            $subscriptions,
            $title,
            $body,
            $url,
            $tag
        );
    }

    /**
     * Kirim notifikasi ke beberapa pengguna.
     */
    public function sendToUsers(
        array $userIds,
        string $title,
        string $body,
        string $url = '/',
        ?string $tag = null
    ): array {
        $userIds = array_values(array_unique(array_filter(
            array_map('intval', $userIds),
            fn ($id) => $id > 0
        )));

        if (empty($userIds)) {
            return $this->emptyResult();
        }

        $subscriptions = PushSubscription::whereIn('user_id', $userIds)->get();

        return $this->sendToSubscriptions(
            $subscriptions,
            $title,
            $body,
            $url,
            $tag
        );
    }

    /**
     * Kirim notifikasi ke seluruh pengguna berdasarkan role.
     * Role: admin, uptd, supir, masyarakat.
     */
    public function sendToRole(
        string $role,
        string $title,
        string $body,
        string $url = '/',
        ?string $tag = null
    ): array {
        $subscriptions = PushSubscription::whereHas(
            'user',
            fn ($query) => $query->where('role', $role)
        )->get();

        return $this->sendToSubscriptions(
            $subscriptions,
            $title,
            $body,
            $url,
            $tag
        );
    }

    /**
     * Kirim notifikasi kepada UPTD berdasarkan wilayah.
     */
    public function sendToUptd(
        int $idWilayah,
        string $title,
        string $body,
        string $url = '/',
        ?string $tag = null
    ): array {
        $subscriptions = PushSubscription::whereHas(
            'user',
            fn ($query) => $query
                ->where('role', 'uptd')
                ->where('id_wilayah', $idWilayah)
        )->get();

        return $this->sendToSubscriptions(
            $subscriptions,
            $title,
            $body,
            $url,
            $tag
        );
    }

    /**
     * Mempertahankan kompatibilitas fitur notifikasi Admin lama.
     */
    public function sendToAdmins(
        string $title,
        string $body,
        string $url = '/'
    ): array {
        $subscriptions = PushSubscription::whereHas(
            'user',
            fn ($query) => $query->where('role', 'admin')
        )->get();

        return $this->sendToSubscriptions(
            $subscriptions,
            $title,
            $body,
            $url,
            'pantau-tps-admin'
        );
    }

    /**
     * Proses utama pengiriman Push Notification.
     */
    private function sendToSubscriptions(
        $subscriptions,
        string $title,
        string $body,
        string $url = '/',
        ?string $tag = null
    ): array {
        $result = [
            'total' => $subscriptions->count(),
            'success' => 0,
            'failed' => 0,
            'expired' => 0,
        ];

        if ($subscriptions->isEmpty()) {
            return $result;
        }

        try {
            $auth = [
                'VAPID' => [
                    'subject' => config('webpush.subject'),
                    'publicKey' => config('webpush.public_key'),
                    'privateKey' => config('webpush.private_key'),
                ],
            ];

            $webPush = new WebPush($auth, [
                'TTL' => 300,
                'urgency' => 'normal',
            ]);

            // Tag unik agar notifikasi berbeda tidak saling menimpa.
            $notificationTag = $tag ?? 'pantau-tps-' . Str::uuid();

            foreach ($subscriptions as $item) {
                try {
                    $subscription = Subscription::create([
                        'endpoint' => $item->endpoint,
                        'publicKey' => $item->public_key,
                        'authToken' => $item->auth_token,
                        'contentEncoding' => $item->content_encoding,
                    ]);

                    $payload = json_encode([
                        'title' => $title,
                        'body' => $body,
                        'url' => $url,
                        'tag' => $notificationTag,
                    ], JSON_THROW_ON_ERROR);

                    $report = $webPush->sendOneNotification(
                        $subscription,
                        $payload
                    );

                    if ($report->isSuccess()) {
                        $result['success']++;
                    } else {
                        $result['failed']++;

                        if ($report->isSubscriptionExpired()) {
                            $item->delete();
                            $result['expired']++;
                        }

                        Log::warning('Push notification gagal', [
                            'subscription_id' => $item->id,
                            'user_id' => $item->user_id,
                            'reason' => $report->getReason(),
                        ]);
                    }
                } catch (\Throwable $exception) {
                    $result['failed']++;

                    Log::error('Push notification exception', [
                        'subscription_id' => $item->id,
                        'user_id' => $item->user_id,
                        'message' => $exception->getMessage(),
                    ]);
                }
            }
        } catch (\Throwable $exception) {
            Log::error('Push notification service error', [
                'message' => $exception->getMessage(),
            ]);

            $result['failed'] += $result['total'] - $result['failed'];
        }

        return $result;
    }

    
    private function emptyResult(): array
    {
        return [
            'total' => 0,
            'success' => 0,
            'failed' => 0,
            'expired' => 0,
        ];
    }
}
