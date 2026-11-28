<x-app-layout>
    <div class="mx-auto max-w-3xl px-6 py-8">
        <div class="flex items-center justify-between gap-4">
            <h1 class="font-display text-2xl font-bold text-stone-900">Notifikasi</h1>
            <form method="POST" action="{{ route('notifikasi.baca_semua') }}">
                @csrf
                <button class="text-sm font-semibold text-teal-700 underline">Tandai semua dibaca</button>
            </form>
        </div>

        @if (session('sukses'))
            <div class="mt-4 rounded-lg bg-green-50 p-3 text-sm text-green-800">{{ session('sukses') }}</div>
        @endif

        <div class="mt-6 space-y-3">
            @forelse ($notifikasi as $n)
                <a href="{{ route('notifikasi.baca', $n->id) }}" class="block rounded-xl border p-4 {{ $n->read_at ? 'border-stone-200 bg-white' : 'border-teal-300 bg-teal-50' }}">
                    <p class="text-stone-900 {{ $n->read_at ? '' : 'font-semibold' }}">{{ $n->data['pesan'] }}</p>
                    <p class="mt-1 text-xs text-stone-500">{{ $n->created_at->diffForHumans() }}</p>
                </a>
            @empty
                <p class="text-stone-600">Belum ada notifikasi.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $notifikasi->links() }}</div>
    </div>
</x-app-layout>