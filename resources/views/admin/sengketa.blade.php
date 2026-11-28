<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Daftar sengketa</h2>
    </x-slot>

    <div class="mx-auto max-w-3xl space-y-4 px-6 py-8">
        @if (session('sukses'))
            <div class="rounded-lg bg-green-50 p-3 text-sm text-green-800">{{ session('sukses') }}</div>
        @endif

        @forelse ($bounties as $bounty)
            <section class="space-y-3 rounded-2xl bg-white p-6 shadow-sm">
                <h3 class="font-semibold">{{ $bounty->judul }}</h3>

                <p class="text-sm text-gray-600">
                    Pembuat: {{ $bounty->pembuat->name }} · Pengerja: {{ $bounty->pengerja?->name ?? '-' }}
                    @if ($bounty->harga_deal)
                        · Harga: Rp{{ number_format($bounty->harga_deal, 0, ',', '.') }}
                    @endif
                </p>

                @if ($bounty->hasil_link && str_starts_with($bounty->hasil_link, 'http'))
                    <p class="text-sm">
                        Hasil: <a href="{{ $bounty->hasil_link }}" target="_blank" rel="noopener" class="font-semibold text-[#0F766E]">buka tautan</a>
                    </p>
                @endif

                @if ($bounty->hasil_file)
                    <p class="text-sm">
                        File hasil: <a href="{{ route('bounties.hasil', $bounty) }}" target="_blank" class="font-semibold text-[#0F766E] underline">{{ $bounty->hasil_file_nama }}</a>
                    </p>
                @endif

                @if ($bounty->hasil_catatan)
                    <p class="whitespace-pre-line text-sm text-gray-700">Catatan pengerja: {{ $bounty->hasil_catatan }}</p>
                @endif

                <p class="whitespace-pre-line rounded-lg bg-amber-50 p-3 text-sm text-amber-900">Alasan sengketa: {{ $bounty->alasan_sengketa }}</p>

                <div class="flex flex-wrap gap-2">
                    @foreach (['selesai' => 'Selesaikan', 'dibatalkan' => 'Batalkan', 'terbuka' => 'Buka kembali'] as $nilai => $label)
                        <form method="POST" action="{{ route('admin.putuskan', $bounty) }}" onsubmit="return confirm('{{ $label }} bounty ini?')">
                            @csrf
                            <input type="hidden" name="keputusan" value="{{ $nilai }}">
                            <button type="submit" class="rounded-lg border border-gray-300 px-3 py-1 text-sm">{{ $label }}</button>
                        </form>
                    @endforeach
                </div>
            </section>
        @empty
            <p class="text-gray-600">Tidak ada sengketa saat ini.</p>
        @endforelse
    </div>
</x-app-layout>