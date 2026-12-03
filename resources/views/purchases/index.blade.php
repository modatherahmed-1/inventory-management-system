@extends('layouts.app')

@section('title', 'فواتير الشراء')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">

    <div>
        <h1 class="text-3xl font-extrabold text-white">فواتير الشراء</h1>
        <p class="mt-2 text-sm text-neutral-400">إدارة ومتابعة فواتير شراء المنتجات.</p>
    </div>

    <a href="{{ route('purchases.create') }}"
       class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-indigo-500">
        + إضافة فاتورة شراء
    </a>

</div>

<div class="overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-950">

    <div class="border-b border-neutral-800 px-6 py-4">
        <h2 class="font-bold text-white">قائمة فواتير الشراء</h2>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-right text-sm">

            <thead class="bg-neutral-900 text-neutral-400">
                <tr>
                    <th class="px-6 py-4">رقم الفاتورة</th>
                    <th class="px-6 py-4">المورد</th>
                    <th class="px-6 py-4">المستخدم</th>
                    <th class="px-6 py-4">الإجمالي</th>
                    <th class="px-6 py-4">الحالة</th>
                    <th class="px-6 py-4">تاريخ الشراء</th>
                    <th class="px-6 py-4">الإجراءات</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-800">

                @forelse ($purchases as $purchase)

                    <tr class="transition hover:bg-neutral-900/60">

                        <td class="px-6 py-4 font-semibold text-white">
                            #{{ $purchase->id }}
                        </td>

                        <td class="px-6 py-4 text-neutral-300">
                            {{ $purchase->supplier->name ?? 'غير متاح' }}
                        </td>

                        <td class="px-6 py-4 text-neutral-300">
                            {{ $purchase->user->name ?? 'غير متاح' }}
                        </td>

                        <td class="px-6 py-4 font-semibold text-white">
                            {{ number_format($purchase->total_amount, 2) }}
                        </td>

                        <td class="px-6 py-4">
                            @if ($purchase->status === 'completed')
                                <span class="rounded-lg bg-emerald-950 px-3 py-1 text-xs font-bold text-emerald-400">
                                    مكتملة
                                </span>
                            @else
                                <span class="rounded-lg bg-amber-950 px-3 py-1 text-xs font-bold text-amber-400">
                                    {{ $purchase->status }}
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-neutral-400">
                            {{ $purchase->created_at->format('Y-m-d') }}
                        </td>

                        <td class="px-6 py-4">
                            <a href="{{ route('purchases.show', $purchase->id) }}"
                               class="text-indigo-400 transition hover:text-indigo-300">
                                عرض التفاصيل
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-neutral-500">
                            لا توجد فواتير شراء حتى الآن.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="border-t border-neutral-800 px-6 py-4">
        {{ $purchases->links() }}
    </div>

</div>

@endsection