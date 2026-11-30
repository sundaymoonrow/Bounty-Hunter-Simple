<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Sayembara</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600|poppins:600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-cream bg-papan font-sans text-ink antialiased">
        <header class="mx-auto flex max-w-6xl items-center justify-between px-6 py-5">
            <x-logo href="/" />

            <nav class="flex items-center gap-2 text-sm font-medium">
                <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-stone-700 hover:text-stone-900">Masuk</a>
                <a href="{{ route('register') }}" class="rounded-xl bg-teal-700 px-4 py-2.5 font-semibold text-white shadow-sm hover:bg-teal-800">Daftar</a>
            </nav>
        </header>

        <main>
            <section class="bg-gradient-to-br from-teal-800 to-teal-700 text-white">
                <div class="mx-auto max-w-6xl px-6 py-20 md:py-24">
                    <h1 class="max-w-2xl font-display text-4xl font-bold leading-tight md:text-5xl">
                        Butuh bantuan? Pasang bounty, biarkan teman sekolah menawar.
                    </h1>
                    <p class="mt-5 max-w-xl text-teal-50/90">
                        Desain poster, edit video, foto acara. Bayar langsung setelah hasil diterima dengan kode OTP.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('register') }}" class="rounded-xl bg-amber-400 px-5 py-3 text-sm font-semibold text-stone-900 hover:bg-amber-300">Daftar sekarang</a>
                        <a href="{{ route('login') }}" class="rounded-xl border border-white/60 px-5 py-3 text-sm font-semibold hover:bg-white/10">Sudah punya akun? Masuk</a>
                    </div>
                </div>
            </section>

            <section class="mx-auto max-w-6xl px-6 py-16">
                <h2 class="font-display text-2xl font-bold">Cara kerjanya</h2>

                <ol class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-3">
                    <li class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
                        <span class="font-display text-sm font-semibold text-teal-700">01</span>
                        <h3 class="mt-2 font-display text-lg font-semibold">Pasang bounty</h3>
                        <p class="mt-2 text-sm leading-relaxed text-stone-600">Tulis pekerjaan, kategori, budget maksimal, dan tenggatnya.</p>
                    </li>
                    <li class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
                        <span class="font-display text-sm font-semibold text-teal-700">02</span>
                        <h3 class="mt-2 font-display text-lg font-semibold">Pilih penawar</h3>
                        <p class="mt-2 text-sm leading-relaxed text-stone-600">Teman sekolah menawar dengan harga dan waktu pengerjaan. Kamu yang memilih.</p>
                    </li>
                    <li class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
                        <span class="font-display text-sm font-semibold text-teal-700">03</span>
                        <h3 class="mt-2 font-display text-lg font-semibold">Bayar dengan OTP</h3>
                        <p class="mt-2 text-sm leading-relaxed text-stone-600">Setelah hasil diterima, pengerja memasukkan kode OTP dan bounty selesai.</p>
                    </li>
                </ol>
            </section>
        </main>
    </body>
</html>