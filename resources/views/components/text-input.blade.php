@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-accent/30 focus:border-accent focus:ring-accent rounded-md shadow-sm bg-card']) }}>
