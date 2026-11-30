<x-app-layout>
    @php
        $field = 'block w-full rounded-xl border-stone-300 bg-white shadow-sm focus:border-teal-600 focus:ring-teal-600';
    @endphp

    <div class="mx-auto max-w-5xl px-6 py-8">
        <a href="{{ route('bounties.show', $bounty) }}" class="text-sm font-medium text-stone-600 hover:text-teal-800">← Kembali ke bounty</a>

        <section class="kartu-hero mt-4">
            <p class="text-sm font-semibold uppercase tracking-wider text-teal-100">Edit bounty</p>
            <h1 class="mt-2 font-display text-3xl font-bold leading-tight md:text-4xl">{{ $bounty->judul }}</h1>
            <p class="mt-2 max-w-xl text-teal-50/90">Perubahan berlaku untuk penawar berikutnya. Bounty bisa diedit selama belum ada pengerja yang dipilih.</p>
        </section>

        <form method="POST" action="{{ route('bounties.update', $bounty) }}" class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
            @csrf
            @method('PATCH')

            <div class="space-y-6 lg:col-span-2">
                <section class="kartu">
                    <h2 class="font-display text-lg font-semibold text-stone-900">Detail pekerjaan</h2>

                    <div class="mt-6 space-y-5">
                        <div>
                            <x-input-label for="judul" value="Judul" />
                            <input id="judul" name="judul" type="text" value="{{ old('judul', $bounty->judul) }}" required class="{{ $field }} mt-1">
                            <x-input-error :messages="$errors->get('judul')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="deskripsi" value="Deskripsi" />
                            <textarea id="deskripsi" name="deskripsi" rows="6" required class="{{ $field }} mt-1">{{ old('deskripsi', $bounty->deskripsi) }}</textarea>
                            <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="kriteria" value="Kriteria hasil (opsional)" />
                            <textarea id="kriteria" name="kriteria" rows="3" maxlength="500" class="{{ $field }} mt-1">{{ old('kriteria', $bounty->kriteria) }}</textarea>
                            <x-input-error :messages="$errors->get('kriteria')" class="mt-2" />
                        </div>
                    </div>
                </section>

                <section class="kartu">
                    <h2 class="font-display text-lg font-semibold text-stone-900">Kategori, budget, dan tenggat</h2>

                    <div class="mt-6 space-y-5">
                        <div>
                            <x-input-label for="kategori" value="Kategori" />
                            <select id="kategori" name="kategori" required class="{{ $field }} mt-1">
                                @foreach ($kategori as $k)
                                    <option value="{{ $k }}" @selected(old('kategori', $bounty->kategori) === $k)>{{ $k }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('kategori')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                            <div>
                                <x-input-label for="budget" value="Budget maksimal" />
                                <div class="relative mt-1">
                                    <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-sm font-semibold text-stone-500">Rp</span>
                                    <input id="budget" name="budget" type="number" min="{{ max($tawaranTertinggi, 1000) }}" max="100000" value="{{ old('budget', $bounty->budget) }}" required class="{{ $field }} pl-12">
                                </div>
                                @if ($tawaranTertinggi > 0)
                                    <p class="mt-1 text-xs text-stone-500">Minimal Rp{{ number_format($tawaranTertinggi, 0, ',', '.') }} karena ada tawaran yang masih menunggu.</p>
                                @endif
                                <x-input-error :messages="$errors->get('budget')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="tenggat" value="Tenggat" />
                                <input id="tenggat" name="tenggat" type="date" value="{{ old('tenggat', $bounty->tenggat->format('Y-m-d')) }}" required class="{{ $field }} mt-1">
                                <x-input-error :messages="$errors->get('tenggat')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <aside>
                <section class="kartu">
                    <p class="text-sm text-stone-600">Periksa lagi perubahanmu sebelum menyimpan.</p>
                    <button type="submit" class="mt-5 w-full rounded-xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-teal-800">Simpan perubahan</button>
                </section>
            </aside>
        </form>
    </div>
</x-app-layout>