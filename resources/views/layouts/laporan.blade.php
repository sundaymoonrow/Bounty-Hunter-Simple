<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Laporan</h2>
    </x-slot>

    <div class="mx-auto max-w-4xl space-y-4 px-6 py-8">
        @if (session('sukses'))
            <div class="rounded-lg bg-green-50 p-3 text-sm text-green-800">{{ session('sukses') }}</div>
        @endif

        @forelse ($laporan as $l)
            <section class="space-y-2 rounded-2xl bg-white p-6 shadow-sm {{ $l->status === 'selesai' ? 'opacity-70' : '' }}">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <a href="{{ route('bounties.show', $l->bounty) }}" class="font-semibold text-teal-800 underline">{{ $l->bounty->judul }}</a>
                    <span class="rounded-full bg-stone-100 px-3 py-1 text-xs font-semibold text-stone-700">{{ $l->status === 'selesai' ? 'Selesai' : 'Baru' }}</span>
                </div>
                <p class="text-sm text-stone-600">
                    Dilaporkan oleh {{ $l->pelapor->name }} · Pembuat: {{ $l->bounty->pembuat->name }} · Pengerja: {{ $l->bounty->pengerja?->name ?? '-' }}
                </p>
                <p class="whitespace-pre-line rounded-lg bg-amber-50 p-3 text-sm text-amber-900">{{ $l->alasan }}</p>
                <p class="text-xs text-stone-500">{{ $l->created_at->format('d M Y H:i') }}</p>

                @if ($l->status !== 'selesai')
                    <form method="POST" action="{{ route('admin.laporan.selesai', $l) }}">
                        @csrf
                        <button class="rounded-lg border border-gray-300 px-3 py-1 text-sm">Tandai selesai</button>
                    </form>
                @endif
            </section>
        @empty
            <p class="text-gray-600">Belum ada laporan.</p>
        @endforelse
    </div>
</x-app-layout>