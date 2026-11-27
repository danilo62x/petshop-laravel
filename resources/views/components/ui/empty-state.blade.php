@props([
    'icon' => 'info',
    'titleKey' => '',
    'descKey' => null,
])
<div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-themed px-6 py-14 text-center" x-data>
    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
        <x-icon :name="$icon" :size="26" />
    </span>
    <p class="mt-4 text-base font-semibold text-heading" x-text="$t('{{ $titleKey }}')"></p>
    @if ($descKey)
        <p class="mt-1 max-w-sm text-sm text-muted" x-text="$t('{{ $descKey }}')"></p>
    @endif
    @isset($action)
        <div class="mt-5">{{ $action }}</div>
    @endisset
</div>
