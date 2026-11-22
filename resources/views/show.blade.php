@if ($errors->any())
    <div class="rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>
@endif

@auth
    @if ($bounty->status === 'terbuka' && auth()->id() !== $bounty->pembuat_id)
        <form method="POST" action="{{ route('bounties.tawar', $bounty) }}" class="mt-6 space-y-3 rounded-xl bg-stone-50 p-4">
            @csrf
            <input name="harga" type="number" placeholder="Harga (Rp)" class="w-full rounded-md border-gray-300">
            <input name="lama_hari" type="number" placeholder="Lama pengerjaan (hari)" class="w-full rounded-md border-gray-300">
            <textarea name="catatan" rows="2" placeholder="Catatan singkat (min. 10 huruf)" class="w-full rounded-md border-gray-300"></textarea>
            <button class="rounded-lg bg-[#0F766E] px-4 py-2 font-semibold text-white">Kirim tawaran</button>
        </form>
    @endif
@endauth