<?php

namespace App\Services\Admin;

use App\Models\Order;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Mail\OrderOutForDeliveryMail;
use App\Mail\OrderReadyForPickupMail;
use App\Mail\OrderShippedMail;
use Illuminate\Support\Facades\Mail;

class OrderService
{
    public function getOrdersAndCards(Request $request): array
    {
        $query = Order::with(['customer.user'])
            ->when($request->filled('status'), function ($q) use ($request) {
                $status = strtolower($request->status);
                if (in_array($status, ['pending', 'completed', 'cancelled'])) {
                    $q->where('status', $status);
                }
            }, fn($q) => $q->whereNotIn('status', ['completed', 'cancelled']))
            ->when($request->filled('order_type'), function ($q) use ($request) {
                $type = strtolower($request->order_type);
                if (in_array($type, ['local', 'nationwide'])) {
                    $q->where('order_type', $type);
                }
            });

        $orders = $query->latest()->paginate(10);

        $stats = Order::select('status', DB::raw('COUNT(*) as total'))
            ->whereIn('status', ['pending', 'completed', 'cancelled'])
            ->groupBy('status')
            ->pluck('total', 'status');

        $cards = [
            ['title' => 'Total Orders', 'value' => Order::count(), 'type' => 'Orders', 'icon' => 'fas fa-shopping-cart', 'color' => 'text-primary'],
            ['title' => 'Pending', 'value' => $stats['pending'] ?? 0, 'type' => 'Orders', 'icon' => 'fas fa-clock', 'color' => 'text-warning'],
            ['title' => 'Completed', 'value' => $stats['completed'] ?? 0, 'type' => 'Orders', 'icon' => 'fas fa-check-circle', 'color' => 'text-success'],
            ['title' => 'Cancelled', 'value' => $stats['cancelled'] ?? 0, 'type' => 'Orders', 'icon' => 'fas fa-times-circle', 'color' => 'text-danger'],
        ];

        return [$orders, $cards];
    }

    public function getOrderById(int $orderId): Order
    {
        return Order::with(['customer.user', 'orderItems.product.inventory', 'shipment'])
            ->findOrFail($orderId);
    }

    public function updateStatus(
        int $orderId,
        string $status,
        ?string $estimatedDate = null,
        ?string $courier = null,
        ?string $trackingNumber = null,
        ?string $expectedDeliveryDate = null
    ): Order
    {
        return DB::transaction(function () use (
            $orderId, 
            $status, 
            $estimatedDate, 
            $courier, 
            $trackingNumber, 
            $expectedDeliveryDate
        ) {
            $order = $this->getOrderById($orderId);
            $order->status = $status;
    
            match ($status) {
                'completed' => $this->handleCompleted($order, $expectedDeliveryDate),
                'cancelled' => $this->handleCancelled($order),
                'out_for_delivery' => $this->handleOutForDelivery($order, $estimatedDate),
                'ready_for_pick_up' => $this->handleReadyForPickup($order),
                'shipped' => $this->handleShipped($order, $courier, $trackingNumber, $expectedDeliveryDate),
                default => null,
            };
    
            $order->save();
    
            return $order;
        });
    }
    

    public function autoCompleteShippedOrders(): int
    {
        $updatedCount = 0;

        Order::where('status', 'shipped')
            ->where(function ($q) {
                $q->whereHas('shipment', fn($sq) => $sq->whereDate('expected_delivery_date', '<=', now()->toDateString()))
                  ->orWhereDate('expected_delivery_date', '<=', now()->toDateString());
            })
            ->with('shipment')
            ->chunkById(100, function ($orders) use (&$updatedCount) {
                foreach ($orders as $order) {
                    $this->updateStatus($order->order_id, 'completed');
                    $updatedCount++;
                }
            });

        return $updatedCount;
    }

    private function handleCompleted(Order $order, ?string $expectedDeliveryDate): void
    {
        $order->payment_status = $order->payment_status === 'unpaid' ? 'paid' : $order->payment_status;
        $order->delivered_at = $expectedDeliveryDate;

        if ($order->shipment) {
            $order->shipment->update(['delivered_at' => now()]);
        }

        $sale = Sale::create([
            'order_id'    => $order->order_id,
            'customer_id' => $order->customer->customer_id,
            'sale_type'   => 'online_order',
            'sale_date'   => now(),
            'amount_pay'  => $order->grand_total,
            'change'      => 0,
            'grand_total' => $order->grand_total,
        ]);

        foreach ($order->orderItems as $item) {
            SaleItem::create([
                'sale_id'    => $sale->sale_id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => $item->price,
                'discount'   => $item->discount ?? 0,
               'total'       => $order->subtotal
            ]);
        }
    }

    private function handleCancelled(Order $order): void
    {
        foreach ($order->orderItems as $item) {
            $inventory = $item->product->inventory ?? null;
            if ($inventory) {
                $inventory->available_stock += $item->quantity;
                $inventory->save();
            }
        }
    }

    private function handleOutForDelivery(Order $order, ?string $estimatedDate): void
    {
        $order->expected_delivery_date = $estimatedDate;
        Mail::to($order->customer->user->email)
            ->send(new OrderOutForDeliveryMail($order));
    }

    private function handleReadyForPickup(Order $order): void
    {
        $order->expected_delivery_date = now();
        Mail::to($order->customer->user->email)
            ->send(new OrderReadyForPickupMail($order));
    }

    private function handleShipped(Order $order, ?string $courier, ?string $trackingNumber, ?string $expectedDeliveryDate): void
    {
        if ($order->order_type === 'nationwide') {
            $shipment = Shipment::create([
                'order_id'               => $order->order_id,
                'courier'                => $courier,
                'tracking_number'        => $trackingNumber,
                'expected_delivery_date' => $expectedDeliveryDate,
                'shipped_at'             => now(),
            ]);
            $order->setRelation('shipment', $shipment);
        }

        $order->load('customer.user');

        Mail::to($order->customer->user->email)
            ->send(new OrderShippedMail($order));
    }
}
