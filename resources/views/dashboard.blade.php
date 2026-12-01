@extends('layouts.app')

@section('title', 'لوحة التحكم — نظام إدارة المخزن')

@section('content')
    @php
        $totalProductsCount = $totalProducts ?? 0;
        $todaySalesAmount = $todaySales ?? 0;
        $todayPurchasesAmount = $todayPurchases ?? 0;
        $lowStockCount = $lowStockItemsCount ?? 0;

        $weeklySalesData = $weeklySales ?? [
            ['label' => 'السبت', 'value' => 0],
            ['label' => 'الأحد', 'value' => 0],
            ['label' => 'الاثنين', 'value' => 0],
            ['label' => 'الثلاثاء', 'value' => 0],
            ['label' => 'الأربعاء', 'value' => 0],
            ['label' => 'الخميس', 'value' => 0],
            ['label' => 'الجمعة', 'value' => 0],
        ];
        $weeklyRevenueTotal = $weeklyRevenue ?? collect($weeklySalesData)->sum('value');
        $maxWeeklyValue = max(collect($weeklySalesData)->max('value') ?? 0, 1);

        $inStockCount = $stockSummary['in_stock'] ?? 0;
        $lowStockSummaryCount = $stockSummary['low_stock'] ?? 0;
        $outOfStockCount = $stockSummary['out_of_stock'] ?? 0;
        $stockTotalForBars = max($inStockCount + $lowStockSummaryCount + $outOfStockCount, 1);

        $lowStockList = $lowStockProducts ?? collect();
        $recentTxList = $recentTransactions ?? collect();
    @endphp

    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-bold tracking-wider text-neutral-400">
                    نظام إدارة المخزن
                </p>
                <h1 class="mt-1 text-3xl font-extrabold text-white">
                    لوحة التحكم
                </h1>
                <p class="mt-1 text-sm text-neutral-400">
                    أهلاً بك، {{ auth()->user()->name ?? 'Admin' }} — هذا ملخص حركة المخزن اليوم.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center gap-2 rounded-full border border-neutral-800 bg-neutral-950 px-3.5 py-1.5 text-xs font-medium text-neutral-200">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    النظام متصل
                </span>

                <span class="rounded-full border border-neutral-800 bg-neutral-950 px-3.5 py-1.5 text-xs font-medium text-neutral-300">
                    {{ now()->translatedFormat('d M, Y') }}
                </span>
            </div>
        </div>

        {{-- Top 4 KPI Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-5">
                <p class="text-sm font-medium text-neutral-400">إجمالي المنتجات</p>
                <p class="mt-3 text-3xl font-extrabold text-white">
                    {{ number_format($totalProductsCount) }}
                </p>
                <p class="mt-2 text-xs font-medium text-emerald-400">
                    ↗ إجمالي الأصناف المسجلة
                </p>
            </div>

            <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-5">
                <p class="text-sm font-medium text-neutral-400">مبيعات اليوم</p>
                <p class="mt-3 text-3xl font-extrabold text-white">
                    {{ number_format($todaySalesAmount, 2) }}
                </p>
                <p class="mt-2 text-xs font-medium text-emerald-400">
                    ↗ حركة مبيعات اليوم
                </p>
            </div>

            <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-5">
                <p class="text-sm font-medium text-neutral-400">مشتريات اليوم</p>
                <p class="mt-3 text-3xl font-extrabold text-white">
                    {{ number_format($todayPurchasesAmount, 2) }}
                </p>
                <p class="mt-2 text-xs font-medium text-neutral-400">
                    أوامر توريد ومشتريات اليوم
                </p>
            </div>

            <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-5">
                <p class="text-sm font-medium text-neutral-400">منتجات منخفضة المخزون</p>
                <p class="mt-3 text-3xl font-extrabold text-white">
                    {{ number_format($lowStockCount) }}
                </p>
                <p class="mt-2 text-xs font-semibold text-amber-400">
                    ⚠ تحتاج إعادة طلب
                </p>
            </div>
        </div>

        {{-- Middle Row: 7-Day Sales Overview + Stock Summary --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Sales Overview (7 days bar chart) --}}
            <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-6 lg:col-span-8">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-white">ملخص المبيعات</h2>
                        <p class="mt-0.5 text-sm text-neutral-400">إيرادات المبيعات خلال آخر 7 أيام</p>
                    </div>

                    <div class="text-left text-2xl font-extrabold text-white">
                        {{ number_format($weeklyRevenueTotal, 2) }}
                    </div>
                </div>

                <div class="mt-8 grid grid-cols-7 items-end gap-3 pt-4">
                    @foreach ($weeklySalesData as $day)
                        @php
                            $val = (float) ($day['value'] ?? 0);
                            $heightPercent = $val > 0 ? max(12, min(100, round(($val / $maxWeeklyValue) * 100))) : 8;
                        @endphp
                        <div class="flex flex-col items-center gap-2.5">
                            <div class="flex h-44 w-full items-end justify-center rounded-xl bg-black/50 p-1.5">
                                <div class="w-full rounded-lg bg-amber-500 transition-all duration-300"
                                     style="height: {{ $heightPercent }}%;"
                                     title="{{ $day['label'] ?? '' }}: {{ number_format($val, 2) }}">
                                </div>
                            </div>
                            <span class="text-xs font-medium text-neutral-400">
                                {{ $day['label'] ?? '' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Stock Summary --}}
            <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-6 lg:col-span-4">
                <div>
                    <h2 class="text-lg font-bold text-white">حالة المخزون</h2>
                    <p class="mt-0.5 text-sm text-neutral-400">توزيع المنتجات حسب توفر الكمية</p>
                </div>

                <div class="mt-6 space-y-5">
                    <div>
                        <div class="mb-2 flex items-center justify-between text-sm">
                            <span class="font-medium text-neutral-200">متوفر بالمخزون</span>
                            <span class="font-bold text-white">{{ number_format($inStockCount) }}</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-neutral-800">
                            <div class="h-full rounded-full bg-amber-500"
                                 style="width: {{ round(($inStockCount / $stockTotalForBars) * 100) }}%;"></div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between text-sm">
                            <span class="font-medium text-neutral-200">منخفض المخزون</span>
                            <span class="font-bold text-white">{{ number_format($lowStockSummaryCount) }}</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-neutral-800">
                            <div class="h-full rounded-full bg-orange-500"
                                 style="width: {{ round(($lowStockSummaryCount / $stockTotalForBars) * 100) }}%;"></div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between text-sm">
                            <span class="font-medium text-neutral-200">نفدت الكمية</span>
                            <span class="font-bold text-white">{{ number_format($outOfStockCount) }}</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-neutral-800">
                            <div class="h-full rounded-full bg-rose-500"
                                 style="width: {{ round(($outOfStockCount / $stockTotalForBars) * 100) }}%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Low Stock Products Table --}}
        <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-6">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-white">منتجات منخفضة المخزون</h2>
                    <p class="mt-0.5 text-sm text-neutral-400">المنتجات التي وصلت أو اقتربت من الحد الأدنى</p>
                </div>

                @if (\Illuminate\Support\Facades\Route::has('products.index'))
                    <a href="{{ route('products.index') }}">
                        <x-secondary-button class="py-2 text-xs">
                            عرض الكل
                        </x-secondary-button>
                    </a>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-right text-sm">
                    <thead class="border-b border-neutral-800 text-neutral-400">
                        <tr>
                            <th class="px-4 py-3 font-semibold">المنتج</th>
                            <th class="px-4 py-3 font-semibold">الكود (SKU)</th>
                            <th class="px-4 py-3 font-semibold">الكمية الحالية</th>
                            <th class="px-4 py-3 font-semibold">الحد الأدنى</th>
                            <th class="px-4 py-3 font-semibold text-left">الحالة</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-900">
                        @forelse ($lowStockList as $item)
                            @php
                                $qty = $item->quantity ?? $item->stock ?? 0;
                                $minQty = $item->min_stock ?? $item->minimum_stock ?? 0;
                                $isOut = $qty <= 0;
                            @endphp
                            <tr class="hover:bg-black/50">
                                <td class="px-4 py-3.5 font-semibold text-white">
                                    {{ $item->name }}
                                </td>
                                <td class="px-4 py-3.5 text-neutral-400">
                                    {{ $item->sku ?? '—' }}
                                </td>
                                <td class="px-4 py-3.5 text-neutral-200">
                                    {{ $qty }}
                                </td>
                                <td class="px-4 py-3.5 text-neutral-200">
                                    {{ $minQty }}
                                </td>
                                <td class="px-4 py-3.5 text-left">
                                    @if ($isOut)
                                        <span class="text-xs font-semibold text-rose-400">نفدت الكمية</span>
                                    @else
                                        <span class="text-xs font-semibold text-amber-400">منخفض</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-sm text-neutral-400">
                                    لا توجد منتجات منخفضة المخزون حالياً.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Bottom Row: Recent Transactions + Quick Actions --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Recent Transactions --}}
            <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-6 lg:col-span-6">
                <h2 class="text-lg font-bold text-white">أحدث الحركات</h2>

                <div class="mt-5 space-y-4">
                    @forelse ($recentTxList as $tx)
                        <div class="flex items-center justify-between gap-4 border-b border-neutral-900 pb-3.5 last:border-b-0 last:pb-0">
                            <div>
                                <p class="text-sm font-semibold text-white">
                                    {{ $tx['title'] ?? ($tx->title ?? 'حركة مخزون') }}
                                </p>
                                <p class="mt-0.5 text-xs text-neutral-400">
                                    {{ $tx['subtitle'] ?? ($tx->subtitle ?? '') }}
                                </p>
                            </div>

                            <span class="text-sm font-bold text-white">
                                {{ number_format((float) ($tx['amount'] ?? ($tx->amount ?? 0)), 2) }}
                            </span>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-neutral-400">
                            لا توجد حركات مسجلة مؤخراً.
                        </p>
                    @endforelse
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-6 lg:col-span-6">
                <h2 class="text-lg font-bold text-white">إجراءات سريعة</h2>
                <p class="mt-0.5 text-sm text-neutral-400">اختصارات سريعة للعمليات اليومية في المخزن</p>

                <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <a href="{{ \Illuminate\Support\Facades\Route::has('products.create') ? route('products.create') : '#' }}"
                       class="flex items-center justify-center gap-2 rounded-xl border border-neutral-800 bg-neutral-900/60 px-4 py-3 text-sm font-semibold text-white transition hover:border-neutral-700 hover:bg-neutral-900">
                        <span>+ إضافة منتج</span>
                    </a>

                    <a href="{{ \Illuminate\Support\Facades\Route::has('sales.create') ? route('sales.create') : (\Illuminate\Support\Facades\Route::has('stock-movements.create') ? route('stock-movements.create', ['type' => 'sale']) : '#') }}"
                       class="flex items-center justify-center gap-2 rounded-xl border border-neutral-800 bg-neutral-900/60 px-4 py-3 text-sm font-semibold text-white transition hover:border-neutral-700 hover:bg-neutral-900">
                        <span>+ عملية بيع جديدة</span>
                    </a>

                    <a href="{{ \Illuminate\Support\Facades\Route::has('purchases.create') ? route('purchases.create') : (\Illuminate\Support\Facades\Route::has('stock-movements.create') ? route('stock-movements.create', ['type' => 'purchase']) : '#') }}"
                       class="flex items-center justify-center gap-2 rounded-xl border border-neutral-800 bg-neutral-900/60 px-4 py-3 text-sm font-semibold text-white transition hover:border-neutral-700 hover:bg-neutral-900">
                        <span>+ عملية شراء جديدة</span>
                    </a>

                    <a href="{{ \Illuminate\Support\Facades\Route::has('suppliers.create') ? route('suppliers.create') : '#' }}"
                       class="flex items-center justify-center gap-2 rounded-xl border border-neutral-800 bg-neutral-900/60 px-4 py-3 text-sm font-semibold text-white transition hover:border-neutral-700 hover:bg-neutral-900">
                        <span>+ إضافة مورد</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection