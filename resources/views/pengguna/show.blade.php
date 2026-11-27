<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6 px-6 py-8">
        <a href="{{ route('bounties.index') }}" class="text-sm font-medium text-stone-500 hover:text-stone-800">← Kembali ke beranda</a>

        <section class="kartu-hero flex flex-wrap items-center gap-6">
            <span class="inline-flex h-20 w-20 shrink-0 items-center justify-center rounded-full bg-white font-display text-3xl font-bold text-teal-700">
                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
            </span>

            <div class="min-w-0 flex-1">
                <p class="text-sm text-teal-100">Profil</p>
                <h1 class="font-display text-3xl font-bold">{{ $user->name }}</h1>
                <p class="mt-1 text-sm text-teal-100">{{ $jumlah }} ulasan</p>
            </div>

            <div class="rounded-2xl bg-white/10 px-6 py-4 text-center ring-1 ring-white/20">
                <p class="text-sm text-teal-100">Rata-rata bintang</p>
                <p class="font-display text-4xl font-bold">{{ $rata }}</p>
            </div>
        </section>

        <section class="kartu">
            <h2 class="font-display text-lg font-semibold">Ulasan</h2>

            <div class="mt-4 divide-y divide-stone-200">
                @forelse ($ulasan as $u)
                    <div class="flex gap-4 py-4">
                        <x-avatar :nama="$u->dari->name" ukuran="h-10 w-10 text-sm" />

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="font-semibold text-stone-800">{{ $u->dari->name }}</p>
                                <p class="tracking-wide text-teal-700">
                                    {{ str_repeat('★', $u->bintang) }}<span class="text-stone-300">{{ str_repeat('★', 5 - $u->bintang) }}</span>
                                </p>
                            </div>

                            @if ($u->komentar)
                                <p class="mt-1 text-sm leading-relaxed text-stone-600">{{ $u->komentar }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="py-4 text-sm text-stone-500">Belum ada ulasan.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-app-layout>