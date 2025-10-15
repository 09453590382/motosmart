<?php

namespace App\Services\Admin;

use App\Models\Sale;

class SalesService
{

    public function getSales(array $filters = [], int $perPage = 10)
    {
        $query = Sale::query();
        if (!empty($filters['sale_type']) && $filters['sale_type'] !== 'all') {
            $query->where('sale_type', $filters['sale_type']);
        }
        if (!empty($filters['transaction_date']) && ($filters['sale_type'] ?? '') !== 'all') {
            $query->whereDate('sale_date', $filters['transaction_date']);
        }
        return $query->orderBy('sale_date', 'desc')->paginate($perPage)->withQueryString();
    }

    public function getSaleById(int $saleId)
    {
        return Sale::with([
            'items.product',  
            'order.orderItems'
        ])->findOrFail($saleId);
    }
}
