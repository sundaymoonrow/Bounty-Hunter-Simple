@php
    $field = 'block w-full rounded-xl border-stone-300 bg-white shadow-sm focus:border-teal-600 focus:ring-teal-600';
@endphp

<header class="mb-6">
    <h2 class="font-display text-lg font-semibold text-stone-900">Ganti kata sandi</h2>
    <p class="mt-1 text-sm text-stone-500">Gunakan kata sandi yang panjang dan sulit ditebak.</p>
</header>

<form method="post" action="{{ route('password.update') }}" class="space-y-5">
    @csrf
    @method('put')

    <div>
        <x-input-label for="update_password_current_password" value="Kata sandi saat ini" />
        <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" class="{{ $field }} mt-1">
        <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="update_password_password" value="Kata sandi baru" />
        <input id="update_password_password" name="password" type="password" autocomplete="new-password" class="{{ $field }} mt-1">
        <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="update_password_password_confirmation" value="Ulangi kata sandi baru" />
        <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="{{ $field }} mt-1">
        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="no_wa" value="Nomor WhatsApp" />
        <input id="no_wa" name="no_wa" type="text" value="{{ old('no_wa', $user->no_wa) }}" required placeholder="08123456789" class="{{ $field }} mt-1">
        <x-input-error class="mt-2" :messages="$errors->get('no_wa')" />
        <p class="mt-1 text-xs text-stone-500">Dipakai untuk tombol WhatsApp di halaman bounty.</p>
    </div>

    <div class="flex items-center gap-4 pt-2">
        <x-primary-button>Simpan</x-primary-button>
        @if (session('status') === 'password-updated')
            <p class="text-sm font-medium text-teal-700">Kata sandi tersimpan.</p>
        @endif
    </div>
</form>