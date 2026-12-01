@extends('layouts.app')

@section('title', 'تسجيل الدخول — نظام إدارة المخزن')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-6 sm:p-8">
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold text-white">تسجيل الدخول</h1>
                <p class="mt-1.5 text-sm text-neutral-400">
                    أدخل بريدك الإلكتروني وكلمة المرور للوصول إلى النظام
                </p>
            </div>

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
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

<div>
    <x-input-label for="password" value="كلمة المرور" />

    <div class="relative mt-1">
        <x-text-input id="password"
                      class="pl-10"
                      type="password"
                      name="password"
                      required
                      autocomplete="current-password"
                      placeholder="••••••••" />

        <button type="button"
                onclick="togglePasswordVisibility('password', this)"
                tabindex="-1"
                aria-label="إظهار أو إخفاء كلمة المرور"
                class="absolute inset-y-0 left-0 z-10 flex cursor-pointer items-center pl-3 text-neutral-400 transition hover:text-white focus:outline-none">
            <svg class="eye-open h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12z" />
                <circle cx="12" cy="12" r="3" />
            </svg>

            <svg class="eye-closed hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.826M9.363 5.365A9.466 9.466 0 0112 5c6 0 9.75 7 9.75 7a16.86 16.86 0 01-3.168 4.192M6.228 6.228C3.922 7.87 2.25 12 2.25 12s3.75 7 9.75 7c1.61 0 3.076-.378 4.382-1.018" />
            </svg>
        </button>
    </div>

    <x-input-error :messages="$errors->get('password')" />
</div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex cursor-pointer items-center gap-2 text-neutral-300">
                        <input type="checkbox"
                               name="remember"
                               {{ old('remember') ? 'checked' : '' }}
                               class="h-4 w-4 rounded border-neutral-700 bg-black text-indigo-600 focus:ring-indigo-500">
                        <span>تذكرني</span>
                    </label>
                </div>

                <x-primary-button class="w-full">
                    دخول
                </x-primary-button>
            </form>

            <div class="mt-6 border-t border-neutral-900 pt-5 text-center text-sm text-neutral-400">
                ليس لديك حساب؟
                <a href="{{ route('register') }}" class="font-semibold text-indigo-400 hover:text-indigo-300">
                    إنشاء حساب جديد
                </a>
            </div>
        </div>
    </div>
@endsection