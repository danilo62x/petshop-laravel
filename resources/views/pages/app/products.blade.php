<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($categories = ['racao', 'petiscos', 'higiene', 'brinquedos', 'acessorios', 'medicamentos'])
    <div x-data="productsPage()">
        <x-app.page-header title="products.title" subtitle="products.subtitle">
            <x-slot:action>
                <button type="button" @click="openCreate()"
                    class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" /> <span x-text="$t('products.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="mb-4 flex flex-wrap items-center gap-3">
            <div class="relative w-full max-w-xs">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted"><x-icon name="search" :size="16" /></span>
                <input x-model="search" :placeholder="$t('shop.searchPlaceholder')" class="focus-ring w-full rounded-lg border border-themed bg-transparent py-2 pl-9 pr-3 text-sm text-body" />
            </div>
            <select x-model="category" class="h-10 rounded-lg border border-themed bg-card-bg px-3 text-sm text-body focus-ring surface-card">
                <option value="all" x-text="$t('common.all')"></option>
                @foreach ($categories as $c)<option value="{{ $c }}" x-text="$t('categories.{{ $c }}')"></option>@endforeach
            </select>
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('products.columns.product')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('products.columns.category')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('products.columns.price')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('products.columns.stock')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('products.columns.status')"></th>
                            <th class="px-5 py-3 text-right font-medium" x-text="$t('products.columns.actions')"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="p in pageData.rows" :key="p.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="window.psHelpers.productImage(p.photoSeed, 80)" :alt="p.name" class="h-9 w-9 rounded-lg object-cover" />
                                        <div>
                                            <p class="font-medium text-heading" x-text="p.name"></p>
                                            <p class="text-xs text-muted" x-text="p.brand"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="$t('categories.' + p.category)"></td>
                                <td class="px-5 py-3 font-medium text-heading" x-text="$currency(p.price)"></td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-2">
                                        <button type="button" @click="$store.shop.adjustStock(p.id, -1)" class="flex h-6 w-6 items-center justify-center rounded border border-themed text-muted hover:text-heading"><x-icon name="minus" :size="12" /></button>
                                        <span class="w-8 text-center font-medium text-heading" x-text="p.stock"></span>
                                        <button type="button" @click="$store.shop.adjustStock(p.id, 1)" class="flex h-6 w-6 items-center justify-center rounded border border-themed text-muted hover:text-heading"><x-icon name="plus" :size="12" /></button>
                                    </div>
                                </td>
                                <td class="px-5 py-3"><x-ps.stock-badge stock="p.stock" reorder="p.reorderLevel" /></td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <button type="button" @click="openEdit(p)" class="rounded-md p-1.5 text-muted hover:bg-gray-100 hover:text-brand-600 dark:hover:bg-gray-800"><x-icon name="edit" :size="16" /></button>
                                        <button type="button" @click="$store.shop.removeProduct(p.id)" class="rounded-md p-1.5 text-muted hover:bg-error-50 hover:text-error-500 dark:hover:bg-error-500/10"><x-icon name="trash" :size="16" /></button>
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

        {{-- Create / edit modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4" x-trap.noscroll="modalOpen">
            <div class="absolute inset-0 bg-gray-900/50" @click="modalOpen = false" x-transition.opacity></div>
            <div class="surface-card relative z-10 w-full max-w-2xl rounded-2xl border shadow-theme-xl" x-transition>
                <div class="flex items-center justify-between border-b border-themed px-6 py-4">
                    <h3 class="text-base font-semibold text-heading" x-text="editing ? $t('products.editTitle') : $t('products.newTitle')"></h3>
                    <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600"><x-icon name="x" :size="18" /></button>
                </div>
                <form @submit.prevent="submit()">
                    <div class="max-h-[70vh] space-y-4 overflow-y-auto px-6 py-5">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2 space-y-1.5">
                                <label class="block text-sm font-medium text-heading" x-text="$t('products.fields.name')"></label>
                                <input x-model="form.name" class="focus-ring w-full rounded-lg border bg-transparent px-3 py-2 text-sm text-body" :class="errors.name ? 'border-error-500' : 'border-themed'" />
                                <p x-show="errors.name" x-cloak class="text-xs text-error-500" x-text="errors.name"></p>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-heading" x-text="$t('products.fields.brand')"></label>
                                <input x-model="form.brand" class="focus-ring w-full rounded-lg border bg-transparent px-3 py-2 text-sm text-body" :class="errors.brand ? 'border-error-500' : 'border-themed'" />
                                <p x-show="errors.brand" x-cloak class="text-xs text-error-500" x-text="errors.brand"></p>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-heading" x-text="$t('products.fields.category')"></label>
                                <select x-model="form.category" class="focus-ring h-10 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body surface-card">
                                    @foreach ($categories as $c)<option value="{{ $c }}" x-text="$t('categories.{{ $c }}')"></option>@endforeach
                                </select>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-heading" x-text="$t('products.fields.species')"></label>
                                <select x-model="form.species" class="focus-ring h-10 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body surface-card">
                                    <option value="all" x-text="$t('species.all')"></option>
                                    <option value="dog" x-text="$t('species.dog')"></option>
                                    <option value="cat" x-text="$t('species.cat')"></option>
                                    <option value="other" x-text="$t('species.other')"></option>
                                </select>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-heading" x-text="$t('products.fields.price')"></label>
                                <input x-model="form.price" type="number" step="0.01" class="focus-ring w-full rounded-lg border bg-transparent px-3 py-2 text-sm text-body" :class="errors.price ? 'border-error-500' : 'border-themed'" />
                                <p x-show="errors.price" x-cloak class="text-xs text-error-500" x-text="errors.price"></p>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-heading" x-text="$t('products.fields.stock')"></label>
                                <input x-model="form.stock" type="number" class="focus-ring w-full rounded-lg border bg-transparent px-3 py-2 text-sm text-body" :class="errors.stock ? 'border-error-500' : 'border-themed'" />
                                <p x-show="errors.stock" x-cloak class="text-xs text-error-500" x-text="errors.stock"></p>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-heading" x-text="$t('products.fields.reorderLevel')"></label>
                                <input x-model="form.reorderLevel" type="number" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body" />
                            </div>
                            <div class="sm:col-span-2 space-y-1.5">
                                <label class="block text-sm font-medium text-heading" x-text="$t('products.fields.description')"></label>
                                <textarea x-model="form.description" rows="3" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-2 border-t border-themed px-6 py-4">
                        <button type="button" @click="modalOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function productsPage() {
                const empty = () => ({ name: '', brand: '', category: 'racao', species: 'all', price: '', stock: '', reorderLevel: '5', description: '', rating: 4.5 });
                return {
                    search: '',
                    category: 'all',
                    page: 1,
                    pageSize: 10,
                    modalOpen: false,
                    editing: null,
                    errors: {},
                    form: empty(),
                    get rows() {
                        let out = $store.shop.products.slice();
                        const q = this.search.trim().toLowerCase();
                        if (q) out = out.filter((p) => p.name.toLowerCase().includes(q) || p.brand.toLowerCase().includes(q));
                        if (this.category !== 'all') out = out.filter((p) => p.category === this.category);
                        return out;
                    },
                    get pageData() { return window.psHelpers.paginate(this.rows, this.page, this.pageSize); },
                    openCreate() { this.editing = null; this.form = empty(); this.errors = {}; this.modalOpen = true; },
                    openEdit(p) {
                        this.editing = p.id;
                        this.form = { name: p.name, brand: p.brand, category: p.category, species: p.species, price: p.price, stock: p.stock, reorderLevel: p.reorderLevel, description: p.description, rating: p.rating };
                        this.errors = {};
                        this.modalOpen = true;
                    },
                    submit() {
                        const e = {};
                        if (!this.form.name.trim()) e.name = $t('products.errors.name');
                        if (!this.form.brand.trim()) e.brand = $t('products.errors.brand');
                        if (!(parseFloat(this.form.price) > 0)) e.price = $t('products.errors.price');
                        if (this.form.stock === '' || isNaN(parseInt(this.form.stock))) e.stock = $t('products.errors.stock');
                        this.errors = e;
                        if (Object.keys(e).length) return;
                        const payload = {
                            name: this.form.name.trim(), brand: this.form.brand.trim(), category: this.form.category, species: this.form.species,
                            price: parseFloat(this.form.price), stock: parseInt(this.form.stock), reorderLevel: parseInt(this.form.reorderLevel) || 5,
                            description: this.form.description, rating: this.form.rating || 4.5,
                        };
                        if (this.editing) {
                            $store.shop.updateProduct(this.editing, payload);
                            $store.ui.notifySuccess($t('products.updated'));
                        } else {
                            $store.shop.addProduct(payload);
                            $store.ui.notifySuccess($t('products.created'));
                        }
                        this.modalOpen = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
