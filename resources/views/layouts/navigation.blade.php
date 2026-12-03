<nav class="sticky top-0 z-40 border-b border-neutral-900 bg-black/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">

        <div class="flex items-center gap-6">

            <a href="{{ route('welcome') }}" class="flex items-center gap-2.5 text-base font-extrabold text-white">
                <x-application-logo class="h-7 w-7 fill-current text-indigo-500" />
                <span>إدارة المخزن</span>
            </a>

            @auth
                <div class="hidden items-center gap-1 md:flex">

                    {{-- Products: Admin & Employee --}}
                    <a href="{{ route('products.index') }}"
                       class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('products.*') ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-950 hover:text-white' }}">
                        المنتجات
                    </a>

                    {{-- Inventory: Admin & Employee --}}
                    <a href="{{ route('inventory.index') }}"
                       class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('inventory.*') ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-950 hover:text-white' }}">
                        المخزون
                    </a>

                    {{-- Admin Only Links --}}
                    @if(auth()->user()->role === 'admin')

                        <a href="{{ route('categories.index') }}"
                           class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('categories.*') ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-950 hover:text-white' }}">
                            التصنيفات
                        </a>

                        <a href="{{ route('suppliers.index') }}"
                           class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('suppliers.*') ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-950 hover:text-white' }}">
                            الموردون
                        </a>

                        <a href="{{ route('customers.index') }}"
                           class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('customers.*') ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-950 hover:text-white' }}">
                            العملاء
                        </a>

                        <a href="{{ route('purchases.index') }}"
                           class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('purchases.*') ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-950 hover:text-white' }}">
                            المشتريات
                        </a>

                    @endif

                    {{-- Sales: Admin & Employee --}}
                    <a href="{{ route('sales.index') }}"
                       class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('sales.*') ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-950 hover:text-white' }}">
                        المبيعات
                    </a>

                    {{-- Stock Movements: Admin & Employee --}}
                    <a href="{{ route('stock-movements.index') }}"
                       class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('stock-movements.*') ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-950 hover:text-white' }}">
                        حركات المخزون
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
                                {{ auth()->user()->role === 'admin' ? 'مدير مخزون' : 'موظف' }}
                            </span>

                        </button>
                    </x-slot>

                    <x-slot name="content">

                        <div class="border-b border-neutral-800 px-4 py-2 text-xs text-neutral-400">
                            {{ auth()->user()->email }}
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            الملف الشخصي
                        </x-dropdown-link>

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