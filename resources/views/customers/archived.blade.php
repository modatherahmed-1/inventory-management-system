@extends('layouts.app')

@section('title', 'أرشيف العملاء')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">

    <div>
        <h1 class="text-3xl font-extrabold text-white">أرشيف العملاء</h1>
        <p class="mt-2 text-sm text-neutral-400">العملاء الذين تمت أرشفتهم ويمكن استرجاعهم.</p>
    </div>

    <a href="{{ route('customers.index') }}"
       class="rounded-xl border border-neutral-700 bg-neutral-900 px-5 py-3 text-sm font-bold text-neutral-300 transition hover:bg-neutral-800">
        رجوع للعملاء
    </a>

</div>

@if (session('success'))
    <div class="mb-6 rounded-xl border border-emerald-800 bg-emerald-950/40 px-5 py-4 text-sm text-emerald-400">
        {{ session('success') }}
    </div>
@endif

<div class="overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-950">

    <div class="border-b border-neutral-800 px-6 py-4">
        <h2 class="font-bold text-white">العملاء المؤرشفون</h2>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-right text-sm">

            <thead class="bg-neutral-900 text-neutral-400">
                <tr>
                    <th class="px-6 py-4">اسم العميل</th>
                    <th class="px-6 py-4">البريد الإلكتروني</th>
                    <th class="px-6 py-4">رقم الهاتف</th>
                    <th class="px-6 py-4">تاريخ الأرشفة</th>
                    <th class="px-6 py-4">الإجراءات</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-800">

                @forelse ($customers as $customer)

                    <tr class="transition hover:bg-neutral-900/60">

                        <td class="px-6 py-4 font-semibold text-white">
                            {{ $customer->name }}
                        </td>

                        <td class="px-6 py-4 text-neutral-400">
                            {{ $customer->email ?? '—' }}
                        </td>

                        <td class="px-6 py-4 text-neutral-300">
                            {{ $customer->phone }}
                        </td>

                        <td class="px-6 py-4 text-neutral-400">
                            {{ $customer->deleted_at?->format('Y-m-d') ?? '—' }}
                        </td>

                        <td class="px-6 py-4">

                            <form action="{{ route('customers.restore', $customer->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('هل تريد استرجاع هذا العميل؟')">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="text-emerald-400 transition hover:text-emerald-300">
                                    استرجاع
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-neutral-500">
                            لا يوجد عملاء في الأرشيف.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="border-t border-neutral-800 px-6 py-4">
        {{ $customers->links() }}
    </div>

</div>

@endsection