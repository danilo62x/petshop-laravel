<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="{
        species: 'all',
        page: 1,
        pageSize: 10,
        selected: null,
        get rows() {
            const pets = $store.shop.pets;
            return this.species === 'all' ? pets : pets.filter((p) => p.species === this.species);
        },
        get pageData() { return window.psHelpers.paginate(this.rows, this.page, this.pageSize); },
        get detailVaccines() { return this.selected ? window.psHelpers.petVaccines($store.shop.vaccines, this.selected.id).slice(0, 3) : []; },
        get detailHistory() { return this.selected ? window.psHelpers.petHistory($store.shop.records, this.selected.id) : []; },
        get tutor() { return this.selected ? window.psHelpers.tutorById(this.selected.tutorId) : null; },
        open(p) { this.selected = p; },
    }" x-effect="species; this.page = 1">
        <x-app.page-header title="appNav.pets" subtitle="pets.subtitle" />

        <div class="mb-4 flex flex-wrap gap-2">
            @foreach (['all', 'dog', 'cat', 'other'] as $s)
                <button type="button" @click="species = '{{ $s }}'"
                    class="rounded-full border px-4 py-1.5 text-sm font-medium transition"
                    :class="species === '{{ $s }}' ? 'border-brand-500 bg-brand-500 text-white' : 'border-themed text-body hover:border-brand-300'"
                    x-text="{{ $s === 'all' ? "\$t('common.all')" : "\$t('species.$s')" }}"></button>
            @endforeach
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('pets.columns.pet')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('pets.columns.tutor')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('pets.columns.age')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('pets.columns.weight')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('pets.columns.allergies')"></th>
                            <th class="px-5 py-3 text-right font-medium" x-text="$t('pets.columns.actions')"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="p in pageData.rows" :key="p.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="p.photo" :alt="p.name" class="h-9 w-9 rounded-full object-cover" />
                                        <div>
                                            <p class="flex items-center gap-1.5 font-medium text-heading">
                                                <x-ps.species-icon value="p.species" :size="14" /> <span x-text="p.name"></span>
                                            </p>
                                            <p class="text-xs text-muted" x-text="p.breed"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="window.psHelpers.tutorName(p.tutorId)"></td>
                                <td class="px-5 py-3 text-muted" x-text="window.psHelpers.petAgeLabel(p.birthdate)"></td>
                                <td class="px-5 py-3 text-muted" x-text="p.weight + ' kg'"></td>
                                <td class="px-5 py-3">
                                    <template x-if="p.allergies.length > 0"><x-ui.badge color="error" icon="alert-triangle"><span x-text="p.allergies.length"></span></x-ui.badge></template>
                                    <template x-if="p.allergies.length === 0"><span class="text-xs text-muted">—</span></template>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" @click="open(p)" class="rounded-lg border border-themed px-2.5 py-1.5 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('pets.view')"></button>
                                        <a :href="`/app/prontuario/${p.id}`" class="rounded-lg bg-brand-500 px-2.5 py-1.5 text-xs font-medium text-white transition hover:bg-brand-600" x-text="$t('pets.record')"></a>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <template x-if="pageData.rows.length === 0">
                            <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('common.noResults')"></td></tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between border-t border-themed px-5 py-3" x-show="pageData.total > 0">
                <p class="text-xs text-muted" x-text="$t('common.showing', { from: (pageData.page - 1) * pageData.pageSize + 1, to: Math.min(pageData.page * pageData.pageSize, pageData.total), total: pageData.total })"></p>
                <div class="flex items-center gap-1">
                    <button type="button" @click="page = Math.max(1, page - 1)" :disabled="pageData.page <= 1" class="rounded-lg border border-themed px-3 py-1.5 text-sm text-body disabled:opacity-50 hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.previous')"></button>
                    <span class="px-2 text-sm text-muted" x-text="pageData.page + ' / ' + pageData.pageCount"></span>
                    <button type="button" @click="page = Math.min(pageData.pageCount, page + 1)" :disabled="pageData.page >= pageData.pageCount" class="rounded-lg border border-themed px-3 py-1.5 text-sm text-body disabled:opacity-50 hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.next')"></button>
                </div>
            </div>
        </div>

        {{-- Detail drawer --}}
        <div x-show="selected" x-cloak class="fixed inset-0 z-[100] flex justify-end" x-trap.noscroll="selected">
            <div class="absolute inset-0 bg-gray-900/50" @click="selected = null" x-transition.opacity></div>
            <div class="surface-card relative z-10 flex h-full w-full max-w-lg flex-col border-l shadow-theme-xl" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0">
                <div class="flex items-center justify-between border-b border-themed px-6 py-4">
                    <h3 class="text-base font-semibold text-heading" x-text="selected?.name"></h3>
                    <button type="button" @click="selected = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="18" /></button>
                </div>
                <div class="flex-1 space-y-6 overflow-y-auto px-6 py-5" x-show="selected">
                    <div class="flex items-center gap-4">
                        <img :src="selected?.photo" :alt="selected?.name" class="h-16 w-16 rounded-full object-cover" />
                        <div>
                            <p class="flex items-center gap-1.5 text-lg font-bold text-heading">
                                <x-ps.species-icon value="selected.species" :size="18" /> <span x-text="selected?.name"></span>
                            </p>
                            <p class="text-sm text-muted" x-text="selected?.breed"></p>
                            <p class="text-sm text-muted"><span x-text="selected ? window.psHelpers.petAgeLabel(selected.birthdate) : ''"></span> · <span x-text="selected?.weight + ' kg'"></span> · <span x-text="selected ? $t('pets.sexes.' + selected.sex) : ''"></span></p>
                        </div>
                    </div>

                    <div class="rounded-xl border border-themed p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-muted" x-text="$t('pets.tutor')"></p>
                        <p class="mt-1 font-medium text-heading" x-text="tutor?.name"></p>
                        <p class="text-sm text-muted" x-text="tutor?.phone"></p>
                        <p class="text-sm text-muted" x-text="tutor?.email"></p>
                    </div>

                    <template x-if="selected && selected.allergies.length > 0">
                        <div class="rounded-xl border border-error-200 bg-error-50 p-4 dark:border-error-500/30 dark:bg-error-500/10">
                            <p class="flex items-center gap-2 text-sm font-semibold text-error-600 dark:text-error-400"><x-icon name="alert-triangle" :size="16" /> <span x-text="$t('pets.allergiesTitle')"></span></p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                <template x-for="a in selected.allergies" :key="a"><x-ui.badge color="error"><span x-text="a"></span></x-ui.badge></template>
                            </div>
                        </div>
                    </template>

                    <template x-if="selected && selected.conditions.length > 0">
                        <div class="rounded-xl border border-themed p-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-muted" x-text="$t('pets.conditions')"></p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                <template x-for="c in selected.conditions" :key="c"><x-ui.badge color="warning"><span x-text="c"></span></x-ui.badge></template>
                            </div>
                        </div>
                    </template>

                    <div>
                        <p class="mb-2 text-sm font-semibold text-heading" x-text="$t('pets.vaccines')"></p>
                        <template x-if="detailVaccines.length === 0"><p class="text-sm text-muted" x-text="$t('vaccines.empty')"></p></template>
                        <ul class="space-y-2" x-show="detailVaccines.length > 0">
                            <template x-for="v in detailVaccines" :key="v.id">
                                <li class="flex items-center justify-between rounded-lg border border-themed px-3 py-2 text-sm">
                                    <span class="font-medium text-body" x-text="v.name"></span>
                                    <span class="text-xs text-muted" x-text="$date(v.date)"></span>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <a :href="`/app/prontuario/${selected?.id}`" class="flex h-11 items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="clipboard" :size="16" /> <span x-text="$t('pets.openRecord', { count: detailHistory.length })"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layout.app>
