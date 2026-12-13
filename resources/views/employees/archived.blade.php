@extends('layouts.app')

@section('title', 'أرشيف الموظفين')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">

    <div>
        <h1 class="text-3xl font-extrabold text-white">أرشيف الموظفين</h1>
        <p class="mt-2 text-sm text-neutral-400">
            الموظفون الذين تم إيقاف حساباتهم ويمكن استعادتها عند الحاجة.
        </p>
    </div>

    <a href="{{ route('employees.index') }}"
       class="rounded-xl border border-neutral-700 bg-neutral-900 px-5 py-3 text-sm font-bold text-neutral-300 transition hover:bg-neutral-800">
        العودة للموظفين
    </a>

</div>

<div class="overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-950">

    <div class="border-b border-neutral-800 px-6 py-4">
        <h2 class="font-bold text-white">الموظفون المؤرشفون</h2>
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
                            <span class="rounded-lg bg-rose-950 px-3 py-1 text-xs font-bold text-rose-400">
                                موقوف
                            </span>
                        </td>

                        <td class="px-6 py-4">

                            <form action="{{ route('employees.restore', $employee->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('هل تريد استعادة حساب هذا الموظف؟')">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="text-emerald-400 transition hover:text-emerald-300">
                                    استعادة
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-neutral-500">
                            لا يوجد موظفون في الأرشيف.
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