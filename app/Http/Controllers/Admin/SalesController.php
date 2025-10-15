<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shop;
use App\Services\Admin\SalesService;

class SalesController extends Controller
{
    protected SalesService $salesService;

    public function __construct(SalesService $salesService)
    {
        $this->salesService = $salesService;
    }

    public function index(Request $request)
    {
        try {
            $shop = Shop::first();
            $filters = [
                'sale_type' => $request->sale_type,
                'transaction_date' => $request->transaction_date,
            ];
            $sales = $this->salesService->getSales($filters);
            return view('admin.pages.sales.index', compact('sales', 'shop'));
        } catch (\Throwable $e) {
            report($e); 
            return response()->view('error.admin500');
        }
    }

    public function SaleShow($sale_id)
    {
        try {
            $sale = $this->salesService->getSaleById($sale_id);
            return view('admin.pages.sales.show', compact('sale'));
        } catch (\Throwable $e) {
            report($e); 
            return response()->view('error.admin500');
        }
    }
}
