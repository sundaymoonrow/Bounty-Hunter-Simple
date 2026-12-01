@php
    $user = auth()->user();
    $field = 'block w-full rounded-xl border-stone-300 bg-white shadow-sm focus:border-teal-600 focus:ring-teal-600';
@endphp

<header class="mb-6">
    <h2 class="font-display text-lg font-semibold text-stone-900">Informasi profil</h2>
    <p class="mt-1 text-sm text-stone-500">Perbarui nama, alamat email, dan nomor WhatsApp akunmu.</p>
</header>

<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

<form method="post" action="{{ route('profile.update') }}" class="space-y-5">
    @csrf
    @method('patch')

    <div>
        <x-input-label for="name" value="Nama" />
        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" class="{{ $field }} mt-1">
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>

    <div>
        <x-input-label for="email" value="Email" />
        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username" class="{{ $field }} mt-1">
        <x-input-error class="mt-2" :messages="$errors->get('email')" />

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="mt-3 rounded-xl bg-amber-50 p-4 text-sm text-amber-900 ring-1 ring-amber-200">
                Alamat emailmu belum terverifikasi.
                <button form="send-verification" class="font-semibold text-teal-700 underline hover:text-teal-900">Kirim ulang email verifikasi</button>
                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 font-medium text-teal-700">Tautan verifikasi baru sudah dikirim ke emailmu.</p>
                @endif
            </div>
        @endif
    </div>

    <div>
        <x-input-label for="no_wa" value="Nomor WhatsApp" />
        <input id="no_wa" name="no_wa" type="text" value="{{ old('no_wa', $user->no_wa) }}" required placeholder="08123456789" class="{{ $field }} mt-1">
        <x-input-error class="mt-2" :messages="$errors->get('no_wa')" />
        <p class="mt-1 text-xs text-stone-500">Dipakai untuk tombol WhatsApp di halaman bounty.</p>
    </div>

    <div class="flex items-center gap-4 pt-2">
        <x-primary-button>Simpan</x-primary-button>
        @if (session('status') === 'profile-updated')
            <p class="text-sm font-medium text-teal-700">Perubahan tersimpan.</p>
        @endif
    </div>
</form>