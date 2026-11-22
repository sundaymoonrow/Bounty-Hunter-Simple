@php
    $saya = auth()->id();
    $langkah = ['dikerjakan' => 1, 'diserahkan' => 2, 'menunggu_otp' => 3, 'selesai' => 4];
    $aktif = $langkah[$bounty->status] ?? 0;
    $namaLangkah = ['Dikerjakan', 'Diserahkan', 'Kode OTP', 'Selesai'];
@endphp

@if ($aktif > 0)
    <section class="rounded-2xl bg-white p-6 shadow-sm">
        <h3 class="font-semibold">Serah terima</h3>

        <ol class="mt-5 flex items-start justify-between text-xs text-stone-500">
            @foreach ($namaLangkah as $i => $nama)
                @php $nomor = $i + 1; @endphp
                <li class="flex flex-1 flex-col items-center gap-2 text-center">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold {{ $nomor <= $aktif ? 'bg-[#0F766E] text-white' : 'bg-stone-200 text-stone-500' }}">
                        {{ $nomor < $aktif || $aktif === 4 ? '✓' : $nomor }}
                    </span>
                    {{ $nama }}
                </li>
            @endforeach
        </ol>

        {{-- Pengerja: serahkan hasil --}}
        @if ($bounty->status === 'dikerjakan' && $saya === $bounty->pengerja_id)
            <form method="POST" action="{{ route('bounties.serah', $bounty) }}" class="mt-6 space-y-3">
                @csrf
                <input name="hasil_link" type="url" value="{{ old('hasil_link') }}" placeholder="Link hasil (opsional)" class="w-full rounded-md border-gray-300">
                <x-input-error :messages="$errors->get('hasil_link')" />

                <textarea name="hasil_catatan" rows="3" placeholder="Catatan hasil (min. 10 huruf)" class="w-full rounded-md border-gray-300">{{ old('hasil_catatan') }}</textarea>
                <x-input-error :messages="$errors->get('hasil_catatan')" />

                <button class="rounded-lg bg-[#0F766E] px-4 py-2 font-semibold text-white">Serahkan hasil</button>
            </form>
        @endif

        {{-- Pembuat: periksa hasil lalu buat OTP --}}
        @if ($bounty->status === 'diserahkan' && $saya === $bounty->pembuat_id)
            <div class="mt-6 rounded-xl bg-violet-50 p-5">
                <p class="font-semibold text-violet-900">Hasil sudah diserahkan. Periksa, lalu lanjut ke pembayaran.</p>

                @if ($bounty->hasil_link)
                    <a href="{{ $bounty->hasil_link }}" target="_blank" class="mt-2 inline-block text-sm font-semibold text-[#0F766E] underline">Buka hasil</a>
                @endif

                @if ($bounty->hasil_catatan)
                    <p class="mt-2 text-sm text-stone-600">{{ $bounty->hasil_catatan }}</p>
                @endif

                <form method="POST" action="{{ route('bounties.terima', $bounty) }}" class="mt-4">
                    @csrf
                    <button class="rounded-lg bg-violet-600 px-5 py-3 font-semibold text-white">Terima hasil dan buat kode OTP</button>
                </form>
            </div>
        @endif

        {{-- Pembuat: lihat kode OTP --}}
        @if ($bounty->status === 'menunggu_otp' && $saya === $bounty->pembuat_id)
            <div class="mt-6 rounded-xl bg-violet-50 p-5">
                <p class="font-semibold text-violet-900">Berikan kode ini ke pengerja setelah pembayaran</p>

                <div class="mt-3 flex gap-2">
                    @foreach (str_split($bounty->kode_otp) as $digit)
                        <span class="flex h-12 w-10 items-center justify-center rounded-lg border-2 border-[#0F766E] bg-white text-xl font-bold">{{ $digit }}</span>
                    @endforeach
                </div>

                <p class="mt-3 text-xs text-stone-500">Berlaku sampai {{ $bounty->otp_berlaku_sampai->format('d M Y H:i') }}</p>
            </div>
        @endif

        {{-- Pengerja: masukkan kode OTP --}}
        @if ($bounty->status === 'menunggu_otp' && $saya === $bounty->pengerja_id)
            <form method="POST" action="{{ route('bounties.otp', $bounty) }}" class="mt-6 rounded-xl bg-violet-50 p-5">
                @csrf
                <label for="otp" class="font-semibold text-violet-900">Masukkan kode dari pemberi bounty</label>
                <input id="otp" name="otp" inputmode="numeric" maxlength="6" placeholder="------"
                       class="mt-3 block w-48 rounded-xl border-2 border-[#0F766E] px-4 py-3 text-2xl font-bold tracking-[0.4em]">
                <x-input-error :messages="$errors->get('otp')" class="mt-2" />

                <button class="mt-4 rounded-xl bg-violet-600 px-5 py-3 font-semibold text-white">Konfirmasi serah terima</button>
            </form>
        @endif
    </section>
@endif