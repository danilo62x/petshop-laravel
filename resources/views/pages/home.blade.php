<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($categories = ['racao', 'petiscos', 'higiene', 'brinquedos', 'acessorios', 'medicamentos'])
    @php($categoryIcons = ['racao' => 'bone', 'petiscos' => 'bone', 'higiene' => 'droplet', 'brinquedos' => 'heart', 'acessorios' => 'package', 'medicamentos' => 'pill'])
    @php($testimonials = [['id' => 1, 'name' => 'Marina C.', 'pet' => 'Thor', 'seed' => 't1'], ['id' => 2, 'name' => 'Rafael A.', 'pet' => 'Bidu', 'seed' => 't2'], ['id' => 3, 'name' => 'Juliana R.', 'pet' => 'Mel', 'seed' => 't3']])
    <div x-data="{ get featured() { return window.psHelpers.bestSellers($store.shop.products, 4); }, get services() { return $store.shop.services; } }">
        {{-- Hero --}}
        <section class="relative overflow-hidden border-b border-themed">
            <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:py-24 lg:px-8">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1 text-sm font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                        <x-icon name="paw" :size="15" /> <span x-text="$t('home.heroBadge')"></span>
                    </span>
                    <h1 class="mt-5 text-title-sm font-bold text-heading sm:text-title-md" x-text="$t('home.heroTitle')"></h1>
                    <p class="mt-4 max-w-lg text-lg text-muted" x-text="$t('home.heroSubtitle')"></p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('shop') }}" class="flex h-12 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="cart" :size="18" /> <span x-text="$t('home.heroShop')"></span>
                        </a>
                        <a href="{{ route('booking') }}" class="flex h-12 items-center gap-2 rounded-lg border border-themed px-6 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="calendar" :size="18" /> <span x-text="$t('home.heroBook')"></span>
                        </a>
                    </div>
                    <div class="mt-10 grid max-w-md grid-cols-3 gap-4">
                        <div><p class="text-2xl font-bold text-heading">12k+</p><p class="text-sm text-muted" x-text="$t('home.statsPets')"></p></div>
                        <div><p class="text-2xl font-bold text-heading">4.9</p><p class="text-sm text-muted" x-text="$t('home.statsRating')"></p></div>
                        <div><p class="text-2xl font-bold text-heading">15+</p><p class="text-sm text-muted" x-text="$t('home.statsYears')"></p></div>
                    </div>
                </div>
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1560807707-8cc77767d783?w=800&h=640&fit=crop&q=70&auto=format" alt="" class="aspect-[5/4] w-full rounded-3xl object-cover shadow-theme-lg" />
                    <div class="surface-card absolute -bottom-5 left-5 flex items-center gap-3 rounded-2xl border p-4 shadow-theme-lg">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-success-50 text-success-500 dark:bg-success-500/15">
                            <x-icon name="stethoscope" :size="22" />
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-heading" x-text="$t('home.cardTitle')"></p>
                            <p class="text-xs text-muted" x-text="$t('home.cardDesc')"></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Categories --}}
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="mb-8 text-center">
                <h2 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('home.categoriesTitle')"></h2>
                <p class="mt-2 text-muted" x-text="$t('home.categoriesSubtitle')"></p>
            </div>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                @foreach ($categories as $c)
                    <a href="{{ route('shop', ['categoria' => $c]) }}"
                        class="surface-card flex flex-col items-center gap-3 rounded-2xl border p-5 text-center transition hover:border-brand-300 hover:shadow-theme-md">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $categoryIcons[$c] }}" :size="24" />
                        </span>
                        <span class="text-sm font-medium text-heading" x-text="$t('categories.{{ $c }}')"></span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Featured products --}}
        <section class="border-y border-themed bg-card-bg surface-card">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="mb-8 flex items-end justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('home.featuredTitle')"></h2>
                        <p class="mt-2 text-muted" x-text="$t('home.featuredSubtitle')"></p>
                    </div>
                    <a href="{{ route('shop') }}" class="hidden text-sm font-medium text-brand-600 hover:text-brand-700 sm:block" x-text="$t('common.viewAll')"></a>
                </div>
                <div class="grid grid-cols-2 gap-5 lg:grid-cols-4">
                    <template x-for="p in featured" :key="p.id"><x-ps.product-card product="p" /></template>
                </div>
            </div>
        </section>

        {{-- Services --}}
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="mb-8 text-center">
                <h2 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('home.servicesTitle')"></h2>
                <p class="mt-2 text-muted" x-text="$t('home.servicesSubtitle')"></p>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <template x-for="s in services.slice(0, 4)" :key="s.id"><x-ps.service-card service="s" /></template>
            </div>
        </section>

        {{-- Testimonials --}}
        <section class="border-t border-themed bg-card-bg surface-card">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="mb-8 text-center">
                    <h2 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('home.testimonialsTitle')"></h2>
                </div>
                <div class="grid gap-6 lg:grid-cols-3">
                    @foreach ($testimonials as $tm)
                        <div class="surface-card rounded-2xl border p-6">
                            <div class="flex items-center gap-1 text-warning-500">
                                @for ($i = 0; $i < 5; $i++)<x-icon name="star" :size="16" class="text-warning-500" />@endfor
                            </div>
                            <p class="mt-4 text-sm text-body" x-text="$t('home.testimonial{{ $tm['id'] }}')"></p>
                            <div class="mt-5 flex items-center gap-3">
                                <img src="{{ \App\Support\PsData::tutorImage($tm['seed'], 80) }}" alt="" class="h-10 w-10 rounded-full object-cover" />
                                <div>
                                    <p class="text-sm font-semibold text-heading">{{ $tm['name'] }}</p>
                                    <p class="text-xs text-muted" x-text="$t('home.tutorOf', { pet: '{{ $tm['pet'] }}' })"></p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- CTA --}}
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl bg-brand-500 px-8 py-12 text-center text-white sm:px-12">
                <h2 class="text-2xl font-bold sm:text-3xl" x-text="$t('home.ctaTitle')"></h2>
                <p class="mx-auto mt-3 max-w-xl text-brand-100" x-text="$t('home.ctaSubtitle')"></p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('booking') }}" class="flex h-12 items-center gap-2 rounded-lg bg-white px-6 text-sm font-medium text-brand-600 transition hover:bg-brand-50">
                        <x-icon name="calendar" :size="18" /> <span x-text="$t('home.ctaBook')"></span>
                    </a>
                    <a href="{{ route('shop') }}" class="flex h-12 items-center gap-2 rounded-lg border border-white/40 px-6 text-sm font-medium text-white transition hover:bg-white/10">
                        <x-icon name="cart" :size="18" /> <span x-text="$t('home.ctaShop')"></span>
                    </a>
                </div>
            </div>
        </section>
    </div>
</x-layout.public>
