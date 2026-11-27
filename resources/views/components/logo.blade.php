@props(['href' => '/'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'flex items-center gap-2.5']) }}>
    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-teal-700 text-white">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2l2.9 6.9L22 9.8l-5.5 4.8L18.2 22 12 18.3 5.8 22l1.7-7.4L2 9.8l7.1-.9z" />
        </svg>
    </span>
    <span class="font-display text-lg font-bold text-ink">
        <span class="hidden sm:inline">Sayembara</span>
        <span class="sm:hidden">Bara</span>
    </span>
</a>