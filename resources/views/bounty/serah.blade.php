@php
    $saya = auth()->id();
    $langkah = ['dikerjakan' => 1, 'diserahkan' => 2, 'menunggu_otp' => 3, 'selesai' => 4];
    $aktif = $langkah[$bounty->status] ?? 0;
    $namaLangkah = ['Dikerjakan', 'Diserahkan', 'Kode OTP', 'Selesai'];
    $ekstensiPratinjau = ['jpg', 'jpeg', 'png', 'webp'];
@endphp

@if ($aktif > 0)
    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
        <h2 class="font-display text-lg font-semibold">Serah terima</h2>

        {{-- Stepper: garis berwarna menandai langkah yang sudah dilewati --}}
        <ol class="mt-6 flex items-center">
            @foreach ($namaLangkah as $i => $nama)
                @php
                    $nomor = $i + 1;
                    $lewat = $nomor <= $aktif;
                    $tuntas = $nomor < $aktif || $aktif === 4;
                @endphp

                <li class="flex flex-col items-center gap-2 text-xs {{ $lewat ? 'font-medium text-stone-700' : 'text-stone-400' }}">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full text-sm font-bold {{ $lewat ? 'bg-teal-700 text-white' : 'bg-stone-200 text-stone-500' }}">
                        {{ $tuntas ? '✓' : $nomor }}
                    </span>
                    {{ $nama }}
                </li>

                @unless ($loop->last)
                    <li aria-hidden="true" class="mx-2 mb-6 h-0.5 flex-1 {{ $tuntas ? 'bg-teal-700' : 'bg-stone-200' }}"></li>
                @endunless
            @endforeach
        </ol>

        {{-- Pengerja: serahkan hasil (link, file, atau keduanya) --}}
        @if ($bounty->status === 'dikerjakan' && $saya === $bounty->pengerja_id)
            <form method="POST" action="{{ route('bounties.serah', $bounty) }}" enctype="multipart/form-data" class="mt-6 space-y-3">
                @csrf
                <x-text-input name="hasil_link" type="url" class="w-full" :value="old('hasil_link')" placeholder="Link hasil (isi link atau unggah file)" />
                <x-input-error :messages="$errors->get('hasil_link')" />

                <div>
                    <label for="hasil_file" class="text-sm text-stone-600">Atau unggah file (JPG, PNG, WEBP, PDF, ZIP, DOCX; maks. 5 MB)</label>
                    <input id="hasil_file" name="hasil_file" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf,.zip,.docx" onchange="if (this.files[0] && this.files[0].size > 5242880) { alert('Ukuran file maksimal 5 MB.'); this.value = ''; }"
                    class="mt-1 block w-full text-sm">
                    <x-input-error :messages="$errors->get('hasil_file')" />
                </div>

                <textarea name="hasil_catatan" rows="3" placeholder="Catatan hasil (min. 10 huruf)" class="w-full rounded-xl border-stone-300 text-sm focus:border-teal-600 focus:ring-teal-600">{{ old('hasil_catatan') }}</textarea>
                <x-input-error :messages="$errors->get('hasil_catatan')" />

                <x-primary-button>Serahkan hasil</x-primary-button>
            </form>
        @endif

        {{-- Pengerja: lihat hasil yang sudah diserahkan --}}
        @if ($saya === $bounty->pengerja_id && $bounty->status !== 'dikerjakan' && ($bounty->hasil_file || $bounty->hasil_link))
            <div class="mt-6 rounded-xl bg-stone-50 p-5 ring-1 ring-stone-200">
                <p class="font-semibold text-stone-800">Hasil yang kamu serahkan</p>

                @if ($bounty->hasil_file)
                    <p class="mt-2 text-sm">
                        File:
                        <a href="{{ route('bounties.hasil', $bounty) }}" target="_blank" class="font-semibold text-teal-700 underline">{{ $bounty->hasil_file_nama }}</a>
                    </p>
                @endif

                @if ($bounty->hasil_link)
                    <a href="{{ $bounty->hasil_link }}" target="_blank" rel="noopener" class="mt-2 inline-block text-sm font-semibold text-teal-700 underline">Buka tautan hasil</a>
                @endif

                @if ($bounty->hasil_catatan)
                    <p class="mt-2 text-sm text-stone-600">{{ $bounty->hasil_catatan }}</p>
                @endif
            </div>
        @endif

        {{-- Bukti pembayaran (opsional) --}}
        @if (in_array($bounty->status, ['diserahkan', 'menunggu_otp'], true) && $saya === $bounty->pembuat_id)
            <form method="POST" action="{{ route('bounties.bukti_upload', $bounty) }}" enctype="multipart/form-data" class="mt-6 rounded-xl bg-stone-50 p-5 ring-1 ring-stone-200">
                @csrf
                <p class="font-semibold text-stone-800">Bukti pembayaran <span class="text-xs font-normal text-stone-500">(opsional)</span></p>
                @if ($bounty->bukti_bayar)
                    <p class="mt-1 text-sm">
                        Sudah diunggah:
                        <a href="{{ route('bounties.bukti', $bounty) }}" target="_blank" class="font-semibold text-teal-700 underline">{{ $bounty->bukti_bayar_nama }}</a>
                    </p>
                @endif
                <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.webp,.pdf" class="mt-3 block w-full text-sm">
                <x-input-error :messages="$errors->get('bukti')" class="mt-2" />
                <button class="mt-3 rounded-xl border border-teal-700 bg-white px-4 py-2 text-sm font-semibold text-teal-700 hover:bg-teal-50">Unggah bukti</button>
            </form>
        @endif

        @if ($bounty->bukti_bayar && $saya === $bounty->pengerja_id)
            <div class="mt-6 rounded-xl bg-stone-50 p-5 ring-1 ring-stone-200">
                <p class="font-semibold text-stone-800">Bukti pembayaran dari pembuat</p>
                <a href="{{ route('bounties.bukti', $bounty) }}" target="_blank" class="mt-2 inline-block text-sm font-semibold text-teal-700 underline">{{ $bounty->bukti_bayar_nama }}</a>
            </div>
        @endif

        {{-- Pembuat: periksa hasil lalu buat OTP --}}
        @if ($bounty->status === 'diserahkan' && $saya === $bounty->pembuat_id)
            <div class="mt-6 rounded-xl bg-violet-50 p-5">
                <p class="font-semibold text-violet-900">Hasil sudah diserahkan. Periksa, lalu lanjut ke pembayaran.</p>

                @if ($bounty->hasil_file)
                    <p class="mt-2 text-sm">
                        File:
                        <a href="{{ route('bounties.hasil', $bounty) }}" target="_blank" class="font-semibold text-teal-700 underline">{{ $bounty->hasil_file_nama }}</a>
                    </p>

                    @if (in_array(strtolower(pathinfo($bounty->hasil_file, PATHINFO_EXTENSION)), $ekstensiPratinjau, true))
                        <img src="{{ route('bounties.hasil', $bounty) }}" alt="Pratinjau hasil kerja" class="mt-3 max-h-96 rounded-lg border">
                    @endif
                @endif

                @if ($bounty->hasil_link)
                    <a href="{{ $bounty->hasil_link }}" target="_blank" rel="noopener" class="mt-2 inline-block text-sm font-semibold text-teal-700 underline">Buka tautan hasil</a>
                @endif

                @if ($bounty->hasil_catatan)
                    <p class="mt-2 text-sm text-stone-600">{{ $bounty->hasil_catatan }}</p>
                @endif

                <form method="POST" action="{{ route('bounties.terima', $bounty) }}" class="mt-4">
                    @csrf
                    <button class="rounded-xl bg-violet-600 px-5 py-3 text-sm font-semibold text-white hover:bg-violet-700">Terima hasil dan buat kode OTP</button>
                </form>
            </div>
        @endif

        {{-- Pembuat: lihat kode OTP --}}
        @if ($bounty->status === 'menunggu_otp' && $saya === $bounty->pembuat_id)
            <div class="mt-6 rounded-xl bg-violet-50 p-5">
                <p class="font-semibold text-violet-900">Berikan kode ini ke pengerja setelah pembayaran.</p>

                <div class="mt-4 flex gap-2">
                    @foreach (str_split($bounty->kode_otp) as $digit)
                        <span class="flex h-12 w-10 items-center justify-center rounded-lg border-2 border-teal-700 bg-white font-display text-xl font-bold">{{ $digit }}</span>
                    @endforeach
                </div>

                <p class="mt-3 text-xs text-stone-500">Berlaku sampai {{ $bounty->otp_berlaku_sampai->format('d M Y H:i') }}</p>
                @if ($bounty->otp_salah >= 5 || now()->gt($bounty->otp_berlaku_sampai))
                    <p class="mt-4 text-sm text-red-700">Kode ini sudah kedaluwarsa atau terkunci. Buat kode baru untuk pengerja.</p>
                    <form method="POST" action="{{ route('bounties.otp_ulang', $bounty) }}" class="mt-3">
                        @csrf
                        <button class="rounded-xl border border-violet-600 bg-white px-5 py-3 text-sm font-semibold text-violet-700 hover:bg-violet-50">Buat ulang kode OTP</button>
                    </form>
                @endif
            </div>
        @endif

        {{-- Pengerja: masukkan kode OTP, enam kotak yang diisi lewat satu input tersembunyi --}}
        @if ($bounty->status === 'menunggu_otp' && $saya === $bounty->pengerja_id)
            <form method="POST" action="{{ route('bounties.otp', $bounty) }}" class="mt-6 rounded-xl bg-violet-50 p-5" x-data="{ otp: '' }">
                @csrf
                <label for="otp" class="font-semibold text-violet-900">Masukkan kode dari pemberi bounty</label>

                <div class="relative mt-4 inline-block">
                    <div class="flex gap-2" aria-hidden="true">
                        <template x-for="i in 6" :key="i">
                            <span class="flex h-12 w-10 items-center justify-center rounded-lg border-2 border-teal-700 bg-white font-display text-xl font-bold" x-text="otp.charAt(i - 1)"></span>
                        </template>
                    </div>

                    <input id="otp" name="otp" x-model="otp" inputmode="numeric" maxlength="6" autocomplete="one-time-code"
                           @input="otp = otp.replace(/\D/g, '').slice(0, 6)"
                           class="absolute inset-0 h-full w-full cursor-text border-0 bg-transparent p-0 text-transparent opacity-0 focus:ring-0">
                </div>

                <x-input-error :messages="$errors->get('otp')" class="mt-2" />

                <button class="mt-5 rounded-xl bg-violet-600 px-5 py-3 text-sm font-semibold text-white hover:bg-violet-700">Konfirmasi serah terima</button>
            </form>
        @endif
    </section>
@endif