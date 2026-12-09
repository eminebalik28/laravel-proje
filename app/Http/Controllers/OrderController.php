<?php

namespace App\Http\Controllers;

use App\Repositories\OrderRepositoryInterface;
use App\Services\Notification\NotificationFactory;
use App\Services\Payment\PaymentService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Bağımlılıklar Laravel'in servis konteyneri tarafından enjekte edilir (DI).
    public function __construct(
        private OrderRepositoryInterface $orders,
        private PaymentService $payments,
    ) {
    }

    public function index()
    {
        return view('orders.index', [
            'orders'   => $this->orders->all(),
            'methods'  => $this->payments->methods(),
            'channels' => NotificationFactory::channels(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name'        => 'required|string|max:100',
            'customer_email'       => 'required|email',
            'amount'               => 'required|numeric|min:1',
            'payment_method'       => 'required|in:credit_card,paypal,bank_transfer',
            'notification_channel' => 'required|in:email,sms,push',
        ]);

        // 1) Repository: kayıt oluşturulur -> 2) Observer otomatik bildirim gönderir (Factory ile)
        $order = $this->orders->create($data + ['status' => 'pending']);

        // 3) Strategy: seçilen ödeme yöntemine göre ödeme alınır
        $result = $this->payments->process($data['payment_method'], (float) $data['amount']);

        $this->orders->update($order, [
            'amount' => $result['total'],
            'status' => $data['payment_method'] === 'bank_transfer' ? 'awaiting_transfer' : 'paid',
        ]);

        return redirect()->route('orders.index')->with('success', $result['message']);
    }
}
