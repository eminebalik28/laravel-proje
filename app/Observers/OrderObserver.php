<?php

namespace App\Observers;

use App\Models\Order;
use App\Services\Notification\NotificationFactory;
use Illuminate\Support\Facades\Log;

/**
 * Observer Pattern - Eloquent model olaylarını (created, updated...) dinler.
 * Sipariş sınıfı bildirimden habersizdir; gözlemci olay olunca devreye girer.
 */
class OrderObserver
{
    public function created(Order $order): void
    {
        NotificationFactory::make($order->notification_channel)->send(
            $order->customer_email,
            "Merhaba {$order->customer_name}, #{$order->id} numaralı siparişiniz alındı."
        );
    }

    public function updated(Order $order): void
    {
        if ($order->wasChanged('status')) {
            Log::info("Sipariş #{$order->id} durumu değişti: {$order->status}");
        }
    }
}
