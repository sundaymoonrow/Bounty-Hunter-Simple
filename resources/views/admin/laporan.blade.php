<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Laporan</h2>
    </x-slot>

    @php
        $belumDitinjau = $laporan->where('status', 'baru')->count();
        $sudahSelesai = $laporan->where('status', 'selesai')->count();
    @endphp

    <div class="mx-auto max-w-4xl space-y-6 px-6 py-8">
        @if (session('sukses'))
            <div class="rounded-lg bg-green-50 p-3 text-sm text-green-800">{{ session('sukses') }}</div>
        @endif

        <div class="grid grid-cols-2 gap-4">
            <div class="rounded-2xl bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Belum ditinjau</p>
                <p class="font-display text-2xl font-bold text-stone-900">{{ $belumDitinjau }}</p>
            </div>
            <div class="rounded-2xl bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Sudah selesai</p>
                <p class="font-display text-2xl font-bold text-stone-900">{{ $sudahSelesai }}</p>
            </div>
        </div>

        @forelse ($laporan as $l)
            <section class="space-y-3 rounded-2xl bg-white p-6 shadow-sm {{ $l->status === 'selesai' ? 'opacity-70' : '' }}">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    @if ($l->bounty)
                        <a href="{{ route('bounties.show', $l->bounty) }}" class="break-words font-semibold text-teal-800 underline">{{ $l->bounty->judul }}</a>
                    @else
                        <span class="font-semibold text-stone-500">Bounty sudah dihapus</span>
                    @endif

                    @if ($l->status === 'selesai')
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">Selesai</span>
                    @else
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">Baru</span>
                    @endif
                </div>

                @if ($l->bounty)
                    <p class="text-sm text-stone-600">
                        Pembuat: {{ $l->bounty->pembuat->name }} ·
                        Pengerja: {{ $l->bounty->pengerja?->name ?? 'belum ada' }}
                    </p>
                @endif

                <p class="text-sm text-stone-600">
                    Dilaporkan oleh <span class="font-semibold text-stone-800">{{ $l->pelapor->name }}</span>
                    · {{ $l->created_at->format('d M Y H:i') }}
                </p>

                <p class="whitespace-pre-line break-words rounded-lg bg-amber-50 p-3 text-sm text-amber-900">{{ $l->alasan }}</p>

                @if ($l->status !== 'selesai')
                    <form method="POST" action="{{ route('admin.laporan.selesai', $l) }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-teal-700 bg-white px-4 py-2 text-sm font-semibold text-teal-700 hover:bg-teal-50">Tandai selesai</button>
                    </form>
                @endif
            </section>
        @empty
            <div class="rounded-2xl border border-dashed border-stone-300 bg-white p-10 text-center">
                <p class="font-semibold text-stone-800">Belum ada laporan</p>
                <p class="mt-1 text-sm text-stone-500">Laporan dari pengguna akan muncul di sini.</p>
            </div>
        @endforelse
    </div>
</x-app-layout>