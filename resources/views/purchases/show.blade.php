@extends('layouts.app')

@section('title', 'تفاصيل فاتورة الشراء')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-white">تفاصيل فاتورة الشراء</h1>
        <p class="mt-2 text-sm text-neutral-400">
            عرض تفاصيل المنتجات والمورد وإجمالي الفاتورة.
        </p>
    </div>

    <a href="{{ route('purchases.index') }}"
       class="rounded-xl border border-neutral-700 px-5 py-3 text-sm font-semibold text-neutral-300 hover:bg-neutral-900">
        العودة للمشتريات
    </a>
</div>

{{-- Purchase Information --}}
<div class="mb-6 rounded-2xl border border-neutral-800 bg-neutral-950 p-6">

    <h2 class="mb-6 text-lg font-bold text-white">بيانات الفاتورة</h2>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

        <div>
            <p class="text-sm text-neutral-400">رقم الفاتورة</p>
            <p class="mt-2 break-all font-semibold text-white">
                {{ $purchase->id }}
            </p>
        </div>

        <div>
            <p class="text-sm text-neutral-400">المورد</p>
            <p class="mt-2 font-semibold text-white">
                {{ $purchase->supplier->name ?? 'غير متاح' }}
            </p>
        </div>

        <div>
            <p class="text-sm text-neutral-400">المستخدم المسؤول</p>
            <p class="mt-2 font-semibold text-white">
                {{ $purchase->user->name ?? 'غير متاح' }}
            </p>
        </div>

        <div>
            <p class="text-sm text-neutral-400">تاريخ الفاتورة</p>
            <p class="mt-2 font-semibold text-white">
                {{ $purchase->created_at->format('Y-m-d H:i') }}
            </p>
        </div>

        <div>
            <p class="text-sm text-neutral-400">حالة الفاتورة</p>
            <span class="mt-2 inline-block rounded-lg bg-emerald-500/10 px-3 py-1 text-sm font-semibold text-emerald-400">
                {{ $purchase->status }}
            </span>
        </div>

    </div>

</div>

{{-- Purchase Items --}}
<div class="overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-950">

    <div class="border-b border-neutral-800 p-6">
        <h2 class="text-lg font-bold text-white">المنتجات المشتراة</h2>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-right text-sm">

            <thead class="bg-neutral-900 text-neutral-400">
                <tr>
                    <th class="px-6 py-4 font-semibold">المنتج</th>
                    <th class="px-6 py-4 font-semibold">الكمية</th>
                    <th class="px-6 py-4 font-semibold">سعر الوحدة</th>
                    <th class="px-6 py-4 font-semibold">الإجمالي الفرعي</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-800">

                @foreach ($purchase->purchaseItem as $item)

                    <tr class="text-neutral-300">

                        <td class="px-6 py-4 font-semibold text-white">
                            {{ $item->product->name ?? 'منتج غير متاح' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->quantity }}
                        </td>

                        <td class="px-6 py-4">
                            {{ number_format($item->unit_price, 2) }}
                        </td>

                        <td class="px-6 py-4 font-semibold text-white">
                            {{ number_format($item->subtotal, 2) }}
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    {{-- Total --}}
    <div class="flex justify-end border-t border-neutral-800 p-6">

        <div>
            <p class="text-sm text-neutral-400">الإجمالي الكلي</p>

            <p class="mt-2 text-2xl font-extrabold text-indigo-400">
                {{ number_format($purchase->total_amount, 2) }}
            </p>
        </div>

    </div>

</div>

@endsection