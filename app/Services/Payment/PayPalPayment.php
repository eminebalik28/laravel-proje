<?php

namespace App\Services\Payment;

class PayPalPayment implements PaymentStrategy
{
    public function label(): string
    {
        return 'PayPal';
    }

    public function calculateTotal(float $amount): float
    {
        return round($amount * 1.035, 2); // %3,5 komisyon
    }

    public function pay(float $amount): string
    {
        return 'PayPal hesabından ' . $this->calculateTotal($amount) . ' TL tahsil edildi.';
    }
}
