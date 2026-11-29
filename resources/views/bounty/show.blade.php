<x-app-layout>
    @php
        $saya = auth()->id();
        $pembuat = $saya === $bounty->pembuat_id;
        $pengerja = $saya === $bounty->pengerja_id;
        $pihakTerlibat = $pembuat || $pengerja;
        $bisaPilih = $pembuat && $bounty->status === 'terbuka';
        $bisaTawar = $bounty->status === 'terbuka' && ! $pembuat;
        $bisaBatal = $pembuat && $bounty->status === 'terbuka';
        $bisaBukaUlang = $pembuat && $bounty->status === 'dikerjakan' && $bounty->sisaHari() < 0;
        $bisaSengketa = $pihakTerlibat && $bounty->bisaPindah('sengketa');
        $sudahUlas = $pihakTerlibat && $bounty->ulasan()->where('dari_id', $saya)->exists();
        $bisaUlas = $bounty->status === 'selesai' && $pihakTerlibat && ! $sudahUlas;
        $sudahTawar = $bounty->tawaran()->where('penawar_id', $saya)->where('status', 'menunggu')->exists();

        $namaPembuat = $bounty->pembuat->name;
        $namaPengerja = $bounty->pengerja?->name ?? '';
        $pesanKePengerja = 'Halo '.$namaPengerja.', saya '.$namaPembuat.' dari Bounty Hunter. Soal bounty "'.$bounty->judul.'".';
        $pesanKePembuat = $bounty->status === 'diserahkan'
            ? 'Halo '.$namaPembuat.', saya '.$namaPengerja.' dari Bounty Hunter. Hasil untuk bounty "'.$bounty->judul.'" sudah saya serahkan di aplikasi, mohon dicek ya.'
            : 'Halo '.$namaPembuat.', saya '.$namaPengerja.' dari Bounty Hunter. Soal bounty "'.$bounty->judul.'".';
    @endphp

    <div class="mx-auto max-w-3xl space-y-6 px-6 py-8">
        <a href="{{ route('bounties.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">← Kembali ke beranda</a>

        @if (session('sukses'))
            <div class="rounded-xl bg-green-50 px-4 py-3 text-sm font-medium text-green-800 ring-1 ring-green-200">{{ session('sukses') }}</div>
        @endif

        {{-- Banner judul dan harga --}}
        <section class="kartu-hero">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <span class="rounded-full bg-white/15 px-3 py-1 text-sm font-semibold text-teal-50">{{ $bounty->kategori }}</span>
                @include('bounty.status', ['status' => $bounty->status])
            </div>

            <h1 class="mt-4 font-display text-3xl font-bold leading-tight md:text-4xl">{{ $bounty->judul }}</h1>
            <p class="mt-3 text-sm text-teal-50/90">
                Oleh {{ $bounty->pembuat->name }} · tenggat {{ $bounty->tenggat->format('d M Y') }} ({{ $bounty->sisaTeks() }})
            </p>

            <div class="mt-6 flex flex-wrap items-end justify-between gap-4 border-t border-white/20 pt-5">
                <div>
                    <p class="font-display text-4xl font-bold">Rp{{ number_format($bounty->budget, 0, ',', '.') }}</p>
                    <p class="mt-1 text-sm text-teal-100">budget maksimal</p>
                </div>

                @if ($bounty->harga_deal)
                    <div class="text-right">
                        <p class="text-sm text-teal-100">Harga deal</p>
                        <p class="font-display text-xl font-semibold">Rp{{ number_format($bounty->harga_deal, 0, ',', '.') }}</p>
                    </div>
                @endif
            </div>
        </section>

        {{-- Deskripsi dan kriteria --}}
        <section class="kartu">
            <h2 class="font-display text-lg font-semibold">Deskripsi</h2>
            <p class="mt-3 whitespace-pre-line leading-relaxed text-stone-700">{{ $bounty->deskripsi }}</p>

            @if ($bounty->kriteria)
                <div class="mt-5 rounded-xl bg-teal-50 p-4 ring-1 ring-teal-100">
                    <p class="text-sm font-semibold text-teal-800">Kriteria</p>
                    <p class="mt-1 whitespace-pre-line text-sm text-stone-700">{{ $bounty->kriteria }}</p>
                </div>
            @endif
        </section>

        {{-- Orang yang terlibat --}}
        <section class="kartu space-y-3 text-sm">
            <p class="flex items-center justify-between gap-3">
                <span class="text-stone-500">Dibuat oleh</span>
                <a href="{{ route('pengguna.show', $bounty->pembuat) }}" class="font-semibold text-teal-700 hover:underline">{{ $bounty->pembuat->name }}</a>
            </p>

            @if ($bounty->pengerja)
                <p class="flex items-center justify-between gap-3">
                    <span class="text-stone-500">Dikerjakan oleh</span>
                    <a href="{{ route('pengguna.show', $bounty->pengerja) }}" class="font-semibold text-teal-700 hover:underline">{{ $bounty->pengerja->name }}</a>
                </p>
            @endif

            @if ($bounty->pengerja && $pembuat)
                <a href="https://wa.me/{{ $bounty->pengerja->no_wa }}?text={{ rawurlencode($pesanKePengerja) }}" target="_blank" class="inline-block pt-1 font-semibold text-teal-700 hover:underline">Hubungi pengerja via WhatsApp</a>
            @endif

            @if ($bounty->pengerja && $pengerja)
                <a href="https://wa.me/{{ $bounty->pembuat->no_wa }}?text={{ rawurlencode($pesanKePembuat) }}" target="_blank" class="inline-block pt-1 font-semibold text-teal-700 hover:underline">Hubungi pembuat via WhatsApp</a>
            @endif
        </section>

        @if ($pembuat && $bounty->status === 'terbuka')
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('bounties.edit', $bounty) }}" class="rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-800 shadow-sm hover:bg-stone-50">Edit bounty</a>
            </div>
        @endif

        @if ($pembuat && $bounty->status === 'terbuka' && ! $bounty->tawaran()->exists())
            <form method="POST" action="{{ route('bounties.destroy', $bounty) }}" class="mb-6" onsubmit="return confirm('Hapus draf bounty ini? Tindakan ini tidak bisa dibatalkan.')">
                @csrf
                @method('DELETE')
                <button class="rounded-xl border border-red-300 bg-white px-4 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-50">Hapus draf bounty</button>
            </form>
        @endif

        {{-- Aksi pembuat --}}
        @if ($bisaBatal || $bisaBukaUlang)
            <div class="flex flex-wrap gap-3">
                @if ($bisaBatal)
                    <form method="POST" action="{{ route('bounties.batal', $bounty) }}" onsubmit="return confirm('Batalkan bounty ini?')">
                        @csrf
                        <button type="submit" class="rounded-xl border border-red-300 bg-white px-4 py-2.5 text-sm font-semibold text-red-700 shadow-sm hover:bg-red-50">Batalkan bounty</button>
                    </form>
                @endif

                @if ($bisaBukaUlang)
                    <form method="POST" action="{{ route('bounties.buka_ulang', $bounty) }}" onsubmit="return confirm('Lepas pengerja dan buka ulang bounty ini?')" class="flex flex-wrap items-end gap-2">
                        @csrf
                        <div>
                            <label for="tenggat_baru" class="block text-xs font-semibold text-stone-600">Tenggat baru</label>
                            <input id="tenggat_baru" name="tenggat_baru" type="date" min="{{ now()->addDay()->toDateString() }}" value="{{ old('tenggat_baru') }}" required class="mt-1 rounded-xl border-stone-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                        </div>
                        <button type="submit" class="rounded-xl border border-teal-700 bg-white px-4 py-2.5 text-sm font-semibold text-teal-700 shadow-sm hover:bg-teal-50">Buka ulang bounty</button>
                        <x-input-error :messages="$errors->get('tenggat_baru')" />
                    </form>
                @endif
            </div>
        @endif

        {{-- Tawaran --}}
        <section class="kartu">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-lg font-semibold">Tawaran masuk</h2>
                <span class="rounded-full bg-stone-100 px-3 py-1 text-xs font-semibold text-stone-700">{{ $bounty->tawaran->count() }} tawaran</span>
            </div>

            <div class="mt-4 space-y-3">
                @forelse ($bounty->tawaran as $tawaran)
                    <div class="rounded-xl border p-4 {{ $tawaran->status === 'diterima' ? 'border-teal-600 bg-teal-50' : 'border-stone-200 bg-white shadow-sm' }} {{ $tawaran->status === 'ditolak' ? 'opacity-60' : '' }}">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <x-avatar :nama="$tawaran->penawar->name" ukuran="h-9 w-9 text-sm" />
                                <div>
                                    <p class="flex items-center gap-2 font-semibold text-stone-900">
                                        {{ $tawaran->penawar->name }}
                                        @if (in_array($tawaran->id, $tawaranBaru))
                                            <span class="rounded-full bg-red-600 px-2 py-0.5 text-[11px] font-bold text-white">Baru</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-stone-500">{{ $tawaran->lama_hari }} hari</p>
                                </div>
                            </div>
                            <p class="font-display text-lg font-bold text-stone-900">Rp{{ number_format($tawaran->harga, 0, ',', '.') }}</p>
                        </div>

                        @if ($tawaran->catatan)
                            <p class="mt-3 text-sm text-stone-600">{{ $tawaran->catatan }}</p>
                        @endif

                        @if ($tawaran->status === 'ditolak')
                            <p class="mt-2 text-xs font-semibold text-red-600">Ditolak</p>
                        @elseif ($tawaran->status === 'diterima')
                            <p class="mt-2 text-xs font-semibold text-teal-700">Diterima</p>
                        @endif

                        @if (auth()->id() === $tawaran->penawar_id && $tawaran->status === 'menunggu' && $bounty->status === 'terbuka')
                            <details class="mt-3" @if ($errors->hasAny(['harga', 'lama_hari', 'catatan'])) open @endif>
                                <summary class="cursor-pointer text-sm font-semibold text-teal-700">Ubah tawaran</summary>
                                <form method="POST" action="{{ route('bounties.tawaran.update', [$bounty, $tawaran]) }}" class="mt-3 space-y-3">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="harga" value="{{ old('harga', $tawaran->harga) }}" min="1000" max="{{ $bounty->budget }}" required placeholder="Harga (Rp)" class="w-full rounded-xl border-stone-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                                    <x-input-error :messages="$errors->get('harga')" />
                                    <input type="number" name="lama_hari" value="{{ old('lama_hari', $tawaran->lama_hari) }}" min="1" max="30" required placeholder="Lama pengerjaan (hari)" class="w-full rounded-xl border-stone-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                                    <x-input-error :messages="$errors->get('lama_hari')" />
                                    <textarea name="catatan" rows="2" required class="w-full rounded-xl border-stone-300 text-sm focus:border-teal-600 focus:ring-teal-600">{{ old('catatan', $tawaran->catatan) }}</textarea>
                                    <x-input-error :messages="$errors->get('catatan')" />
                                    <button class="rounded-xl border border-teal-700 bg-white px-4 py-2 text-sm font-semibold text-teal-700 hover:bg-teal-50">Simpan perubahan tawaran</button>
                                </form>
                            </details>
                            <form method="POST" action="{{ route('bounties.tarik', [$bounty, $tawaran]) }}" class="mt-3" onsubmit="return confirm('Tarik tawaran ini?')">
                                @csrf
                                <button class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50">Tarik tawaran</button>
                            </form>
                        @endif

                        @if ($bisaPilih && $tawaran->status === 'menunggu')
                            <form method="POST" action="{{ route('bounties.pilih', [$bounty, $tawaran]) }}" class="mt-3">
                                @csrf
                                <button class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-teal-800">Pilih tawaran</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-stone-600">Belum ada tawaran.</p>
                @endforelse
            </div>

            @if ($bisaTawar && $sudahTawar)
                <p class="mt-6 rounded-xl bg-teal-50 p-4 text-sm text-teal-900 ring-1 ring-teal-200">Tawaranmu sudah masuk. Kamu bisa mengubahnya di daftar tawaran.</p>
            @endif

            @if ($bisaTawar && ! $sudahTawar)
                <form method="POST" action="{{ route('bounties.tawar', $bounty) }}" class="mt-6 space-y-3 rounded-xl bg-stone-50 p-4 ring-1 ring-stone-200">
                    @csrf
                    <x-text-input name="harga" type="number" class="w-full" :value="old('harga')" placeholder="Harga (Rp)" />
                    <x-input-error :messages="$errors->get('harga')" />

                    <x-text-input name="lama_hari" type="number" class="w-full" :value="old('lama_hari')" placeholder="Lama pengerjaan (hari)" />
                    <x-input-error :messages="$errors->get('lama_hari')" />

                    <textarea name="catatan" rows="2" placeholder="Catatan singkat (min. 10 huruf)" class="w-full rounded-xl border-stone-300 text-sm focus:border-teal-600 focus:ring-teal-600">{{ old('catatan') }}</textarea>
                    <x-input-error :messages="$errors->get('catatan')" />

                    <x-primary-button>Kirim tawaran</x-primary-button>
                </form>
            @endif
        </section>

        @include('bounty.serah', ['bounty' => $bounty])

        @unless ($pembuat)
            <section class="kartu">
                <h3 class="font-display text-base font-semibold text-stone-900">Laporkan bounty ini</h3>
                <p class="mt-1 text-sm text-stone-500">Gunakan jika isi bounty menyesatkan, tidak pantas, atau mencurigakan.</p>
                <form method="POST" action="{{ route('bounties.lapor', $bounty) }}" class="mt-4 space-y-3">
                    @csrf
                    <textarea name="alasan" rows="3" placeholder="Jelaskan alasanmu (min. 20 karakter)" class="w-full rounded-xl border-stone-300 text-sm focus:border-teal-600 focus:ring-teal-600">{{ old('alasan') }}</textarea>
                    <x-input-error :messages="$errors->get('alasan')" />
                    <button class="rounded-xl border border-stone-300 bg-white px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50">Kirim laporan</button>
                </form>
            </section>
        @endunless

        <section class="kartu">
            <h3 class="font-display text-lg font-semibold text-stone-900">Riwayat bounty</h3>
            <ol class="mt-4 space-y-3 text-sm">
                @forelse ($bounty->aktivitas as $a)
                    <li class="flex gap-3">
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-teal-600"></span>
                        <div>
                            <p class="text-stone-800">{{ $a->keterangan }}</p>
                            <p class="text-xs text-stone-500">{{ $a->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </li>
                @empty
                    <li class="text-stone-500">Belum ada aktivitas.</li>
                @endforelse
            </ol>
        </section>

        @if ($bounty->status === 'sengketa')
            <section class="rounded-2xl border border-amber-200 bg-amber-50 p-6 shadow-kartu">
                <h3 class="font-display font-semibold text-amber-900">Sedang ditinjau admin</h3>
                <p class="mt-1 whitespace-pre-line text-sm text-amber-900">Alasan: {{ $bounty->alasan_sengketa }}</p>
            </section>
        @endif

        @if ($bisaSengketa)
            <form method="POST" action="{{ route('bounties.sengketa', $bounty) }}" class="kartu space-y-3">
                @csrf
                <h3 class="font-display font-semibold">Ajukan sengketa</h3>
                <textarea name="alasan" rows="3" placeholder="Jelaskan alasanmu (min. 10 huruf)" class="w-full rounded-xl border-stone-300 text-sm focus:border-teal-600 focus:ring-teal-600">{{ old('alasan') }}</textarea>
                <x-input-error :messages="$errors->get('alasan')" />
                <button class="rounded-xl border border-red-300 bg-white px-4 py-2.5 text-sm font-semibold text-red-700 shadow-sm hover:bg-red-50">Ajukan sengketa</button>
            </form>
        @endif

        @if ($bisaUlas)
            <form method="POST" action="{{ route('bounties.ulasan', $bounty) }}" class="kartu space-y-3">
                @csrf
                <h3 class="font-display font-semibold">Beri ulasan</h3>
                <select name="bintang" class="rounded-xl border-stone-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" @selected(old('bintang') == $i)>{{ $i }} bintang</option>
                    @endfor
                </select>
                <textarea name="komentar" rows="2" placeholder="Komentar (boleh kosong)" class="w-full rounded-xl border-stone-300 text-sm focus:border-teal-600 focus:ring-teal-600">{{ old('komentar') }}</textarea>
                <x-input-error :messages="$errors->get('bintang')" />
                <x-input-error :messages="$errors->get('komentar')" />
                <x-primary-button>Kirim ulasan</x-primary-button>
            </form>
        @elseif ($sudahUlas)
            <p class="rounded-xl bg-white p-4 text-sm text-stone-600 shadow-kartu ring-1 ring-stone-900/5">Kamu sudah memberi ulasan untuk bounty ini.</p>
        @endif
    </div>
</x-app-layout>