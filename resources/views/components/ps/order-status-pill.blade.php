@props([
    'value' => null, // Alpine expression resolving to an order status string
])
<span x-data="{ s: {{ $value }} }"
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="{
        'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500': s === 'pending',
        'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400': s === 'paid',
        'bg-blue-light-50 text-blue-light-600 dark:bg-blue-light-500/15 dark:text-blue-light-500': s === 'shipped',
        'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500': s === 'delivered',
        'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500': s === 'cancelled',
    }">
    <span class="h-1.5 w-1.5 rounded-full"
        :class="{ 'bg-warning-500': s === 'pending', 'bg-brand-500': s === 'paid', 'bg-blue-light-500': s === 'shipped', 'bg-success-500': s === 'delivered', 'bg-error-500': s === 'cancelled' }"></span>
    <span x-text="$t('orders.statuses.' + s)"></span>
</span>
