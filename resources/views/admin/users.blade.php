<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Akun menunggu persetujuan</h2>
    </x-slot>

    <div class="mx-auto max-w-3xl space-y-4 px-6 py-8">
        @if (session('sukses'))
            <div class="rounded-lg bg-green-50 p-3 text-sm text-green-800">{{ session('sukses') }}</div>
        @endif

        @forelse ($belumDisetujui as $user)
            <div class="flex items-center justify-between rounded-2xl bg-white p-6 shadow-sm">
                <div>
                    <p class="font-semibold">{{ $user->name }}</p>
                    <p class="text-sm text-gray-600">{{ $user->email }} · {{ $user->no_wa ?? 'tanpa nomor WA' }}</p>
                </div>

                <form method="POST" action="{{ route('admin.setujui', $user) }}">
                    @csrf
                    <button type="submit" class="rounded-lg bg-[#0F766E] px-4 py-2 text-sm font-semibold text-white">Setujui</button>
                </form>
            </div>
        @empty
            <p class="text-gray-600">Tidak ada akun yang menunggu persetujuan.</p>
        @endforelse
    </div>
</x-app-layout>