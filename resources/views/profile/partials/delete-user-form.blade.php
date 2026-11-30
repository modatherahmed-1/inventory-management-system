<section class="space-y-5">
    <header>
        <h2 class="text-lg font-bold text-white">
            حذف الحساب
        </h2>

        <p class="mt-1 text-sm text-neutral-400">
            بمجرد حذف حسابك سيتم إزالة بياناتك المرتبطة به نهائياً. يرجى الاحتفاظ بأي بيانات مهمة قبل المتابعة.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        حذف الحساب
    </x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="bg-neutral-950 p-6 text-white">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-white">
                هل أنت متأكد من حذف الحساب نهائياً؟
            </h2>

            <p class="mt-1.5 text-sm leading-6 text-neutral-400">
                سيتم حذف بيانات الحساب بشكل نهائي ولا يمكن التراجع عن هذا الإجراء. أدخل كلمة المرور لتأكيد الحذف.
            </p>

            <div class="mt-5">
                <x-input-label for="password" value="كلمة المرور" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="أدخل كلمة المرور للتأكيد"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" />
            </div>

            <div class="mt-6 flex items-center justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')">
                    إلغاء
                </x-secondary-button>

                <x-danger-button>
                    تأكيد الحذف
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>