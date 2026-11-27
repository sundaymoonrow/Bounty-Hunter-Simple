<x-app-layout>
    @php
        $user = auth()->user();
        $inisial = strtoupper(mb_substr($user->name, 0, 1));
    @endphp

    <div class="mx-auto max-w-3xl space-y-6 px-6 py-8">
        <section class="kartu-hero">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white/15 font-display text-2xl font-bold ring-1 ring-white/30">{{ $inisial }}</span>
                <div class="min-w-0">
                    <p class="text-sm font-semibold uppercase tracking-wider text-teal-100">Profil saya</p>
                    <h1 class="truncate font-display text-3xl font-bold leading-tight">{{ $user->name }}</h1>
                    <p class="truncate text-teal-50/90">{{ $user->email }}</p>
                </div>
            </div>
        </section>

        <section class="kartu">
            @include('profile.partials.update-profile-information-form')
        </section>

        <section class="kartu">
            @include('profile.partials.update-password-form')
        </section>

        <section class="kartu border border-red-200 ring-0">
            @include('profile.partials.delete-user-form')
        </section>
    </div>
</x-app-layout>