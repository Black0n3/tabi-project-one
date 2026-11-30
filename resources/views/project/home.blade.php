@php
    $hero = config('project.hero');
    $story = config('project.story');
    $gallery = collect(config('project.gallery'))->map(fn ($g) => ['src' => asset($g['file']), 'caption' => $g['caption']])->values();
    $specs = config('project.specs');
    $location = config('project.location');
    $levelImages = ['images/projekt/vis-vrt.webp', 'images/projekt/vis-stubiste.webp', 'images/projekt/vis-terase.webp'];
    $levelLines = [
        'Terasa i privatno dvorište, izlaz ravno iz dnevnog boravka.',
        'Lođa, terasa i vrtna terasa — vanjskim stubištem silazi se u dvorište.',
        'Natkrivena lođa prema ulici i terasa iznad krošanja.',
    ];
    $fmt = fn ($n) => number_format((float) $n, 2, ',', '.');
@endphp

<x-layouts.project>
    {{-- ============================================================
         HERO — "11 · 13": render se otkriva kroz brojeve, pa kroz točku
         ============================================================ --}}
    <section id="top" data-hero class="relative h-[230vh] motion-reduce:h-screen">
        <div class="sticky top-0 h-screen overflow-hidden bg-cream">
            <img src="{{ asset($hero['image']) }}" alt="Plješevička 11 i 13 — pogled s ulice" data-hero-image
                class="absolute inset-0 h-full w-full object-cover" style="transform: scale(1.12)">

            <div data-hero-scrim class="absolute inset-0 bg-gradient-to-t from-soot-900/85 via-soot-900/30 to-soot-900/10 opacity-0"></div>

            {{-- Maska: krem ploha s izrezanim "11 ● 13" --}}
            <div data-hero-mask class="absolute inset-0 origin-center will-change-transform motion-reduce:hidden">
                <svg data-hero-svg class="h-full w-full" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid meet" aria-hidden="true">
                    <defs>
                        <mask id="hero-cutout" maskUnits="userSpaceOnUse" x="-6000" y="-6000" width="13600" height="12900">
                            <rect x="-6000" y="-6000" width="13600" height="12900" fill="#fff" />
                            <text data-hero-a x="700" y="455" text-anchor="end" dominant-baseline="central" font-family="Fraunces, serif" font-weight="500" font-size="470" letter-spacing="-18">11</text>
                            <circle data-hero-dot cx="800" cy="470" r="62" fill="#000" />
                            <text data-hero-b x="902" y="455" text-anchor="start" dominant-baseline="central" font-family="Fraunces, serif" font-weight="500" font-size="470" letter-spacing="-18">13</text>
                        </mask>
                    </defs>
                    <rect x="-6000" y="-6000" width="13600" height="12900" fill="#F4EEE5" mask="url(#hero-cutout)" />
                </svg>
            </div>

            {{-- Početni natpisi (na kremi) --}}
            <div data-hero-intro class="pointer-events-none absolute inset-x-0 bottom-0 motion-reduce:hidden">
                <div class="mx-auto flex max-w-[1440px] items-end justify-between gap-6 px-5 pb-8 sm:px-8 lg:px-12">
                    <p class="eyebrow text-soot/70">{{ $hero['eyebrow'] }}</p>
                    <p class="eyebrow hidden text-soot/70 sm:block">Obiteljske zgrade · 6 stanova</p>
                    <p class="eyebrow flex items-center gap-2 text-soot/70">Skrolajte <span class="inline-block h-6 w-px animate-pulse bg-soot/50"></span></p>
                </div>
            </div>

            {{-- Završni naslov (na renderu) --}}
            <div data-hero-final class="absolute inset-0 flex items-end opacity-0 motion-reduce:opacity-100">
                <div class="mx-auto w-full max-w-[1440px] px-5 pb-14 sm:px-8 sm:pb-20 lg:px-12">
                    <p class="eyebrow text-cream/80">{{ $hero['eyebrow'] }}</p>
                    <h1 class="mt-5 font-display text-[13vw] font-light leading-[0.92] tracking-tight text-cream sm:text-7xl lg:text-[7.5rem]">
                        {{ $hero['title'][0] }}<br><em class="font-light italic text-clay-soft">{{ $hero['title'][1] }}</em>
                    </h1>
                    <div class="mt-8 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                        <p class="max-w-md text-[15px] leading-relaxed text-cream/85">{{ $hero['lead'] }}</p>
                        <div class="flex gap-3">
                            <a href="#stanovi" class="pl-btn bg-cream text-soot hover:bg-clay hover:text-cream">Odaberite stan</a>
                            <a href="#galerija" class="pl-btn border border-cream/40 text-cream hover:border-cream">Galerija</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         PRIČA
         ============================================================ --}}
    <section id="projekt" class="relative bg-cream">
        <div class="mx-auto max-w-[1440px] px-5 py-24 sm:px-8 sm:py-32 lg:px-12">
            <div class="grid gap-12 lg:grid-cols-12">
                <div class="lg:col-span-7" data-reveal>
                    <p class="eyebrow text-clay">01 — {{ $story['eyebrow'] }}</p>
                    <h2 class="mt-6 font-display text-4xl font-light leading-[1.05] tracking-tight text-balance sm:text-6xl">{{ $story['title'] }}</h2>
                </div>
                <div class="space-y-5 text-[16px] leading-[1.8] text-soot-600 lg:col-span-4 lg:col-start-9 lg:pt-14" data-reveal style="--reveal-delay:150ms">
                    @foreach ($story['paragraphs'] as $p)
                        <p>{{ $p }}</p>
                    @endforeach
                </div>
            </div>

            <dl class="mt-20 grid grid-cols-2 border-t border-soot/15 lg:grid-cols-4">
                @foreach (config('project.facts') as $i => $fact)
                    <div class="flex flex-col border-b border-soot/15 py-8 pr-6 lg:border-b-0 {{ $i > 0 ? 'lg:border-l lg:pl-8' : '' }} {{ $i % 2 === 1 ? 'border-l pl-6 lg:pl-8' : '' }}" data-reveal style="--reveal-delay: {{ $i * 90 }}ms">
                        <dt class="order-2 eyebrow mt-3 text-soot/60">{{ $fact['label'] }}</dt>
                        <dd class="font-display text-5xl font-light tracking-tight text-clay sm:text-6xl">{{ $fact['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <figure class="relative mx-auto max-w-[1440px] px-5 pb-24 sm:px-8 sm:pb-32 lg:px-12" data-reveal>
            <div class="relative aspect-[16/9] overflow-hidden bg-sand">
                <img src="{{ asset($story['image']) }}" alt="{{ $story['image_caption'] }}" loading="lazy" data-parallax class="absolute inset-0 h-[115%] w-full object-cover">
            </div>
            <figcaption class="eyebrow mt-4 flex justify-between text-soot/50"><span>{{ $story['image_caption'] }}</span><span>Vizualizacija</span></figcaption>
        </figure>
    </section>

    {{-- ============================================================
         ETAŽE — tri načina života
         ============================================================ --}}
    @if ($levels->isNotEmpty())
        <section class="bg-clay text-cream">
            <div class="mx-auto max-w-[1440px] px-5 py-24 sm:px-8 sm:py-28 lg:px-12">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between" data-reveal>
                    <div>
                        <p class="eyebrow text-cream/70">02 — Etaže</p>
                        <h2 class="mt-6 max-w-3xl font-display text-4xl font-light leading-[1.05] tracking-tight text-balance sm:text-6xl">Svaki stan ima svoj komad <em class="italic">neba.</em></h2>
                    </div>
                    <p class="max-w-sm text-[15px] leading-relaxed text-cream/80">Jedan stan po etaži, u svakoj zgradi. Odaberite etažu i pogledajte stanove.</p>
                </div>

                <div class="mt-16 grid gap-px bg-cream/20 md:grid-cols-3">
                    @foreach ($levels as $i => $level)
                        <button type="button" class="group relative bg-clay text-left" data-reveal style="--reveal-delay: {{ $i * 120 }}ms"
                            onclick="window.dispatchEvent(new CustomEvent('explorer-filter', { detail: { floor: {{ $level['order'] }} } })); document.getElementById('stanovi').scrollIntoView({ behavior: 'smooth' })">
                            <div class="relative aspect-[4/3] overflow-hidden">
                                <img src="{{ asset($levelImages[$i] ?? $levelImages[0]) }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition duration-[1.2s] ease-out group-hover:scale-105">
                                <div class="absolute inset-0 bg-clay-dark/25 mix-blend-multiply"></div>
                                <span class="absolute left-5 top-5 font-display text-7xl font-light leading-none text-cream drop-shadow">{{ $level['order'] === 0 ? 'P' : $level['order'] }}</span>
                            </div>
                            <div class="p-6 sm:p-8">
                                <p class="eyebrow text-cream/70">{{ $level['label'] }} · {{ $level['count'] }} {{ $level['count'] === 1 ? 'stan' : 'stana' }}</p>
                                <p class="mt-3 font-display text-3xl font-light">{{ $level['roomLabel'] }}</p>
                                <p class="mt-1 text-sm text-cream/80">
                                    {{ is_array($level['area']) ? $fmt($level['area'][0]).' – '.$fmt($level['area'][1]) : $fmt($level['area']) }} m²
                                    @if ($level['outdoor'] > 0) · + {{ $fmt($level['outdoor']) }} m² vani @endif
                                </p>
                                <p class="mt-5 text-[14px] leading-relaxed text-cream/85">{{ $levelLines[$i] ?? '' }}</p>
                                <span class="eyebrow mt-6 inline-flex items-center gap-2 border-b border-cream/40 pb-1 transition group-hover:border-cream">Pogledaj stanove →</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============================================================
         STANOVI — fasada / popis, filteri, detalj stana
         ============================================================ --}}
    <section id="stanovi" class="scroll-mt-[72px] bg-soot text-cream"
        x-data="explorer({ units: @js($units), facades: @js($facades) })"
        @explorer-filter.window="applyExternal($event.detail)"
        @keydown.escape.window="close()">
        <div class="mx-auto max-w-[1440px] px-5 py-24 sm:px-8 sm:py-28 lg:px-12">
            <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                <div data-reveal>
                    <p class="eyebrow text-clay-light">03 — Stanovi</p>
                    <h2 class="mt-6 font-display text-5xl font-light tracking-tight sm:text-7xl">Odaberite stan</h2>
                </div>
                <div class="flex flex-wrap items-center gap-x-8 gap-y-3" data-reveal>
                    <p class="eyebrow flex items-center gap-2 text-cream/70"><span class="h-2 w-2 rounded-full bg-leaf-light"></span>{{ $counts['dostupno'] }} dostupno</p>
                    <p class="eyebrow flex items-center gap-2 text-cream/70"><span class="h-2 w-2 rounded-full bg-ochre"></span>{{ $counts['rezervirano'] }} rezervirano</p>
                    <p class="eyebrow flex items-center gap-2 text-cream/70"><span class="h-2 w-2 rounded-full bg-cream/30"></span>{{ $counts['prodano'] }} prodano</p>
                </div>
            </div>

            <div class="mt-14 grid gap-8 lg:grid-cols-12">
                {{-- Filteri --}}
                <aside class="lg:col-span-3">
                    <button type="button" class="pl-btn w-full justify-between border border-cream/20 text-cream lg:hidden" @click="filtersOpen = !filtersOpen">
                        <span>Filteri <span x-show="activeFilterCount" x-text="'(' + activeFilterCount + ')'"></span></span>
                        <svg viewBox="0 0 20 20" fill="none" class="h-4 w-4 transition" :class="filtersOpen && 'rotate-180'"><path d="M5 8l5 5 5-5" stroke="currentColor" stroke-width="1.6"/></svg>
                    </button>

                    <div class="mt-3 bg-gradient-to-b from-clay to-clay-dark p-7 lg:sticky lg:top-24 lg:mt-0 lg:block" :class="filtersOpen ? 'block' : 'hidden'">
                        <fieldset>
                            <legend class="eyebrow text-cream/70">Zgrada</legend>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <button type="button" class="pl-chip" :class="chip(filters.building === '')" @click="filters.building = ''">Sve</button>
                                <template x-for="b in buildingOptions" :key="b.id">
                                    <button type="button" class="pl-chip" :class="chip(filters.building === b.id)" @click="filters.building = b.id" x-text="b.short"></button>
                                </template>
                            </div>
                        </fieldset>

                        <fieldset class="mt-7">
                            <legend class="eyebrow text-cream/70">Etaža</legend>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <button type="button" class="pl-chip" :class="chip(filters.floor === '')" @click="filters.floor = ''">Sve</button>
                                <template x-for="f in floorOptions" :key="f.order">
                                    <button type="button" class="pl-chip" :class="chip(filters.floor === f.order)" @click="filters.floor = f.order" x-text="f.short" :title="f.label"></button>
                                </template>
                            </div>
                        </fieldset>

                        <fieldset class="mt-7">
                            <legend class="eyebrow text-cream/70">Broj soba</legend>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <template x-for="r in roomOptions" :key="r">
                                    <button type="button" class="pl-chip" :class="chip(filters.rooms.includes(r))" @click="toggle(filters.rooms, r)" x-text="r"></button>
                                </template>
                            </div>
                        </fieldset>

                        <fieldset class="mt-7">
                            <legend class="eyebrow flex w-full justify-between text-cream/70">
                                <span>Površina</span>
                                <span class="text-cream" x-text="filters.areaMin + ' – ' + filters.areaMax + ' m²'"></span>
                            </legend>
                            <div class="relative mt-5 h-5">
                                <div class="absolute inset-x-0 top-1/2 h-px -translate-y-1/2 bg-cream/30"></div>
                                <div class="absolute top-1/2 h-0.5 -translate-y-1/2 bg-cream" :style="`left:${pct(filters.areaMin)}%; right:${100 - pct(filters.areaMax)}%`"></div>
                                <input type="range" class="range-dual absolute inset-0 w-full" :min="areaBounds[0]" :max="areaBounds[1]" step="1" x-model.number="filters.areaMin" @input="if (filters.areaMin > filters.areaMax) filters.areaMin = filters.areaMax" aria-label="Najmanja površina">
                                <input type="range" class="range-dual absolute inset-0 w-full" :min="areaBounds[0]" :max="areaBounds[1]" step="1" x-model.number="filters.areaMax" @input="if (filters.areaMax < filters.areaMin) filters.areaMax = filters.areaMin" aria-label="Najveća površina">
                            </div>
                        </fieldset>

                        <fieldset class="mt-7">
                            <legend class="eyebrow text-cream/70">Raspoloživost</legend>
                            <div class="mt-3 space-y-2.5">
                                <template x-for="s in statusOptions" :key="s.value">
                                    <label class="flex cursor-pointer items-center gap-3 font-mono text-[12px] uppercase tracking-[0.14em]">
                                        <input type="checkbox" class="h-4 w-4 rounded-full border-cream/50 bg-transparent text-cream focus:ring-cream/50 focus:ring-offset-0" :value="s.value" x-model="filters.status">
                                        <span x-text="s.label"></span>
                                        <span class="ml-auto text-cream/60" x-text="units.filter(u => u.status === s.value).length"></span>
                                    </label>
                                </template>
                            </div>
                        </fieldset>

                        <button type="button" class="pl-btn mt-8 w-full border border-cream/40 text-cream hover:bg-cream hover:text-clay-dark" @click="reset()" x-show="activeFilterCount" x-transition.opacity>Poništi sve filtere</button>
                    </div>
                </aside>

                {{-- Rezultati --}}
                <div class="lg:col-span-9">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-cream/10 pb-5">
                        <p class="eyebrow text-cream/60">
                            Prikazano <span class="text-cream" x-text="filtered.length"></span> od <span x-text="units.length"></span> stanova
                        </p>
                        <div class="inline-flex rounded-full border border-cream/15 p-1" role="tablist" aria-label="Prikaz">
                            <button type="button" role="tab" class="rounded-full px-4 py-2 font-mono text-[11px] uppercase tracking-[0.16em] transition" :class="view === 'fasada' ? 'bg-cream text-soot' : 'text-cream/70 hover:text-cream'" :aria-selected="view === 'fasada'" @click="view = 'fasada'">Fasada</button>
                            <button type="button" role="tab" class="rounded-full px-4 py-2 font-mono text-[11px] uppercase tracking-[0.16em] transition" :class="view === 'lista' ? 'bg-cream text-soot' : 'text-cream/70 hover:text-cream'" :aria-selected="view === 'lista'" @click="view = 'lista'">Popis</button>
                        </div>
                    </div>

                    {{-- Fasada --}}
                    <div x-show="view === 'fasada'" class="pt-8">
                        <div class="grid gap-8 xl:grid-cols-[1fr_15rem]">
                            <div>
                                <div class="grid grid-cols-2 bg-sand" @mouseleave="hover = null">
                                    <template x-for="facade in facades" :key="facade.id">
                                        <div class="relative">
                                            <img :src="facade.image" :alt="facade.name" class="block w-full select-none" draggable="false">
                                            {{-- Alpine x-for ne radi unutar <svg>, pa svaka zona dobiva svoj sloj --}}
                                            <template x-for="fl in facade.floors" :key="fl.id">
                                                <svg class="pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                                                    <polygon :points="toPoints(fl.points)" vector-effect="non-scaling-stroke"
                                                        class="pointer-events-auto cursor-pointer outline-none transition-all duration-300"
                                                        :fill="floorFill(fl)" :stroke="floorStroke(fl)" stroke-width="1.5"
                                                        @mouseenter="hover = fl.units[0]" @focus="hover = fl.units[0]" @click="open(fl.units[0])"
                                                        tabindex="0" role="button" :aria-label="'Stan ' + fl.units.join(', ') + ', ' + fl.label"
                                                        @keydown.enter="open(fl.units[0])"></polygon>
                                                </svg>
                                            </template>
                                            <template x-for="fl in facade.floors" :key="'l' + fl.id">
                                                <span class="pointer-events-none absolute -translate-x-1/2 -translate-y-1/2 rounded-full px-2.5 py-1 font-mono text-[10px] uppercase tracking-[0.14em] shadow transition"
                                                    :class="labelClass(fl)" :style="`left:${centroid(fl.points)[0]}%; top:${centroid(fl.points)[1]}%`">
                                                    <span class="mr-1 inline-block h-1.5 w-1.5 rounded-full align-middle" :class="dotClass(unit(fl.units[0])?.status)"></span>
                                                    <span x-text="fl.units.join(' · ')"></span>
                                                </span>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                                <div class="grid grid-cols-2">
                                    <template x-for="facade in facades" :key="'n' + facade.id">
                                        <p class="eyebrow border-t border-cream/10 pt-3 text-cream/60" x-text="facade.name"></p>
                                    </template>
                                </div>

                                <div class="mt-6 flex min-h-[64px] items-center justify-between gap-4 border border-cream/10 px-5 py-4">
                                    <template x-if="hoverUnit">
                                        <div class="flex w-full flex-wrap items-center justify-between gap-3">
                                            <p class="text-sm">
                                                <span class="font-display text-xl" x-text="'Stan ' + hoverUnit.code"></span>
                                                <span class="ml-2 text-cream/60" x-text="hoverUnit.floor + ' · ' + (hoverUnit.roomLabel || '') + ' · ' + area(hoverUnit.area) + ' m²'"></span>
                                            </p>
                                            <p class="eyebrow flex items-center gap-2"><span class="h-2 w-2 rounded-full" :class="dotClass(hoverUnit.status)"></span><span x-text="hoverUnit.statusLabel"></span></p>
                                        </div>
                                    </template>
                                    <p x-show="!hoverUnit" class="eyebrow text-cream/50">Prijeđite mišem preko etaže ili je dodirnite za detalje stana</p>
                                </div>
                            </div>

                            {{-- Popis etaža uz fasadu --}}
                            <div class="hidden xl:block">
                                <template x-for="f in [...floorOptions].reverse()" :key="'row' + f.order">
                                    <div class="border-b border-cream/10 py-4">
                                        <p class="eyebrow text-cream/50" x-text="f.label"></p>
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            <template x-for="u in units.filter(u => u.floorOrder === f.order)" :key="'b' + u.code">
                                                <button type="button" class="pl-chip gap-2 border-cream/15 text-cream hover:border-cream" :class="matches(u) ? '' : 'opacity-30'"
                                                    @mouseenter="hover = u.code" @mouseleave="hover = null" @click="open(u.code)">
                                                    <span class="h-1.5 w-1.5 rounded-full" :class="dotClass(u.status)"></span><span x-text="u.code"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    {{-- Popis --}}
                    <div x-show="view === 'lista'" x-cloak class="pt-8">
                        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                            <template x-for="u in filtered" :key="'c' + u.code">
                                <button type="button" class="group flex flex-col bg-cream text-left text-soot transition hover:bg-cream-50" @click="open(u.code)">
                                    <div class="relative aspect-[4/3] overflow-hidden border-b border-soot/10 bg-white p-6">
                                        <img :src="u.plan" :alt="'Tlocrt stana ' + u.code" loading="lazy" class="h-full w-full object-contain transition duration-700 group-hover:scale-[1.04]">
                                    </div>
                                    <div class="flex flex-1 flex-col p-6">
                                        <p class="eyebrow flex items-center gap-2 text-soot/60"><span class="h-2 w-2 rounded-full" :class="dotClass(u.status, true)"></span><span x-text="u.statusLabel"></span></p>
                                        <p class="mt-3 font-display text-3xl font-light" x-text="u.roomLabel || 'Stan'"></p>
                                        <div class="mt-auto flex items-end justify-between gap-3 pt-6">
                                            <span class="rounded-full border border-soot/20 px-3 py-1 font-mono text-[11px] tracking-[0.14em]" x-text="u.code"></span>
                                            <span class="text-right text-sm">
                                                <span class="block font-semibold" x-text="area(u.area) + ' m²'"></span>
                                                <span class="block text-soot/50" x-show="u.outdoor" x-text="'+ ' + area(u.outdoor) + ' m² vani'"></span>
                                            </span>
                                        </div>
                                    </div>
                                </button>
                            </template>
                        </div>
                        <div x-show="!filtered.length" class="border border-cream/10 p-12 text-center">
                            <p class="font-display text-2xl font-light">Nema stanova za odabrane filtere.</p>
                            <button type="button" class="pl-btn mt-6 border border-cream/30 text-cream hover:border-cream" @click="reset()">Poništi filtere</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Detalj stana --}}
        <div x-show="active" x-cloak class="fixed inset-0 z-50 flex items-stretch justify-center bg-soot-900/80 backdrop-blur-sm sm:items-center sm:p-6"
            x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0" x-transition:leave="transition duration-200" x-transition:leave-end="opacity-0"
            @click.self="close()" role="dialog" aria-modal="true" :aria-label="active ? 'Stan ' + active.code : ''">
            <template x-if="active">
                <div class="relative flex max-h-full w-full max-w-6xl flex-col overflow-y-auto bg-cream text-soot lg:grid lg:grid-cols-[1.15fr_1fr] lg:overflow-hidden">
                    {{-- Tlocrt s prostorijama --}}
                    <div class="sticky top-0 z-10 flex items-center justify-between border-b border-soot/10 bg-cream/95 px-5 py-3 backdrop-blur lg:hidden">
                        <p class="eyebrow text-soot" x-text="'Stan ' + active.code"></p>
                        <button type="button" @click="close()" class="flex h-10 w-10 items-center justify-center rounded-full border border-soot/15" aria-label="Zatvori">
                            <svg viewBox="0 0 20 20" fill="none" class="h-5 w-5"><path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        </button>
                    </div>

                    <div class="relative bg-white p-6 sm:p-10 lg:overflow-y-auto">
                        <p class="eyebrow text-soot/50">Tlocrt · prijeđite preko prostorije</p>
                        <div class="relative mx-auto mt-4 w-fit" @mouseleave="hoverRoom = null">
                            <img :src="active.plan" :alt="'Tlocrt stana ' + active.code" class="block max-h-[58vh] w-auto lg:max-h-[72vh]">
                            <template x-for="r in active.interior.filter(r => r.points)" :key="'p' + r.id">
                                <svg class="pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                                    <polygon :points="toPoints(r.points)" vector-effect="non-scaling-stroke" stroke-width="1.5"
                                        class="pointer-events-auto cursor-pointer transition-all duration-200"
                                        :fill="hoverRoom === r.id ? 'rgba(181,80,47,.42)' : 'rgba(181,80,47,.04)'"
                                        :stroke="hoverRoom === r.id ? '#8C3A20' : 'rgba(181,80,47,.25)'"
                                        @mouseenter="hoverRoom = r.id"></polygon>
                                </svg>
                            </template>
                            <template x-for="r in active.interior.filter(r => r.points && hoverRoom === r.id)" :key="'t' + r.id">
                                <span class="pointer-events-none absolute -translate-x-1/2 -translate-y-1/2 whitespace-nowrap bg-soot px-3 py-1.5 font-mono text-[10px] uppercase tracking-[0.12em] text-cream shadow-lg"
                                    :style="`left:${centroid(r.points)[0]}%; top:${centroid(r.points)[1]}%`" x-text="r.name + (r.area ? ' · ' + area(r.area) + ' m²' : '')"></span>
                            </template>
                        </div>
                        <a :href="active.plan" target="_blank" rel="noopener" class="eyebrow mt-6 inline-flex items-center gap-2 border-b border-soot/30 pb-1 text-soot/70 hover:text-clay">Otvori tlocrt u punoj veličini ↗</a>
                    </div>

                    {{-- Podaci --}}
                    <div class="flex flex-col p-6 sm:p-10 lg:overflow-y-auto">
                        <div class="flex items-start justify-between gap-4">
                            <p class="eyebrow text-soot/60" x-text="'Stan ' + active.code + ' · ' + active.building + ' · ' + active.floor"></p>
                            <button type="button" @click="close()" class="-mr-2 -mt-2 hidden h-10 w-10 shrink-0 items-center justify-center rounded-full hover:bg-sand lg:flex" aria-label="Zatvori">
                                <svg viewBox="0 0 20 20" fill="none" class="h-5 w-5"><path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                            </button>
                        </div>
                        <h3 class="mt-3 font-display text-4xl font-light tracking-tight sm:text-5xl">
                            <span x-text="active.roomLabel || 'Stan'"></span>
                            <span class="text-clay" x-text="area(active.area) + ' m²'"></span>
                        </h3>
                        <p class="eyebrow mt-4 inline-flex items-center gap-2"><span class="h-2 w-2 rounded-full" :class="dotClass(active.status, true)"></span><span x-text="active.statusLabel"></span></p>

                        <dl class="mt-8 grid grid-cols-2 border-t border-soot/15 sm:grid-cols-3">
                            <template x-for="[label, value] in facts(active)" :key="label">
                                <div class="border-b border-soot/15 py-4 pr-3">
                                    <dt class="eyebrow text-soot/50" x-text="label"></dt>
                                    <dd class="mt-1.5 text-[15px] font-semibold" x-text="value"></dd>
                                </div>
                            </template>
                        </dl>

                        <p class="mt-6 text-[15px] leading-relaxed text-soot-600" x-show="active.description" x-text="active.description"></p>

                        <div class="mt-8">
                            <p class="eyebrow text-soot/50">Prostorije</p>
                            <ul class="mt-3 divide-y divide-soot/10 border-y border-soot/10 text-[14px]">
                                <template x-for="r in active.interior" :key="'r' + r.id">
                                    <li class="flex cursor-default justify-between gap-4 px-2 py-2.5 transition" :class="hoverRoom === r.id && 'bg-clay-soft'" @mouseenter="hoverRoom = r.id" @mouseleave="hoverRoom = null">
                                        <span x-text="r.name"></span><span class="tabular-nums text-soot/70" x-text="r.area ? area(r.area) + ' m²' : '—'"></span>
                                    </li>
                                </template>
                                <li class="flex justify-between gap-4 px-2 py-2.5 font-semibold"><span>Neto površina stana</span><span class="tabular-nums" x-text="area(active.area) + ' m²'"></span></li>
                            </ul>
                            <template x-if="active.exterior.length">
                                <div class="mt-6">
                                    <p class="eyebrow text-soot/50">Vanjski prostor</p>
                                    <ul class="mt-3 divide-y divide-soot/10 border-y border-soot/10 text-[14px]">
                                        <template x-for="r in active.exterior" :key="r.name">
                                            <li class="flex justify-between gap-4 px-2 py-2.5"><span x-text="r.name"></span><span class="tabular-nums text-soot/70" x-text="r.area ? area(r.area) + ' m²' : '—'"></span></li>
                                        </template>
                                    </ul>
                                </div>
                            </template>
                        </div>

                        <div class="mt-auto flex flex-col gap-3 pt-10 sm:flex-row sm:items-center">
                            <button type="button" class="pl-btn bg-clay text-cream hover:bg-soot disabled:cursor-not-allowed disabled:opacity-40" :disabled="active.status === 'prodano'" @click="inquire(active.code)">
                                <span x-text="active.status === 'prodano' ? 'Stan je prodan' : 'Pošalji upit za stan ' + active.code"></span>
                            </button>
                            <div class="flex gap-2 sm:ml-auto">
                                <button type="button" class="flex h-11 w-11 items-center justify-center rounded-full border border-soot/20 hover:border-soot" @click="step(-1)" aria-label="Prethodni stan">←</button>
                                <button type="button" class="flex h-11 w-11 items-center justify-center rounded-full border border-soot/20 hover:border-soot" @click="step(1)" aria-label="Sljedeći stan">→</button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </section>

    {{-- ============================================================
         GALERIJA
         ============================================================ --}}
    <section id="galerija" class="bg-cream" x-data="{ open: null, images: @js($gallery) }" @keydown.escape.window="open = null"
        @keydown.arrow-right.window="if (open !== null) open = (open + 1) % images.length"
        @keydown.arrow-left.window="if (open !== null) open = (open + images.length - 1) % images.length">
        <div class="mx-auto max-w-[1440px] px-5 py-24 sm:px-8 sm:py-32 lg:px-12">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between" data-reveal>
                <div>
                    <p class="eyebrow text-clay">04 — Galerija</p>
                    <h2 class="mt-6 font-display text-5xl font-light leading-[1.02] tracking-tight sm:text-7xl">Opeka, terakota<br><em class="italic text-clay">i zelenilo.</em></h2>
                </div>
                <p class="max-w-sm text-[15px] leading-relaxed text-soot-600">Fasada u tonu pečene zemlje, ziđe od opeke prema dvorištu i staklene ograde lođa — pogledajte zgrade iz svih kutova.</p>
            </div>

            <div class="mt-14 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                @foreach ($gallery as $i => $image)
                    <button type="button" @click="open = {{ $i }}" data-reveal style="--reveal-delay: {{ ($i % 4) * 80 }}ms"
                        @class([
                            'group relative overflow-hidden bg-sand text-left',
                            'col-span-2 aspect-[4/3] lg:row-span-2 lg:aspect-auto' => $i === 0,
                            'aspect-[4/3]' => $i > 0 && $i < 5,
                            'aspect-[4/3] lg:col-span-2 lg:aspect-[8/3]' => $i >= 5,
                        ])>
                        <img src="{{ $image['src'] }}" alt="{{ $image['caption'] }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition duration-[1.2s] ease-out group-hover:scale-105">
                        <span class="absolute left-3 top-3 font-mono text-[10px] tracking-[0.2em] text-cream drop-shadow">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="absolute inset-x-0 bottom-0 translate-y-full bg-gradient-to-t from-soot/80 to-transparent px-4 pb-3 pt-10 text-[13px] text-cream transition duration-500 group-hover:translate-y-0">{{ $image['caption'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <div x-show="open !== null" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex flex-col bg-soot-900/95 p-4 sm:p-8" @click.self="open = null" role="dialog" aria-modal="true" aria-label="Galerija">
            <div class="flex items-center justify-between text-cream">
                <p class="eyebrow" x-text="String(open + 1).padStart(2, '0') + ' / ' + String(images.length).padStart(2, '0')"></p>
                <button type="button" @click="open = null" class="flex h-11 w-11 items-center justify-center rounded-full border border-cream/20 hover:border-cream" aria-label="Zatvori">
                    <svg viewBox="0 0 20 20" fill="none" class="h-5 w-5"><path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                </button>
            </div>
            <div class="relative flex flex-1 items-center justify-center py-4" @click.self="open = null">
                <template x-if="open !== null">
                    <figure class="max-h-full">
                        <img :src="images[open].src" :alt="images[open].caption" class="mx-auto max-h-[74vh] w-auto">
                        <figcaption class="mt-4 text-center text-sm text-cream/80" x-text="images[open].caption"></figcaption>
                    </figure>
                </template>
                <button type="button" @click="open = (open + images.length - 1) % images.length" class="absolute left-0 top-1/2 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-cream/20 text-cream hover:border-cream" aria-label="Prethodna">←</button>
                <button type="button" @click="open = (open + 1) % images.length" class="absolute right-0 top-1/2 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-cream/20 text-cream hover:border-cream" aria-label="Sljedeća">→</button>
            </div>
        </div>
    </section>

    {{-- ============================================================
         LOKACIJA
         ============================================================ --}}
    <section id="lokacija" class="bg-sand">
        <div class="mx-auto grid max-w-[1440px] gap-12 px-5 py-24 sm:px-8 sm:py-32 lg:grid-cols-12 lg:px-12">
            <div class="lg:col-span-5" data-reveal>
                <p class="eyebrow text-clay">05 — Lokacija</p>
                <h2 class="mt-6 font-display text-5xl font-light leading-[1.02] tracking-tight sm:text-6xl">{{ $location['title'] }}</h2>
                <p class="mt-8 max-w-md text-[16px] leading-[1.8] text-soot-600">{{ $location['text'] }}</p>
                <dl class="mt-10 border-t border-soot/15">
                    @foreach ($location['points'] as $point)
                        <div class="flex items-baseline justify-between gap-6 border-b border-soot/15 py-4">
                            <dt class="eyebrow text-soot/60">{{ $point['label'] }}</dt>
                            <dd class="text-right text-[15px] font-semibold">{{ $point['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode(config('project.map_query')) }}" target="_blank" rel="noopener" class="pl-btn mt-10 bg-soot text-cream hover:bg-clay">Otvori u kartama ↗</a>
            </div>
            <div class="lg:col-span-7" data-reveal style="--reveal-delay:150ms">
                <div class="relative aspect-[4/3] overflow-hidden bg-sand-deep lg:aspect-auto lg:h-full lg:min-h-[520px]">
                    <iframe src="https://maps.google.com/maps?q={{ urlencode(config('project.map_query')) }}&z=16&hl=hr&output=embed" title="Karta lokacije" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        class="absolute inset-0 h-full w-full border-0 [filter:grayscale(1)_sepia(.3)_contrast(.92)_brightness(1.02)]"></iframe>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         GRADNJA — tehnički opis
         ============================================================ --}}
    <section id="gradnja" class="bg-soot-800 text-cream" x-data="{ index: 0, total: {{ count($specs) }}, go(dir) { const el = $refs.track; const card = el.querySelector('article'); el.scrollBy({ left: dir * (card.offsetWidth + 16), behavior: 'smooth' }); }, sync() { const el = $refs.track; const card = el.querySelector('article'); this.index = Math.round(el.scrollLeft / (card.offsetWidth + 16)); } }">
        <div class="mx-auto max-w-[1440px] px-5 py-24 sm:px-8 sm:py-32 lg:px-12">
            <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between" data-reveal>
                <div>
                    <p class="eyebrow text-clay-light">06 — Gradnja</p>
                    <h2 class="mt-6 font-display text-5xl font-light leading-[1.02] tracking-tight sm:text-7xl">Tehnički opis</h2>
                    <p class="mt-6 max-w-lg text-[15px] leading-relaxed text-cream/70">Prema idejnom rješenju ({{ config('project.architect.name') }}, listopad 2023.). Detalji se mogu mijenjati sukladno daljnjoj projektnoj dokumentaciji.</p>
                </div>
                <div class="flex items-center gap-4">
                    <p class="eyebrow text-cream/60"><span x-text="String(Math.min(index + 1, total)).padStart(2, '0')"></span> / {{ str_pad(count($specs), 2, '0', STR_PAD_LEFT) }}</p>
                    <button type="button" class="flex h-12 w-12 items-center justify-center rounded-full border border-cream/20 hover:border-cream" @click="go(-1)" aria-label="Prethodno">←</button>
                    <button type="button" class="flex h-12 w-12 items-center justify-center rounded-full border border-cream/20 hover:border-cream" @click="go(1)" aria-label="Sljedeće">→</button>
                </div>
            </div>

            <div x-ref="track" @scroll.debounce.60ms="sync()" class="no-scrollbar -mx-5 mt-14 flex snap-x snap-mandatory scroll-pl-5 gap-4 overflow-x-auto px-5 sm:-mx-8 sm:scroll-pl-8 sm:px-8 lg:-mx-12 lg:scroll-pl-12 lg:px-12">
                @foreach ($specs as $i => $spec)
                    <article class="flex min-h-[280px] w-[82%] shrink-0 snap-start flex-col border border-cream/10 bg-soot p-8 sm:w-[46%] lg:w-[31%] xl:w-[23.5%]">
                        <p class="font-mono text-xs tracking-[0.2em] text-clay-light">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</p>
                        <h3 class="mt-8 font-display text-2xl font-light">{{ $spec['title'] }}</h3>
                        <p class="mt-4 text-[14px] leading-relaxed text-cream/70">{{ $spec['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================================================
         KONTAKT
         ============================================================ --}}
    <section id="kontakt" class="scroll-mt-[72px] bg-clay text-cream">
        <div class="mx-auto grid max-w-[1440px] gap-14 px-5 py-24 sm:px-8 sm:py-32 lg:grid-cols-12 lg:px-12">
            <div class="lg:col-span-5" data-reveal>
                <p class="eyebrow text-cream/70">07 — Kontakt</p>
                <h2 class="mt-6 font-display text-5xl font-light leading-[1.02] tracking-tight sm:text-7xl">Pronađimo<br><em class="italic">vaš stan.</em></h2>
                <p class="mt-8 max-w-sm text-[15px] leading-relaxed text-cream/85">Pošaljite upit za konkretan stan ili općenito o projektu. Odgovaramo s cijenom, dinamikom gradnje i terminom za razgovor.</p>

                @if (config('project.contact.phone') || config('project.contact.email'))
                    <div class="mt-10 space-y-2">
                        @if (config('project.contact.phone'))
                            <a href="tel:{{ preg_replace('/\s+/', '', config('project.contact.phone')) }}" class="block font-display text-3xl font-light hover:text-soot">{{ config('project.contact.phone') }}</a>
                        @endif
                        @if (config('project.contact.email'))
                            <a href="mailto:{{ config('project.contact.email') }}" class="block font-display text-3xl font-light hover:text-soot">{{ config('project.contact.email') }}</a>
                        @endif
                    </div>
                @endif
            </div>
            <div class="bg-cream p-7 text-soot sm:p-12 lg:col-span-7" data-reveal style="--reveal-delay:150ms">
                <livewire:inquiry-form />
            </div>
        </div>
    </section>
</x-layouts.project>
