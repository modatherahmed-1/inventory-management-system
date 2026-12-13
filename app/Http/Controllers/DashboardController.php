<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Total Products
        $totalProducts = Product::count();

        // 2. Stock Summary
        $inStock = Product::where('current_stock', '>', 0)->whereColumn('current_stock', '>', 'minimum_stock')->count();

        $lowStockSummary = Product::where('current_stock', '>', 0)->whereColumn('current_stock', '<=', 'minimum_stock')->count();

        $outOfStock = Product::where('current_stock', '<=', 0)->count();

        // 3. Low Stock Products
        $lowStockItemsCount = Product::whereColumn('current_stock', '<=', 'minimum_stock')->count();

        $lowStockProducts = Product::whereColumn('current_stock', '<=', 'minimum_stock')
            ->orderBy('current_stock')
            ->take(5)
            ->get();

        // 4. Today's Sales and Purchases
        $today = Carbon::today();

        $todaySales = Sale::whereDate('created_at', $today)
            ->sum('total_amount');

        $todayPurchases = Purchase::whereDate('created_at', $today)
            ->sum('total_amount');

        // 5. Weekly Sales
        $weeklySales = [];
        $weeklyRevenue = 0;

        // Chart
        for ($i = 6; $i >= 0; $i--) {

            $day = Carbon::today()->subDays($i);   // طرح عدد الايام من  تاريخ اليوم

            $dayValue = Sale::whereDate('created_at', $day)->sum('total_amount');

            $weeklyRevenue += $dayValue;

            $weeklySales[] = [
                'label' => $day->translatedFormat('D'),
                'value' => (float) $dayValue,
            ];
        }

        // 6. Recent Transactions
        $sales = Sale::with('customer')->latest()   // Eager Loading.
            ->take(3)
            ->get()
            ->map(function ($sale) {
                return [
                    'title' => 'بيع #'.$sale->id,
                    'subtitle' => $sale->customer?->name ?? 'عميل نقدي',
                    'amount' => (float) $sale->total_amount,
                    'created_at' => $sale->created_at,
                ];
            });

        $purchases = Purchase::with('supplier')->latest()
            ->take(3)
            ->get()
            ->map(function ($purchase) {
                return [
                    'title' => 'شراء #'.$purchase->id,
                    'subtitle' => $purchase->supplier?->name ?? 'مورد',
                    'amount' => (float) $purchase->total_amount,
                    'created_at' => $purchase->created_at,
                ];
            });

        $recentTransactions = $sales->concat($purchases)
            ->sortByDesc('created_at')  // From newest to oldest
            ->take(4)
            ->values();

        // 7. Return Dashboard View
        return view('dashboard', [
            'totalProducts' => $totalProducts,
            'todaySales' => $todaySales,
            'todayPurchases' => $todayPurchases,
            'lowStockItemsCount' => $lowStockItemsCount,
            'weeklySales' => $weeklySales,
            'weeklyRevenue' => $weeklyRevenue,
            'stockSummary' => [
                'in_stock' => $inStock,
                'low_stock' => $lowStockSummary,
                'out_of_stock' => $outOfStock,
            ],
            'lowStockProducts' => $lowStockProducts,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
