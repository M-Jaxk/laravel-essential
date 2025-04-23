@props(['label', 'name'])

<div class="inline-flex items-center gap-x-2">
    <span class="w-2 h-2 bg-white inline-block"></span>
    <label for="{{ $name }}" {{ $attributes->merge(['class' => 'font-bold']) }}>
        {{ $label }}
    </label>
</div>