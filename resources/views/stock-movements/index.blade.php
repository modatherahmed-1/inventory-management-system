@extends('layouts.app')

@section('title', 'حركات المخزون')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">

    <div>
        <h1 class="text-3xl font-extrabold text-white">حركات المخزون</h1>
        <p class="mt-2 text-sm text-neutral-400">
            متابعة جميع عمليات الدخول والخروج من المخزون.
        </p>
    </div>

</div>

@if (session('success'))
    <div class="mb-6 rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-400">
        {{ session('success') }}
    </div>
@endif

<div class="overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-950">

    <div class="border-b border-neutral-800 p-6">
        <h2 class="text-lg font-bold text-white">سجل الحركات</h2>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-right text-sm">

            <thead class="bg-neutral-900 text-neutral-400">
                <tr>
                    <th class="px-6 py-4 font-semibold">المنتج</th>
                    <th class="px-6 py-4 font-semibold">نوع الحركة</th>
                    <th class="px-6 py-4 font-semibold">الكمية</th>
                    <th class="px-6 py-4 font-semibold">الموظف</th>
                    <th class="px-6 py-4 font-semibold">المصدر</th>
                    <th class="px-6 py-4 font-semibold">التاريخ</th>
                    <th class="px-6 py-4 font-semibold">التفاصيل</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-800">

                @forelse ($stock_movements as $movement)

                    <tr class="text-neutral-300 transition hover:bg-neutral-900/50">

                        {{-- Product --}}
                        <td class="px-6 py-4 font-semibold text-white">
                            {{ $movement->product->name ?? 'منتج غير متاح' }}
                        </td>

                        {{-- Movement Type --}}
                        <td class="px-6 py-4">

                            @if ($movement->type === 'in')

                                <span class="rounded-lg bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-400">
                                    دخول
                                </span>

                            @else

                                <span class="rounded-lg bg-rose-500/10 px-3 py-1 text-xs font-semibold text-rose-400">
                                    خروج
                                </span>

                            @endif

                        </td>

                        {{-- Quantity --}}
                        <td class="px-6 py-4 font-semibold text-white">
                            {{ $movement->quantity }}
                        </td>

                        {{-- User --}}
                        <td class="px-6 py-4">
                            {{ $movement->user->name ?? 'غير متاح' }}
                        </td>

                        {{-- Reference --}}
                        <td class="px-6 py-4">

                            @if ($movement->reference_type === 'purchase')
                                فاتورة شراء
                            @elseif ($movement->reference_type === 'sale')
                                فاتورة بيع
                            @else
                                حركة يدوية
                            @endif

                        </td>

                        {{-- Date --}}
                        <td class="px-6 py-4">
                            {{ $movement->created_at->format('Y-m-d H:i') }}
                        </td>

                        {{-- Details --}}
                        <td class="px-6 py-4">
                            <a href="{{ route('stock-movements.show', $movement->id) }}"
                               class="font-semibold text-indigo-400 transition hover:text-indigo-300">
                                عرض التفاصيل
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-neutral-500">
                            لا توجد حركات مخزون حتى الآن.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="border-t border-neutral-800 p-6">
        {{ $stock_movements->links() }}
    </div>

</div>

@endsection