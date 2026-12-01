@extends('layouts.app')

@section('title', 'الموردون')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-white">الموردون</h1>
        <p class="mt-2 text-sm text-neutral-400">إدارة ومتابعة موردي المخزن.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('suppliers.archived') }}"
           class="rounded-xl border border-neutral-700 bg-neutral-900 px-5 py-3 text-sm font-bold text-neutral-300 transition hover:bg-neutral-800">
            الأرشيف
        </a>

        <a href="{{ route('suppliers.create') }}"
           class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-indigo-500">
            + إضافة مورد
        </a>
    </div>
</div>

<div class="overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-950">

    <div class="border-b border-neutral-800 px-6 py-4">
        <h2 class="font-bold text-white">قائمة الموردين</h2>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-right text-sm">

            <thead class="bg-neutral-900 text-neutral-400">
                <tr>
                    <th class="px-6 py-4">اسم المورد</th>
                    <th class="px-6 py-4">البريد الإلكتروني</th>
                    <th class="px-6 py-4">رقم الهاتف</th>
                    <th class="px-6 py-4">العنوان</th>
                    <th class="px-6 py-4">الإجراءات</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-800">

                @forelse ($suppliers as $supplier)

                    <tr class="transition hover:bg-neutral-900/60">

                        <td class="px-6 py-4 font-semibold text-white">
                            {{ $supplier->name }}
                        </td>

                        <td class="px-6 py-4 text-neutral-400">
                            {{ $supplier->email ?? '—' }}
                        </td>

                        <td class="px-6 py-4 text-neutral-300">
                            {{ $supplier->phone ?? '—' }}
                        </td>

                        <td class="px-6 py-4 text-neutral-300">
                            {{ $supplier->address ?? '—' }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">

                                <a href="{{ route('suppliers.show', $supplier->id) }}"
                                   class="text-indigo-400 hover:text-indigo-300">
                                    عرض
                                </a>

                                <a href="{{ route('suppliers.edit', $supplier->id) }}"
                                   class="text-amber-400 hover:text-amber-300">
                                    تعديل
                                </a>

                                <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('هل أنت متأكد من أرشفة هذا المورد؟')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-rose-400 hover:text-rose-300">
                                        أرشفة
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-neutral-500">
                            لا يوجد موردون حتى الآن.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div class="border-t border-neutral-800 px-6 py-4">
        {{ $suppliers->links() }}
    </div>

</div>

@endsection