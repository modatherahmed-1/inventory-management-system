
@extends('layouts.app')

@section('title', 'إنشاء فاتورة شراء')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-white">إنشاء فاتورة شراء</h1>
    <p class="mt-2 text-sm text-neutral-400">أضف بيانات المورد والمنتجات المطلوب شراؤها.</p>
</div>

<form action="{{ route('purchases.store') }}" method="POST">
    @csrf

    {{-- Supplier --}}
    <div class="mb-6 rounded-2xl border border-neutral-800 bg-neutral-950 p-6">

        <h2 class="mb-5 text-lg font-bold text-white">بيانات الفاتورة</h2>

        <div class="max-w-xl">
            <label class="mb-2 block text-sm font-semibold text-neutral-300">
                المورد
            </label>

            <select name="supplier_id"
                    class="w-full rounded-xl border border-neutral-700 bg-black px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                <option value="">اختر المورد</option>

                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}"
                        {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach

            </select>

            @error('supplier_id')
                <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
            @enderror
        </div>

    </div>

    {{-- Products --}}
    <div class="rounded-2xl border border-neutral-800 bg-neutral-950 p-6">

        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">

            <div>
                <h2 class="text-lg font-bold text-white">المنتجات</h2>
                <p class="mt-1 text-sm text-neutral-400">حدد المنتجات والكميات وأسعار الشراء.</p>
            </div>

            <button type="button"
                    id="add-product"
                    class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-indigo-500">
                + إضافة منتج
            </button>

        </div>

        <div id="products-container" class="space-y-4">

            @foreach (old('products', [['product_id' => '', 'quantity' => 1, 'unit_price' => '']]) as $index => $item)

                <div class="product-row rounded-xl border border-neutral-800 bg-black p-4">

                    <div class="grid gap-4 md:grid-cols-3">

                        {{-- Product --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-neutral-300">
                                المنتج
                            </label>

                            <select name="products[{{ $index }}][product_id]"
                                    class="product-select w-full rounded-xl border border-neutral-700 bg-neutral-950 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                                <option value="">اختر المنتج</option>

                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                            data-price="{{ $product->purchase_price }}"
                                        {{ ($item['product_id'] ?? '') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} ({{ $product->sku }})
                                    </option>
                                @endforeach

                            </select>

                            @error("products.$index.product_id")
                                <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Quantity --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-neutral-300">
                                الكمية
                            </label>

                            <input type="number"
                                   name="products[{{ $index }}][quantity]"
                                   min="1"
                                   value="{{ $item['quantity'] ?? 1 }}"
                                   class="quantity-input w-full rounded-xl border border-neutral-700 bg-neutral-950 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                            @error("products.$index.quantity")
                                <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Unit Price --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-neutral-300">
                                سعر الوحدة
                            </label>

                            <input type="number"
                                   name="products[{{ $index }}][unit_price]"
                                   min="0.01"
                                   step="0.01"
                                   value="{{ $item['unit_price'] ?? '' }}"
                                   class="price-input w-full rounded-xl border border-neutral-700 bg-neutral-950 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                            @error("products.$index.unit_price")
                                <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="mt-4 flex items-center justify-between">

                        <p class="text-sm text-neutral-400">
                            الإجمالي الفرعي:
                            <span class="row-total font-bold text-white">0.00</span>
                        </p>

                        <button type="button"
                                class="remove-product text-sm font-semibold text-rose-400 transition hover:text-rose-300">
                            حذف المنتج
                        </button>

                    </div>

                </div>

            @endforeach

        </div>

        @error('products')
            <p class="mt-4 text-sm text-rose-400">{{ $message }}</p>
        @enderror

        <div class="mt-6 flex justify-end border-t border-neutral-800 pt-6">

            <div class="text-left">
                <p class="text-sm text-neutral-400">الإجمالي الكلي</p>

                <p class="mt-1 text-2xl font-extrabold text-indigo-400">
                    <span id="grand-total">0.00</span>
                </p>
            </div>

        </div>

    </div>

    {{-- Actions --}}
    <div class="mt-6 flex flex-wrap gap-3">

        <button type="submit"
                class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-indigo-500">
            حفظ فاتورة الشراء
        </button>

        <a href="{{ route('purchases.index') }}"
           class="rounded-xl border border-neutral-700 px-6 py-3 text-sm font-semibold text-neutral-300 transition hover:bg-neutral-900">
            إلغاء
        </a>

    </div>

</form>

@php
    $productsData = $products->map(function ($product) {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'price' => $product->purchase_price,
        ];
    })->values();
@endphp

<script>
    const container = document.getElementById('products-container');
    const addButton = document.getElementById('add-product');
    const grandTotal = document.getElementById('grand-total');

    const products = {{ Illuminate\Support\Js::from($productsData) }};

    let nextIndex = {{ count(old('products', [['product_id' => '', 'quantity' => 1, 'unit_price' => '']])) }};

    // Calculate row totals and grand total
    function calculateTotals() {
        let total = 0;

        document.querySelectorAll('.product-row').forEach(row => {
            const quantity = Number(row.querySelector('.quantity-input').value) || 0;
            const price = Number(row.querySelector('.price-input').value) || 0;

            const subtotal = quantity * price;

            row.querySelector('.row-total').textContent = subtotal.toFixed(2);

            total += subtotal;
        });

        grandTotal.textContent = total.toFixed(2);
    }

    // Create a new product row safely
    function createProductRow(index) {
        const row = document.createElement('div');

        row.className = 'product-row rounded-xl border border-neutral-800 bg-black p-4';

        row.innerHTML = `
            <div class="grid gap-4 md:grid-cols-3">

                <div>
                    <label class="mb-2 block text-sm font-semibold text-neutral-300">
                        المنتج
                    </label>

                    <select name="products[${index}][product_id]"
                            class="product-select w-full rounded-xl border border-neutral-700 bg-neutral-950 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                        <option value="">اختر المنتج</option>

                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-neutral-300">
                        الكمية
                    </label>

                    <input type="number"
                           name="products[${index}][quantity]"
                           min="1"
                           value="1"
                           class="quantity-input w-full rounded-xl border border-neutral-700 bg-neutral-950 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-neutral-300">
                        سعر الوحدة
                    </label>

                    <input type="number"
                           name="products[${index}][unit_price]"
                           min="0.01"
                           step="0.01"
                           value=""
                           class="price-input w-full rounded-xl border border-neutral-700 bg-neutral-950 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
                </div>

            </div>

            <div class="mt-4 flex items-center justify-between">

                <p class="text-sm text-neutral-400">
                    الإجمالي الفرعي:
                    <span class="row-total font-bold text-white">0.00</span>
                </p>

                <button type="button"
                        class="remove-product text-sm font-semibold text-rose-400 transition hover:text-rose-300">
                    حذف المنتج
                </button>

            </div>
        `;

        const productSelect = row.querySelector('.product-select');

        products.forEach(product => {
            const option = document.createElement('option');

            option.value = product.id;
            option.dataset.price = product.price;
            option.textContent = `${product.name} (${product.sku})`;

            productSelect.appendChild(option);
        });

        container.appendChild(row);
    }

    // Add product
    addButton.addEventListener('click', () => {
        createProductRow(nextIndex);
        nextIndex++;
        calculateTotals();
    });

    // Remove product
    container.addEventListener('click', event => {
        if (event.target.classList.contains('remove-product')) {
            const rows = container.querySelectorAll('.product-row');

            if (rows.length === 1) {
                alert('يجب أن تحتوي الفاتورة على منتج واحد على الأقل.');
                return;
            }

            event.target.closest('.product-row').remove();
            calculateTotals();
        }
    });

    // Auto-fill purchase price
    container.addEventListener('change', event => {
        if (event.target.classList.contains('product-select')) {
            const selectedOption = event.target.selectedOptions[0];
            const price = selectedOption.dataset.price;

            const row = event.target.closest('.product-row');
            const priceInput = row.querySelector('.price-input');

            if (price) {
                priceInput.value = Number(price).toFixed(2);
            }

            calculateTotals();
        }
    });

    // Recalculate when quantity or price changes
    container.addEventListener('input', event => {
        if (
            event.target.classList.contains('quantity-input') ||
            event.target.classList.contains('price-input')
        ) {
            calculateTotals();
        }
    });

    calculateTotals();
</script>

@endsection
