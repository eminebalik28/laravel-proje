<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sipariş Yönetimi - Design Pattern Ödevi</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 860px; margin: 30px auto; padding: 0 16px; color: #222; }
        h1 { font-size: 22px; }
        form { background: #f4f6f8; padding: 16px; border-radius: 8px; display: grid; gap: 10px; }
        label { font-weight: bold; font-size: 14px; }
        input, select { padding: 8px; width: 100%; box-sizing: border-box; }
        button { padding: 10px; background: #2d6cdf; color: #fff; border: 0; border-radius: 6px; cursor: pointer; }
        .ok { background: #e6f6ea; border: 1px solid #9bd3a8; padding: 10px; border-radius: 6px; margin: 12px 0; }
        .err { background: #fdeaea; border: 1px solid #e5a0a0; padding: 10px; border-radius: 6px; margin: 12px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h1>Yeni Sipariş</h1>

    @if (session('success'))
        <div class="ok">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="err">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('orders.store') }}">
        @csrf
        <div><label>Ad Soyad</label><input name="customer_name" value="{{ old('customer_name') }}" required></div>
        <div><label>E-posta</label><input type="email" name="customer_email" value="{{ old('customer_email') }}" required></div>
        <div><label>Tutar (TL)</label><input type="number" step="0.01" name="amount" value="{{ old('amount') }}" required></div>
        <div>
            <label>Ödeme Yöntemi (Strategy)</label>
            <select name="payment_method">
                @foreach ($methods as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Bildirim Kanalı (Factory)</label>
            <select name="notification_channel">
                @foreach ($channels as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit">Siparişi Oluştur</button>
    </form>

    <h1>Siparişler</h1>
    <table>
        <tr><th>#</th><th>Müşteri</th><th>Tutar</th><th>Ödeme</th><th>Bildirim</th><th>Durum</th></tr>
        @forelse ($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->customer_name }}</td>
                <td>{{ number_format($order->amount, 2) }} TL</td>
                <td>{{ $methods[$order->payment_method] ?? $order->payment_method }}</td>
                <td>{{ $channels[$order->notification_channel] ?? $order->notification_channel }}</td>
                <td>{{ $order->status }}</td>
            </tr>
        @empty
            <tr><td colspan="6">Henüz sipariş yok.</td></tr>
        @endforelse
    </table>
</body>
</html>
