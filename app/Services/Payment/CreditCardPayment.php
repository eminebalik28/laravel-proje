<?php

namespace App\Services\Payment;

class CreditCardPayment implements PaymentStrategy
{
    public function label(): string
    {
        return 'Kredi Kartı';
    }

    public function calculateTotal(float $amount): float
    {
        return round($amount * 1.02, 2); // %2 komisyon
    }

    public function pay(float $amount): string
    {
        return 'Kredi kartı ile ' . $this->calculateTotal($amount) . ' TL çekildi.';
    }
}
