<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($values = [
        ['icon' => 'paw', 'title' => 'about.value1Title', 'text' => 'about.value1Text'],
        ['icon' => 'stethoscope', 'title' => 'about.value2Title', 'text' => 'about.value2Text'],
        ['icon' => 'shield-check', 'title' => 'about.value3Title', 'text' => 'about.value3Text'],
    ])
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" x-data>
        <div class="grid items-center gap-10 lg:grid-cols-2">
            <div>
                <h1 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('about.title')"></h1>
                <p class="mt-3 text-lg text-muted" x-text="$t('about.subtitle')"></p>
                <p class="mt-5 text-body" x-text="$t('about.missionText')"></p>
                <div class="mt-8 grid max-w-md grid-cols-3 gap-4">
                    <div><p class="text-2xl font-bold text-heading">15+</p><p class="text-sm text-muted" x-text="$t('about.statsYears')"></p></div>
                    <div><p class="text-2xl font-bold text-heading">12k+</p><p class="text-sm text-muted" x-text="$t('about.statsPets')"></p></div>
                    <div><p class="text-2xl font-bold text-heading">4.9</p><p class="text-sm text-muted" x-text="$t('about.statsRating')"></p></div>
                </div>
            </div>
            <img src="https://images.unsplash.com/photo-1601758124510-52d02ddb7cbd?w=800&h=600&fit=crop&q=70&auto=format" alt="" class="aspect-[4/3] w-full rounded-3xl object-cover shadow-theme-lg" />
        </div>

        <div class="mt-16">
            <h2 class="mb-8 text-center text-xl font-bold text-heading" x-text="$t('about.valuesTitle')"></h2>
            <div class="grid gap-6 sm:grid-cols-3">
                @foreach ($values as $v)
                    <div class="surface-card rounded-2xl border p-6 text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="{{ $v['icon'] }}" :size="24" /></span>
                        <h3 class="mt-4 text-base font-semibold text-heading" x-text="$t('{{ $v['title'] }}')"></h3>
                        <p class="mt-2 text-sm text-muted" x-text="$t('{{ $v['text'] }}')"></p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layout.public>
