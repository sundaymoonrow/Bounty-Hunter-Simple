@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-xl border-stone-300 bg-white px-4 py-2.5 text-sm shadow-none focus:border-teal-600 focus:ring-teal-600']) }}>