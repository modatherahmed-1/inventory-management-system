<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'نظام إدارة المخزن')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #000000;
            color: #ffffff;
        }
    </style>
</head>

<body class="min-h-screen bg-black text-white antialiased selection:bg-indigo-600 selection:text-white">

    <nav class="sticky top-0 z-40 border-b border-neutral-900 bg-black/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">

            <div class="flex items-center gap-6">

                <a href="{{ route('welcome') }}" class="flex items-center gap-2.5 text-base font-extrabold text-white">
                    <x-application-logo class="h-7 w-7 fill-current text-indigo-500" />
                    <span>إدارة المخزن</span>
                </a>

                @auth
                    <div class="hidden items-center gap-1 md:flex">

                        {{-- Dashboard --}}
                        <a href="{{ route('dashboard') }}"
                           class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-950 hover:text-white' }}">
                            لوحة التحكم
                        </a>

                        {{-- Categories --}}
                        <a href="{{ route('categories.index') }}"
                           class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('categories.*') ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-950 hover:text-white' }}">
                            التصنيفات
                        </a>

                        {{-- Products --}}
                        <a href="{{ route('products.index') }}"
                           class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('products.*') ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-950 hover:text-white' }}">
                            المنتجات
                        </a>

                        {{-- Suppliers --}}
                        <a href="{{ route('suppliers.index') }}"
                           class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('suppliers.*') ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-950 hover:text-white' }}">
                            الموردون
                        </a>

                        {{-- Customers --}}
                        <a href="{{ route('customers.index') }}"
                           class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('customers.*') ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-950 hover:text-white' }}">
                            العملاء
                        </a>

                            <a href="{{ route('inventory.index') }}"
                            class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('inventory.*') ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-950 hover:text-white' }}">
                                المخزون
                            </a>

                        {{-- Stock Movements --}}
                        <a href="{{ route('stock-movements.index') }}"
                           class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('stock-movements.*') ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-950 hover:text-white' }}">
                           حركات المخزون
                        </a>

                         <a href="{{ route('inventory.index') }}"
                            class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('purchases.*') ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-950 hover:text-white' }}">
                               المشتريات
                            </a>

                             <a href="{{ route('inventory.index') }}"
                            class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('sales.*') ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-950 hover:text-white' }}">
                                المبيعات
                            </a>

                    </div>
                @endauth

            </div>

            <div class="flex items-center gap-3">

                @auth
                    <x-dropdown align="left" width="48">

                        <x-slot name="trigger">
                            <button type="button"
                                    class="inline-flex items-center gap-2 rounded-xl border border-neutral-800 bg-neutral-950 px-3.5 py-2 text-sm font-medium text-neutral-200 transition hover:border-neutral-700 hover:bg-neutral-900">

                                <span>{{ auth()->user()->name }}</span>

                                <span class="rounded-md bg-neutral-900 px-2 py-0.5 text-xs text-neutral-400">
                                    {{ auth()->user()->role ?? 'employee' }}
                                </span>

                            </button>
                        </x-slot>

                        <x-slot name="content">

                            <div class="border-b border-neutral-800 px-4 py-2 text-xs text-neutral-400">
                                {{ auth()->user()->email }}
                            </div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                                 onclick="event.preventDefault(); this.closest('form').submit();"
                                                 class="text-rose-400 hover:text-rose-300">
                                    تسجيل الخروج
                                </x-dropdown-link>
                            </form>

                        </x-slot>

                    </x-dropdown>

                @else

                    <a href="{{ route('login') }}"
                       class="rounded-xl border border-neutral-800 bg-neutral-950 px-4 py-2 text-sm font-medium text-neutral-200 transition hover:border-neutral-700 hover:bg-neutral-900">
                        تسجيل الدخول
                    </a>

                    <a href="{{ route('register') }}">
                        <x-primary-button class="py-2 text-xs">
                            إنشاء حساب
                        </x-primary-button>
                    </a>

                @endauth

            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-800/70 bg-emerald-950/50 px-4 py-3 text-sm font-medium text-emerald-300">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-xl border border-rose-800/70 bg-rose-950/50 px-4 py-3 text-sm font-medium text-rose-300">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>

    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';

            const eyeOpen = btn.querySelector('.eye-open');
            const eyeClosed = btn.querySelector('.eye-closed');

            if (eyeOpen && eyeClosed) {
                eyeOpen.classList.toggle('hidden', isHidden);
                eyeClosed.classList.toggle('hidden', !isHidden);
            }
        }
    </script>

</body>
</html>