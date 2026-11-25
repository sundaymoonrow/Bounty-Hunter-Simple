<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Menunggu persetujuan</h2>
    </x-slot>

    <div class="mx-auto max-w-2xl px-6 py-12">
        <div class="rounded-2xl bg-white p-8 text-center shadow-sm">
            <p class="text-lg font-semibold text-gray-800">Akunmu sedang menunggu persetujuan admin.</p>
            <p class="mt-2 text-gray-600">Setelah disetujui, kamu bisa membuat dan menawar bounty.</p>

            <form method="POST" action="{{ route('logout') }}" class="mt-6">
                @csrf
                <button type="submit" class="text-sm text-red-600 underline">Keluar</button>
            </form>
        </div>
    </div>
</x-app-layout>