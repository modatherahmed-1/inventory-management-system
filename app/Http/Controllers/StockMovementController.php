<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockMovementRequest;
use App\Models\Product;
use App\Models\StockMovement;
use DB;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stock_movements = StockMovement::latest()->paginate(10);

        return view('stock_movements.index', compact('stock_movements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::orderBy('name')->get();

        return view('stock_movements.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStockMovementRequest $request)
{
    $validated = $request->validated();

    $product = Product::findOrFail($validated['product_id']);

    if ($validated['type'] === 'out' && $validated['quantity'] > $product->current_stock) {
        return back()
            ->withInput()
            ->withErrors(['quantity' => 'العدد في المخزن غير كافي، المتاح حالياً: ' . $product->current_stock]);
    }

    DB::transaction(function () use ($validated, $product) {
        $validated['user_id'] = auth()->id();

        StockMovement::create($validated);

        if ($validated['type'] === 'in') {
            $product->increment('current_stock', $validated['quantity']);
        } elseif ($validated['type'] === 'out') {
            $product->decrement('current_stock', $validated['quantity']);
        }
    });

    return redirect()
        ->route('stock_movements.index')
        ->with('success', 'تم إضافة حركة المخزون بنجاح.');
}
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $stock_movement = StockMovement::findOrFail($id);

        return view('stock_movements.show', compact('stock_movement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $stock_movement = StockMovement::findOrFail($id);
        $products = Product::orderBy('name')->get();

        return view('stock_movements.edit', compact('stock_movement', 'products'));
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

        return redirect()->route('stock_movements.index')->with('success', 'تم تحديث العملية بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $stock_movement = StockMovement::findOrFail($id);
        $stock_movement->delete();

        return redirect()->route('stock_movements.index')->with('success', 'تم حذف العملية بنجاح.');
    }
}