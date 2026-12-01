@extends('layouts.app')

@section('title', 'تعديل بيانات العميل')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-white">تعديل بيانات العميل</h1>
    <p class="mt-2 text-sm text-neutral-400">تحديث بيانات العميل المسجل في النظام.</p>
</div>

<div class="max-w-3xl rounded-2xl border border-neutral-800 bg-neutral-950 p-6">

    <form action="{{ route('customers.update', $customer->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="space-y-6">

            <div>
                <label class="mb-2 block text-sm font-semibold text-neutral-300">
                    اسم العميل
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $customer->name) }}"
                       required
                       class="w-full rounded-xl border border-neutral-700 bg-neutral-900 px-4 py-3 text-white outline-none transition focus:border-blue-500">

                @error('name')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-neutral-300">
                    البريد الإلكتروني
                </label>

                <input type="email"
                       name="email"
                       value="{{ old('email', $customer->email) }}"
                       class="w-full rounded-xl border border-neutral-700 bg-neutral-900 px-4 py-3 text-white outline-none transition focus:border-blue-500">

                @error('email')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-neutral-300">
                    رقم الهاتف
                </label>

                <input type="text"
                       name="phone"
                       value="{{ old('phone', $customer->phone) }}"
                       required
                       class="w-full rounded-xl border border-neutral-700 bg-neutral-900 px-4 py-3 text-white outline-none transition focus:border-blue-500">

                @error('phone')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-neutral-300">
                    العنوان
                </label>

                <textarea name="address"
                          rows="4"
                          class="w-full rounded-xl border border-neutral-700 bg-neutral-900 px-4 py-3 text-white outline-none transition focus:border-blue-500">{{ old('address', $customer->address) }}</textarea>

                @error('address')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="mt-8 flex gap-3">

            <button type="submit"
                    class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-blue-500">
                حفظ التعديلات
            </button>

            <a href="{{ route('customers.index') }}"
               class="rounded-xl border border-neutral-700 bg-neutral-900 px-6 py-3 text-sm font-bold text-neutral-300 transition hover:bg-neutral-800">
                إلغاء
            </a>

        </div>

    </form>

</div>

@endsection