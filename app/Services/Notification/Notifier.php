<?php

namespace App\Services\Notification;

/** Factory'nin ürettiği tüm nesnelerin ortak arayüzü (Product). */
interface Notifier
{
    public function send(string $to, string $message): void;
}
