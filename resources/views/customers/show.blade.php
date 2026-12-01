@extends('layouts.app')

@section('title', 'تفاصيل العميل')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">

    <div>
        <h1 class="text-3xl font-extrabold text-white">تفاصيل العميل</h1>
        <p class="mt-2 text-sm text-neutral-400">عرض بيانات العميل وسجل المبيعات الخاص به.</p>
    </div>

    <div class="flex gap-3">

        <a href="{{ route('customers.edit', $customer->id) }}"
           class="rounded-xl bg-amber-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-amber-500">
            تعديل البيانات
        </a>

        <a href="{{ route('customers.index') }}"
           class="rounded-xl border border-neutral-700 bg-neutral-900 px-5 py-3 text-sm font-bold text-neutral-300 transition hover:bg-neutral-800">
            رجوع
        </a>

    </div>

</div>

@if (session('success'))
    <div class="mb-6 rounded-xl border border-emerald-800 bg-emerald-950/40 px-5 py-4 text-sm text-emerald-400">
        {{ session('success') }}
    </div>
@endif


{{-- Customer Information --}}

<div class="mb-8 rounded-2xl border border-neutral-800 bg-neutral-950 p-6">

    <h2 class="mb-6 text-lg font-bold text-white">بيانات العميل</h2>

    <div class="grid gap-6 md:grid-cols-2">

        <div>
            <p class="mb-2 text-sm text-neutral-500">اسم العميل</p>
            <p class="font-semibold text-white">{{ $customer->name }}</p>
        </div>

        <div>
            <p class="mb-2 text-sm text-neutral-500">البريد الإلكتروني</p>
            <p class="text-neutral-300">{{ $customer->email ?? 'غير متوفر' }}</p>
        </div>

        <div>
            <p class="mb-2 text-sm text-neutral-500">رقم الهاتف</p>
            <p class="text-neutral-300">{{ $customer->phone }}</p>
        </div>

        <div>
            <p class="mb-2 text-sm text-neutral-500">العنوان</p>
            <p class="text-neutral-300">{{ $customer->address ?? 'غير متوفر' }}</p>
        </div>

        <div>
            <p class="mb-2 text-sm text-neutral-500">تاريخ التسجيل</p>
            <p class="text-neutral-300">{{ $customer->created_at?->format('Y-m-d') }}</p>
        </div>

    </div>

</div>


{{-- Customer Sales --}}

<div class="overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-950">

    <div class="border-b border-neutral-800 px-6 py-4">
        <h2 class="font-bold text-white">سجل مبيعات العميل</h2>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-right text-sm">

            <thead class="bg-neutral-900 text-neutral-400">
                <tr>
                    <th class="px-6 py-4">رقم العملية</th>
                    <th class="px-6 py-4">إجمالي المبلغ</th>
                    <th class="px-6 py-4">الحالة</th>
                    <th class="px-6 py-4">التاريخ</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-800">

                @forelse ($customer->sale as $sale)

                    <tr class="transition hover:bg-neutral-900/60">

                        <td class="px-6 py-4 font-medium text-white">
                            {{ $sale->id }}
                        </td>

                        <td class="px-6 py-4 text-neutral-300">
                            {{ number_format($sale->total_amount, 2) }}
                        </td>

                        <td class="px-6 py-4 text-neutral-300">
                            {{ $sale->status }}
                        </td>

                        <td class="px-6 py-4 text-neutral-400">
                            {{ $sale->created_at?->format('Y-m-d') }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-neutral-500">
                            لا توجد مبيعات مسجلة لهذا العميل حتى الآن.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection