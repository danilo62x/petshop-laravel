<footer class="border-t border-themed bg-card-bg surface-card" x-data>
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-[1.4fr_1fr_1fr]">
            <div class="max-w-sm">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 text-white">
                        <x-icon name="paw" :size="18" />
                    </span>
                    <span class="text-lg font-bold text-heading" x-text="$t('brand')"></span>
                </a>
                <p class="mt-4 text-sm text-muted" x-text="$t('footer.tagline')"></p>
                <ul class="mt-4 space-y-1.5 text-sm text-muted">
                    <li class="flex items-center gap-2"><x-icon name="map-pin" :size="15" /> <span x-text="$t('contact.addressValue')"></span></li>
                    <li class="flex items-center gap-2"><x-icon name="phone" :size="15" /> <span x-text="$t('contact.phoneValue')"></span></li>
                    <li class="flex items-center gap-2"><x-icon name="clock" :size="15" /> <span x-text="$t('contact.hoursValue')"></span></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-heading" x-text="$t('footer.shop')"></h4>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('shop') }}" class="text-muted hover:text-brand-600" x-text="$t('nav.shop')"></a></li>
                    <li><a href="{{ route('services') }}" class="text-muted hover:text-brand-600" x-text="$t('nav.services')"></a></li>
                    <li><a href="{{ route('booking') }}" class="text-muted hover:text-brand-600" x-text="$t('nav.book')"></a></li>
                    <li><a href="{{ route('cart') }}" class="text-muted hover:text-brand-600" x-text="$t('nav.cart')"></a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-heading" x-text="$t('footer.company')"></h4>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('about') }}" class="text-muted hover:text-brand-600" x-text="$t('nav.about')"></a></li>
                    <li><a href="{{ route('contact') }}" class="text-muted hover:text-brand-600" x-text="$t('nav.contact')"></a></li>
                    <li><a href="{{ route('login') }}" class="text-muted hover:text-brand-600" x-text="$t('nav.login')"></a></li>
                    <li><a href="#" class="text-muted hover:text-brand-600" x-text="$t('footer.privacy')"></a></li>
                </ul>
            </div>
        </div>

        <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-themed pt-6 sm:flex-row">
            <p class="text-xs text-muted">© {{ date('Y') }} <span x-text="$t('brand')"></span>. <span x-text="$t('footer.rights')"></span></p>
            <div class="flex items-center gap-3">
                @foreach (['globe', 'mail', 'phone'] as $icon)
                    <a href="#" aria-label="{{ $icon }}"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-themed text-muted transition hover:text-brand-500">
                        <x-icon name="{{ $icon }}" :size="16" />
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</footer>
