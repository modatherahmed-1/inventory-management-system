@extends('layouts.app')

@section('title', 'تفاصيل المنتج')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">

    <div>
        <h1 class="text-3xl font-extrabold text-white">تفاصيل المنتج</h1>
        <p class="mt-2 text-sm text-neutral-400">عرض جميع بيانات المنتج.</p>
    </div>

    <div class="flex gap-3">

        <a href="{{ route('products.edit', $product->id) }}"
           class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white hover:bg-indigo-500">
            تعديل المنتج
        </a>

        <a href="{{ route('products.index') }}"
           class="rounded-xl border border-neutral-700 px-5 py-3 text-sm font-semibold text-neutral-300 hover:bg-neutral-900">
            رجوع
        </a>

    </div>

</div>

<div class="grid gap-6 md:grid-cols-2">

    <div class="rounded-2xl border border-neutral-800 bg-neutral-950 p-6">

        <h2 class="mb-6 border-b border-neutral-800 pb-4 text-lg font-bold text-white">
            المعلومات الأساسية
        </h2>

        <div class="space-y-5">

            <div>
                <p class="text-sm text-neutral-500">اسم المنتج</p>
                <p class="mt-1 font-semibold text-white">{{ $product->name }}</p>
            </div>

            <div>
                <p class="text-sm text-neutral-500">كود المنتج (SKU)</p>
                <p class="mt-1 text-neutral-200">{{ $product->sku }}</p>
            </div>

            <div>
                <p class="text-sm text-neutral-500">التصنيف</p>
                <p class="mt-1 text-neutral-200">
                    {{ $product->category->name ?? 'بدون تصنيف' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-neutral-500">الوصف</p>
                <p class="mt-1 text-neutral-300">
                    {{ $product->description ?: 'لا يوجد وصف للمنتج.' }}
                </p>
            </div>

        </div>

    </div>

    <div class="rounded-2xl border border-neutral-800 bg-neutral-950 p-6">

        <h2 class="mb-6 border-b border-neutral-800 pb-4 text-lg font-bold text-white">
            معلومات الأسعار والمخزون
        </h2>

        <div class="space-y-5">

            <div>
                <p class="text-sm text-neutral-500">سعر الشراء</p>
                <p class="mt-1 font-semibold text-white">
                    {{ number_format($product->purchase_price, 2) }}
                </p>
            </div>

            <div>
                <p class="text-sm text-neutral-500">سعر البيع</p>
                <p class="mt-1 font-semibold text-white">
                    {{ number_format($product->selling_price, 2) }}
                </p>
            </div>

            <div>
                <p class="text-sm text-neutral-500">الكمية الحالية</p>
                <p class="mt-1 text-xl font-extrabold text-indigo-400">
                    {{ $product->current_stock }}
                </p>
            </div>

            <div>
                <p class="text-sm text-neutral-500">الحد الأدنى للمخزون</p>
                <p class="mt-1 font-semibold text-white">
                    {{ $product->minimum_stock }}
                </p>
            </div>

            <div>
                <p class="text-sm text-neutral-500">حالة المخزون</p>

                @if ($product->current_stock <= $product->minimum_stock)
                    <span class="mt-2 inline-block rounded-lg bg-rose-950 px-3 py-1 text-xs font-bold text-rose-400">
                        مخزون منخفض
                    </span>
                @else
                    <span class="mt-2 inline-block rounded-lg bg-emerald-950 px-3 py-1 text-xs font-bold text-emerald-400">
                        المخزون جيد
                    </span>
                @endif

            </div>

        </div>

    </div>

</div>

@endsection