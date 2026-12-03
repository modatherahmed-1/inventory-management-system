<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockMovementRequest;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovementController extends Controller
{
    public function index()
    {
        $stock_movements = StockMovement::with(['product', 'user'])
            ->latest()
            ->paginate(10);

        return view('stock-movements.index', compact('stock_movements'));
    }

    
    public function show(string $id)
    {
        $stock_movement = StockMovement::with(['product', 'user'])
            ->findOrFail($id);

        return view('stock-movements.show', compact('stock_movement'));
    }
}