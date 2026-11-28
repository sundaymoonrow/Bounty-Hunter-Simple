@if ($items->isNotEmpty())
    <div class="mt-5">
        <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-stone-500">{{ $judul }} · {{ $items->count() }}</p>

        <div class="space-y-2">
            @foreach ($items as $b)
                <a href="{{ route('bounties.show', $b) }}" class="group flex items-center gap-4 rounded-xl border border-stone-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-teal-300 hover:shadow-kartu {{ $b->status === 'selesai' ? 'opacity-80' : '' }}">
                    <div class="min-w-0 flex-1">
                        @if ($tipe === 'dibuat')
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="truncate font-semibold text-stone-900 group-hover:text-teal-800">{{ $b->judul }}</p>
                                @if ($b->tawaran_baru > 0)
                                    <span class="rounded-full bg-red-600 px-2 py-0.5 text-[11px] font-bold text-white">{{ $b->tawaran_baru }} baru</span>
                                @endif
                            </div>
                            <p class="mt-1 text-xs text-stone-500">
                                {{ $b->kategori }} · Rp{{ number_format($b->budget, 0, ',', '.') }} · tenggat {{ $b->tenggat->format('d M') }}
                            </p>
                        @else
                            <p class="truncate font-semibold text-stone-900 group-hover:text-teal-800">{{ $b->judul }}</p>
                            <p class="mt-1 text-xs text-stone-500">
                                {{ $b->kategori }}
                                @if ($b->harga_deal)
                                    · deal Rp{{ number_format($b->harga_deal, 0, ',', '.') }}
                                @endif
                            </p>
                        @endif
                    </div>
                    @include('bounty.status', ['status' => $b->status])
                </a>
            @endforeach
        </div>
    </div>
@endif