<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($categories = ['racao', 'petiscos', 'higiene', 'brinquedos', 'acessorios', 'medicamentos'])
    @php($initialCategory = in_array(request('categoria'), $categories) ? request('categoria') : 'all')
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="{
            search: '',
            category: @js($initialCategory),
            species: 'all',
            sort: 'relevance',
            page: 1,
            pageSize: 12,
            get filtered() {
                return window.psHelpers.filterProducts($store.shop.products, {
                    search: this.search, category: this.category, species: this.species, sort: this.sort,
                });
            },
            get pageData() { return window.psHelpers.paginate(this.filtered, this.page, this.pageSize); },
            setCategory(c) {
                this.category = c; this.page = 1;
                const url = new URL(window.location);
                if (c === 'all') url.searchParams.delete('categoria'); else url.searchParams.set('categoria', c);
                window.history.replaceState({}, '', url);
            },
        }"
        x-effect="search; species; sort; this.page = 1">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('shop.title')"></h1>
            <p class="mt-2 text-muted" x-text="$t('shop.subtitle')"></p>
        </div>

        {{-- Filter bar --}}
        <div class="surface-card rounded-2xl border p-4">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted"><x-icon name="search" :size="16" /></span>
                    <input x-model="search" :placeholder="$t('shop.searchPlaceholder')"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent py-2.5 pl-9 pr-3 text-sm text-body" />
                </div>
                <select x-model="species" @change="page = 1"
                    class="h-11 rounded-lg border border-themed bg-card-bg px-3 text-sm text-body focus-ring surface-card">
                    <option value="all" x-text="$t('shop.allSpecies')"></option>
                    <option value="dog" x-text="$t('species.dog')"></option>
                    <option value="cat" x-text="$t('species.cat')"></option>
                    <option value="other" x-text="$t('species.other')"></option>
                </select>
                <select x-model="sort"
                    class="h-11 rounded-lg border border-themed bg-card-bg px-3 text-sm text-body focus-ring surface-card">
                    <option value="relevance" x-text="$t('shop.sort.relevance')"></option>
                    <option value="price-asc" x-text="$t('shop.sort.priceAsc')"></option>
                    <option value="price-desc" x-text="$t('shop.sort.priceDesc')"></option>
                    <option value="name" x-text="$t('shop.sort.name')"></option>
                </select>
            </div>
            <div class="mt-3 flex flex-wrap gap-2 border-t border-themed pt-3">
                <button type="button" @click="setCategory('all')"
                    class="rounded-full border px-4 py-1.5 text-sm font-medium transition"
                    :class="category === 'all' ? 'border-brand-500 bg-brand-500 text-white' : 'border-themed text-body hover:border-brand-300'"
                    x-text="$t('common.all')"></button>
                @foreach ($categories as $c)
                    <button type="button" @click="setCategory('{{ $c }}')"
                        class="rounded-full border px-4 py-1.5 text-sm font-medium transition"
                        :class="category === '{{ $c }}' ? 'border-brand-500 bg-brand-500 text-white' : 'border-themed text-body hover:border-brand-300'"
                        x-text="$t('categories.{{ $c }}')"></button>
                @endforeach
            </div>
        </div>

        <p class="mt-6 text-sm text-muted" x-text="$t('shop.resultsCount', { count: filtered.length })"></p>

        <template x-if="pageData.rows.length === 0">
            <div class="mt-4"><x-ui.empty-state icon="package" titleKey="shop.emptyTitle" descKey="shop.emptyDesc" /></div>
        </template>

        <div x-show="pageData.rows.length > 0" class="mt-4 grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-4">
            <template x-for="p in pageData.rows" :key="p.id"><x-ps.product-card product="p" /></template>
        </div>

        <div x-show="pageData.pageCount > 1" class="mt-10 flex items-center justify-center gap-1">
            <button type="button" @click="page = Math.max(1, page - 1)" :disabled="pageData.page <= 1"
                class="rounded-lg border border-themed px-3 py-1.5 text-sm text-body disabled:opacity-50 hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.previous')"></button>
            <span class="px-3 text-sm text-muted" x-text="pageData.page + ' / ' + pageData.pageCount"></span>
            <button type="button" @click="page = Math.min(pageData.pageCount, page + 1)" :disabled="pageData.page >= pageData.pageCount"
                class="rounded-lg border border-themed px-3 py-1.5 text-sm text-body disabled:opacity-50 hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.next')"></button>
        </div>
    </div>
</x-layout.public>
