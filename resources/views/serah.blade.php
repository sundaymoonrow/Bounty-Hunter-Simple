@if ($bounty->status === 'dikerjakan' && auth()->id() === $bounty->pengerja_id)
    <form method="POST" action="{{ route('bounties.serah', $bounty) }}" class="mt-6 space-y-3">
        @csrf
        <input name="hasil_link" type="url" placeholder="Link hasil (opsional)" class="w-full rounded-md border-gray-300">
        <textarea name="hasil_catatan" rows="3" placeholder="Catatan hasil (min. 10 huruf)" class="w-full rounded-md border-gray-300"></textarea>
        <button class="rounded-lg bg-[#0F766E] px-4 py-2 font-semibold text-white">Serahkan hasil</button>
    </form>
@endif

@if ($bounty->status === 'diserahkan' && auth()->id() === $bounty->pembuat_id)
    <form method="POST" action="{{ route('bounties.terima', $bounty) }}" class="mt-6">
        @csrf
        <button class="rounded-lg bg-violet-600 px-4 py-2 font-semibold text-white">Terima hasil dan buat kode OTP</button>
    </form>
@endif