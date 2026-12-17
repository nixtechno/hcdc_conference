<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VipNotificationService
{
    protected string $appId;
    protected string $restApiKey;
    protected string $endpoint = 'https://onesignal.com/api/v1/notifications';

    public function __construct()
    {
        $this->appId      = config('services.onesignal.app_id', '');
        $this->restApiKey = config('services.onesignal.rest_api_key', '');
    }

    /**
     * Send a push notification to all subscribed devices (the "All" segment).
     */
    public function notifyAll(string $title, string $body, array $data = []): void
    {
        $this->send([
            'included_segments' => ['All'],
        ], $title, $body, $data);
    }

    /**
     * Send a push notification to a specific user by their database ID.
     * OneSignal maps this to the external_user_id set on login from the app.
     */
    public function notifyUser(int $userId, string $title, string $body, array $data = []): void
    {
        $this->send([
            'include_external_user_ids'       => [(string) $userId],
            'channel_for_external_user_ids'   => 'push',
        ], $title, $body, $data);
    }

    /**
     * Send a push notification to all users holding any of the given roles.
     */
    public function notifyRoles(array $roles, string $title, string $body, array $data = []): void
    {
        $userIds = User::whereHas('roles', fn($q) => $q->whereIn('name', $roles))
            ->pluck('id')
            ->map(fn($id) => (string) $id)
            ->all();

        if (empty($userIds)) return;

        $this->send([
            'include_external_user_ids'     => $userIds,
            'channel_for_external_user_ids' => 'push',
        ], $title, $body, $data);
    }

    // ─── Internal ─────────────────────────────────────────────────────────────

    protected function send(array $targeting, string $title, string $body, array $data): void
    {
        if (!$this->appId || !$this->restApiKey) {
            Log::warning('OneSignal: ONESIGNAL_APP_ID or ONESIGNAL_REST_API_KEY not configured.');
            return;
        }

        $payload = array_merge($targeting, [
            'app_id'   => $this->appId,
            'headings' => ['en' => $title],
            'contents' => ['en' => $body],
            'data'     => array_map('strval', $data),
        ]);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . $this->restApiKey,
                'Content-Type'  => 'application/json',
            ])->post($this->endpoint, $payload);

            if (!$response->successful()) {
                Log::warning('OneSignal send failed', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('OneSignal exception: ' . $e->getMessage());
        }
    }
}
