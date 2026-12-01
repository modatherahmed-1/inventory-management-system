@extends('layouts.app')

@section('title', 'تعديل التصنيف')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-white">تعديل التصنيف</h1>
    <p class="mt-2 text-sm text-neutral-400">تعديل بيانات التصنيف: {{ $category->name }}</p>
</div>

<div class="max-w-2xl overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-950">

    <div class="border-b border-neutral-800 px-6 py-4">
        <h2 class="font-bold text-white">بيانات التصنيف</h2>
    </div>

    <form action="{{ route('categories.update', $category->id) }}" method="POST" class="space-y-6 p-6">

        @csrf
        @method('PUT')

        <div>
            <label for="name" class="mb-2 block text-sm font-semibold text-neutral-300">
                اسم التصنيف
            </label>

            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name', $category->name) }}"
                placeholder="اسم التصنيف"
                class="w-full rounded-xl border border-neutral-700 bg-neutral-900 px-4 py-3 text-sm text-white outline-none transition placeholder:text-neutral-500 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"
            >

            @error('name')
                <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap items-center gap-3 border-t border-neutral-800 pt-6">

            <button type="submit"
                    class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-indigo-500">
                حفظ التعديلات
            </button>

            <a href="{{ route('categories.index') }}"
               class="rounded-xl border border-neutral-700 bg-neutral-900 px-6 py-3 text-sm font-bold text-neutral-300 transition hover:bg-neutral-800">
                إلغاء
            </a>

        </div>

    </form>

</div>

@endsection