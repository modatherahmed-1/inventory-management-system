@extends('layouts.app')

@section('title', 'المبيعات')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-white">المبيعات</h1>
        <p class="mt-2 text-sm text-neutral-400">إدارة فواتير البيع ومتابعة العمليات.</p>
    </div>

    <a href="{{ route('sales.create') }}"
       class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-indigo-500">
        + فاتورة بيع جديدة
    </a>
</div>

@if (session('success'))
    <div class="mb-6 rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-400">
        {{ session('success') }}
    </div>
@endif

<div class="overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-950">

    <div class="border-b border-neutral-800 p-6">
        <h2 class="text-lg font-bold text-white">فواتير البيع</h2>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-right text-sm">

            <thead class="bg-neutral-900 text-neutral-400">
                <tr>
                    <th class="px-6 py-4 font-semibold">رقم الفاتورة</th>
                    <th class="px-6 py-4 font-semibold">العميل</th>
                    <th class="px-6 py-4 font-semibold">المستخدم</th>
                    <th class="px-6 py-4 font-semibold">الإجمالي</th>
                    <th class="px-6 py-4 font-semibold">الحالة</th>
                    <th class="px-6 py-4 font-semibold">التاريخ</th>
                    <th class="px-6 py-4 font-semibold">التفاصيل</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-800">

                @forelse ($sales as $sale)

                    <tr class="text-neutral-300 transition hover:bg-neutral-900/50">

                        <td class="px-6 py-4 font-semibold text-white">
                            {{ Str::limit($sale->id, 8, '') }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $sale->customer->name ?? 'عميل نقدي' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $sale->user->name ?? 'غير متاح' }}
                        </td>

                        <td class="px-6 py-4 font-semibold text-white">
                            {{ number_format($sale->total_amount, 2) }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="rounded-lg bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-400">
                                {{ $sale->status }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            {{ $sale->created_at->format('Y-m-d') }}
                        </td>

                        <td class="px-6 py-4">
                            <a href="{{ route('sales.show', $sale->id) }}"
                               class="font-semibold text-indigo-400 transition hover:text-indigo-300">
                                عرض التفاصيل
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-neutral-500">
                            لا توجد فواتير بيع حتى الآن.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="border-t border-neutral-800 p-6">
        {{ $sales->links() }}
    </div>

</div>

@endsection