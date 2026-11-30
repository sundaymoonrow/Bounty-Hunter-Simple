<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sayembara') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600|poppins:600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-cream bg-papan font-sans text-ink antialiased">
        <div class="min-h-screen">
            @include('layouts.navigation')

            @isset($header)
                <div class="mx-auto max-w-6xl px-6 pt-8">
                    {{ $header }}
                </div>
            @endisset

            <main class="pb-28 md:pb-12">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>