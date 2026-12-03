<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePurchaseRequest;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['supplier', 'user'])->latest()->paginate(10);

        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('purchases.create', compact('suppliers', 'products'));
    }

    public function store(StorePurchaseRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {

            $purchase = Purchase::create([
                'supplier_id' => $validated['supplier_id'],
                'user_id' => auth()->id(), // Record of the person who made the purchase
                'total_amount' => 0,
                'status' => 'completed',
            ]);

            $totalAmount = 0;

            foreach ($validated['products'] as $item) {

                $product = Product::whereKey($item['product_id']) // Search For Primary key
                    ->lockForUpdate() // Pessimistic Lock 
                    ->firstOrFail();

                $subtotal = $item['quantity'] * $item['unit_price'];

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $subtotal,
                ]);

                $product->increment('current_stock', $item['quantity']);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'type' => 'in',
                    'quantity' => $item['quantity'],
                    'reference_type' => 'purchase',
                    'reference_id' => $purchase->id,
                    'notes' => 'إضافة مخزون من فاتورة شراء.',
                ]);

                $totalAmount += $subtotal;
            }

            $purchase->update([
                'total_amount' => $totalAmount,
            ]);
        });

        return redirect()->route('purchases.index')->with('success', 'تم إضافة فاتورة الشراء بنجاح.');
    }

    public function show(string $id)
    {
        $purchase = Purchase::findOrFail($id);
        $purchase->load(['supplier', 'user', 'purchaseItem.product']);

        return view('purchases.show', compact('purchase'));
    }
}