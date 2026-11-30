<x-app-layout>
    @php
        $statusInfo = [
            'terbuka' => 'Menerima tawaran dari teman sekolah.',
            'dikerjakan' => 'Penawar terpilih sedang mengerjakan bounty.',
            'diserahkan' => 'Hasil sudah dikirim dan menunggu pembuat memeriksa.',
            'menunggu_otp' => 'Pembuat sudah membuat kode OTP untuk pengerja.',
            'selesai' => 'Kode OTP cocok, bounty selesai, dan ulasan bisa diberikan.',
            'sengketa' => 'Ada perselisihan dan admin sedang meninjau.',
            'dibatalkan' => 'Pembuat membatalkan bounty yang belum punya pengerja.',
            'kedaluwarsa' => 'Tenggat lewat sebelum ada pengerja yang dipilih.',
        ];
    @endphp

    <div class="mx-auto max-w-4xl px-6 py-8">
        <a href="{{ route('bounties.index') }}" class="text-sm font-medium text-stone-500 hover:text-stone-800">← Kembali ke beranda</a>

        <h1 class="mt-4 font-display text-3xl font-bold text-stone-900">Cara kerja</h1>
        <p class="mt-2 text-stone-600">Empat langkah dari pasang bounty sampai pembayaran selesai.</p>

        <ol class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-2">
            <li class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
                <span class="font-display text-sm font-semibold text-teal-700">01</span>
                <h2 class="mt-2 font-display text-lg font-semibold">Pasang bounty</h2>
                <p class="mt-2 text-sm leading-relaxed text-stone-600">Tulis pekerjaan, kategori, kriteria hasil, budget maksimal, dan tenggatnya.</p>
            </li>
            <li class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
                <span class="font-display text-sm font-semibold text-teal-700">02</span>
                <h2 class="mt-2 font-display text-lg font-semibold">Pilih penawar</h2>
                <p class="mt-2 text-sm leading-relaxed text-stone-600">Teman sekolah menawar dengan harga dan lama pengerjaan. Kamu memilih satu penawar.</p>
            </li>
            <li class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
                <span class="font-display text-sm font-semibold text-teal-700">03</span>
                <h2 class="mt-2 font-display text-lg font-semibold">Serahkan hasil</h2>
                <p class="mt-2 text-sm leading-relaxed text-stone-600">Pengerja mengirim hasil. Kamu memeriksanya, lalu membuat kode OTP.</p>
            </li>
            <li class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
                <span class="font-display text-sm font-semibold text-teal-700">04</span>
                <h2 class="mt-2 font-display text-lg font-semibold">Bayar dengan OTP</h2>
                <p class="mt-2 text-sm leading-relaxed text-stone-600">Setelah membayar, kamu memberi kode ke pengerja. Pengerja memasukkannya dan bounty selesai.</p>
            </li>
        </ol>

        <h2 class="mt-12 font-display text-xl font-bold text-stone-900">Arti setiap status</h2>

        <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
            @foreach ($statusInfo as $kode => $arti)
                <div class="flex items-start gap-3 rounded-xl bg-white p-4 ring-1 ring-stone-200">
                    <div class="shrink-0">
                        @include('bounty.status', ['status' => $kode])
                    </div>
                    <p class="text-sm text-stone-600">{{ $arti }}</p>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>