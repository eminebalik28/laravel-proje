<?php

namespace App\Services\Notification;

use Illuminate\Support\Facades\Log;

class EmailNotifier implements Notifier
{
    public function send(string $to, string $message): void
    {
        // Gerçek projede Mail::to($to)->send(...) kullanılırdı. Ödevde log'a yazılır.
        Log::info("[E-POSTA] Alıcı: {$to} | Mesaj: {$message}");
    }
}
