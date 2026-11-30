<x-app-layout>
    <section class="bg-gradient-to-br from-teal-800 to-teal-700 text-white">
        <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-10 px-6 py-14 md:grid-cols-[1fr_auto] md:py-16">
            <div>
                <h1 class="max-w-xl font-display text-4xl font-bold leading-tight md:text-5xl">
                    Butuh bantuan? Pasang bounty, biarkan teman sekolah menawar.
                </h1>
                <p class="mt-5 max-w-xl text-teal-50/90">
                    Desain poster, edit video, foto acara. Bayar langsung setelah hasil diterima dengan kode OTP.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#daftar-bounty" class="rounded-xl bg-amber-400 px-5 py-3 text-sm font-semibold text-stone-900 hover:bg-amber-300">Lihat bounty terbuka</a>
                    <a href="{{ route('cara-kerja') }}" class="rounded-xl border border-white/60 px-5 py-3 text-sm font-semibold hover:bg-white/10">Cara kerjanya</a>
                </div>

                <dl class="mt-10 flex gap-10">
                    <div>
                        <dt class="text-sm text-teal-100">Terbuka</dt>
                        <dd class="font-display text-2xl font-bold">{{ $terbuka }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-teal-100">Selesai</dt>
                        <dd class="font-display text-2xl font-bold">{{ $selesai }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-teal-100">Anggota</dt>
                        <dd class="font-display text-2xl font-bold">{{ $anggota }}</dd>
                    </div>
                </dl>
            </div>

            @if ($budgetTerendah)
                <div class="relative mx-auto hidden h-64 w-64 items-center justify-center md:flex">
                    <span class="absolute inset-0 rounded-full bg-white/10"></span>
                    <span class="absolute inset-7 rounded-full bg-white/10"></span>
                    <div class="relative flex h-44 w-44 flex-col items-center justify-center rounded-full bg-amber-400 text-stone-900 shadow-lg">
                        <span class="text-sm font-medium">mulai dari</span>
                        <span class="font-display text-3xl font-bold">Rp{{ number_format(intdiv($budgetTerendah, 1000), 0, ',', '.') }}rb</span>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section id="daftar-bounty" class="mx-auto max-w-6xl px-6 py-8">
        <nav class="inline-flex rounded-2xl bg-stone-100 p-1 text-sm font-semibold" aria-label="Pilih daftar bounty">
            <a href="{{ route('bounties.index', array_filter(['kategori' => $kategoriAktif, 'q' => $q, 'urut' => $urut])) }}"
               class="rounded-xl px-5 py-2.5 {{ $tampil === 'tersedia' ? 'bg-white text-teal-800 shadow-sm' : 'text-stone-600 hover:text-stone-900' }}">
                Tersedia <span class="ml-1 rounded-full bg-teal-100 px-2 py-0.5 text-xs text-teal-800">{{ $terbuka }}</span>
            </a>
            <a href="{{ route('bounties.index', array_filter(['tampil' => 'selesai', 'kategori' => $kategoriAktif, 'q' => $q, 'urut' => $urut])) }}"
               class="rounded-xl px-5 py-2.5 {{ $tampil === 'selesai' ? 'bg-white text-stone-900 shadow-sm' : 'text-stone-600 hover:text-stone-900' }}">
                Sudah selesai <span class="ml-1 rounded-full bg-stone-200 px-2 py-0.5 text-xs text-stone-700">{{ $selesai }}</span>
            </a>
        </nav>

        <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('bounties.index', array_filter(['tampil' => $tampil === 'selesai' ? 'selesai' : null, 'q' => $q, 'urut' => $urut])) }}"
               class="rounded-full border px-4 py-1.5 text-sm font-medium {{ $kategoriAktif === null ? 'border-teal-600 bg-teal-100 text-teal-800' : 'border-stone-300 bg-white text-stone-700 hover:border-stone-400' }}">
                Semua
            </a>

            @foreach ($kategoriChip as $nilai => $label)
                <a href="{{ route('bounties.index', array_filter(['tampil' => $tampil === 'selesai' ? 'selesai' : null, 'kategori' => $nilai, 'q' => $q, 'urut' => $urut])) }}"
                   class="rounded-full border px-4 py-1.5 text-sm font-medium {{ $kategoriAktif === $nilai ? 'border-teal-600 bg-teal-100 text-teal-800' : 'border-stone-300 bg-white text-stone-700 hover:border-stone-400' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('bounties.index') }}" class="mt-6 grid grid-cols-1 gap-3 md:grid-cols-[1fr_auto_auto_auto]">            @if ($kategoriAktif)
                <input type="hidden" name="kategori" value="{{ $kategoriAktif }}">
            @endif

            @if ($tampil === 'selesai')
                <input type="hidden" name="tampil" value="selesai">
            @endif

            <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul, deskripsi, atau kriteria"
                   class="w-full rounded-xl border-stone-300 text-sm focus:border-teal-600 focus:ring-teal-600">

            <select name="urut" class="rounded-xl border-stone-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                <option value="terbaru" @selected($urut === 'terbaru')>Terbaru</option>
                <option value="budget" @selected($urut === 'budget')>Budget tertinggi</option>
                <option value="tenggat" @selected($urut === 'tenggat')>Tenggat terdekat</option>
            </select>

            <button type="submit" class="rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-teal-800">Terapkan</button>

            @if ($q !== '' || $urut !== 'terbaru')
                <a href="{{ route('bounties.index', array_filter(['tampil' => $tampil === 'selesai' ? 'selesai' : null, 'kategori' => $kategoriAktif])) }}" class="self-center text-sm font-medium text-stone-600 underline">Reset pencarian</a>
            @endif
        </form>

        <div class="mt-8 flex items-center gap-4">
            <h2 class="font-display text-lg font-semibold text-stone-800">{{ $tampil === 'selesai' ? 'Sudah selesai' : 'Masih tersedia' }}</h2>
            <span class="h-px flex-1 bg-stone-300"></span>
            <span class="text-sm text-stone-500">{{ $bounties->count() }} bounty</span>
        </div>

        @if ($bounties->isEmpty())
            <div class="mt-8 rounded-2xl border border-dashed border-stone-300 bg-white p-10 text-center">
                <p class="font-display text-lg font-semibold">{{ ($q !== '' || $kategoriAktif) ? 'Tidak ada bounty yang cocok.' : ($tampil === 'selesai' ? 'Belum ada bounty yang selesai.' : 'Belum ada bounty terbuka di sini.') }}</p>
                <p class="mt-1 text-sm text-stone-600">Coba kategori lain, atau pasang bounty pertama.</p>
            </div>
        @else
            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($bounties as $bounty)
                    <a href="{{ route('bounties.show', $bounty) }}" class="group block {{ $tampil === 'selesai' ? 'opacity-80' : '' }}">
                        @include('bounty.kartu', ['bounty' => $bounty])
                    </a>
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>