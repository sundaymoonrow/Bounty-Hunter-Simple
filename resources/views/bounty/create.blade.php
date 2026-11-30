<x-app-layout>
    @php
        $field = 'block w-full rounded-xl border-stone-300 bg-white shadow-sm focus:border-teal-600 focus:ring-teal-600';
    @endphp

    <div class="mx-auto max-w-5xl px-6 py-8">
        <a href="{{ route('bounties.index') }}" class="text-sm font-medium text-stone-600 hover:text-teal-800">← Kembali ke beranda</a>

        <section class="kartu-hero mt-4">
            <p class="text-sm font-semibold uppercase tracking-wider text-teal-100">Bounty baru</p>
            <h1 class="mt-2 font-display text-3xl font-bold leading-tight md:text-4xl">Pasang bounty</h1>
            <p class="mt-2 max-w-xl text-teal-50/90">Jelaskan pekerjaanmu sejelas mungkin supaya penawar paham apa yang kamu butuhkan.</p>
        </section>

        <form method="POST" action="{{ route('bounties.store') }}" class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
            @csrf

            <div class="space-y-6 lg:col-span-2">
                <section class="kartu">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-teal-100 font-display text-sm font-bold text-teal-800">1</span>
                        <div>
                            <h2 class="font-display text-lg font-semibold text-stone-900">Detail pekerjaan</h2>
                            <p class="text-sm text-stone-500">Judul dan deskripsi yang jelas membantu penawar memahami tugasmu.</p>
                        </div>
                    </div>

                    <div class="mt-6 space-y-5">
                        <div>
                            <x-input-label for="judul" value="Judul" />
                            <input id="judul" name="judul" type="text" value="{{ old('judul') }}" required placeholder="Contoh: Poster lomba kelas 11" class="{{ $field }} mt-1">
                            <x-input-error :messages="$errors->get('judul')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="deskripsi" value="Deskripsi" />
                            <textarea id="deskripsi" name="deskripsi" rows="6" required placeholder="Jelaskan pekerjaannya, bahan yang tersedia, dan hal penting lain." class="{{ $field }} mt-1">{{ old('deskripsi') }}</textarea>
                            <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="kriteria" value="Kriteria hasil (opsional)" />
                            <textarea id="kriteria" name="kriteria" rows="3" maxlength="500" placeholder="Contoh: hasil rapi, sesuai deskripsi, dikirim sebelum tenggat" class="{{ $field }} mt-1">{{ old('kriteria') }}</textarea>
                            <x-input-error :messages="$errors->get('kriteria')" class="mt-2" />
                        </div>
                    </div>
                </section>

                <section class="kartu">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100 font-display text-sm font-bold text-amber-800">2</span>
                        <div>
                            <h2 class="font-display text-lg font-semibold text-stone-900">Kategori, budget, dan tenggat</h2>
                            <p class="text-sm text-stone-500">Budget yang realistis membuat lebih banyak tawaran masuk.</p>
                        </div>
                    </div>

                    <div class="mt-6 space-y-5">
                        <div>
                            <x-input-label for="kategori" value="Kategori" />
                            <select id="kategori" name="kategori" required class="{{ $field }} mt-1">
                                @foreach ($kategori as $k)
                                    <option value="{{ $k }}" @selected(old('kategori') === $k)>{{ $k }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('kategori')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                            <div>
                                <x-input-label for="budget" value="Budget maksimal" />
                                <div class="relative mt-1">
                                    <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-sm font-semibold text-stone-500">Rp</span>
                                    <input id="budget" name="budget" type="number" min="0" value="{{ old('budget') }}" required placeholder="50000" class="{{ $field }} pl-12">
                                </div>
                                <x-input-error :messages="$errors->get('budget')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="tenggat" value="Tenggat" />
                                <input id="tenggat" name="tenggat" type="date" value="{{ old('tenggat') }}" required class="{{ $field }} mt-1">
                                <x-input-error :messages="$errors->get('tenggat')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <aside class="space-y-6">
                <section class="kartu">
                    <h2 class="font-display text-base font-semibold text-stone-900">Tips bounty yang cepat diambil</h2>
                    <ul class="mt-4 space-y-3 text-sm text-stone-600">
                        <li class="flex gap-2"><span class="font-bold text-teal-700">•</span> Judul singkat tapi spesifik.</li>
                        <li class="flex gap-2"><span class="font-bold text-teal-700">•</span> Isi kriteria hasil supaya tidak ada revisi bolak-balik.</li>
                        <li class="flex gap-2"><span class="font-bold text-teal-700">•</span> Beri tenggat minimal beberapa hari dari sekarang.</li>
                    </ul>
                </section>

                <section class="kartu">
                    <p class="text-sm text-stone-600">Periksa lagi detailnya. Setelah dipasang, bounty akan tampil di daftar bounty terbuka.</p>
                    <button type="submit" class="mt-5 w-full rounded-xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-teal-800">Posting bounty</button>
                </section>
            </aside>
        </form>
    </div>
</x-app-layout>