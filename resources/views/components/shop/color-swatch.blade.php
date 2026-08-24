@props(['colors', 'selected' => null])

{{-- سواتش الألوان: radio داخل label[data-img] — عقد JS من القالب §6.2 --}}
<div class="flex flex-wrap items-center gap-3" {{ $attributes }}>
    @foreach ($colors as $color)
        <label data-img="{{ $color['img'] ?? '' }}" title="{{ $color['name'] }}">
            <input type="radio" name="color" value="{{ $color['name'] }}"
                   data-color-id="{{ $color['id'] }}"
                   @checked($selected !== null && $selected == $color['id'])>
            <span class="swatch has-check"><span style="background: {{ $color['hex'] }}"></span></span>
        </label>
    @endforeach
</div>
