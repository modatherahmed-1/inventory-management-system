
@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-8">

        <div>
            <h1 class="text-3xl font-bold text-white">
                أرشيف المنتجات
            </h1>

            <p class="text-gray-400 mt-2">
                عرض المنتجات التي تمت أرشفتها واسترجاعها عند الحاجة.
            </p>
        </div>

        <a href="{{ route('products.index') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg transition">
            العودة للمنتجات
        </a>

    </div>

    {{-- Archive Table Component --}}
    <x-archive-table
        :items="$products"
        :columns="[
            ['label' => 'اسم المنتج', 'field' => 'name'],
            ['label' => 'كود المنتج', 'field' => 'sku'],
            ['label' => 'التصنيف', 'field' => 'category.name'],
            ['label' => 'سعر البيع', 'field' => 'selling_price'],
            ['label' => 'الكمية', 'field' => 'current_stock'],
        ]"
        restore-route="products.restore"
    />

</div>

@endsection
