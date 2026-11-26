<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Profil {{ $user->name }}</h2>
    </x-slot>

    <div class="mx-auto max-w-3xl space-y-6 px-6 py-8">
        <section class="rounded-2xl bg-white p-6 shadow-sm">
            <p class="text-sm text-gray-600">Rata-rata bintang</p>
            <p class="text-3xl font-bold text-gray-800">{{ $rata }}</p>
            <p class="text-sm text-gray-500">{{ $jumlah }} ulasan</p>
        </section>

        <section class="space-y-3 rounded-2xl bg-white p-6 shadow-sm">
            <h3 class="font-semibold">Ulasan</h3>

            @forelse ($ulasan as $u)
                <div class="border-t pt-3">
                    <p class="font-medium">{{ $u->dari->name }} · {{ $u->bintang }} bintang</p>
                    @if ($u->komentar)
                        <p class="text-sm text-gray-700">{{ $u->komentar }}</p>
                    @endif
                </div>
            @empty
                <p class="text-gray-600">Belum ada ulasan.</p>
            @endforelse
        </section>
    </div>
</x-app-layout>