@extends('layouts.app')

@section('title', 'الملف الشخصي — نظام إدارة المخزن')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-extrabold text-white">الملف الشخصي</h1>
            <p class="mt-1 text-sm text-neutral-400">
                إدارة بيانات حسابك وكلمة المرور وإعدادات الأمان.
            </p>
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-6 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-6 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-6 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
@endsection