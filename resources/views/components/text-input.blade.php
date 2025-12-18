@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'input focus:border-primary focus:ring-primary rounded-md shadow-sm']) }}>
