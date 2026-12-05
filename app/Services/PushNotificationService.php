<?php

namespace App\Services;

use App\Models\PushSubscription;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class PushNotificationService
{
    public function sendToAdmins(
        string $title,
        string $body,
        string $url = '/'
    ): array {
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

        $subscriptions = PushSubscription::whereHas(
            'user',
            fn ($query) => $query->where('role', 'admin')
        )->get();

        $result = [
            'total' => $subscriptions->count(),
            'success' => 0,
            'failed' => 0,
            'expired' => 0,
        ];

        foreach ($subscriptions as $item) {
            try {
                $subscription = Subscription::create([
                    'endpoint' => $item->endpoint,
                    'publicKey' => $item->public_key,
                    'authToken' => $item->auth_token,
                    'contentEncoding' => $item->content_encoding,
                ]);

                $report = $webPush->sendOneNotification(
                    $subscription,
                    json_encode([
                        'title' => $title,
                        'body' => $body,
                        'url' => $url,
                        'tag' => 'pantau-tps-admin',
                    ], JSON_THROW_ON_ERROR)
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
                        'reason' => $report->getReason(),
                    ]);
                }
            } catch (\Throwable $exception) {
                $result['failed']++;

                Log::error('Push notification exception', [
                    'subscription_id' => $item->id,
                    'message' => $exception->getMessage(),
                ]);
            }
        }

        return $result;
    }
}