<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($steps = ['choose', 'schedule', 'enjoy'])
    @php($stepIcons = ['choose' => 'paw', 'schedule' => 'calendar', 'enjoy' => 'check-circle'])
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" x-data="{ get services() { return $store.shop.services; } }">
        <div class="mb-10 text-center">
            <h1 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('services.title')"></h1>
            <p class="mx-auto mt-2 max-w-2xl text-muted" x-text="$t('services.subtitle')"></p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <template x-for="s in services" :key="s.id"><x-ps.service-card service="s" /></template>
        </div>

        {{-- How it works --}}
        <div class="mt-16">
            <h2 class="mb-8 text-center text-xl font-bold text-heading" x-text="$t('services.howTitle')"></h2>
            <div class="grid gap-6 sm:grid-cols-3">
                @foreach ($steps as $i => $s)
                    <div class="surface-card relative rounded-2xl border p-6 text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $stepIcons[$s] }}" :size="24" />
                        </span>
                        <span class="mt-4 inline-block rounded-full bg-brand-500 px-2.5 py-0.5 text-xs font-semibold text-white">{{ $i + 1 }}</span>
                        <h3 class="mt-3 text-base font-semibold text-heading" x-text="$t('services.steps.{{ $s }}.title')"></h3>
                        <p class="mt-2 text-sm text-muted" x-text="$t('services.steps.{{ $s }}.text')"></p>
                    </div>
                @endforeach
            </div>
            <div class="mt-10 text-center">
                <a href="{{ route('booking') }}" class="inline-flex h-12 items-center gap-2 rounded-lg bg-brand-500 px-8 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="calendar" :size="18" /> <span x-text="$t('services.book')"></span>
                </a>
            </div>
        </div>
    </div>
</x-layout.public>
