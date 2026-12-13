<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        // Search
        $query = Product::with('category');  // Eager Loading  , Eliquent Query Builder

        if ($request->filled('search')) {
            $search = $request->search;   // => $request->input('search')

            // Closeure => use function inner anther function
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Filter
        if ($request->status === 'available') {
            $query->whereColumn('current_stock', '>', 'minimum_stock');

        } elseif ($request->status === 'low') {
            $query->where('current_stock', '>', 0)
                ->whereColumn('current_stock', '<=', 'minimum_stock');

        } elseif ($request->status === 'out') {
            $query->where('current_stock', '<=', 0);
        }

        $products = $query->latest()->paginate(10)->withQueryString(); // save Query Parameters

        // Statistics
        $totalProducts = Product::count();

        $availableProducts = Product::whereColumn('current_stock', '>', 'minimum_stock')->count();

        $lowStockProducts = Product::where('current_stock', '>', 0)
            ->whereColumn('current_stock', '<=', 'minimum_stock')
            ->count();

        $outOfStockProducts = Product::where('current_stock', '<=', 0)->count();

        return view('inventory.index', compact('products', 'totalProducts', 'availableProducts', 'lowStockProducts', 'outOfStockProducts'));
    }
}
