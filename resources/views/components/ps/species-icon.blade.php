@props([
    'value' => "'all'", // Alpine expression resolving to dog | cat | other | all
    'size' => 16,
])
{{-- Renders the right species glyph. `value` is an Alpine expression, e.g. "p.species" or "'dog'". --}}
<span x-data="{ sp: {{ $value }} }">
    <template x-if="sp === 'dog'"><x-icon name="dog" :size="$size" /></template>
    <template x-if="sp === 'cat'"><x-icon name="cat" :size="$size" /></template>
    <template x-if="sp !== 'dog' && sp !== 'cat'"><x-icon name="paw" :size="$size" /></template>
</span>
