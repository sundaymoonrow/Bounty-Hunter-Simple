@php
    $label = [
        'terbuka' => 'Terbuka',
        'dikerjakan' => 'Dikerjakan',
        'diserahkan' => 'Diserahkan',
        'menunggu_otp' => 'Menunggu OTP',
        'selesai' => 'Selesai',
        'sengketa' => 'Sengketa',
        'dibatalkan' => 'Dibatalkan',
        'kedaluwarsa' => 'Kedaluwarsa',
    ];

    $warna = [
        'terbuka' => 'bg-blue-100 text-blue-800',
        'dikerjakan' => 'bg-amber-100 text-amber-800',
        'diserahkan' => 'bg-orange-100 text-orange-800',
        'menunggu_otp' => 'bg-violet-100 text-violet-800',
        'selesai' => 'bg-green-100 text-green-800',
        'sengketa' => 'bg-red-100 text-red-800',
        'dibatalkan' => 'bg-stone-200 text-stone-700',
        'kedaluwarsa' => 'bg-stone-200 text-stone-600',
    ];
@endphp

<span class="inline-flex shrink-0 items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $warna[$status] ?? 'bg-stone-200 text-stone-700' }}">
    {{ $label[$status] ?? $status }}
</span>