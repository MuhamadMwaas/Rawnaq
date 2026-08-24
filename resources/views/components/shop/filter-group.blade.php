@props(['label', 'open' => false])

<details class="border-b border-line" {{ $open ? 'open' : '' }}>
    <summary class="micro-label cursor-pointer list-none py-4 text-ink/50 [&::-webkit-details-marker]:hidden">{{ $label }}</summary>
    <div class="pb-5">
        {{ $slot }}
    </div>
</details>
