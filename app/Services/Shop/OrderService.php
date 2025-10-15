<?php

namespace App\Services\Shop;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderService
{
    public function getCustomerOrders($perPage = 9, ?string $status = null)
    {
        $customer = Auth::user()->customer;

        if (!$customer) return collect();

        $query = $customer->orders()->with('customer')->orderBy('placed_at', 'desc');

        if ($status) {
            $query->where('status', strtolower($status));
        } else {
            $query->whereNotIn('status', ['completed', 'cancelled', 'failed']);
        }

        return $query->paginate($perPage)->withQueryString();
    }    

    public function getCustomerOrder(int $orderId): Order
    {
        $customer = Auth::user()->customer;

        return Order::with('orderItems.product', 'address')
            ->where('customer_id', $customer->customer_id)
            ->findOrFail($orderId);
    }
}
