@extends('layouts.app')

@section('title', 'نسيت كلمة المرور — نظام إدارة المخزن')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-6 sm:p-8">
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold text-white">استعادة كلمة المرور</h1>
                <p class="mt-1.5 text-sm leading-6 text-neutral-400">
                    أدخل بريدك الإلكتروني وسنرسل لك رابطاً لتعيين كلمة مرور جديدة.
                </p>
            </div>

            <x-auth-session-status class="mb-4 text-emerald-400" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="email" value="البريد الإلكتروني" />
                    <x-text-input id="email"
                                  type="email"
                                  name="email"
                                  :value="old('email')"
                                  required
                                  autofocus
                                  placeholder="name@example.com" />
                    <x-input-error :messages="$errors->get('email')" />
                </div>

                <x-primary-button class="w-full">
                    إرسال رابط الاستعادة
                </x-primary-button>
            </form>

            <div class="mt-6 border-t border-neutral-900 pt-5 text-center text-sm text-neutral-400">
                تذكرت كلمة المرور؟
                <a href="{{ route('login') }}" class="font-semibold text-indigo-400 hover:text-indigo-300">
                    تسجيل الدخول
                </a>
            </div>
        </div>
    </div>
@endsection