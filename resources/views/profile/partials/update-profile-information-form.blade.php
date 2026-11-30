<section>
    <header>
        <h2 class="text-lg font-bold text-white">
            البيانات الشخصية
        </h2>

        <p class="mt-1 text-sm text-neutral-400">
            تحديث اسم الحساب والبريد الإلكتروني المرتبط به.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" value="الاسم الكامل" />
            <x-text-input id="name"
                          name="name"
                          type="text"
                          :value="old('name', $user->name)"
                          required
                          autofocus
                          autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="البريد الإلكتروني" />
            <x-text-input id="email"
                          name="email"
                          type="email"
                          :value="old('email', $user->email)"
                          required
                          autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 rounded-xl border border-neutral-800 bg-black p-3 text-sm text-neutral-300">
                    <p>
                        بريدك الإلكتروني غير مفعل حتى الآن.
                        <button form="send-verification"
                                type="submit"
                                class="font-semibold text-indigo-400 underline hover:text-indigo-300">
                            إعادة إرسال رابط التفعيل
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-xs font-medium text-emerald-400">
                            تم إرسال رابط تفعيل جديد إلى بريدك الإلكتروني.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-1">
            <x-primary-button>
                حفظ التعديلات
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2500)"
                   class="text-sm font-medium text-emerald-400">
                    تم الحفظ.
                </p>
            @endif
        </div>
    </form>
</section>