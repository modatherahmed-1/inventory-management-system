@extends('layouts.app')

@section('title', 'تعديل بيانات الموظف')

@section('content')

<div class="mb-8">

    <h1 class="text-3xl font-extrabold text-white">تعديل بيانات الموظف</h1>

    <p class="mt-2 text-sm text-neutral-400">
        تعديل بيانات الموظف: {{ $employee->name }}
    </p>

</div>

<div class="max-w-3xl rounded-2xl border border-neutral-800 bg-neutral-950 p-6 sm:p-8">

    <form action="{{ route('employees.update', $employee->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="grid gap-6 sm:grid-cols-2">

            <div>
                <label class="mb-2 block text-sm font-semibold text-neutral-300">
                    اسم الموظف
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $employee->name) }}"
                       class="w-full rounded-xl border border-neutral-700 bg-black px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                @error('name')
                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-neutral-300">
                    البريد الإلكتروني
                </label>

                <input type="email"
                       name="email"
                       value="{{ old('email', $employee->email) }}"
                       class="w-full rounded-xl border border-neutral-700 bg-black px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                @error('email')
                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-neutral-300">
                    كلمة المرور الجديدة
                </label>

                <input type="password"
                       name="password"
                       autocomplete="new-password"
                       class="w-full rounded-xl border border-neutral-700 bg-black px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                @error('password')
                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-neutral-300">
                    تأكيد كلمة المرور
                </label>

                <input type="password"
                       name="password_confirmation"
                       autocomplete="new-password"
                       class="w-full rounded-xl border border-neutral-700 bg-black px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
            </div>

        </div>

        <p class="mt-4 text-sm text-neutral-500">
            اترك حقلي كلمة المرور فارغين إذا كنت لا تريد تغيير كلمة المرور الحالية.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">

            <button type="submit"
                    class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-indigo-500">
                حفظ التعديلات
            </button>

            <a href="{{ route('employees.index') }}"
               class="rounded-xl border border-neutral-700 px-6 py-3 text-sm font-semibold text-neutral-300 transition hover:bg-neutral-900">
                إلغاء
            </a>

        </div>

    </form>

</div>

@endsection