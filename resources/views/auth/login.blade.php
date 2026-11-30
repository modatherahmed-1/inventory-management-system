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
                    <x-text-input id="password"
                                  type="password"
                                  name="password"
                                  required
                                  placeholder="••••••••" />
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