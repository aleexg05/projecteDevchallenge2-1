@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-muted-strong']) }}>
    {{ $value ?? $slot }}
</label>
