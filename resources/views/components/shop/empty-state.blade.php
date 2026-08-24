@props(['title', 'hint' => null, 'icon' => true])

<div class="flex flex-col items-center justify-center gap-4 py-16 text-center">
    @if ($icon)
        <span class="grid h-20 w-20 place-items-center rounded-full bg-sage-mist text-sage">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        </span>
    @endif
    <div>
        <p class="text-lg font-extrabold">{{ $title }}</p>
        @if ($hint)
            <p class="mt-2 text-sm text-ink/60">{{ $hint }}</p>
        @endif
    </div>
    {{ $slot }}
</div>
