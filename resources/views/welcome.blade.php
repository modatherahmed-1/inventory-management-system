@extends('layouts.app')

@section('title', 'مرحباً بك — نظام إدارة المخزن')

@section('content')
    <div class="space-y-10">
        <section class="rounded-2xl border border-neutral-900 bg-neutral-950 p-6 sm:p-10">
            <div class="max-w-3xl space-y-4">
                <span class="inline-block rounded-lg border border-neutral-800 bg-black px-3 py-1 text-xs font-semibold text-neutral-300">
                    نظام متكامل لإدارة المخزون والمشتريات والمبيعات
                </span>

                <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                    تحكم كامل في مخزونك وحركة الأصناف من مكان واحد
                </h1>

                <p class="text-sm leading-7 text-neutral-400 sm:text-base">
                    إدارة منظمة للتصنيفات والمنتجات والموردين والعملاء، مع متابعة دقيقة لحركات المخزون وفواتير الشراء والبيع لحظة بلحظة.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    @auth
                        <a href="{{ route('products.index') }}">
                            <x-primary-button>
                                الدخول إلى المنتجات
                            </x-primary-button>
                        </a>
                        <a href="{{ route('stock-movements.index') }}">
                            <x-secondary-button>
                                حركات المخزون
                            </x-secondary-button>
                        </a>
                    @else
                        <a href="{{ route('login') }}">
                            <x-primary-button>
                                تسجيل الدخول
                            </x-primary-button>
                        </a>
                        <a href="{{ route('register') }}">
                            <x-secondary-button>
                                إنشاء حساب جديد
                            </x-secondary-button>
                        </a>
                    @endauth
                </div>
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-5">
                <h2 class="text-base font-bold text-white">التصنيفات</h2>
                <p class="mt-1.5 text-sm text-neutral-400">
                    تنظيم الأصناف والمنتجات داخل مجموعات واضحة لتسهيل البحث والجرد.
                </p>
            </div>

            <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-5">
                <h2 class="text-base font-bold text-white">المنتجات</h2>
                <p class="mt-1.5 text-sm text-neutral-400">
                    متابعة الأكواد، الأسعار، والكميات المتاحة لكل منتج داخل المخزن.
                </p>
            </div>

            <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-5">
                <h2 class="text-base font-bold text-white">الموردون والعملاء</h2>
                <p class="mt-1.5 text-sm text-neutral-400">
                    حفظ بيانات جهات التوريد والعملاء وربطها بعمليات الشراء والبيع.
                </p>
            </div>

            <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-5">
                <h2 class="text-base font-bold text-white">المشتريات</h2>
                <p class="mt-1.5 text-sm text-neutral-400">
                    تسجيل واردات المخزن وتحديث الأرصدة تلقائياً عند استلام البضاعة.
                </p>
            </div>

            <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-5">
                <h2 class="text-base font-bold text-white">المبيعات</h2>
                <p class="mt-1.5 text-sm text-neutral-400">
                    صرف المنتجات للعملاء ومراقبة الكميات المنصرفة بدقة.
                </p>
            </div>

            <div class="rounded-2xl border border-neutral-900 bg-neutral-950 p-5">
                <h2 class="text-base font-bold text-white">حركات المخزون</h2>
                <p class="mt-1.5 text-sm text-neutral-400">
                    سجل كامل لكل إضافة وصرف وتسوية لتتبع حركة المخزن بالكامل.
                </p>
            </div>
        </section>
    </div>
@endsection