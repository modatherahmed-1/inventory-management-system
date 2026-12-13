@extends('layouts.app')

@section('title', 'الموظفون')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">

    <div>
        <h1 class="text-3xl font-extrabold text-white">الموظفون</h1>
        <p class="mt-2 text-sm text-neutral-400">إدارة ومتابعة حسابات موظفي المخزن.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3">

        <a href="{{ route('employees.archived') }}"
           class="rounded-xl border border-neutral-700 bg-neutral-900 px-5 py-3 text-sm font-bold text-neutral-300 transition hover:bg-neutral-800">
            الأرشيف
        </a>

        <a href="{{ route('employees.create') }}"
           class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-indigo-500">
            + إضافة موظف
        </a>

    </div>

</div>

<div class="overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-950">

    <div class="border-b border-neutral-800 px-6 py-4">
        <h2 class="font-bold text-white">قائمة الموظفين النشطين</h2>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-right text-sm">

            <thead class="bg-neutral-900 text-neutral-400">
                <tr>
                    <th class="px-6 py-4">اسم الموظف</th>
                    <th class="px-6 py-4">البريد الإلكتروني</th>
                    <th class="px-6 py-4">تاريخ الإضافة</th>
                    <th class="px-6 py-4">الحالة</th>
                    <th class="px-6 py-4">الإجراءات</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-800">

                @forelse ($employees as $employee)

                    <tr class="transition hover:bg-neutral-900/60">

                        <td class="px-6 py-4 font-semibold text-white">
                            {{ $employee->name }}
                        </td>

                        <td class="px-6 py-4 text-neutral-400">
                            {{ $employee->email }}
                        </td>

                        <td class="px-6 py-4 text-neutral-400">
                            {{ $employee->created_at->format('Y-m-d') }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="rounded-lg bg-emerald-950 px-3 py-1 text-xs font-bold text-emerald-400">
                                نشط
                            </span>
                        </td>

                        <td class="px-6 py-4">

                            <div class="flex items-center gap-3">

                                <a href="{{ route('employees.edit', $employee->id) }}"
                                   class="text-amber-400 transition hover:text-amber-300">
                                    تعديل
                                </a>

                                <form action="{{ route('employees.destroy', $employee->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('هل أنت متأكد من أرشفة هذا الموظف؟')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-rose-400 transition hover:text-rose-300">
                                        أرشفة
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-neutral-500">
                            لا يوجد موظفون حتى الآن.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="border-t border-neutral-800 px-6 py-4">
        {{ $employees->links() }}
    </div>

</div>

@endsection