<?php

namespace App\Services\Payment;

/**
 * Strategy Pattern - Strateji arayüzü.
 * Tüm ödeme yöntemleri bu sözleşmeye uymak zorundadır.
 */
interface PaymentStrategy
{
    /** Arayüzde gösterilecek ad. */
    public function label(): string;

    /** Yönteme özel komisyon dahil toplam tutar. */
    public function calculateTotal(float $amount): float;

    /** Ödemeyi gerçekleştirir (burada simüle edilir) ve bir sonuç mesajı döner. */
    public function pay(float $amount): string;
}
