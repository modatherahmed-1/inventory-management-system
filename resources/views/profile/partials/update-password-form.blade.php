<section>
    <header>
        <h2 class="text-lg font-bold text-white">
            تحديث كلمة المرور
        </h2>

        <p class="mt-1 text-sm text-neutral-400">
            استخدم كلمة مرور قوية وطويلة للحفاظ على أمان حسابك.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" value="كلمة المرور الحالية" />
            <x-text-input id="update_password_current_password"
                          name="current_password"
                          type="password"
                          autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" />
        </div>

        <div>
            <x-input-label for="update_password_password" value="كلمة المرور الجديدة" />
            <x-text-input id="update_password_password"
                          name="password"
                          type="password"
                          autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" value="تأكيد كلمة المرور الجديدة" />
            <x-text-input id="update_password_password_confirmation"
                          name="password_confirmation"
                          type="password"
                          autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
        </div>

        <div class="flex items-center gap-4 pt-1">
            <x-primary-button>
                تغيير كلمة المرور
            </x-primary-button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2500)"
                   class="text-sm font-medium text-emerald-400">
                    تم التحديث.
                </p>
            @endif
        </div>
    </form>
</section>