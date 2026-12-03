@extends('layouts.app')

@section('title', 'المخزون — نظام إدارة المخزن')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-white">المخزون</h1>
            <p class="mt-2 text-sm text-neutral-400">
                متابعة كميات المنتجات وحالة المخزون.
            </p>
        </div>

        <a href="{{ route('stock-movements.index') }}"
           class="rounded-xl border border-neutral-800 bg-neutral-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-800">
            سجل حركات المخزون
        </a>
    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-5">
            <p class="text-sm text-neutral-400">إجمالي المنتجات</p>
            <h2 class="mt-3 text-3xl font-extrabold text-white">
                {{ number_format($totalProducts) }}
            </h2>
        </div>

        <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-5">
            <p class="text-sm text-neutral-400">منتجات متوفرة</p>
            <h2 class="mt-3 text-3xl font-extrabold text-emerald-400">
                {{ number_format($availableProducts) }}
            </h2>
        </div>

        <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-5">
            <p class="text-sm text-neutral-400">مخزون منخفض</p>
            <h2 class="mt-3 text-3xl font-extrabold text-amber-400">
                {{ number_format($lowStockProducts) }}
            </h2>
        </div>

        <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-5">
            <p class="text-sm text-neutral-400">نفدت الكمية</p>
            <h2 class="mt-3 text-3xl font-extrabold text-rose-400">
                {{ number_format($outOfStockProducts) }}
            </h2>
        </div>

    </div>

    {{-- Search & Filter --}}
    <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-5">

        <form method="GET" action="{{ route('inventory.index') }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div>
                <label class="mb-2 block text-sm font-semibold text-neutral-300">
                    البحث عن منتج
                </label>

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="اسم المنتج أو SKU..."
                       class="w-full rounded-xl border border-neutral-800 bg-black px-4 py-3 text-sm text-white placeholder-neutral-500 focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-neutral-300">
                    حالة المخزون
                </label>

                <select name="status"
                        class="w-full rounded-xl border border-neutral-800 bg-black px-4 py-3 text-sm text-white focus:border-indigo-500 focus:outline-none">

                    <option value="">كل المنتجات</option>
                    <option value="available" @selected(request('status') === 'available')>
                        متوفر
                    </option>
                    <option value="low" @selected(request('status') === 'low')>
                        مخزون منخفض
                    </option>
                    <option value="out" @selected(request('status') === 'out')>
                        نفدت الكمية
                    </option>

                </select>
            </div>

            <div class="flex items-end gap-2">

                <button type="submit"
                        class="flex-1 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-indigo-500">
                    تطبيق
                </button>

                <a href="{{ route('inventory.index') }}"
                   class="rounded-xl border border-neutral-800 px-4 py-3 text-sm font-semibold text-neutral-300 transition hover:bg-neutral-900">
                    إعادة ضبط
                </a>

            </div>

        </form>

    </div>

    {{-- Products Table --}}
    <div class="overflow-hidden rounded-2xl border border-neutral-900 bg-neutral-950">

        <div class="border-b border-neutral-900 px-6 py-5">
            <h2 class="text-lg font-bold text-white">تفاصيل المخزون</h2>
            <p class="mt-1 text-sm text-neutral-400">
                الكميات الحالية والحد الأدنى لكل منتج.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-right text-sm">

                <thead class="border-b border-neutral-800 text-neutral-400">
                    <tr>
                        <th class="px-6 py-4 font-semibold">المنتج</th>
                        <th class="px-6 py-4 font-semibold">SKU</th>
                        <th class="px-6 py-4 font-semibold">التصنيف</th>
                        <th class="px-6 py-4 font-semibold">الكمية الحالية</th>
                        <th class="px-6 py-4 font-semibold">الحد الأدنى</th>
                        <th class="px-6 py-4 font-semibold">الحالة</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-neutral-900">

                    @forelse ($products as $product)

                        <tr class="transition hover:bg-black/50">

                            <td class="px-6 py-4 font-semibold text-white">
                                {{ $product->name }}
                            </td>

                            <td class="px-6 py-4 text-neutral-400">
                                {{ $product->sku ?? '—' }}
                            </td>

                            <td class="px-6 py-4 text-neutral-300">
                                {{ $product->category?->name ?? '—' }}
                            </td>

                            <td class="px-6 py-4 font-bold text-white">
                                {{ number_format($product->current_stock) }}
                            </td>

                            <td class="px-6 py-4 text-neutral-300">
                                {{ number_format($product->minimum_stock) }}
                            </td>

                            <td class="px-6 py-4">

                                @if ($product->current_stock <= 0)

                                    <span class="rounded-full bg-rose-500/10 px-3 py-1.5 text-xs font-bold text-rose-400">
                                        نفدت الكمية
                                    </span>

                                @elseif ($product->current_stock <= $product->minimum_stock)

                                    <span class="rounded-full bg-amber-500/10 px-3 py-1.5 text-xs font-bold text-amber-400">
                                        مخزون منخفض
                                    </span>

                                @else

                                    <span class="rounded-full bg-emerald-500/10 px-3 py-1.5 text-xs font-bold text-emerald-400">
                                        متوفر
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-neutral-400">
                                لا توجد منتجات تطابق البحث.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="border-t border-neutral-900 px-6 py-4">
            {{ $products->links() }}
        </div>

    </div>

</div>

@endsection