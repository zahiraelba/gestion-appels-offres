@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-navy-900 mb-1.5']) }}>
    {{ $value ?? $slot }}
</label>
