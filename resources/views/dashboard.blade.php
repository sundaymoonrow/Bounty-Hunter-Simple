<x-app-layout>
    @php
        $nama = explode(' ', auth()->user()->name)[0];
        $tawaranBaru = $dibuat->sum('tawaran_baru');
        $terbuka = $dibuat->where('status', 'terbuka')->count();
        $aktif = $dikerjakan->whereIn('status', ['dikerjakan', 'diserahkan', 'menunggu_otp'])->count();
        $selesai = $dibuat->where('status', 'selesai')->count() + $dikerjakan->where('status', 'selesai')->count();
        $stat = [
            ['Terbuka', $terbuka],
            ['Tawaran baru', $tawaranBaru],
            ['Pekerjaan aktif', $aktif],
            ['Selesai', $selesai],
        ];
    @endphp

    <div class="mx-auto max-w-6xl space-y-8 px-6 py-8">
        {{-- Banner sapaan dan ringkasan --}}
        <section class="kartu-hero">
            <div class="grid gap-8 lg:grid-cols-[1fr_auto] lg:items-center">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-teal-100">Dashboard saya</p>
                    <h1 class="mt-2 font-display text-3xl font-bold leading-tight md:text-4xl">Halo, {{ $nama }}</h1>
                    <p class="mt-2 max-w-lg text-teal-50/90">Pantau bounty yang kamu pasang dan pekerjaan yang sedang kamu kerjakan.</p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('bounties.create') }}" class="rounded-xl bg-amber-400 px-5 py-3 text-sm font-semibold text-stone-900 shadow-sm hover:bg-amber-300">+ Pasang bounty</a>
                        <a href="{{ route('bounties.index') }}" class="rounded-xl border border-white/60 px-5 py-3 text-sm font-semibold hover:bg-white/10">Cari bounty</a>
                    </div>
                </div>

                <dl class="grid grid-cols-2 gap-3 lg:w-[30rem]">
                    @foreach ($stat as [$label, $angka])
                        <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/20">
                            <dt class="text-xs font-medium text-teal-100">{{ $label }}</dt>
                            <dd class="mt-1 font-display text-2xl font-bold">{{ $angka }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>

        <div class="grid gap-6 lg:grid-cols-2">
            {{-- Tugas saya: bounty yang dipasang --}}
            <section class="kartu">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-100 text-teal-800">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="font-display text-lg font-semibold">Tugas saya</h2>
                            <p class="text-sm text-stone-500">Bounty yang kamu pasang</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-stone-100 px-3 py-1 text-xs font-semibold text-stone-700">{{ $dibuat->count() }}</span>
                </div>

                <div class="mt-5 space-y-2">
                    @forelse ($dibuat as $b)
                        <a href="{{ route('bounties.show', $b) }}" class="group flex items-center gap-4 rounded-xl border border-stone-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-teal-300 hover:shadow-kartu">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="truncate font-semibold text-stone-900 group-hover:text-teal-800">{{ $b->judul }}</p>
                                    @if ($b->tawaran_baru > 0)
                                        <span class="rounded-full bg-red-600 px-2 py-0.5 text-[11px] font-bold text-white">{{ $b->tawaran_baru }} baru</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-xs text-stone-500">
                                    {{ $b->kategori }} · Rp{{ number_format($b->budget, 0, ',', '.') }} · tenggat {{ $b->tenggat->format('d M') }}
                                </p>
                            </div>
                            @include('bounty.status', ['status' => $b->status])
                        </a>
                    @empty
                        <div class="rounded-xl border border-dashed border-stone-300 bg-stone-50 p-8 text-center">
                            <p class="font-display font-semibold text-stone-800">Belum ada bounty</p>
                            <p class="mt-1 text-sm text-stone-500">Pasang bounty pertamamu dan biarkan teman sekolah menawar.</p>
                            <a href="{{ route('bounties.create') }}" class="mt-4 inline-block rounded-xl bg-teal-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-teal-800">Pasang bounty</a>
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- Pekerjaan saya: bounty yang dikerjakan --}}
            <section class="kartu">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-800">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m-4 6h16a2 2 0 002-2V8a2 2 0 00-2-2H4a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="font-display text-lg font-semibold">Pekerjaan saya</h2>
                            <p class="text-sm text-stone-500">Bounty yang kamu kerjakan</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-stone-100 px-3 py-1 text-xs font-semibold text-stone-700">{{ $dikerjakan->count() }}</span>
                </div>

                <div class="mt-5 space-y-2">
                    @forelse ($dikerjakan as $b)
                        <a href="{{ route('bounties.show', $b) }}" class="group flex items-center gap-4 rounded-xl border border-stone-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-teal-300 hover:shadow-kartu">
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-semibold text-stone-900 group-hover:text-teal-800">{{ $b->judul }}</p>
                                <p class="mt-1 text-xs text-stone-500">
                                    {{ $b->kategori }}
                                    @if ($b->harga_deal)
                                        · deal Rp{{ number_format($b->harga_deal, 0, ',', '.') }}
                                    @endif
                                </p>
                            </div>
                            @include('bounty.status', ['status' => $b->status])
                        </a>
                    @empty
                        <div class="rounded-xl border border-dashed border-stone-300 bg-stone-50 p-8 text-center">
                            <p class="font-display font-semibold text-stone-800">Belum ada pekerjaan</p>
                            <p class="mt-1 text-sm text-stone-500">Cari bounty yang cocok dengan kemampuanmu, lalu ajukan tawaran.</p>
                            <a href="{{ route('bounties.index') }}" class="mt-4 inline-block rounded-xl border border-teal-700 bg-white px-4 py-2 text-sm font-semibold text-teal-700 shadow-sm hover:bg-teal-50">Lihat bounty terbuka</a>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>