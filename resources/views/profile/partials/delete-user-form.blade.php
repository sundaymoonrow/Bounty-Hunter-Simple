@php
    $field = 'block w-full rounded-xl border-stone-300 bg-white shadow-sm focus:border-red-600 focus:ring-red-600';
@endphp

<div x-data="{ buka: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
    <header class="mb-6">
        <h2 class="font-display text-lg font-semibold text-red-700">Hapus akun</h2>
        <p class="mt-1 text-sm text-stone-500">Setelah akun dihapus, semua datanya ikut terhapus permanen. Pastikan kamu sudah menyimpan yang penting.</p>
    </header>

    <button x-show="! buka" type="button" @click="buka = true" class="rounded-xl border border-red-300 bg-white px-5 py-3 text-sm font-semibold text-red-700 shadow-sm hover:bg-red-50">
        Hapus akun saya
    </button>

    <form x-show="buka" method="post" action="{{ route('profile.destroy') }}" class="space-y-4 rounded-xl border border-red-200 bg-red-50 p-5">
        @csrf
        @method('delete')

        <p class="text-sm text-stone-700">Masukkan kata sandimu untuk mengonfirmasi penghapusan akun.</p>

        <div>
            <x-input-label for="password_hapus_akun" value="Kata sandi" class="sr-only" />
            <input id="password_hapus_akun" name="password" type="password" placeholder="Kata sandi" class="{{ $field }}">
            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end gap-3">
            <button type="button" @click="buka = false" class="rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 hover:bg-stone-50">Batal</button>
            <button type="submit" class="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-700">Ya, hapus akun saya</button>
        </div>
    </form>
</div>