<?php

namespace App\Services\Notification;

use Illuminate\Support\Facades\Log;

class SmsNotifier implements Notifier
{
    public function send(string $to, string $message): void
    {
        Log::info("[SMS] Alıcı: {$to} | Mesaj: {$message}");
    }
}
