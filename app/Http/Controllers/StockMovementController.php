<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockMovementRequest;
use App\Models\Product;
use App\Models\StockMovement;
use DB;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class StockMovementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stock_movements = StockMovement::latest()->paginate(10);

        return view('stock-movements.index', compact('stock_movements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::orderBy('name')->get();

        return view('stock-movements.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(StoreStockMovementRequest $request)
{
    $validated = $request->validated();

    DB::transaction(function () use ($validated) {

        $product = Product::whereKey($validated['product_id'])
        ->lockForUpdate()
        ->firstOrFail();

        $quantity = $validated['quantity'];

       if ($validated['type'] === 'out' && $quantity > $product->current_stock) {
       throw ValidationException::withMessages([
        'quantity' => 'العدد في المخزن غير كافي، المتاح حالياً: ' . $product->current_stock,  // Rollback
    ]);
}

if ($validated['type'] === 'in') {
    $product->increment('current_stock', $quantity);
} 
elseif ($validated['type'] === 'out') {
    $product->decrement('current_stock', $quantity);
}

$validated['user_id'] = auth()->id();

StockMovement::create($validated);
});

    return redirect()->route('stock-movements.index')->with('success', 'تم إضافة حركة المخزون بنجاح.');
}
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $stock_movement = StockMovement::findOrFail($id);

        return view('stock-movements.show', compact('stock_movement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $stock_movement = StockMovement::findOrFail($id);
        $products = Product::orderBy('name')->get();

        return view('stock-movements.edit', compact('stockmovement', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $stock_movement = StockMovement::findOrFail($id);

                $validated = $request->validate([
            'product_id' => ['required', 'uuid', 'exists:products,id'],
            'type' => ['required', 'string', 'in:in,out,adjustment'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reference_type' => ['nullable', 'string', 'max:255'],
            'reference_id' => ['nullable', 'uuid'],
            'notes' => ['nullable', 'string'],
        ]);

        $stock_movement->update($validated);

        return redirect()->route('stock-movements.index')->with('success', 'تم تحديث العملية بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $stock_movement = StockMovement::findOrFail($id);
        $stock_movement->delete();

        return redirect()->route('stock-movements.index')->with('success', 'تم حذف العملية بنجاح.');
    }
}