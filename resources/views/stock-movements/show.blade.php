@extends('layouts.app')

@section('title', 'تفاصيل حركة المخزون')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">

    <div>
        <h1 class="text-3xl font-extrabold text-white">تفاصيل حركة المخزون</h1>

        <p class="mt-2 text-sm text-neutral-400">
            عرض جميع البيانات المتعلقة بحركة المخزون.
        </p>
    </div>

    <a href="{{ route('stock-movements.index') }}"
       class="rounded-xl border border-neutral-700 px-5 py-3 text-sm font-semibold text-neutral-300 transition hover:bg-neutral-900">
        العودة لحركات المخزون
    </a>

</div>

<div class="rounded-2xl border border-neutral-800 bg-neutral-950 p-6">

    <h2 class="mb-6 text-lg font-bold text-white">معلومات الحركة</h2>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

        {{-- Movement ID --}}
        <div>
            <p class="text-sm text-neutral-400">رقم الحركة</p>

            <p class="mt-2 break-all font-semibold text-white">
                {{ $stock_movement->id }}
            </p>
        </div>

        {{-- Product --}}
        <div>
            <p class="text-sm text-neutral-400">المنتج</p>

            <p class="mt-2 font-semibold text-white">
                {{ $stock_movement->product->name ?? 'منتج غير متاح' }}
            </p>
        </div>

        {{-- SKU --}}
        <div>
            <p class="text-sm text-neutral-400">كود المنتج</p>

            <p class="mt-2 font-semibold text-white">
                {{ $stock_movement->product->sku ?? 'غير متاح' }}
            </p>
        </div>

        {{-- Movement Type --}}
        <div>
            <p class="text-sm text-neutral-400">نوع الحركة</p>

            @if ($stock_movement->type === 'in')

                <span class="mt-2 inline-block rounded-lg bg-emerald-500/10 px-3 py-1 text-sm font-semibold text-emerald-400">
                    دخول مخزون
                </span>

            @else

                <span class="mt-2 inline-block rounded-lg bg-rose-500/10 px-3 py-1 text-sm font-semibold text-rose-400">
                    خروج مخزون
                </span>

            @endif

        </div>

        {{-- Quantity --}}
        <div>
            <p class="text-sm text-neutral-400">الكمية</p>

            <p class="mt-2 text-xl font-extrabold text-white">
                {{ $stock_movement->quantity }}
            </p>
        </div>

        {{-- User --}}
        <div>
            <p class="text-sm text-neutral-400">الموظف المسؤول</p>

            <p class="mt-2 font-semibold text-white">
                {{ $stock_movement->user->name ?? 'غير متاح' }}
            </p>
        </div>

        {{-- Reference Type --}}
        <div>
            <p class="text-sm text-neutral-400">مصدر الحركة</p>

            <p class="mt-2 font-semibold text-white">

                @if ($stock_movement->reference_type === 'purchase')
                    فاتورة شراء
                @elseif ($stock_movement->reference_type === 'sale')
                    فاتورة بيع
                @else
                    حركة يدوية
                @endif

            </p>
        </div>

        {{-- Reference ID --}}
        <div>
            <p class="text-sm text-neutral-400">رقم المرجع</p>

            <p class="mt-2 break-all font-semibold text-white">
                {{ $stock_movement->reference_id ?? 'لا يوجد' }}
            </p>
        </div>

        {{-- Created At --}}
        <div>
            <p class="text-sm text-neutral-400">تاريخ الحركة</p>

            <p class="mt-2 font-semibold text-white">
                {{ $stock_movement->created_at->format('Y-m-d H:i') }}
            </p>
        </div>

    </div>

    {{-- Notes --}}
    <div class="mt-8 border-t border-neutral-800 pt-6">

        <h3 class="mb-3 font-bold text-white">ملاحظات الحركة</h3>

        <div class="rounded-xl border border-neutral-800 bg-black p-4 text-sm leading-7 text-neutral-300">

            {{ $stock_movement->notes ?: 'لا توجد ملاحظات لهذه الحركة.' }}

        </div>

    </div>

</div>

@endsection