@props([
    'records' => 'history', // Alpine expression resolving to a MedicalRecord[]
])
<div x-data="{ items: {{ $records }} }">
    <template x-if="items.length === 0">
        <x-ui.empty-state icon="clipboard" titleKey="record.timeline.empty" descKey="record.timeline.emptyDesc" />
    </template>
    <template x-if="items.length > 0">
        <ol class="relative space-y-6 border-l border-themed pl-6">
            <template x-for="e in items" :key="e.id">
                <li class="relative">
                    <span class="absolute -left-[31px] flex h-6 w-6 items-center justify-center rounded-full bg-brand-500 text-white ring-4 ring-[var(--tx-card-bg)]">
                        <x-icon name="clipboard" :size="12" />
                    </span>
                    <div class="rounded-xl border border-themed p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="text-sm font-semibold text-heading" x-text="e.vet"></p>
                                <p class="text-xs text-muted" x-text="$dateTime(e.date)"></p>
                            </div>
                            <x-ui.badge color="brand"><span x-text="e.weight + ' kg'"></span></x-ui.badge>
                        </div>
                        <dl class="mt-3 space-y-2 text-sm">
                            <template x-if="e.complaint">
                                <div>
                                    <dt class="text-xs font-medium uppercase tracking-wide text-muted" x-text="$t('evolution.complaint')"></dt>
                                    <dd class="text-body" x-text="e.complaint"></dd>
                                </div>
                            </template>
                            <template x-if="e.exam">
                                <div>
                                    <dt class="text-xs font-medium uppercase tracking-wide text-muted" x-text="$t('evolution.exam')"></dt>
                                    <dd class="text-body" x-text="e.exam"></dd>
                                </div>
                            </template>
                            <template x-if="e.diagnosis">
                                <div>
                                    <dt class="text-xs font-medium uppercase tracking-wide text-muted" x-text="$t('evolution.diagnosis')"></dt>
                                    <dd class="text-body" x-text="e.diagnosis"></dd>
                                </div>
                            </template>
                            <template x-if="e.prescription">
                                <div>
                                    <dt class="text-xs font-medium uppercase tracking-wide text-muted" x-text="$t('evolution.prescription')"></dt>
                                    <dd class="text-body" x-text="e.prescription"></dd>
                                </div>
                            </template>
                        </dl>
                    </div>
                </li>
            </template>
        </ol>
    </template>
</div>
