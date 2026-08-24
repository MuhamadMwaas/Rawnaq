@props(['sizes'])

{{-- مربعات المقاسات 44px+؛ غير المتوفر يظهر معطّلاً بشرطات (spec §7) --}}
<div class="flex flex-wrap gap-2" {{ $attributes }}>
    @foreach ($sizes as $size)
        <label data-out="{{ $size['out'] ? 'true' : 'false' }}">
            <input type="radio" name="size" value="{{ $size['label'] }}"
                   data-variant-id="{{ $size['variant_id'] }}"
                   @disabled($size['out'])>
            <span class="size-box {{ $size['out'] ? 'is-out' : '' }}">{{ $size['display_label'] ?? $size['label'] }}</span>
        </label>
    @endforeach
</div>
