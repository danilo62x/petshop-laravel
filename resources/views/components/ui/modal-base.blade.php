@props([
    'show' => 'false',  // Alpine expression controlling visibility
    'close' => '',       // Alpine statement to close the modal
    'titleKey' => '',
    'subtitle' => null,  // Alpine expression for an optional subtitle
    'size' => 'md',      // md | lg
])
@php($maxW = $size === 'lg' ? 'max-w-2xl' : 'max-w-lg')
<div x-show="{{ $show }}" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4" x-trap.noscroll="{{ $show }}">
    <div class="absolute inset-0 bg-gray-900/50" @click="{{ $close }}" x-show="{{ $show }}" x-transition.opacity></div>
    <div x-show="{{ $show }}" x-transition
        class="surface-card relative z-10 w-full {{ $maxW }} rounded-2xl border shadow-theme-xl">
        <div class="flex items-start justify-between border-b border-themed px-6 py-4">
            <div>
                <h3 class="text-base font-semibold text-heading" x-text="$t('{{ $titleKey }}')"></h3>
                @if ($subtitle)
                    <p class="mt-0.5 text-xs text-muted" x-text="{{ $subtitle }}"></p>
                @endif
            </div>
            <button type="button" @click="{{ $close }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                <x-icon name="x" :size="18" />
            </button>
        </div>
        <div class="max-h-[70vh] overflow-y-auto px-6 py-5">{{ $slot }}</div>
        @isset($footer)
            <div class="flex items-center justify-end gap-2 border-t border-themed px-6 py-4">{{ $footer }}</div>
        @endisset
    </div>
</div>
