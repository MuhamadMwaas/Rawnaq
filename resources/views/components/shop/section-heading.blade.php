@props(['title', 'eyebrow' => null, 'actionUrl' => null, 'actionLabel' => null])

<div class="mb-8 flex items-end justify-between gap-6">
    <div data-reveal>
        @if ($eyebrow)
            <p class="micro-label mb-2 text-sage">{{ $eyebrow }}</p>
        @endif
        <h2 class="display-2">{{ $title }}</h2>
    </div>
    @if ($actionUrl && $actionLabel)
        <a href="{{ $actionUrl }}" class="micro-label inline-flex shrink-0 items-center gap-2 text-sage underline-offset-8 hover:underline">
            {{ $actionLabel }}
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="rtl:rotate-180"><path d="M19 12H5m7-7-7 7 7 7"/></svg>
        </a>
    @endif
</div>
