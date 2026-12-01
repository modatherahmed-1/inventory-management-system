@extends('layouts.app')

@section('title', 'تفاصيل التصنيف')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">

    <div>
        <h1 class="text-3xl font-extrabold text-white">تفاصيل التصنيف</h1>
        <p class="mt-2 text-sm text-neutral-400">عرض بيانات التصنيف والمنتجات التابعة له.</p>
    </div>

    <div class="flex items-center gap-3">

        <a href="{{ route('categories.edit', $category->id) }}"
           class="rounded-xl bg-amber-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-amber-500">
            تعديل التصنيف
        </a>

        <a href="{{ route('categories.index') }}"
           class="rounded-xl border border-neutral-700 bg-neutral-900 px-5 py-3 text-sm font-bold text-neutral-300 transition hover:bg-neutral-800">
            رجوع
        </a>

    </div>

</div>

<div class="mb-8 overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-950">

    <div class="border-b border-neutral-800 px-6 py-4">
        <h2 class="font-bold text-white">بيانات التصنيف</h2>
    </div>

    <div class="grid gap-6 p-6 sm:grid-cols-2">

        <div>
            <p class="mb-2 text-sm text-neutral-400">اسم التصنيف</p>
            <p class="font-bold text-white">{{ $category->name }}</p>
        </div>

        <div>
            <p class="mb-2 text-sm text-neutral-400">عدد المنتجات</p>
            <p class="font-bold text-white">{{ $category->products->count() }}</p>
        </div>

        <div>
            <p class="mb-2 text-sm text-neutral-400">تاريخ الإضافة</p>
            <p class="text-neutral-300">{{ $category->created_at->format('Y-m-d') }}</p>
        </div>

        <div>
            <p class="mb-2 text-sm text-neutral-400">آخر تحديث</p>
            <p class="text-neutral-300">{{ $category->updated_at->format('Y-m-d') }}</p>
        </div>

    </div>

</div>

<div class="overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-950">

    <div class="border-b border-neutral-800 px-6 py-4">
        <h2 class="font-bold text-white">المنتجات التابعة للتصنيف</h2>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-right text-sm">

            <thead class="bg-neutral-900 text-neutral-400">
                <tr>
                    <th class="px-6 py-4">اسم المنتج</th>
                    <th class="px-6 py-4">SKU</th>
                    <th class="px-6 py-4">سعر البيع</th>
                    <th class="px-6 py-4">المخزون</th>
                    <th class="px-6 py-4">الإجراءات</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-800">

                @forelse ($category->products as $product)

                    <tr class="transition hover:bg-neutral-900/60">

                        <td class="px-6 py-4 font-semibold text-white">
                            {{ $product->name }}
                        </td>

                        <td class="px-6 py-4 text-neutral-400">
                            {{ $product->sku }}
                        </td>

                        <td class="px-6 py-4 text-neutral-300">
                            {{ number_format($product->selling_price, 2) }}
                        </td>

                        <td class="px-6 py-4">
                            @if ($product->current_stock <= $product->minimum_stock)
                                <span class="rounded-lg bg-rose-950 px-3 py-1 text-xs font-bold text-rose-400">
                                    {{ $product->current_stock }}
                                </span>
                            @else
                                <span class="rounded-lg bg-emerald-950 px-3 py-1 text-xs font-bold text-emerald-400">
                                    {{ $product->current_stock }}
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <a href="{{ route('products.show', $product->id) }}"
                               class="text-indigo-400 transition hover:text-indigo-300">
                                عرض المنتج
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-neutral-500">
                            لا توجد منتجات مرتبطة بهذا التصنيف حتى الآن.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection