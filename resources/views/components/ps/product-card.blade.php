@props([
    'product' => 'p', // Alpine expression resolving to a Product
])
{{-- Product card — `product` is an Alpine expression (e.g. inside x-for). --}}
<div x-data="{ p: {{ $product }},
        get outOfStock() { return this.p.stock === 0; },
        get hasDiscount() { return this.p.priceOld != null && this.p.priceOld > this.p.price; },
        get pct() { return this.hasDiscount ? Math.round((1 - this.p.price / this.p.priceOld) * 100) : 0; },
        quickAdd() {
            if (this.outOfStock) return;
            $store.cart.addItem(this.p, 1);
            $store.ui.notifySuccess($t('product.added'));
        } }"
    class="surface-card group relative flex flex-col overflow-hidden rounded-2xl border transition hover:shadow-theme-md">
    <a :href="`/produto/${p.slug}`" class="relative block aspect-square overflow-hidden bg-gray-100 dark:bg-gray-800">
        <img :src="window.psHelpers.productImage(p.photoSeed)" :alt="p.name" loading="lazy"
            class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
        <div class="absolute left-3 top-3 flex flex-col gap-1.5">
            <span x-show="pct > 0" class="rounded-full bg-error-500 px-2.5 py-1 text-xs font-semibold text-white" x-text="'-' + pct + '%'"></span>
            <span x-show="p.isNew" class="rounded-full bg-success-500 px-2.5 py-1 text-xs font-semibold text-white" x-text="$t('common.new')"></span>
            <span x-show="p.bestseller && !p.isNew" class="rounded-full bg-brand-500 px-2.5 py-1 text-xs font-semibold text-white" x-text="$t('common.bestseller')"></span>
        </div>
        <span class="absolute right-3 top-3 flex h-8 w-8 items-center justify-center rounded-full bg-white/90 text-brand-500 shadow-theme-sm backdrop-blur dark:bg-gray-dark/90">
            <x-ps.species-icon value="p.species" :size="16" />
        </span>
        <div x-show="outOfStock" class="absolute inset-0 flex items-center justify-center bg-white/60 dark:bg-gray-900/60">
            <span class="rounded-full bg-gray-900/80 px-3 py-1 text-xs font-semibold text-white" x-text="$t('stock.out')"></span>
        </div>
    </a>
    <button type="button" x-show="!outOfStock" @click="quickAdd()"
        class="absolute inset-x-3 bottom-[88px] z-10 flex h-10 translate-y-2 items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white opacity-0 shadow-theme-md transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100">
        <x-icon name="cart" :size="16" /> <span x-text="$t('product.addToCart')"></span>
    </button>
    <a :href="`/produto/${p.slug}`" class="flex flex-1 flex-col p-4">
        <p class="text-xs font-medium uppercase tracking-wide text-muted" x-text="p.brand"></p>
        <h3 class="mt-1 line-clamp-2 text-sm font-semibold text-heading group-hover:text-brand-600" x-text="p.name"></h3>
        <div class="mt-3 flex items-end gap-2">
            <span class="text-lg font-bold text-heading" x-text="$currency(p.price)"></span>
            <span x-show="hasDiscount" class="text-sm text-muted line-through" x-text="$currency(p.priceOld)"></span>
        </div>
    </a>
</div>
