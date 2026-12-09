<?php

namespace App\Http\Controllers\Karsilastirma;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * KARŞILAŞTIRMA İÇİN: Aynı işin Design Pattern KULLANILMADAN yazılmış hali.
 * Ödeme, bildirim ve veritabanı mantığı tek metotta iç içe geçmiştir.
 */
class OrderControllerWithoutPattern extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name'        => 'required|string|max:100',
            'customer_email'       => 'required|email',
            'amount'               => 'required|numeric|min:1',
            'payment_method'       => 'required|in:credit_card,paypal,bank_transfer',
            'notification_channel' => 'required|in:email,sms,push',
        ]);

        $order = Order::create($data + ['status' => 'pending']);

        // Bildirim: her yeni kanal için buraya yeni elseif eklenir
        $text = "Merhaba {$order->customer_name}, #{$order->id} numaralı siparişiniz alındı.";
        if ($data['notification_channel'] === 'email') {
            Log::info("[E-POSTA] Alıcı: {$order->customer_email} | Mesaj: {$text}");
        } elseif ($data['notification_channel'] === 'sms') {
            Log::info("[SMS] Alıcı: {$order->customer_email} | Mesaj: {$text}");
        } elseif ($data['notification_channel'] === 'push') {
            Log::info("[PUSH] Alıcı: {$order->customer_email} | Mesaj: {$text}");
        }

        // Ödeme: her yeni yöntem için buraya yeni elseif eklenir
        $amount = (float) $data['amount'];
        if ($data['payment_method'] === 'credit_card') {
            $total = round($amount * 1.02, 2);
            $message = "Kredi kartı ile {$total} TL çekildi.";
        } elseif ($data['payment_method'] === 'paypal') {
            $total = round($amount * 1.035, 2);
            $message = "PayPal hesabından {$total} TL tahsil edildi.";
        } else {
            $total = round($amount, 2);
            $message = "Havale bekleniyor. Ödenecek tutar: {$total} TL.";
        }

        $order->update([
            'amount' => $total,
            'status' => $data['payment_method'] === 'bank_transfer' ? 'awaiting_transfer' : 'paid',
        ]);

        return redirect()->route('orders.index')->with('success', $message);
    }
}
