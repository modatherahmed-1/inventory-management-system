@extends('layouts.app')

@section('title', 'تأكيد كلمة المرور — نظام إدارة المخزن')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-6 sm:p-8">
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold text-white">تأكيد كلمة المرور</h1>
                <p class="mt-1.5 text-sm leading-6 text-neutral-400">
                    هذا جزء محمي من النظام. يرجى تأكيد كلمة المرور قبل المتابعة.
                </p>
            </div>

            <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="password" value="كلمة المرور" />
                    <x-text-input id="password"
                                  type="password"
                                  name="password"
                                  required
                                  autocomplete="current-password"
                                  placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password')" />
                </div>

                <x-primary-button class="w-full">
                    تأكيد
                </x-primary-button>
            </form>
        </div>
    </div>
@endsection