<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Dashboard saya</h2>
    </x-slot>

    <div class="mx-auto grid max-w-6xl gap-6 px-4 py-8 md:grid-cols-2">
        <section class="rounded-xl bg-white p-6 shadow-sm">
            <h3 class="font-semibold">Tugas saya (sebagai pembuat)</h3>
            @forelse ($dibuat as $b)
                <a href="{{ route('bounties.show', $b) }}" class="mt-3 flex items-center justify-between border-t pt-3">
                    <span>{{ $b->judul }}</span>
                    @include('bounty.status', ['status' => $b->status])
                </a>
            @empty
                <p class="mt-3 text-gray-500">Belum ada.</p>
            @endforelse
        </section>

        <section class="rounded-xl bg-white p-6 shadow-sm">
            <h3 class="font-semibold">Pekerjaan saya (sebagai pengerja)</h3>
            @forelse ($dikerjakan as $b)
                <a href="{{ route('bounties.show', $b) }}" class="mt-3 flex items-center justify-between border-t pt-3">
                    <span>{{ $b->judul }}</span>
                    @include('bounty.status', ['status' => $b->status])
                </a>
            @empty
                <p class="mt-3 text-gray-500">Belum ada.</p>
            @endforelse
        </section>
    </div>
</x-app-layout>