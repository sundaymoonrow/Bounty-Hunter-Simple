<div class="flex h-full flex-col rounded-2xl bg-white p-5 shadow-kartu ring-1 ring-stone-900/5 transition duration-200 group-hover:-translate-y-1 group-hover:shadow-kartu-lg">
    <div class="flex items-center justify-between gap-3">
        <span class="text-sm font-semibold text-teal-700">{{ $bounty->kategori }}</span>
        @include('bounty.status', ['status' => $bounty->status])
    </div>

    <h3 class="mt-3 font-display text-lg font-semibold leading-snug text-stone-900">{{ $bounty->judul }}</h3>

    <div class="mt-4 flex items-end justify-between gap-3">
        @if ($bounty->status === 'selesai')
            <span class="font-display text-2xl font-bold text-stone-900">Rp{{ number_format($bounty->harga_deal ?? $bounty->budget, 0, ',', '.') }}</span>
            <span class="text-right text-xs text-stone-500">Selesai {{ $bounty->updated_at->format('d M Y') }}</span>
        @else
            <span class="font-display text-2xl font-bold text-stone-900">Rp{{ number_format($bounty->budget, 0, ',', '.') }}</span>
            <span class="text-right text-xs text-stone-500">{{ $bounty->tawaran->count() }} tawaran · {{ $bounty->sisaTeks() }}</span>
        @endif
    </div>

    <div class="mt-auto flex items-center gap-2 border-t border-dashed border-stone-300 pt-4 text-sm text-stone-600">
        <x-avatar :nama="$bounty->pembuat->name" ukuran="h-6 w-6 text-[11px]" />
        Oleh {{ $bounty->pembuat->name }}
    </div>
</div>