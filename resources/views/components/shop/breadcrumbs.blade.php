@props(['items', 'active' => null])

{{-- items: collection of ['label' => ..., 'url' => ?] — آخر عنصر هو الحالة الحالية --}}
<nav class="breadcrumb" aria-label="{{ __('shop.breadcrumbs') ?? 'Breadcrumb' }}">
    @foreach ($items as $i => $item)
        @if (! $loop->first && isset($item['url']))
            <span class="sep" aria-hidden="true">/</span>
        @endif
        @if ($item['url'] && ! $loop->last)
            <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
        @else
            <span aria-current="page">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
