@props(['code' => null])

@php
    // أيقونات خطية 24×24 (stroke) — كل قيمة مصفوفة مسارات d مسطّحة
    $icons = [
        'DR' => ['M9 2h6l-1 5 4 3-2 4h-8l-2-4 4-3-1-5z', 'M9.5 14h5'],
        'AB' => ['M9 2h6l1 6 3 13H5l3-13 1-6z', 'M12 8v13'],
        'JK' => ['M9 2h6v3l4 2-1 15h-5l-1-7-1 7H6L5 7l4-2V2z', 'M12 5v7'],
        'SU' => ['M10 2h4l-1 4 3.5 11L12 22l-4.5-5L11 6l-1-4z'],
        'PT' => ['M7 2h10l1 20h-6l-1-11-1 11H6L7 2z'],
        'PN' => ['M7 2h10l1 20h-6l-1-11-1 11H6L7 2z'],
        'SP' => ['M6.5 6.5v11', 'M17.5 6.5v11', 'M3 9v6', 'M21 9v6', 'M6.5 12h11'],
        'SS' => ['M6.5 6.5v11', 'M17.5 6.5v11', 'M3 9v6', 'M21 9v6', 'M6.5 12h11'],
        'ST' => ['M12 2 2 7l10 5 10-5-10-5z', 'M2 12l10 5 10-5'],
        'MS' => ['M12 2 2 7l10 5 10-5-10-5z', 'M2 12l10 5 10-5'],
        'BG' => ['M6 8h12l1.5 13h-15L6 8z', 'M9 10V6a3 3 0 0 1 6 0v4'],
        'BT' => ['M2 9h15v6H2z', 'M17 9h5v6h-5z', 'M12 9v6'],
        'SC' => ['M8 2c4 1 8 2 8 5 0 4-8 3-8 7 0 3 4 4 8 4', 'M8 2v20'],
        'JW' => ['M6 3h12l3 6-9 12L3 9l3-6z', 'M3 9h18', 'M9 3l3 6 3-6', 'M12 21l-3-12', 'M12 21l3-12'],
        'WT' => ['M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10z', 'M12 9.5V12l1.5 1.5', 'M9 2h6l-.7 3.5', 'M15 22H9l.7-3.5'],
        'GF' => ['M20 12v10H4V12', 'M2 7h20v5H2z', 'M12 22V7', 'M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z', 'M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z'],
    ];

    // أسماء مستعارة: قمصان/تي شيرتات تشترك بأيقونة واحدة
    $aliases = [
        'BL' => 'shirt', 'SH' => 'shirt', 'TS' => 'shirt',
    ];

    $shapes = [
        'shirt' => ['M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z'],
        'hanger' => ['M10 4a2 2 0 1 1 2 2v1', 'M12 7 4.5 13.5h15L12 7z'],
    ];

    $key = $aliases[$code] ?? $code;
    $paths = $icons[$key] ?? $shapes[$key] ?? $shapes['hanger'];
@endphp

<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
     stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"
     aria-hidden="true" {{ $attributes }}>
    @foreach ($paths as $path)
        <path d="{{ $path }}"/>
    @endforeach
</svg>
