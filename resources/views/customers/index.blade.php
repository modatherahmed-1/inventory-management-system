```blade
@extends('layouts.app')

@section('title', 'العملاء')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">

    <div>
        <h1 class="text-3xl font-extrabold text-white">العملاء</h1>
        <p class="mt-2 text-sm text-neutral-400">
            إدارة بيانات العملاء ومتابعة حساباتهم.
        </p>
    </div>

    <div class="flex flex-wrap gap-3">

        <a href="{{ route('customers.archived') }}"
           class="rounded-xl border border-neutral-700 bg-neutral-900 px-5 py-3 text-sm font-bold text-neutral-300 transition hover:bg-neutral-800">
            الأرشيف
        </a>

        <a href="{{ route('customers.create') }}"
           class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-500">
            + إضافة عميل
        </a>

    </div>

</div>


@if (session('success'))
    <div class="mb-6 rounded-xl border border-emerald-800 bg-emerald-950/40 px-5 py-4 text-sm text-emerald-400">
        {{ session('success') }}
    </div>
@endif


<div class="overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-950">

    <div class="border-b border-neutral-800 px-6 py-4">
        <h2 class="font-bold text-white">قائمة العملاء</h2>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-right text-sm">

            <thead class="bg-neutral-900 text-neutral-400">
                <tr>
                    <th class="px-6 py-4">اسم العميل</th>
                    <th class="px-6 py-4">البريد الإلكتروني</th>
                    <th class="px-6 py-4">رقم الهاتف</th>
                    <th class="px-6 py-4">العنوان</th>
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
                            {{ $customer->address ?? '—' }}
                        </td>

                        <td class="px-6 py-4">

                            <div class="flex items-center gap-3">

                                <a href="{{ route('customers.show', $customer->id) }}"
                                   class="text-blue-400 transition hover:text-blue-300">
                                    عرض
                                </a>

                                <a href="{{ route('customers.edit', $customer->id) }}"
                                   class="text-amber-400 transition hover:text-amber-300">
                                    تعديل
                                </a>

                                <form action="{{ route('customers.destroy', $customer->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('هل تريد أرشفة هذا العميل؟')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-400 transition hover:text-red-300">
                                        أرشفة
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-neutral-500">
                            لا يوجد عملاء حتى الآن.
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
```