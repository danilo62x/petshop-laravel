@props([
    'stock' => 'p.stock',          // Alpine expressions
    'reorder' => 'p.reorderLevel',
])
<span x-data="{ stock: {{ $stock }}, reorder: {{ $reorder }},
        get level() { return this.stock === 0 ? 'out' : (this.stock <= this.reorder ? 'low' : 'in'); } }"
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="{
        'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500': level === 'in',
        'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500': level === 'low',
        'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500': level === 'out',
    }">
    <span class="h-1.5 w-1.5 rounded-full" :class="{ 'bg-success-500': level === 'in', 'bg-warning-500': level === 'low', 'bg-error-500': level === 'out' }"></span>
    <span x-show="level === 'in'" x-text="$t('stock.in', { count: stock })"></span>
    <span x-show="level === 'low'" x-text="$t('stock.low', { count: stock })"></span>
    <span x-show="level === 'out'" x-text="$t('stock.out')"></span>
</span>
