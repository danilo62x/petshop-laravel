<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="{
        page: 1,
        pageSize: 10,
        selected: null,
        get rows() { return $store.shop.orders.slice().sort((a, b) => +new Date(b.date) - +new Date(a.date)); },
        get pageData() { return window.psHelpers.paginate(this.rows, this.page, this.pageSize); },
        itemCount(o) { return o.items.reduce((s, i) => s + i.qty, 0); },
    }">
        <x-app.page-header title="orders.title" subtitle="orders.subtitle" />

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('orders.columns.code')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('orders.columns.customer')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('orders.columns.date')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('orders.columns.items')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('orders.columns.total')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('orders.columns.status')"></th>
                            <th class="px-5 py-3 text-right font-medium" x-text="$t('orders.columns.actions')"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="o in pageData.rows" :key="o.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                <td class="px-5 py-3 font-medium text-heading" x-text="o.code"></td>
                                <td class="px-5 py-3 text-muted" x-text="window.psHelpers.tutorName(o.tutorId)"></td>
                                <td class="px-5 py-3 text-muted" x-text="$date(o.date)"></td>
                                <td class="px-5 py-3 text-muted" x-text="itemCount(o)"></td>
                                <td class="px-5 py-3 font-medium text-heading" x-text="$currency(o.total)"></td>
                                <td class="px-5 py-3"><x-ps.order-status-pill value="o.status" /></td>
                                <td class="px-5 py-3 text-right">
                                    <button type="button" @click="selected = o" class="inline-flex rounded-md p-1.5 text-muted hover:bg-gray-100 hover:text-brand-600 dark:hover:bg-gray-800"><x-icon name="eye" :size="16" /></button>
                                </td>
                            </tr>
                        </template>
                        <template x-if="pageData.rows.length === 0">
                            <tr><td colspan="7" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('common.noResults')"></td></tr>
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

        {{-- Detail modal --}}
        <div x-show="selected" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4" x-trap.noscroll="selected">
            <div class="absolute inset-0 bg-gray-900/50" @click="selected = null" x-transition.opacity></div>
            <div class="surface-card relative z-10 w-full max-w-lg rounded-2xl border shadow-theme-xl" x-transition x-show="selected">
                <div class="flex items-center justify-between border-b border-themed px-6 py-4">
                    <h3 class="text-base font-semibold text-heading" x-text="selected ? $t('orders.detailTitle', { code: selected.code }) : ''"></h3>
                    <button type="button" @click="selected = null" class="text-gray-400 hover:text-gray-600"><x-icon name="x" :size="18" /></button>
                </div>
                <div class="max-h-[70vh] space-y-4 overflow-y-auto px-6 py-5" x-show="selected">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-muted" x-text="window.psHelpers.tutorName(selected?.tutorId)"></span>
                        <x-ps.order-status-pill value="selected.status" />
                    </div>
                    <div class="flex items-center justify-between text-xs text-muted">
                        <span x-text="$dateTime(selected?.date)"></span>
                        <span x-text="$t('orders.fulfillments.' + selected?.fulfillment)"></span>
                    </div>
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed text-xs text-muted">
                                <th class="py-2 font-medium" x-text="$t('orders.item')"></th>
                                <th class="py-2 text-center font-medium" x-text="$t('orders.qty')"></th>
                                <th class="py-2 text-right font-medium" x-text="$t('orders.lineTotal')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(it, idx) in (selected?.items || [])" :key="idx">
                                <tr class="border-b border-themed last:border-0">
                                    <td class="py-2 text-body" x-text="it.name"></td>
                                    <td class="py-2 text-center text-muted" x-text="it.qty"></td>
                                    <td class="py-2 text-right font-medium text-heading" x-text="$currency(it.price * it.qty)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                    <div class="flex items-center justify-between border-t border-themed pt-3 text-base">
                        <span class="font-semibold text-heading" x-text="$t('orders.total')"></span>
                        <span class="font-bold text-brand-600 dark:text-brand-400" x-text="$currency(selected?.total)"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout.app>
