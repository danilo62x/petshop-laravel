<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="{
            placing: false,
            confirmed: null,
            checkout() {
                if ($store.cart.items.length === 0) return;
                this.placing = true;
                setTimeout(() => {
                    const order = $store.shop.createOrder($store.cart.items, { tutorId: $store.auth.user?.id ?? 1, fulfillment: 'delivery' });
                    $store.cart.clear();
                    this.confirmed = { code: order.code, total: order.total };
                    this.placing = false;
                    $store.ui.notifySuccess($t('cart.orderPlaced'));
                }, 700);
            },
            get remaining() { return $store.cart.freeShippingThreshold - $store.cart.subtotal; },
        }">
        {{-- Confirmed --}}
        <template x-if="confirmed">
            <div class="mx-auto max-w-lg py-16 text-center">
                <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-success-50 text-success-500 dark:bg-success-500/15">
                    <x-icon name="check-circle" :size="32" />
                </span>
                <h1 class="mt-5 text-2xl font-bold text-heading" x-text="$t('cart.confirmedTitle')"></h1>
                <p class="mt-2 text-muted" x-text="$t('cart.confirmedDesc', { code: confirmed.code })"></p>
                <p class="mt-1 text-lg font-bold text-brand-600 dark:text-brand-400" x-text="$currency(confirmed.total)"></p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center">
                    <a href="{{ route('shop') }}" class="flex h-11 items-center justify-center rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('cart.continueShopping')"></a>
                    <a href="{{ route('home') }}" class="flex h-11 items-center justify-center rounded-lg border border-themed px-6 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('nav.home')"></a>
                </div>
            </div>
        </template>

        {{-- Empty --}}
        <template x-if="!confirmed && $store.cart.items.length === 0">
            <div class="mx-auto max-w-3xl py-16">
                <x-ui.empty-state icon="cart" titleKey="cart.emptyTitle" descKey="cart.emptyDesc">
                    <x-slot:action>
                        <a href="{{ route('shop') }}" class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="cart" :size="16" /> <span x-text="$t('cart.startShopping')"></span>
                        </a>
                    </x-slot:action>
                </x-ui.empty-state>
            </div>
        </template>

        {{-- Cart --}}
        <template x-if="!confirmed && $store.cart.items.length > 0">
            <div>
                <h1 class="mb-8 text-2xl font-bold text-heading sm:text-3xl" x-text="$t('cart.title')"></h1>
                <div class="grid gap-8 lg:grid-cols-[1fr_360px]">
                    <div class="surface-card rounded-2xl border p-5">
                        <div class="divide-y divide-themed">
                            <template x-for="item in $store.cart.items" :key="item.productId">
                                <div class="flex items-center gap-4 py-4">
                                    <a :href="`/produto/${item.slug}`" class="h-20 w-20 shrink-0 overflow-hidden rounded-xl border border-themed bg-gray-100 dark:bg-gray-800">
                                        <img :src="window.psHelpers.productImage(item.photoSeed, 160)" :alt="item.name" class="h-full w-full object-cover" />
                                    </a>
                                    <div class="min-w-0 flex-1">
                                        <a :href="`/produto/${item.slug}`" class="line-clamp-2 text-sm font-semibold text-heading hover:text-brand-600" x-text="item.name"></a>
                                        <p class="mt-1 text-sm font-bold text-heading" x-text="$currency(item.price)"></p>
                                    </div>
                                    <div class="flex h-10 items-center rounded-lg border border-themed">
                                        <button type="button" @click="$store.cart.decrement(item.productId)" class="flex h-full w-9 items-center justify-center text-muted hover:text-heading"><x-icon name="minus" :size="14" /></button>
                                        <span class="w-8 text-center text-sm font-medium text-heading" x-text="item.qty"></span>
                                        <button type="button" @click="$store.cart.increment(item.productId)" class="flex h-full w-9 items-center justify-center text-muted hover:text-heading"><x-icon name="plus" :size="14" /></button>
                                    </div>
                                    <div class="hidden w-24 text-right text-sm font-bold text-heading sm:block" x-text="$currency(item.price * item.qty)"></div>
                                    <button type="button" @click="$store.cart.removeItem(item.productId)" class="text-gray-400 hover:text-error-500"><x-icon name="trash" :size="16" /></button>
                                </div>
                            </template>
                        </div>
                        <div class="mt-4 flex items-center justify-between border-t border-themed pt-4">
                            <a href="{{ route('shop') }}" class="flex items-center gap-2 text-sm font-medium text-brand-600 hover:text-brand-700">
                                <x-icon name="arrow-left" :size="16" /> <span x-text="$t('cart.continueShopping')"></span>
                            </a>
                            <button type="button" @click="$store.cart.clear()" class="text-sm font-medium text-error-500 hover:text-error-600" x-text="$t('cart.clear')"></button>
                        </div>
                    </div>

                    <aside class="lg:sticky lg:top-24 lg:h-fit">
                        <div class="surface-card rounded-2xl border p-6">
                            <h2 class="text-lg font-semibold text-heading" x-text="$t('cart.summary')"></h2>
                            <p x-show="remaining > 0" class="mt-3 rounded-lg bg-brand-50 px-3 py-2 text-xs text-brand-700 dark:bg-brand-500/15 dark:text-brand-300"
                                x-text="$t('cart.freeShippingHint', { value: $currency(remaining) })"></p>
                            <dl class="mt-4 space-y-3 text-sm">
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('cart.subtotal')"></dt><dd class="font-medium text-body" x-text="$currency($store.cart.subtotal)"></dd></div>
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('cart.shipping')"></dt><dd class="font-medium text-body" x-text="$store.cart.shipping === 0 ? $t('cart.free') : $currency($store.cart.shipping)"></dd></div>
                                <div class="flex justify-between border-t border-themed pt-3 text-base"><dt class="font-semibold text-heading" x-text="$t('cart.total')"></dt><dd class="font-bold text-brand-600 dark:text-brand-400" x-text="$currency($store.cart.total)"></dd></div>
                            </dl>
                            <button type="button" @click="checkout()" :disabled="placing"
                                class="mt-6 flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-60">
                                <template x-if="placing"><span class="h-5 w-5 animate-spin rounded-full border-2 border-white border-t-transparent"></span></template>
                                <template x-if="!placing"><span class="flex items-center gap-2"><x-icon name="credit-card" :size="18" /> <span x-text="$t('cart.checkout')"></span></span></template>
                            </button>
                            <p class="mt-3 text-center text-xs text-muted" x-text="$t('cart.mockNote')"></p>
                        </div>
                    </aside>
                </div>
            </div>
        </template>
    </div>
</x-layout.public>
