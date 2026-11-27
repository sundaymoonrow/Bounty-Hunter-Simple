@props(['jumlah' => 0])

@if ($jumlah > 0)
    <span {{ $attributes->merge(['class' => 'ms-1.5 inline-flex min-w-[1.25rem] items-center justify-center rounded-full bg-red-600 px-1.5 text-[11px] font-bold leading-5 text-white']) }}>
        {{ $jumlah > 99 ? '99+' : $jumlah }}
    </span>
@endif