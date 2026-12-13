<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sales = Sale::with(['customer', 'user'])
            ->latest()
            ->paginate(10);

        return view('sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('sales.create', compact('customers', 'products'));
    }

    public function store(StoreSaleRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {

            $sale = Sale::create([
                'customer_id' => $validated['customer_id'] ?? null,
                'user_id' => auth()->id(),
                'total_amount' => 0,
                'status' => 'completed',
            ]);

            $totalAmount = 0;

            foreach ($validated['products'] as $item) {

                $product = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($product->current_stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'products' => "الكمية المطلوبة من المنتج {$product->name} غير متوفرة. المتاح حاليًا: {$product->current_stock}",
                    ]);
                }

                $unitPrice = $product->selling_price;
                $subtotal = $item['quantity'] * $unitPrice;

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ]);

                $product->decrement('current_stock', $item['quantity']);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'type' => 'out',
                    'quantity' => $item['quantity'],
                    'reference_type' => 'sale',
                    'reference_id' => $sale->id,
                    'notes' => 'خصم مخزون من فاتورة بيع.',
                ]);

                $totalAmount += $subtotal;
            }

            $sale->update([
                'total_amount' => $totalAmount,
            ]);
        });

        return redirect()->route('sales.index')->with('success', 'تم إضافة فاتورة البيع بنجاح.');
    }

    public function show(string $id)
    {
        $sale = Sale::with(['customer', 'user', 'saleItem.product'])->findOrFail($id);

        return view('sales.show', compact('sale'));
    }
}
