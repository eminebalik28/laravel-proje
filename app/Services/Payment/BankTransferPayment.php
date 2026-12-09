<?php

namespace App\Services\Payment;

class BankTransferPayment implements PaymentStrategy
{
    public function label(): string
    {
        return 'Havale / EFT';
    }

    public function calculateTotal(float $amount): float
    {
        return round($amount, 2); // komisyon yok
    }

    public function pay(float $amount): string
    {
        return 'Havale bekleniyor. Ödenecek tutar: ' . $this->calculateTotal($amount) . ' TL.';
    }
}
