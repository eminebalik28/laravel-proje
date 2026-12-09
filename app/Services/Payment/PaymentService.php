<?php

namespace App\Services\Payment;

use InvalidArgumentException;

/**
 * Strategy Pattern - Context (bağlam) sınıfı.
 * Hangi stratejinin kullanılacağını çalışma zamanında seçer;
 * ödeme yöntemine özel hiçbir if/else içermez.
 */
class PaymentService
{
    /** @var array<string, PaymentStrategy> */
    private array $strategies;

    public function __construct()
    {
        // Yeni bir ödeme yöntemi eklemek: yeni sınıf yaz + buraya tek satır ekle.
        $this->strategies = [
            'credit_card'   => new CreditCardPayment(),
            'paypal'        => new PayPalPayment(),
            'bank_transfer' => new BankTransferPayment(),
        ];
    }

    /** @return array<string, string> anahtar => etiket */
    public function methods(): array
    {
        return array_map(fn (PaymentStrategy $s) => $s->label(), $this->strategies);
    }

    /** @return array{total: float, message: string} */
    public function process(string $method, float $amount): array
    {
        $strategy = $this->strategies[$method]
            ?? throw new InvalidArgumentException("Desteklenmeyen ödeme yöntemi: {$method}");

        return [
            'total'   => $strategy->calculateTotal($amount),
            'message' => $strategy->pay($amount),
        ];
    }
}
