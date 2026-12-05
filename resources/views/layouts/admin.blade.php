<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Tabi') }} — Admin</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-mist text-ink">
        <div class="min-h-screen">
            <livewire:layout.admin-navigation />

            @if (isset($header))
                <header class="bg-white border-b border-line">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            @if (config('project.portal.url'))
                <div class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                    <p class="rounded-lg border border-amber-300 bg-amber-50 px-5 py-4 text-sm text-amber-900">
                        Sav sadržaj javne stranice uređuje se u <a href="{{ config('project.portal.url') }}" class="font-semibold underline">portalu</a>. Izmjene ovdje ne prikazuju se na javnoj stranici.
                    </p>
                </div>
            @endif

            <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                {{ $slot }}
            </main>
        </div>

        @stack('scripts')
    </body>
</html>
