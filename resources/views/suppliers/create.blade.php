@extends('layouts.app')

@section('title', 'إضافة مورد')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-white">إضافة مورد جديد</h1>
    <p class="mt-2 text-sm text-neutral-400">إضافة مورد جديد إلى النظام.</p>
</div>

<div class="max-w-3xl rounded-2xl border border-neutral-800 bg-neutral-950 p-6">

    <form action="{{ route('suppliers.store') }}" method="POST">
        @csrf

        <div class="space-y-6">

            <div>
                <label for="name" class="mb-2 block text-sm font-bold text-neutral-300">
                    اسم المورد
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full rounded-xl border border-neutral-700 bg-neutral-900 px-4 py-3 text-white outline-none transition focus:border-indigo-500"
                    placeholder="أدخل اسم المورد"
                >

                @error('name')
                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-bold text-neutral-300">
                    البريد الإلكتروني
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    class="w-full rounded-xl border border-neutral-700 bg-neutral-900 px-4 py-3 text-white outline-none transition focus:border-indigo-500"
                    placeholder="example@email.com"
                >

                @error('email')
                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="mb-2 block text-sm font-bold text-neutral-300">
                    رقم الهاتف
                </label>

                <input
                    type="text"
                    name="phone"
                    id="phone"
                    value="{{ old('phone') }}"
                    required
                    class="w-full rounded-xl border border-neutral-700 bg-neutral-900 px-4 py-3 text-white outline-none transition focus:border-indigo-500"
                    placeholder="أدخل رقم الهاتف"
                >

                @error('phone')
                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="address" class="mb-2 block text-sm font-bold text-neutral-300">
                    العنوان
                </label>

                <textarea
                    name="address"
                    id="address"
                    rows="4"
                    class="w-full rounded-xl border border-neutral-700 bg-neutral-900 px-4 py-3 text-white outline-none transition focus:border-indigo-500"
                    placeholder="أدخل عنوان المورد"
                >{{ old('address') }}</textarea>

                @error('address')
                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="mt-8 flex flex-wrap items-center gap-3">

            <button
                type="submit"
                class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-indigo-500">
                حفظ المورد
            </button>

            <a
                href="{{ route('suppliers.index') }}"
                class="rounded-xl border border-neutral-700 bg-neutral-900 px-6 py-3 text-sm font-bold text-neutral-300 transition hover:bg-neutral-800">
                إلغاء
            </a>

        </div>

    </form>

</div>

@endsection