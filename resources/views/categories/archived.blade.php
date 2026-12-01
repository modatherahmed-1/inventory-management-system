@extends('layouts.app')

@section('title', 'أرشيف التصنيفات')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">

    <div>
        <h1 class="text-3xl font-extrabold text-white">أرشيف التصنيفات</h1>
        <p class="mt-2 text-sm text-neutral-400">إدارة التصنيفات المؤرشفة واسترجاعها.</p>
    </div>

    <a href="{{ route('categories.index') }}"
       class="rounded-xl border border-neutral-700 bg-neutral-900 px-5 py-3 text-sm font-bold text-neutral-300 transition hover:bg-neutral-800">
        رجوع للتصنيفات
    </a>

</div>

<div class="overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-950">

    <div class="border-b border-neutral-800 px-6 py-4">
        <h2 class="font-bold text-white">التصنيفات المؤرشفة</h2>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-right text-sm">

            <thead class="bg-neutral-900 text-neutral-400">
                <tr>
                    <th class="px-6 py-4">اسم التصنيف</th>
                    <th class="px-6 py-4">تاريخ الأرشفة</th>
                    <th class="px-6 py-4">الإجراءات</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-800">

                @forelse ($categories as $category)

                    <tr class="transition hover:bg-neutral-900/60">

                        <td class="px-6 py-4 font-semibold text-white">
                            {{ $category->name }}
                        </td>

                        <td class="px-6 py-4 text-neutral-400">
                            {{ $category->deleted_at->format('Y-m-d') }}
                        </td>

                        <td class="px-6 py-4">

                            <form action="{{ route('categories.restore', $category->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('هل أنت متأكد من استرجاع هذا التصنيف؟')">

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
                        <td colspan="3" class="px-6 py-12 text-center text-neutral-500">
                            لا توجد تصنيفات في الأرشيف حالياً.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="border-t border-neutral-800 px-6 py-4">
        {{ $categories->links() }}
    </div>

</div>

@endsection