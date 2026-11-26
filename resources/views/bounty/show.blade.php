<x-app-layout>
    @php
        $saya = auth()->id();
        $sisaHari = (int) now()->startOfDay()->diffInDays($bounty->tenggat, false);
        $sisaTeks = match (true) {
            $sisaHari > 0 => $sisaHari.' hari lagi',
            $sisaHari === 0 => 'hari ini',
            default => 'lewat tenggat',
        };
        $bisaPilih = $saya === $bounty->pembuat_id && $bounty->status === 'terbuka';
        $bisaTawar = $bounty->status === 'terbuka' && $saya !== $bounty->pembuat_id;
        $bisaBatal = $saya === $bounty->pembuat_id && $bounty->status === 'terbuka';
        $bisaBukaUlang = $saya === $bounty->pembuat_id && $bounty->status === 'dikerjakan' && $sisaHari < 0;
        $pihakTerlibat = in_array($saya, [$bounty->pembuat_id, $bounty->pengerja_id], true);
        $bisaSengketa = $pihakTerlibat && $bounty->bisaPindah('sengketa');   
        $sudahUlas = $pihakTerlibat && $bounty->ulasan()->where('dari_id', $saya)->exists();
        $bisaUlas = $bounty->status === 'selesai' && $pihakTerlibat && ! $sudahUlas; 
    @endphp

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <h2 class="text-xl font-semibold text-gray-800">{{ $bounty->judul }}</h2>
            @include('bounty.status', ['status' => $bounty->status])
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl space-y-6 px-6 py-8">
        @if (session('sukses'))
            <div class="rounded-lg bg-green-50 p-3 text-sm text-green-800">{{ session('sukses') }}</div>
        @endif

        @if ($bisaBatal || $bisaBukaUlang)
            <div class="flex flex-wrap gap-3">
                @if ($bisaBatal)
                    <form method="POST" action="{{ route('bounties.batal', $bounty) }}" onsubmit="return confirm('Batalkan bounty ini?')">
                        @csrf
                        <button type="submit" class="rounded-lg border border-red-300 px-4 py-2 text-sm font-semibold text-red-700">Batalkan bounty</button>
                    </form>
                @endif

                @if ($bisaBukaUlang)
                    <form method="POST" action="{{ route('bounties.buka_ulang', $bounty) }}" onsubmit="return confirm('Lepas pengerja dan buka ulang bounty ini?')">
                        @csrf
                        <button type="submit" class="rounded-lg border border-[#0F766E] px-4 py-2 text-sm font-semibold text-[#0F766E]">Buka ulang bounty</button>
                    </form>
                @endif
            </div>
        @endif

        <section class="rounded-2xl bg-white p-6 shadow-sm">
            <p class="text-sm font-semibold text-[#0F766E]">{{ $bounty->kategori }}</p>
            <h3 class="mt-4 font-semibold">Deskripsi</h3>
            <p class="mt-1 whitespace-pre-line text-gray-700">{{ $bounty->deskripsi }}</p>
        </section>

        <section class="space-y-2 rounded-2xl bg-white p-6 shadow-sm">
            <p>Budget maksimal: <strong>Rp{{ number_format($bounty->budget, 0, ',', '.') }}</strong></p>
            <p>Tenggat: <strong>{{ $bounty->tenggat->format('d M Y') }}</strong> ({{ $sisaTeks }})</p>
            <p>Dibuat oleh: <a href="{{ route('pengguna.show', $bounty->pembuat) }}" class="font-semibold text-[#0F766E]">{{ $bounty->pembuat->name }}</a></p>

            @if ($bounty->pengerja)
                <p>Dikerjakan oleh: <a href="{{ route('pengguna.show', $bounty->pengerja) }}" class="font-semibold text-[#0F766E]">{{ $bounty->pengerja->name }}</a></p>
            @endif

            @if ($bounty->pengerja && $saya === $bounty->pembuat_id)
                <p class="pt-2">
                    <a href="https://wa.me/{{ $bounty->pengerja->no_wa }}" target="_blank" class="font-semibold text-[#0F766E]">Hubungi pengerja via WhatsApp</a>
                </p>
            @endif

            @if ($bounty->pengerja && $saya === $bounty->pengerja_id)
                <p class="pt-2">
                    <a href="https://wa.me/{{ $bounty->pembuat->no_wa }}" target="_blank" class="font-semibold text-[#0F766E]">Hubungi pembuat via WhatsApp</a>
                </p>
            @endif
        </section>

        <section class="rounded-2xl bg-white p-6 shadow-sm">
            <h3 class="font-semibold">Tawaran masuk ({{ $bounty->tawaran->count() }})</h3>

            @forelse ($bounty->tawaran as $tawaran)
                <div class="mt-3 border-t pt-3 {{ $tawaran->status === 'diterima' ? 'rounded-lg bg-teal-50 p-3' : '' }}">
                    <div class="flex justify-between gap-4">
                        <div>
                            <p class="font-medium">{{ $tawaran->penawar->name }}</p>
                            <p class="text-sm text-gray-600">{{ $tawaran->catatan }}</p>
                            @if ($tawaran->status === 'ditolak')
                                <p class="text-xs font-semibold text-red-600">Ditolak</p>
                            @elseif ($tawaran->status === 'diterima')
                                <p class="text-xs font-semibold text-[#0F766E]">Diterima</p>
                            @endif
                        </div>
                        <div class="text-right">
                            <p class="font-semibold">Rp{{ number_format($tawaran->harga, 0, ',', '.') }}</p>
                            <p class="text-sm text-gray-600">{{ $tawaran->lama_hari }} hari</p>
                        </div>
                    </div>

                    @if ($bisaPilih && $tawaran->status === 'menunggu')
                        <form method="POST" action="{{ route('bounties.pilih', [$bounty, $tawaran]) }}" class="mt-3">
                            @csrf
                            <button class="rounded-lg bg-[#0F766E] px-4 py-2 text-sm font-semibold text-white">Pilih tawaran</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="mt-3 text-gray-600">Belum ada tawaran.</p>
            @endforelse

            @if ($bisaTawar)
                <form method="POST" action="{{ route('bounties.tawar', $bounty) }}" class="mt-6 space-y-3 rounded-xl bg-stone-50 p-4">
                    @csrf
                    <input name="harga" type="number" value="{{ old('harga') }}" placeholder="Harga (Rp)" class="w-full rounded-md border-gray-300">
                    <x-input-error :messages="$errors->get('harga')" />

                    <input name="lama_hari" type="number" value="{{ old('lama_hari') }}" placeholder="Lama pengerjaan (hari)" class="w-full rounded-md border-gray-300">
                    <x-input-error :messages="$errors->get('lama_hari')" />

                    <textarea name="catatan" rows="2" placeholder="Catatan singkat (min. 10 huruf)" class="w-full rounded-md border-gray-300">{{ old('catatan') }}</textarea>
                    <x-input-error :messages="$errors->get('catatan')" />

                    <button class="rounded-lg bg-[#0F766E] px-4 py-2 font-semibold text-white">Kirim tawaran</button>
                </form>
            @endif
        </section>

        @include('bounty.serah', ['bounty' => $bounty])
        @if ($bounty->status === 'sengketa')
            <section class="rounded-2xl border border-amber-200 bg-amber-50 p-6">
                <h3 class="font-semibold text-amber-900">Sedang ditinjau admin</h3>
                <p class="mt-1 whitespace-pre-line text-sm text-amber-900">Alasan: {{ $bounty->alasan_sengketa }}</p>
            </section>
        @endif

        @if ($bisaSengketa)
            <form method="POST" action="{{ route('bounties.sengketa', $bounty) }}" class="space-y-3 rounded-2xl bg-white p-6 shadow-sm">
                @csrf
                <h3 class="font-semibold">Ajukan sengketa</h3>
                <textarea name="alasan" rows="3" placeholder="Jelaskan alasanmu (min. 10 huruf)" class="w-full rounded-md border-gray-300">{{ old('alasan') }}</textarea>
                <x-input-error :messages="$errors->get('alasan')" />
                <button class="rounded-lg border border-red-300 px-4 py-2 text-sm font-semibold text-red-700">Ajukan sengketa</button>
            </form>
        @endif
        
        @if ($bisaUlas)
            <form method="POST" action="{{ route('bounties.ulasan', $bounty) }}" class="space-y-3 rounded-2xl bg-white p-6 shadow-sm">
                @csrf
                <h3 class="font-semibold">Beri ulasan</h3>
                <select name="bintang" class="rounded-md border-gray-300">
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" @selected(old('bintang') == $i)>{{ $i }} bintang</option>
                    @endfor
                </select>
                <textarea name="komentar" rows="2" placeholder="Komentar (boleh kosong)" class="w-full rounded-md border-gray-300">{{ old('komentar') }}</textarea>
                <x-input-error :messages="$errors->get('bintang')" />
                <x-input-error :messages="$errors->get('komentar')" />
                <button class="rounded-lg bg-[#0F766E] px-4 py-2 text-sm font-semibold text-white">Kirim ulasan</button>
            </form>
        @elseif ($sudahUlas)
            <p class="rounded-lg bg-stone-50 p-3 text-sm text-stone-600">Kamu sudah memberi ulasan untuk bounty ini.</p>
        @endif
    </div>
</x-app-layout>