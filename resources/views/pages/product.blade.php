<x-layout.public :pageTitle="$pageTitle ?? null">
    @if (! $product)
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <x-ui.empty-state icon="package" titleKey="product.notFound">
                <x-slot:action>
                    <a href="{{ route('shop') }}" class="text-sm font-medium text-brand-600" x-data x-text="$t('product.backToShop')"></a>
                </x-slot:action>
            </x-ui.empty-state>
        </div>
    @else
        @php($benefits = [['icon' => 'truck', 'key' => 'product.benefitDelivery'], ['icon' => 'shield-check', 'key' => 'product.benefitOriginal'], ['icon' => 'refresh-cw', 'key' => 'product.benefitReturn']])
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8"
            x-data="{
                p: @js($product),
                qty: 1,
                get hasDiscount() { return this.p.priceOld != null && this.p.priceOld > this.p.price; },
                get outOfStock() { return this.p.stock === 0; },
                get related() { return window.psHelpers.relatedProducts($store.shop.products, this.p, 4); },
                add() {
                    if (this.outOfStock) return;
                    $store.cart.addItem(this.p, this.qty);
                    $store.ui.notifySuccess($t('product.added'));
                },
            }">
            {{-- Breadcrumb --}}
            <nav class="mb-6 flex items-center gap-1.5 text-sm">
                <a href="{{ route('shop') }}" class="text-muted hover:text-brand-600" x-text="$t('nav.shop')"></a>
                <x-icon name="chevron-right" :size="14" class="text-gray-400" />
                <span class="font-medium text-heading" x-text="p.name"></span>
            </nav>

            <div class="grid gap-10 lg:grid-cols-2">
                {{-- Gallery --}}
                <div class="space-y-4">
                    <div class="overflow-hidden rounded-2xl border border-themed bg-gray-100 dark:bg-gray-800">
                        <img :src="window.psHelpers.productImage(p.photoSeed, 800)" :alt="p.name" class="aspect-square w-full object-cover" />
                    </div>
                    <div class="grid grid-cols-4 gap-3">
                        <template x-for="i in [1,2,3,4]" :key="i">
                            <div class="overflow-hidden rounded-xl border border-themed bg-gray-100 dark:bg-gray-800">
                                <img :src="window.psHelpers.productImage(p.photoSeed + '-' + i, 200)" alt="" class="aspect-square w-full object-cover" />
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Details --}}
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted" x-text="p.brand"></p>
                    <h1 class="mt-1 text-2xl font-bold text-heading sm:text-3xl" x-text="p.name"></h1>
                    <div class="mt-3 flex items-center gap-2">
                        <div class="flex items-center gap-0.5 text-warning-500">
                            @for ($i = 0; $i < 5; $i++)<x-icon name="star" :size="16" class="text-warning-500" />@endfor
                        </div>
                        <span class="text-sm text-muted" x-text="p.rating"></span>
                    </div>
                    <div class="mt-5 flex items-end gap-3">
                        <span class="text-3xl font-bold text-heading" x-text="$currency(p.price)"></span>
                        <span x-show="hasDiscount" class="mb-1 text-lg text-muted line-through" x-text="$currency(p.priceOld)"></span>
                    </div>
                    <div class="mt-2">
                        <x-ps.stock-badge stock="p.stock" reorder="p.reorderLevel" />
                    </div>
                    <p class="mt-5 text-body" x-text="p.description"></p>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <div class="flex h-12 items-center rounded-lg border border-themed">
                            <button type="button" @click="qty = Math.max(1, qty - 1)" class="flex h-full w-11 items-center justify-center text-muted hover:text-heading"><x-icon name="minus" :size="16" /></button>
                            <span class="w-10 text-center text-sm font-medium text-heading" x-text="qty"></span>
                            <button type="button" @click="qty = Math.min(p.stock, qty + 1)" class="flex h-full w-11 items-center justify-center text-muted hover:text-heading"><x-icon name="plus" :size="16" /></button>
                        </div>
                        <button type="button" @click="add()" :disabled="outOfStock"
                            class="flex h-12 flex-1 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-50">
                            <x-icon name="cart" :size="18" /> <span x-text="$t('product.addToCart')"></span>
                        </button>
                        <a href="{{ route('cart') }}" class="flex h-12 items-center justify-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('product.goToCart')"></a>
                    </div>

                    <div class="mt-8 grid grid-cols-3 gap-3 border-t border-themed pt-6">
                        @foreach ($benefits as $b)
                            <div class="flex flex-col items-center gap-2 text-center">
                                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="{{ $b['icon'] }}" :size="18" /></span>
                                <span class="text-xs font-medium text-muted" x-text="$t('{{ $b['key'] }}')"></span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Related --}}
            <div class="mt-16" x-show="related.length > 0">
                <h2 class="mb-6 text-xl font-bold text-heading" x-text="$t('product.related')"></h2>
                <div class="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-4">
                    <template x-for="rp in related" :key="rp.id"><x-ps.product-card product="rp" /></template>
                </div>
            </div>
        </div>
    @endif
</x-layout.public>
