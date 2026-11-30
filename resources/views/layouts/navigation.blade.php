@php
    $saya = auth()->user();
    $tautan = fn (bool $aktif) => 'inline-flex h-16 items-center border-b-2 text-sm font-medium transition '
        .($aktif ? 'border-teal-700 font-semibold text-teal-700' : 'border-transparent text-stone-600 hover:text-stone-900');
    $tabBawah = fn (bool $aktif) => 'flex h-16 flex-col items-center justify-center gap-0.5 text-[11px] font-medium '
        .($aktif ? 'text-teal-700 font-semibold' : 'text-stone-500');
    $notifAdmin = $notif['persetujuan'] + $notif['sengketa'];
@endphp

<header class="sticky top-0 z-40 border-b border-stone-200 bg-white/95 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-3 px-4 sm:gap-6 sm:px-6">
        <x-logo :href="route('bounties.index')" />

        <nav class="hidden items-center gap-7 md:flex">
            <a href="{{ route('bounties.index') }}" class="{{ $tautan(request()->routeIs('bounties.*')) }}">Beranda</a>

            <a href="{{ route('dashboard') }}" class="{{ $tautan(request()->routeIs('dashboard')) }}">
                Dashboard saya
                <x-badge :jumlah="$notif['tawaran']" />
            </a>

            @if ($saya->role === 'admin')
                <x-dropdown align="left" width="w-56">
                    <x-slot name="trigger">
                        <button class="{{ $tautan(request()->routeIs('admin.*')) }} gap-1.5 focus:outline-none">
                            Admin
                            <x-badge :jumlah="$notifAdmin" />
                            <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <a href="{{ route('admin.sengketa') }}" class="flex items-center justify-between px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-100">
                            Sengketa <x-badge :jumlah="$notif['sengketa']" class="ms-0" />
                        </a>
                        <a href="{{ route('admin.pengguna') }}" class="flex items-center justify-between px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-100">Kelola pengguna</a>
                        <a href="{{ route('admin.laporan') }}" class="flex items-center justify-between px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-100">Laporan</a>
                        <a href="{{ route('admin.users') }}" class="flex items-center justify-between px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-100">
                            Persetujuan akun <x-badge :jumlah="$notif['persetujuan']" class="ms-0" />
                        </a>
                    </x-slot>
                </x-dropdown>
            @endif
        </nav>

        <div class="flex items-center gap-2 sm:gap-3">
            <a href="{{ route('notifikasi.index') }}" class="relative hidden rounded-full p-2 text-stone-600 hover:bg-stone-100 md:inline-flex" aria-label="Notifikasi">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0" /></svg>
                <x-badge :jumlah="$notif['pesan']" class="absolute -right-1 -top-1" />
            </a>

            <a href="{{ route('bounties.create') }}" class="hidden rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-800 md:inline-flex">+ Pasang bounty</a>
            <a href="{{ route('bounties.create') }}" class="rounded-lg bg-teal-700 px-3 py-2 text-xs font-semibold text-white md:hidden">+ Pasang</a>

            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="flex items-center rounded-full focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2" aria-label="Menu akun">
                        <x-avatar :nama="$saya->name" />
                    </button>
                </x-slot>

                <x-slot name="content">
                    <div class="border-b border-stone-100 px-4 py-3">
                        <p class="text-sm font-semibold text-stone-800">{{ $saya->name }}</p>
                        <p class="text-xs text-stone-500">{{ $saya->email }}</p>
                    </div>

                    @if ($saya->role === 'admin')
                        <div class="border-b border-stone-100 py-1 md:hidden">
                            <a href="{{ route('admin.sengketa') }}" class="flex items-center justify-between px-4 py-2 text-sm text-stone-700 hover:bg-stone-100">
                                Sengketa <x-badge :jumlah="$notif['sengketa']" class="ms-0" />
                            </a>
                            <a href="{{ route('admin.pengguna') }}" class="flex items-center justify-between px-4 py-2 text-sm text-stone-700 hover:bg-stone-100">Kelola pengguna</a>
                            <a href="{{ route('admin.laporan') }}" class="flex items-center justify-between px-4 py-2 text-sm text-stone-700 hover:bg-stone-100">Laporan</a>
                            <a href="{{ route('admin.users') }}" class="flex items-center justify-between px-4 py-2 text-sm text-stone-700 hover:bg-stone-100">
                                Persetujuan akun <x-badge :jumlah="$notif['persetujuan']" class="ms-0" />
                            </a>
                        </div>
                    @endif

                    <x-dropdown-link :href="route('cara-kerja')">Cara kerja</x-dropdown-link>
                    <x-dropdown-link :href="route('profile.edit')">Profil</x-dropdown-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                            Keluar
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</header>

<nav class="fixed inset-x-0 bottom-0 z-40 grid border-t border-stone-200 bg-white/95 pb-[env(safe-area-inset-bottom)] backdrop-blur md:hidden {{ $saya->role === 'admin' ? 'grid-cols-5' : 'grid-cols-4' }}" aria-label="Navigasi utama">
    <a href="{{ route('bounties.index') }}" class="{{ $tabBawah(request()->routeIs('bounties.*')) }}">Beranda</a>

    <a href="{{ route('dashboard') }}" class="{{ $tabBawah(request()->routeIs('dashboard')) }}">
        <span class="inline-flex items-center">Dashboard <x-badge :jumlah="$notif['tawaran']" /></span>
    </a>

    @if ($saya->role === 'admin')
        <a href="{{ route('admin.sengketa') }}" class="{{ $tabBawah(request()->routeIs('admin.*')) }}">
            <span class="inline-flex items-center">Admin <x-badge :jumlah="$notifAdmin" /></span>
        </a>
    @endif

    <a href="{{ route('notifikasi.index') }}" class="{{ $tabBawah(request()->routeIs('notifikasi.*')) }}">
        <span class="inline-flex items-center">Notifikasi <x-badge :jumlah="$notif['pesan']" /></span>
    </a>

    <a href="{{ route('profile.edit') }}" class="{{ $tabBawah(request()->routeIs('profile.*')) }}">Profil</a>
</nav>