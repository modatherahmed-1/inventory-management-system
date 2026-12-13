<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {

            $product = Product::create($validated);

            if ($product->current_stock > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'type' => 'in',
                    'quantity' => $product->current_stock,
                    'reference_type' => 'opening_balance',
                    'reference_id' => null,
                    'notes' => 'رصيد افتتاحي عند إضافة المنتج.',
                ]);
            }

        });

        return redirect()
            ->route('products.index')
            ->with('success', 'تم إضافة المنتج بنجاح.');
    }

    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        $product->load('category');

        return view('products.show', compact('product'));
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, string $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->validated());

        return redirect()->route('products.index')->with('success', 'تم تحديث المنتج بنجاح.');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'تم أرشفة المنتج بنجاح.');
    }

    public function archived()
    {
        $products = Product::onlyTrashed()->with('category')->latest()->paginate(10);

        return view('products.archived', compact('products'));
    }

    public function restore(string $id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();

        return redirect()->route('products.index')->with('success', 'تم استعادة المنتج بنجاح.');
    }
}
