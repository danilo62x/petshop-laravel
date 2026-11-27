<x-layout.blank :pageTitle="$pageTitle ?? null">
    <x-ui.auth-shell titleKey="auth.registerTitle" subtitleKey="auth.registerSubtitle">
        <div x-data="{ showPassword: false }">
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-error-200 bg-error-50 px-4 py-3 text-sm text-error-600 dark:border-error-500/30 dark:bg-error-500/10">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-heading" x-text="$t('auth.name')"></label>
                    <div class="relative mt-1.5">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="user" :size="16" /></span>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent py-2.5 pl-9 pr-3 text-sm text-body" />
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-heading" x-text="$t('auth.email')"></label>
                    <div class="relative mt-1.5">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="mail" :size="16" /></span>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent py-2.5 pl-9 pr-3 text-sm text-body" />
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-heading" x-text="$t('auth.password')"></label>
                    <div class="relative mt-1.5">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="lock" :size="16" /></span>
                        <input :type="showPassword ? 'text' : 'password'" name="password" required minlength="6"
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent py-2.5 pl-9 pr-10 text-sm text-body" />
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <template x-if="showPassword"><x-icon name="eye-off" :size="16" /></template>
                            <template x-if="!showPassword"><x-icon name="eye" :size="16" /></template>
                        </button>
                    </div>
                </div>
                <button type="submit" class="flex h-11 w-full items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('auth.registerCta')"></button>
            </form>
        </div>

        <x-slot:footer>
            <span x-data><span x-text="$t('auth.hasAccount')"></span>
                <a href="{{ route('login') }}" class="font-medium text-brand-600 hover:text-brand-700" x-text="$t('auth.loginCta')"></a>
            </span>
        </x-slot:footer>
    </x-ui.auth-shell>
</x-layout.blank>
