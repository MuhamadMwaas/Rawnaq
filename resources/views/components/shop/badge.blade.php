@props(['variant' => 'new'])

<span @class(['product-badge', 'bg-sage text-cream' => $variant === 'new', 'bg-sale text-white' => $variant === 'sale', 'bg-ink/60 text-cream backdrop-blur' => $variant === 'out'])>
    {{ $slot }}
</span>
