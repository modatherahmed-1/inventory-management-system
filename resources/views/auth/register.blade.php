@extends('layouts.app')

@section('title', 'إنشاء حساب — نظام إدارة المخزن')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-6 sm:p-8">
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold text-white">إنشاء حساب جديد</h1>
                <p class="mt-1.5 text-sm text-neutral-400">
                    سجّل بياناتك لبدء استخدام نظام إدارة المخزن
                </p>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="name" value="الاسم الكامل" />
                    <x-text-input id="name"
                                  type="text"
                                  name="name"
                                  :value="old('name')"
                                  required
                                  autofocus
                                  placeholder="الاسم الكامل" />
                    <x-input-error :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="email" value="البريد الإلكتروني" />
                    <x-text-input id="email"
                                  type="email"
                                  name="email"
                                  :value="old('email')"
                                  required
                                  placeholder="name@example.com" />
                    <x-input-error :messages="$errors->get('email')" />
                </div>

                <div>
                    <x-input-label for="password" value="كلمة المرور" />
                    <x-text-input id="password"
                                  type="password"
                                  name="password"
                                  required
                                  placeholder="8 أحرف على الأقل" />
                    <x-input-error :messages="$errors->get('password')" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" value="تأكيد كلمة المرور" />
                    <x-text-input id="password_confirmation"
                                  type="password"
                                  name="password_confirmation"
                                  required
                                  placeholder="أعد كتابة كلمة المرور" />
                    <x-input-error :messages="$errors->get('password_confirmation')" />
                </div>

                <x-primary-button class="w-full">
                    إنشاء الحساب
                </x-primary-button>
            </form>

            <div class="mt-6 border-t border-neutral-900 pt-5 text-center text-sm text-neutral-400">
                لديك حساب بالفعل؟
                <a href="{{ route('login') }}" class="font-semibold text-indigo-400 hover:text-indigo-300">
                    تسجيل الدخول
                </a>
            </div>
        </div>
    </div>
@endsection