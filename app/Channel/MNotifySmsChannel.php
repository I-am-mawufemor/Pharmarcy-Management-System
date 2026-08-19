<?php
namespace App\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MNotifySmsChannel
{
    public function send($notifiable, Notification $notification): bool
    {
            if (!method_exists($notification, 'toSms')) {
            return false; 
        }
        $message = $notification->toSms($notifiable);
        $to = $notifiable->routeNotificationFor('sms') ?? $notifiable->phone;

        $response = Http::timeout(10)
            ->connectTimeout(5)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post('https://api.mnotify.com/api/sms/quick', [
                'recipient'     => [$to],
                'sender'        => 'techandfun',
                'message'       => $message,
                'is_schedule'   => false,
                'schedule_date' => '',
            ] + ['key' => config('services.mnotify.key')]);
        // Note: mNotify expects key as query param — see below

        Log::debug('SMS DEBUG', [
            'status'   => $response->status(),
            'body'     => $response->body(),
        ]);

        if (!$response->successful()) {
            Log::error("SMS failed for {$to}: " . $response->body());
            return false;
        }

        $decoded = $response->json();

        if (($decoded['status'] ?? null) !== 'success') {
            Log::error("SMS failed for {$to}: " . $response->body());
            return false;
        }

        return true;
    }
}