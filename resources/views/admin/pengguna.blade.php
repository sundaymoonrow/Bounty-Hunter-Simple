<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Kelola pengguna</h2>
    </x-slot>

    <div class="mx-auto max-w-4xl space-y-4 px-6 py-8">
        @if (session('sukses'))
            <div class="rounded-lg bg-green-50 p-3 text-sm text-green-800">{{ session('sukses') }}</div>
        @endif

        @foreach ($pengguna as $u)
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-white p-5 shadow-sm">
                <div>
                    <p class="font-semibold">
                        {{ $u->name }}
                        <span class="ml-2 rounded-full bg-stone-100 px-2 py-0.5 text-xs">{{ $u->role === 'admin' ? 'Admin' : 'Member' }}</span>
                    </p>
                    <p class="text-sm text-stone-600">{{ $u->email }} · {{ $u->no_wa ?? 'tanpa nomor WA' }}</p>
                    @if ($u->status_akun === 'ditangguhkan')
                        <p class="text-xs font-semibold text-red-600">Ditangguhkan</p>
                    @endif
                </div>

                @if ($u->role === 'member')
                    <div class="flex flex-wrap gap-2">
                        @if ($u->status_akun === 'ditangguhkan')
                            <form method="POST" action="{{ route('admin.aktifkan', $u) }}">
                                @csrf
                                <button class="rounded-lg border border-teal-700 bg-white px-3 py-1.5 text-sm font-semibold text-teal-700 hover:bg-teal-50">Aktifkan</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.tangguhkan', $u) }}" onsubmit="return confirm('Tangguhkan akun ini?')">
                                @csrf
                                <button class="rounded-lg border border-red-300 bg-white px-3 py-1.5 text-sm font-semibold text-red-700 hover:bg-red-50">Tangguhkan</button>
                            </form>
                        @endif

                        <form method="POST" action="{{ route('admin.jadikan_admin', $u) }}" onsubmit="return confirm('Jadikan akun ini admin?')">
                            @csrf
                            <button class="rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-sm font-semibold text-stone-700 hover:bg-stone-50">Jadikan admin</button>
                        </form>
                    </div>
                @elseif ($u->id === auth()->id())
                    <span class="text-sm text-stone-500">Akunmu</span>
                @else
                    <span class="text-sm text-stone-500">Admin tidak bisa diubah di sini</span>
                @endif
            </div>
        @endforeach
    </div>
</x-app-layout>