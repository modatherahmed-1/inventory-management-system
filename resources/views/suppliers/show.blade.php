@extends('layouts.app')

@section('title', 'تفاصيل المورد')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">

    <div>
        <h1 class="text-3xl font-extrabold text-white">تفاصيل المورد</h1>
        <p class="mt-2 text-sm text-neutral-400">عرض بيانات المورد والمشتريات المرتبطة به.</p>
    </div>

    <div class="flex items-center gap-3">

        <a href="{{ route('suppliers.edit', $supplier->id) }}"
           class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-indigo-500">
            تعديل المورد
        </a>

        <a href="{{ route('suppliers.index') }}"
           class="rounded-xl border border-neutral-700 bg-neutral-900 px-5 py-3 text-sm font-bold text-neutral-300 transition hover:bg-neutral-800">
            رجوع
        </a>

    </div>

</div>

<div class="mb-8 grid gap-4 md:grid-cols-2">

    <div class="rounded-2xl border border-neutral-800 bg-neutral-950 p-6">
        <p class="text-sm text-neutral-400">اسم المورد</p>
        <h2 class="mt-2 text-xl font-bold text-white">{{ $supplier->name }}</h2>
    </div>

    <div class="rounded-2xl border border-neutral-800 bg-neutral-950 p-6">
        <p class="text-sm text-neutral-400">رقم الهاتف</p>
        <h2 class="mt-2 text-xl font-bold text-white">{{ $supplier->phone }}</h2>
    </div>

    <div class="rounded-2xl border border-neutral-800 bg-neutral-950 p-6">
        <p class="text-sm text-neutral-400">البريد الإلكتروني</p>
        <h2 class="mt-2 text-xl font-bold text-white">{{ $supplier->email ?? '—' }}</h2>
    </div>

    <div class="rounded-2xl border border-neutral-800 bg-neutral-950 p-6">
        <p class="text-sm text-neutral-400">العنوان</p>
        <h2 class="mt-2 text-xl font-bold text-white">{{ $supplier->address ?? '—' }}</h2>
    </div>

</div>

<div class="overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-950">

    <div class="border-b border-neutral-800 px-6 py-4">
        <h2 class="font-bold text-white">مشتريات المورد</h2>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-right text-sm">

            <thead class="bg-neutral-900 text-neutral-400">
                <tr>
                    <th class="px-6 py-4">رقم الفاتورة</th>
                    <th class="px-6 py-4">الإجمالي</th>
                    <th class="px-6 py-4">الحالة</th>
                    <th class="px-6 py-4">التاريخ</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-800">

                @forelse ($supplier->purchase as $purchase)

                    <tr class="transition hover:bg-neutral-900/60">

                        <td class="px-6 py-4 font-semibold text-white">
                            {{ $purchase->id }}
                        </td>

                        <td class="px-6 py-4 text-neutral-300">
                            {{ number_format($purchase->total_amount, 2) }}
                        </td>

                        <td class="px-6 py-4 text-neutral-300">
                            {{ $purchase->status }}
                        </td>

                        <td class="px-6 py-4 text-neutral-400">
                            {{ $purchase->created_at?->format('Y-m-d') ?? '—' }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-neutral-500">
                            لا توجد مشتريات مسجلة لهذا المورد حتى الآن.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection