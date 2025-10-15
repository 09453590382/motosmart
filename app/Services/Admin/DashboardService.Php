<?php

namespace App\Services\Admin;

use App\Models\Product;
use App\Models\User;
use App\Models\OrderItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public const CUSTOMER_ROLE = 2;

    public function getDashboardData(int $month, int $year): array
    {
        $today = Carbon::now();
        return [
            'currentDay'       => $today->day,
            'currentMonth'     => $today->month,
            'currentYear'      => $today->year,
            'month'            => $month,
            'year'             => $year,
            'startOfMonth'     => $this->getStartOfMonth($month, $year),
            'daysInMonth'      => $this->getDaysInMonth($month, $year),
            'cards'            => $this->getDashboardCards(),
            'recentProducts'   => $this->getRecentProducts(),
            'recentSaleItems' => $this->getRecentSaleItems(),
            'dailySales'       => $this->getDailySales(),
            'weeklySales'      => $this->getWeeklySales(),
            'overallRevenue'   => $this->getOverallRevenue(),
            'revenueBreakdown' => $this->getRevenueBreakdown(),
            'onlineVsWalkin'   => $this->getOnlineVsWalkin(), 
            'salesTrends'      => $this->getSalesTrends($month, $year),
            'dailyServiceRevenue'    => $this->getDailyServiceRevenue(),
            'weeklyServiceRevenue'   => $this->getWeeklyServiceRevenue(),
            'lastWeekServiceRevenue' => $this->getLastWeekServiceRevenue(),
        ];
    }
    
    private function getStartOfMonth(int $month, int $year): int
    {
        $firstDay = Carbon::create($year, $month, 1);
        return $firstDay->dayOfWeek;
    }

    private function getDaysInMonth(int $month, int $year): int
    {
        return Carbon::create($year, $month, 1)->daysInMonth;
    }

    private function getDashboardCards(): array
    {
        $totalProducts = Product::where('status', 'Active')->count();
        $totalUsers = User::where('role_id', self::CUSTOMER_ROLE)->count();
        $totalorder = OrderItem::with('product')->count();
        $totalbooking = Booking::with('service')->count();

        return [
            [
                'title' => 'Store Products',
                'value' => $totalProducts,
                'icon'  => 'fas fa-boxes bg-primary text-primary p-2 rounded bg-opacity-25',
            ],
            [
                'title' => 'Customer',
                'value' => $totalUsers,
                'icon'  => 'fas fa-user bg-success text-success p-2 rounded bg-opacity-25',
            ],
            [
                'title' => 'Order Items',
                'value' => $totalorder, 
                'icon'  => 'fas fa-shopping-cart bg-info text-info p-2 rounded bg-opacity-25',
            ],
            [
                'title' => 'Booking',
                'value' => $totalbooking,
                'icon'  => 'fas fa-user bg-secondary text-secondary p-2 rounded bg-opacity-25',
            ],
        ];
    }

    public function getTotalProductValue(): float
    {
        return Product::with('inventory')
            ->get()
            ->sum(function($product) {
                return ($product->cost_price ?? 0) * ($product->inventory->instock ?? 0);
            });
    }

    public function getTotalSoldProductValue(): float
    {
        return Sale::sum('grand_total');
    }

    public function getTodaySalesTotal(): float
    {
        return Sale::whereDate('sale_date', now()->toDateString())
            ->sum('grand_total');
    }

    private function getRecentProducts()
    {
        return Product::with('category')->latest()->take(5)->get();
    }

    private function getRecentSaleItems()
    {
        return SaleItem::with('product.category')
            ->select('product_id', DB::raw('SUM(quantity) as total_quantity'), 
            DB::raw('AVG(price) as price'), DB::raw('SUM(total) as total_revenue'))
            ->groupBy('product_id')
            ->latest()
            ->take(5)
            ->get();
    }

    private function getWeeklySales(): float
    {
        $today = Carbon::now();
        $weekStart = $today->copy()->startOfWeek();
        $weekEnd = $today->copy()->endOfWeek();

        return Sale::whereBetween('sale_date', [$weekStart, $weekEnd])
            ->sum('grand_total');
    }

    private function getDailySales()
    {
        $today = Carbon::now();
        $weekStart = $today->copy()->startOfWeek();
        $weekEnd = $today->copy()->endOfWeek();

        return Sale::select(
                DB::raw('DATE(sale_date) as date'),
                DB::raw('SUM(grand_total) as total')
            )
            ->whereBetween('sale_date', [$weekStart, $weekEnd])
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');
    }

    public function getLastWeekSales(): float
    {
        $today = Carbon::now();
        $lastWeekStart = $today->copy()->subWeek()->startOfWeek();
        $lastWeekEnd = $today->copy()->subWeek()->endOfWeek();

        return Sale::whereBetween('sale_date', [$lastWeekStart, $lastWeekEnd])
            ->sum('grand_total');
    }

    public function getProductSalesShare(): array
    {
        $productSales = SaleItem::select(
                'product_id',
                DB::raw('SUM(total) as total_sales')
            )
            ->groupBy('product_id')
            ->with('product')
            ->get();
    
        $labels = [];
        $data = [];
        $topProducts = [];
    
        foreach ($productSales as $item) {
            if ($item->product) {
                $labels[] = $item->product->product_name;
                $data[] = round($item->total_sales, 2);
    
                $topProducts[] = [
                    'product_name' => $item->product->product_name,
                    'total' => round($item->total_sales, 2),
                ];
            }
        }
        return [
            'labels' => $labels,
            'data' => $data,
            'topProducts' => array_slice($topProducts, 0, 3), 
        ];
    }
    
    public function getOverallRevenue(): array
    {
        $productRevenue = Sale::sum('grand_total');

        $serviceRevenue = Booking::with('service')
            ->where('status', 'Completed')
            ->get()
            ->sum(fn($booking) => optional($booking->service)->price ?? 0);

        return [
            'productRevenue' => $productRevenue,
            'serviceRevenue' => $serviceRevenue,
            'totalRevenue'   => $productRevenue + $serviceRevenue,
        ];
    }

    public function getRevenueBreakdown(): array
    {
        $revenues = $this->getOverallRevenue();

        return [
            'labels' => ['Products', 'Services'],
            'data'   => [
                round($revenues['productRevenue'], 2),
                round($revenues['serviceRevenue'], 2),
            ],
            'total'  => $revenues['totalRevenue'],
        ];
    }

    public function getOnlineVsWalkin(): array
    {
        $onlineSales = Sale::where('sale_type', 'online_order')->sum('grand_total');
        $walkinSales = Sale::where('sale_type', 'walk_in')->sum('grand_total');

        return [
            'labels' => ['Online Orders', 'Walk-in'],
            'data'   => [
                round($onlineSales, 2),
                round($walkinSales, 2),
            ],
            'total'  => $onlineSales + $walkinSales,
        ];
    }

    public function getSalesTrends(int $month, int $year, string $mode = 'daily'): array
    {
        $labels = [];
        $data = [];
        switch($mode) {
            case 'daily':
                $sales = Sale::select(
                        DB::raw('DAY(sale_date) as day'),
                        DB::raw('SUM(grand_total) as total')
                    )
                    ->whereYear('sale_date', $year)
                    ->whereMonth('sale_date', $month)
                    ->groupBy('day')
                    ->orderBy('day')
                    ->pluck('total', 'day');
    
                $daysInMonth = Carbon::create($year, $month, 1)->daysInMonth;
    
                for ($day = 1; $day <= $daysInMonth; $day++) {
                    $labels[] = $day;
                    $data[] = $sales[$day] ?? 0;
                }
                break;
    
            case 'monthly':
                $sales = Sale::select(
                        DB::raw('MONTH(sale_date) as month'),
                        DB::raw('SUM(grand_total) as total')
                    )
                    ->whereYear('sale_date', $year)
                    ->groupBy('month')
                    ->orderBy('month')
                    ->pluck('total', 'month');
    
                for ($m = 1; $m <= 12; $m++) {
                    $labels[] = Carbon::create()->month($m)->format('M');
                    $data[] = $sales[$m] ?? 0;
                }
                break;
    
            case 'yearly':
                $sales = Sale::select(
                        DB::raw('YEAR(sale_date) as year'),
                        DB::raw('SUM(grand_total) as total')
                    )
                    ->groupBy('year')
                    ->orderBy('year')
                    ->pluck('total', 'year');
    
                $years = Sale::select(DB::raw('YEAR(sale_date) as year'))->distinct()->pluck('year');
                foreach ($years as $y) {
                    $labels[] = $y;
                    $data[] = $sales[$y] ?? 0;
                }
                break;
        }
    
        return [
            'labels' => $labels,
            'data'   => $data,
        ];
    }

    public function getWeeklyServiceRevenue(): float
    {
        $today = Carbon::now();
        $weekStart = $today->copy()->startOfWeek();
        $weekEnd = $today->copy()->endOfWeek();

        return Booking::with('service')
            ->where('status', 'Completed')
            ->whereBetween('created_at', [$weekStart, $weekEnd])
            ->get()
            ->sum(fn($booking) => optional($booking->service)->price ?? 0);
    }

    public function getDailyServiceRevenue()
    {
        $today = Carbon::now();
        $weekStart = $today->copy()->startOfWeek();
        $weekEnd = $today->copy()->endOfWeek();

        $bookings = Booking::with('service')
            ->where('status', 'Completed')
            ->whereBetween('created_at', [$weekStart, $weekEnd])
            ->get();

        $dailyRevenue = [];

        foreach ($bookings as $booking) {
            $date = $booking->created_at->toDateString();
            $price = optional($booking->service)->price ?? 0;

            if (!isset($dailyRevenue[$date])) {
                $dailyRevenue[$date] = 0;
            }

            $dailyRevenue[$date] += $price;
        }
        return collect($dailyRevenue);
    }

    public function getLastWeekServiceRevenue(): float
    {
        $today = Carbon::now();
        $lastWeekStart = $today->copy()->subWeek()->startOfWeek();
        $lastWeekEnd = $today->copy()->subWeek()->endOfWeek();

        return Booking::with('service')
            ->where('status', 'Completed')
            ->whereBetween('created_at', [$lastWeekStart, $lastWeekEnd])
            ->get()
            ->sum(fn($booking) => optional($booking->service)->price ?? 0);
    }

}
