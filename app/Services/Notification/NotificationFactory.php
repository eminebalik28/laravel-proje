<?php

namespace App\Services\Notification;

use InvalidArgumentException;

/**
 * Factory Pattern - Hangi bildirim nesnesinin oluşturulacağına karar verir.
 * İstemci kod "new EmailNotifier()" gibi somut sınıfları bilmek zorunda kalmaz.
 */
class NotificationFactory
{
    public static function make(string $channel): Notifier
    {
        return match ($channel) {
            'email' => new EmailNotifier(),
            'sms'   => new SmsNotifier(),
            'push'  => new PushNotifier(),
            default => throw new InvalidArgumentException("Bilinmeyen bildirim kanalı: {$channel}"),
        };
    }

    /** @return array<string, string> */
    public static function channels(): array
    {
        return ['email' => 'E-posta', 'sms' => 'SMS', 'push' => 'Push Bildirimi'];
    }
}
