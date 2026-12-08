@props(['share' => null])
@php
    // Odjeljci bez sadržaja ne prikazuju se, pa ni u izborniku.
    $navigation = array_filter([
        'Stanovi' => '#stanovi',
        'Projekt' => filled(config('project.story.title')) ? '#projekt' : null,
        'Galerija' => config('project.gallery') ? '#galerija' : null,
        'Gradnja' => config('project.specs') ? '#gradnja' : null,
        'Lokacija' => '#lokacija',
    ]);
    $brand = config('project.brand');
@endphp
<!DOCTYPE html>
<html lang="hr" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('project.meta_title') }}</title>
        <meta name="description" content="{{ config('project.meta_description') }}">
        <link rel="canonical" href="{{ route('home') }}">
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $share['title'] ?? config('project.name') }}">
        <meta property="og:description" content="{{ $share['description'] ?? config('project.meta_description') }}">
        <meta property="og:image" content="{{ $share['image'] ?? asset(config('project.hero.image')) }}">
        @if ($share)
            <meta property="og:url" content="{{ $share['url'] }}">
            <meta property="og:image:width" content="1200">
            <meta property="og:image:height" content="630">
            <meta name="twitter:card" content="summary_large_image">
        @endif
        <meta name="theme-color" content="#F4EEE5">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=fraunces:300,400,500,300i,400i|manrope:400,500,600,700|jetbrains-mono:400,500&display=swap" rel="stylesheet" />
        <link rel="preload" as="image" href="{{ asset(config('project.hero.image')) }}">

        @vite(['resources/css/app.css', 'resources/js/project.js'])
    </head>
    <body class="bg-cream font-body text-soot antialiased selection:bg-clay selection:text-cream">
        <header data-site-header class="fixed inset-x-0 top-0 z-40 transition duration-500">
            <div class="mx-auto flex h-[72px] max-w-[1440px] items-center justify-between px-5 sm:px-8 lg:px-12">
                <a href="#top" class="group flex items-baseline gap-3" aria-label="{{ config('project.name') }} — na vrh">
                    <span class="font-display text-[22px] font-normal leading-none tracking-tight">{{ $brand['name'] }}</span>
                    <span class="font-mono text-[11px] tracking-[0.2em] text-clay">{{ $brand['mark'] }}</span>
                </a>

                <nav class="hidden items-center gap-9 lg:flex" aria-label="Glavna navigacija">
                    @foreach ($navigation as $label => $href)
                        <a href="{{ $href }}" class="eyebrow text-soot/70 transition hover:text-clay">{{ $label }}</a>
                    @endforeach
                    <a href="#kontakt" class="pl-btn bg-soot py-2.5 text-cream hover:bg-clay">Pošalji upit</a>
                </nav>

                <button type="button" data-menu-toggle class="flex h-10 w-10 items-center justify-center lg:hidden" aria-label="Izbornik" aria-expanded="false">
                    <svg viewBox="0 0 24 24" fill="none" class="h-6 w-6"><path d="M4 8h16M4 16h16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                </button>
            </div>

            <div data-menu class="hidden border-t border-soot/10 bg-cream px-5 pb-8 pt-4 lg:hidden">
                @foreach ([...$navigation, 'Kontakt' => '#kontakt'] as $label => $href)
                    <a href="{{ $href }}" class="block border-b border-soot/10 py-4 font-display text-2xl font-light">{{ $label }}</a>
                @endforeach
            </div>
        </header>

        <main>
            {{ $slot }}
        </main>

        <footer class="bg-soot-900 text-cream/70">
            <div class="mx-auto grid max-w-[1440px] gap-12 px-5 py-16 sm:px-8 md:grid-cols-2 lg:grid-cols-12 lg:gap-8 lg:px-12">
                <div class="md:col-span-2 lg:col-span-4">
                    <p class="flex items-baseline gap-3 text-cream">
                        <span class="font-display text-3xl font-light">{{ $brand['name'] }}</span>
                        <span class="font-mono text-xs tracking-[0.2em] text-clay-light">{{ $brand['mark'] }}</span>
                    </p>
                    <p class="mt-5 max-w-sm text-sm leading-relaxed">{{ config('project.footer.tagline') }}</p>
                </div>
                <div class="lg:col-span-3">
                    <p class="eyebrow text-cream/40">Adresa</p>
                    <p class="mt-4 text-sm leading-relaxed text-cream">{{ config('project.address') }}</p>
                    @if (config('project.contact.phone') || config('project.contact.email'))
                        <p class="eyebrow mt-8 text-cream/40">Prodaja</p>
                        @if (config('project.contact.phone'))
                            <a href="tel:{{ preg_replace('/\s+/', '', config('project.contact.phone')) }}" class="mt-4 block text-sm text-cream hover:text-clay-light">{{ config('project.contact.phone') }}</a>
                        @endif
                        @if (config('project.contact.email'))
                            <a href="mailto:{{ config('project.contact.email') }}" class="mt-1 block text-sm text-cream hover:text-clay-light">{{ config('project.contact.email') }}</a>
                        @endif
                    @endif
                </div>
                @if (config('project.investor.name'))
                    <div class="lg:col-span-2">
                        <p class="eyebrow text-cream/40">Investira</p>
                        <a @if (config('project.investor.url')) href="{{ config('project.investor.url') }}" target="_blank" rel="noopener" @endif class="mt-4 block text-sm text-cream hover:text-clay-light"><span class="uppercase">{{ config('project.investor.name') }}</span>@if (config('project.investor.city')), {{ config('project.investor.city') }}@endif</a>
                    </div>
                @endif
                @if (config('project.architect.name'))
                    <div class="lg:col-span-3">
                        <p class="eyebrow text-cream/40">Potpisuje arhitektonski ured</p>
                        <a @if (config('project.architect.url')) href="{{ config('project.architect.url') }}" target="_blank" rel="noopener" @endif class="mt-4 block text-sm text-cream hover:text-clay-light"><span class="uppercase">{{ config('project.architect.name') }}</span>@if (config('project.architect.city')), {{ config('project.architect.city') }}@endif</a>
                    </div>
                @endif
            </div>
            <div class="border-t border-cream/10">
                <div class="mx-auto flex max-w-[1440px] flex-wrap items-center justify-between gap-4 px-5 py-6 font-mono text-[10px] uppercase tracking-[0.18em] text-cream/40 sm:px-8 lg:px-12">
                    <span>© {{ now()->year }} {{ config('project.name') }}</span>
                    <span>{{ config('project.footer.disclaimer') }}</span>
                    <a href="{{ route('login') }}" class="transition hover:text-cream">Prijava</a>
                </div>
            </div>
        </footer>
    </body>
</html>
