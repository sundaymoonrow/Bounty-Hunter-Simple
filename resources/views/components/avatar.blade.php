@props(['nama', 'ukuran' => 'h-9 w-9 text-sm'])

@php
    $palet = ['bg-orange-600', 'bg-violet-600', 'bg-sky-600', 'bg-teal-700'];
    $warna = $palet[abs(crc32($nama)) % count($palet)];
    $huruf = mb_strtoupper(mb_substr($nama, 0, 1));
@endphp

<span {{ $attributes->merge(['class' => "inline-flex shrink-0 items-center justify-center rounded-full font-semibold text-white {$ukuran} {$warna}"]) }}>{{ $huruf }}</span>