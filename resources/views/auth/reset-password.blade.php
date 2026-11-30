@extends('layouts.app')

@section('title', 'إعادة تعيين كلمة المرور — نظام إدارة المخزن')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-6 sm:p-8">
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold text-white">تعيين كلمة مرور جديدة</h1>
                <p class="mt-1.5 text-sm text-neutral-400">
                    أدخل بريدك الإلكتروني وكلمة المرور الجديدة لحسابك
                </p>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <x-input-label for="email" value="البريد الإلكتروني" />
                    <x-text-input id="email"
                                  type="email"
                                  name="email"
                                  :value="old('email', $request->email)"
                                  required
                                  autofocus
                                  autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" />
                </div>

                <div>
                    <x-input-label for="password" value="كلمة المرور الجديدة" />
                    <x-text-input id="password"
                                  type="password"
                                  name="password"
                                  required
                                  autocomplete="new-password"
                                  placeholder="8 أحرف على الأقل" />
                    <x-input-error :messages="$errors->get('password')" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" value="تأكيد كلمة المرور الجديدة" />
                    <x-text-input id="password_confirmation"
                                  type="password"
                                  name="password_confirmation"
                                  required
                                  autocomplete="new-password"
                                  placeholder="أعد كتابة كلمة المرور" />
                    <x-input-error :messages="$errors->get('password_confirmation')" />
                </div>

                <x-primary-button class="w-full">
                    حفظ كلمة المرور
                </x-primary-button>
            </form>
        </div>
    </div>
@endsection