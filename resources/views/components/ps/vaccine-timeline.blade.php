@props([
    'vaccines' => 'petVacs', // Alpine expression resolving to a Vaccine[]
])
<div x-data="{ items: {{ $vaccines }},
        overdue(v) { return v.nextDose && new Date(v.nextDose) < new Date(); } }">
    <template x-if="items.length === 0">
        <x-ui.empty-state icon="syringe" titleKey="vaccines.empty" descKey="vaccines.emptyDesc" />
    </template>
    <template x-if="items.length > 0">
        <div class="grid gap-3 sm:grid-cols-2">
            <template x-for="v in items" :key="v.id">
                <div class="surface-card rounded-xl border p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                <x-icon name="syringe" :size="16" />
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-heading" x-text="v.name"></p>
                                <p class="text-xs text-muted"><span x-text="$t('vaccines.applied')"></span> <span x-text="$date(v.date)"></span></p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium"
                            :class="overdue(v) ? 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500' : 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500'"
                            x-text="overdue(v) ? $t('vaccines.overdue') : $t('vaccines.nextDose')"></span>
                    </div>
                    <dl class="mt-3 grid grid-cols-2 gap-2 border-t border-themed pt-3 text-xs">
                        <div><dt class="text-muted" x-text="$t('vaccines.next')"></dt><dd class="font-medium text-body" x-text="v.nextDose ? $date(v.nextDose) : '—'"></dd></div>
                        <div><dt class="text-muted" x-text="$t('vaccines.vet')"></dt><dd class="font-medium text-body" x-text="v.vet"></dd></div>
                        <div><dt class="text-muted" x-text="$t('vaccines.batch')"></dt><dd class="font-medium text-body" x-text="v.batch"></dd></div>
                    </dl>
                </div>
            </template>
        </div>
    </template>
</div>
