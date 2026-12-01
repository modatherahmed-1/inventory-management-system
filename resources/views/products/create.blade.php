@extends('layouts.app')

@section('title', 'إضافة منتج')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-white">إضافة منتج جديد</h1>
    <p class="mt-2 text-sm text-neutral-400">أدخل بيانات المنتج لإضافته إلى المخزن.</p>
</div>

<div class="max-w-3xl rounded-2xl border border-neutral-800 bg-neutral-950 p-6 sm:p-8">

    <form action="{{ route('products.store') }}" method="POST">

        @csrf

        <div class="grid gap-6 sm:grid-cols-2">

            <div>
                <label class="mb-2 block text-sm font-semibold text-neutral-300">
                    اسم المنتج
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       class="w-full rounded-xl border border-neutral-700 bg-black px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                @error('name')
                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-neutral-300">
                    كود المنتج (SKU)
                </label>

                <input type="text"
                       name="sku"
                       value="{{ old('sku') }}"
                       class="w-full rounded-xl border border-neutral-700 bg-black px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                @error('sku')
                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-neutral-300">
                    التصنيف
                </label>

                <select name="category_id"
                        class="w-full rounded-xl border border-neutral-700 bg-black px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                    <option value="">اختر التصنيف</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>

                @error('category_id')
                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-neutral-300">
                    سعر الشراء
                </label>

                <input type="number"
                       step="0.01"
                       min="0"
                       name="purchase_price"
                       value="{{ old('purchase_price') }}"
                       class="w-full rounded-xl border border-neutral-700 bg-black px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                @error('purchase_price')
                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-neutral-300">
                    سعر البيع
                </label>

                <input type="number"
                       step="0.01"
                       min="0"
                       name="selling_price"
                       value="{{ old('selling_price') }}"
                       class="w-full rounded-xl border border-neutral-700 bg-black px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                @error('selling_price')
                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-neutral-300">
                    الكمية الحالية
                </label>

                <input type="number"
                       min="0"
                       name="current_stock"
                       value="{{ old('current_stock', 0) }}"
                       class="w-full rounded-xl border border-neutral-700 bg-black px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                @error('current_stock')
                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-neutral-300">
                    الحد الأدنى للمخزون
                </label>

                <input type="number"
                       min="0"
                       name="minimum_stock"
                       value="{{ old('minimum_stock', 0) }}"
                       class="w-full rounded-xl border border-neutral-700 bg-black px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                @error('minimum_stock')
                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="mt-6">
            <label class="mb-2 block text-sm font-semibold text-neutral-300">
                وصف المنتج
            </label>

            <textarea name="description"
                      rows="4"
                      class="w-full rounded-xl border border-neutral-700 bg-black px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">{{ old('description') }}</textarea>

            @error('description')
                <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-8 flex flex-wrap gap-3">

            <button type="submit"
                    class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-indigo-500">
                حفظ المنتج
            </button>

            <a href="{{ route('products.index') }}"
               class="rounded-xl border border-neutral-700 px-6 py-3 text-sm font-semibold text-neutral-300 hover:bg-neutral-900">
                إلغاء
            </a>

        </div>

    </form>

</div>

@endsection