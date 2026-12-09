<?php

namespace App\Repositories;

use App\Models\Order;
use Illuminate\Support\Collection;

/** Sözleşmenin Eloquent (veritabanı) ile gerçeklenmiş hali. */
class EloquentOrderRepository implements OrderRepositoryInterface
{
    public function all(): Collection
    {
        return Order::latest()->get();
    }

    public function find(int $id): ?Order
    {
        return Order::find($id);
    }

    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function update(Order $order, array $data): Order
    {
        $order->update($data);

        return $order;
    }
}
