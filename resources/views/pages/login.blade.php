<x-layout.blank :pageTitle="$pageTitle ?? null">
    <x-ui.auth-shell titleKey="auth.loginTitle" subtitleKey="auth.loginSubtitle">
        <div x-data="{ showPassword: false }">
            @if ($errors->has('global'))
                <div class="mb-4 rounded-lg border border-error-200 bg-error-50 px-4 py-3 text-sm text-error-600 dark:border-error-500/30 dark:bg-error-500/10">
                    {{ $errors->first('global') }}
                </div>
            @endif

            {{-- Demo account hint --}}
            <div class="mb-5 rounded-lg border border-brand-200 bg-brand-50 px-4 py-3 dark:border-brand-500/30 dark:bg-brand-500/10">
                <p class="text-xs font-semibold text-brand-700 dark:text-brand-300" x-text="$t('auth.demoTitle')"></p>
                <p class="mt-0.5 text-xs text-brand-600 dark:text-brand-400">vet@petshop.com / demo123</p>
                <p class="mt-0.5 text-xs text-muted" x-text="$t('auth.demoHint')"></p>
            </div>

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="redirect" value="{{ request('redirect') }}" />
                <div>
                    <label class="block text-sm font-medium text-heading" x-text="$t('auth.email')"></label>
                    <div class="relative mt-1.5">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="mail" :size="16" /></span>
                        <input type="email" name="email" value="{{ old('email', 'vet@petshop.com') }}" required
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent py-2.5 pl-9 pr-3 text-sm text-body" />
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-heading" x-text="$t('auth.password')"></label>
                    <div class="relative mt-1.5">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="lock" :size="16" /></span>
                        <input :type="showPassword ? 'text' : 'password'" name="password" value="demo123" required
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent py-2.5 pl-9 pr-10 text-sm text-body" />
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <template x-if="showPassword"><x-icon name="eye-off" :size="16" /></template>
                            <template x-if="!showPassword"><x-icon name="eye" :size="16" /></template>
                        </button>
                    </div>
                </div>
                <div class="flex items-center justify-between text-sm">
                    <label class="flex cursor-pointer items-center gap-2 text-muted">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-themed accent-brand-500" />
                        <span x-text="$t('auth.remember')"></span>
                    </label>
                    <a href="#" class="font-medium text-brand-600 hover:text-brand-700" x-text="$t('auth.forgot')"></a>
                </div>
                <button type="submit" class="flex h-11 w-full items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('auth.loginCta')"></button>
            </form>
        </div>

        <x-slot:footer>
            <span x-data><span x-text="$t('auth.noAccount')"></span>
                <a href="{{ route('register') }}" class="font-medium text-brand-600 hover:text-brand-700" x-text="$t('auth.registerCta')"></a>
            </span>
        </x-slot:footer>
    </x-ui.auth-shell>
</x-layout.blank>
