<?php

namespace App\Services\Notification;

use Illuminate\Support\Facades\Log;

class PushNotifier implements Notifier
{
    public function send(string $to, string $message): void
    {
        Log::info("[PUSH] Alıcı: {$to} | Mesaj: {$message}");
    }
}
