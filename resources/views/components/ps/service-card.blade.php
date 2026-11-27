@props([
    'service' => 's', // Alpine expression resolving to a Service
])
<div x-data="{ s: {{ $service }} }"
    class="surface-card group flex flex-col rounded-2xl border p-6 transition hover:shadow-theme-md">
    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
        <template x-if="s.icon === 'droplet'"><x-icon name="droplet" :size="24" /></template>
        <template x-if="s.icon === 'bath'"><x-icon name="bath" :size="24" /></template>
        <template x-if="s.icon === 'scissors'"><x-icon name="scissors" :size="24" /></template>
        <template x-if="s.icon === 'stethoscope'"><x-icon name="stethoscope" :size="24" /></template>
        <template x-if="s.icon === 'syringe'"><x-icon name="syringe" :size="24" /></template>
        <template x-if="s.icon === 'clipboard'"><x-icon name="clipboard" :size="24" /></template>
    </span>
    <h3 class="mt-4 text-base font-semibold text-heading" x-text="s.name"></h3>
    <p class="mt-2 flex-1 text-sm text-muted" x-text="s.description"></p>
    <div class="mt-4 flex items-center justify-between border-t border-themed pt-4">
        <div>
            <p class="text-lg font-bold text-heading" x-text="$currency(s.price)"></p>
            <p class="text-xs text-muted"><span x-text="s.duration"></span> <span x-text="$t('common.minutes')"></span></p>
        </div>
        <a href="{{ route('booking') }}"
            class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
            <x-icon name="calendar" :size="16" /> <span x-text="$t('services.book')"></span>
        </a>
    </div>
</div>
