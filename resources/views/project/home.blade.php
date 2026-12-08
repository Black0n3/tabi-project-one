@php
    $hero = config('project.hero');
    $slides = [$hero['image'], ...$hero['slides']];
    $story = config('project.story');
    $gallery = collect(config('project.gallery'))->map(fn ($g) => ['src' => asset($g['file']), 'caption' => $g['caption']])->values();
    $galleryIntro = config('project.gallery_intro');
    $construction = config('project.construction');
    $specs = config('project.specs');
    $location = config('project.location');
    $levelsIntro = config('project.levels');
    $levelContent = collect($levelsIntro['items'])->keyBy('order');
    $contactIntro = config('project.contact_intro');
    // Galerija ide u blokovima od pet (jedna velika i četiri male, velika naizmjence lijevo
    // i desno); preostale slike popunjavaju zadnji red.
    $galleryRest = $gallery->count() % 5;
    $galleryBlocks = $gallery->count() - $galleryRest;
    $galleryTile = function (int $i) use ($galleryRest, $galleryBlocks): string {
        if ($i < $galleryBlocks) {
            return in_array($i % 10, [0, 7], true) ? 'col-span-2 aspect-[4/3] lg:row-span-2 lg:aspect-auto' : 'aspect-[4/3]';
        }

        return match (true) {
            $galleryRest === 1 => 'col-span-2 aspect-[4/3] lg:col-span-4 lg:aspect-[16/6]',
            $galleryRest === 2 => 'aspect-[4/3] lg:col-span-2 lg:aspect-[8/3]',
            $galleryRest === 3 && $i === $galleryBlocks => 'col-span-2 aspect-[4/3] lg:aspect-[8/3]',
            default => 'aspect-[4/3]',
        };
    };
    $fmt = fn ($n) => number_format((float) $n, 2, ',', '.');
    // Odjeljci se numeriraju redom kojim se prikazuju; skriveni ne troše broj.
    $sectionCount = 0;
    $sectionNumber = function () use (&$sectionCount): string {
        return sprintf('%02d', ++$sectionCount);
    };
@endphp

<x-layouts.project :share="$share">
    {{--============================================================
         HERO — vizualizacije eksterijera izmjenjuju se preko cijelog ekrana
         ============================================================ --}}
    <section id="top" class="relative flex min-h-[100svh] items-end overflow-hidden bg-soot">
        {{-- Sljedeće slike dobivaju src tek kad dođu na red (resources/js/project.js) --}}
        @foreach ($slides as $i => $slide)
            <img data-hero-slide @if ($i === 0) src="{{ asset($slide) }}" fetchpriority="high" alt="{{ config('project.name') }} — vizualizacija" @else data-src="{{ asset($slide) }}" alt="" @endif
                class="absolute inset-0 h-full w-full object-cover transition-opacity duration-[1600ms] ease-in-out {{ $i === 0 ? 'opacity-100' : 'opacity-0' }}">
        @endforeach

        {{-- Svijetli vrh drži zaglavlje čitljivim, tamno dno naslov --}}
        <div class="absolute inset-x-0 top-0 h-40 bg-gradient-to-b from-cream/90 via-cream/50 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-soot-900/90 via-soot-900/35 via-45% to-transparent"></div>

        <div class="relative mx-auto w-full max-w-[1440px] px-5 pb-14 pt-32 sm:px-8 sm:pb-20 lg:px-12">
            <p class="eyebrow text-cream/80 hero-in">{{ $hero['eyebrow'] }} · {{ $units->count() }} stanova</p>
            <h1 class="mt-5 font-display text-[13vw] font-light leading-[0.92] tracking-tight text-cream sm:text-7xl lg:text-[7.5rem] hero-in" style="--reveal-delay: 100ms">
                {{ $hero['title'] }}<br><em class="font-light italic text-clay-soft">{{ $hero['accent'] }}</em>
            </h1>
            <div class="mt-8 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between hero-in" style="--reveal-delay: 200ms">
                <p class="max-w-md text-[15px] leading-relaxed text-cream/85">{{ $hero['lead'] }}</p>
                <div class="flex gap-3">
                    <a href="#stanovi" class="pl-btn bg-cream text-soot hover:bg-clay hover:text-cream">Odaberite stan</a>
                    @if ($gallery->isNotEmpty())
                        <a href="#galerija" class="pl-btn border border-cream/40 text-cream hover:border-cream">Galerija</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="absolute inset-x-0 bottom-3 flex justify-center gap-1 sm:bottom-6">
            @foreach ($slides as $i => $slide)
                <button type="button" data-hero-dot class="group flex h-6 items-center px-1" aria-label="Fotografija {{ $i + 1 }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}">
                    <span class="block h-0.5 w-6 bg-cream/35 transition group-hover:bg-cream/70 group-aria-[current=true]:bg-cream sm:w-9"></span>
                </button>
            @endforeach
        </div>
    </section>

    {{-- ============================================================
         ETAŽE — tri načina života
         ============================================================ --}}
    @if ($levels->isNotEmpty() && filled($levelsIntro['title']))
        <section class="bg-clay text-cream">
            <div class="mx-auto max-w-[1440px] px-5 py-24 sm:px-8 sm:py-28 lg:px-12">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between" data-reveal>
                    <div>
                        <p class="eyebrow text-cream/70">{{ $sectionNumber() }} — Etaže</p>
                        <h2 class="mt-6 max-w-3xl font-display text-4xl font-light leading-[1.05] tracking-tight text-balance sm:text-6xl">{{ $levelsIntro['title'] }} <em class="italic">{{ $levelsIntro['accent'] }}</em></h2>
                    </div>
                    <p class="max-w-sm text-[15px] leading-relaxed text-cream/80">{{ $levelsIntro['text'] }}</p>
                </div>

                <div class="mt-16 grid gap-px bg-cream/20 md:grid-cols-3">
                    @foreach ($levels as $i => $level)
                        <button type="button" class="group relative bg-clay text-left" data-reveal style="--reveal-delay: {{ $i * 120 }}ms"
                            onclick="window.dispatchEvent(new CustomEvent('explorer-floor', { detail: { floor: {{ $level['order'] }} } })); document.getElementById('stanovi').scrollIntoView({ behavior: 'smooth' })">
                            <div class="relative aspect-[4/3] overflow-hidden">
                                <img src="{{ asset($levelContent[$level['order']]['image'] ?? $hero['image']) }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition duration-[1.2s] ease-out group-hover:scale-105">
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
                                <p class="mt-5 text-[14px] leading-relaxed text-cream/85">{{ $levelContent[$level['order']]['text'] ?? '' }}</p>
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
        x-data="explorer({ units: @js($units), facades: @js($facades), project: @js(config('project.name')) })"
        @explorer-floor.window="focusFloor($event.detail.floor)"
        @keydown.escape.window="escape()"
        @keydown.arrow-right.window="stepRender(1)"
        @keydown.arrow-left.window="stepRender(-1)">
        <div class="mx-auto max-w-[1440px] px-5 py-24 sm:px-8 sm:py-28 lg:px-12">
            <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                <div data-reveal>
                    <p class="eyebrow text-clay-light">{{ $sectionNumber() }} — Stanovi</p>
                    <h2 class="mt-6 font-display text-5xl font-light tracking-tight sm:text-7xl">Odaberite stan</h2>
                </div>
                <div class="flex flex-wrap items-center gap-x-8 gap-y-3" data-reveal>
                    <p class="eyebrow flex items-center gap-2 text-cream/70"><span class="h-2 w-2 rounded-full bg-leaf-light"></span>{{ $counts['dostupno'] }} dostupno</p>
                    <p class="eyebrow flex items-center gap-2 text-cream/70"><span class="h-2 w-2 rounded-full bg-ochre"></span>{{ $counts['rezervirano'] }} rezervirano</p>
                    <p class="eyebrow flex items-center gap-2 text-cream/70"><span class="h-2 w-2 rounded-full bg-cream/30"></span>{{ $counts['prodano'] }} prodano</p>
                </div>
            </div>

            <div class="mt-14">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-cream/10 pb-5">
                        {{-- Legenda oznaka uz stanove; samo za ono što barem jedan stan ima --}}
                        <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                            @if ($units->contains(fn (array $unit) => filled($unit['tour'])))
                                <p class="eyebrow flex items-center gap-2 text-cream/70"><x-icon-cube class="text-clay-light" />Virtualna šetnja 360°</p>
                            @endif
                            @if ($units->contains(fn (array $unit) => filled($unit['interiors'])))
                                <p class="eyebrow flex items-center gap-2 text-cream/70"><x-icon-photos />Prikazi interijera</p>
                            @endif
                        </div>
                        <div class="ml-auto inline-flex rounded-full border border-cream/15 p-1" role="tablist" aria-label="Prikaz">
                            <button type="button" role="tab" class="rounded-full px-4 py-2 font-mono text-[11px] uppercase tracking-[0.16em] transition" :class="view === 'fasada' ? 'bg-cream text-soot' : 'text-cream/70 hover:text-cream'" :aria-selected="view === 'fasada'" @click="view = 'fasada'">Pročelje</button>
                            <button type="button" role="tab" class="rounded-full px-4 py-2 font-mono text-[11px] uppercase tracking-[0.16em] transition" :class="view === 'lista' ? 'bg-cream text-soot' : 'text-cream/70 hover:text-cream'" :aria-selected="view === 'lista'" @click="view = 'lista'">Tlocrti</button>
                        </div>
                    </div>

                    {{-- Fasada --}}
                    <div x-show="view === 'fasada'" class="pt-8">
                        <div class="grid gap-8 lg:grid-cols-[1fr_15rem]">
                            <div>
                                <div class="grid grid-cols-2 bg-sand" @mouseenter="floorFocus = null" @mouseleave="hover = null">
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
                                                <span class="pointer-events-none absolute -translate-x-1/2 -translate-y-1/2 whitespace-nowrap rounded-full px-2.5 py-1 font-mono text-[10px] uppercase tracking-[0.14em] shadow transition"
                                                    :class="labelClass(fl)" :style="`left:${centroid(fl.points)[0]}%; top:${centroid(fl.points)[1]}%`">
                                                    <span class="mr-1 inline-block h-1.5 w-1.5 rounded-full align-middle" :class="dotClass(unit(fl.units[0])?.status)"></span>
                                                    <span x-text="fl.units.join(' · ')"></span>
                                                    <x-icon-cube x-show="fl.units.some((code) => unit(code)?.tour)" class="-mt-0.5 ml-1 inline-block !h-3 !w-3 align-middle" />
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
                                            <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                                                <p x-show="hoverUnit.tour" class="eyebrow flex items-center gap-1.5 text-clay-light"><x-icon-cube />Šetnja 360°</p>
                                                <p x-show="hoverUnit.interiors.length" class="eyebrow flex items-center gap-1.5 text-cream/60"><x-icon-photos />Interijeri</p>
                                                <p class="eyebrow flex items-center gap-2"><span class="h-2 w-2 rounded-full" :class="dotClass(hoverUnit.status)"></span><span x-text="hoverUnit.statusLabel"></span></p>
                                            </div>
                                        </div>
                                    </template>
                                    <p x-show="!hoverUnit" class="eyebrow text-cream/50">Prijeđite mišem preko etaže ili je dodirnite za detalje stana</p>
                                </div>
                            </div>

                            {{-- Popis etaža uz fasadu --}}
                            <div class="grid grid-cols-3 gap-x-4 lg:block">
                                <template x-for="f in [...floorOptions].reverse()" :key="'row' + f.order">
                                    <div class="border-b border-cream/10 py-4">
                                        <p class="eyebrow text-cream/50" x-text="f.label"></p>
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            <template x-for="u in units.filter(u => u.floorOrder === f.order)" :key="'b' + u.code">
                                                <button type="button" class="pl-chip gap-2 border-cream/15 text-cream hover:border-cream" :class="floorFocus === f.order && 'border-cream'"
                                                    @mouseenter="floorFocus = null; hover = u.code" @mouseleave="hover = null" @click="open(u.code)">
                                                    <span class="h-1.5 w-1.5 shrink-0 rounded-full" :class="dotClass(u.status)"></span><span x-text="u.code"></span>
                                                    <span x-show="u.tour" title="Virtualna šetnja 360°"><x-icon-cube class="text-clay-light" /><span class="sr-only">Virtualna šetnja 360°</span></span>
                                                    <span x-show="u.interiors.length" title="Prikazi interijera"><x-icon-photos class="text-cream/50" /><span class="sr-only">prikazi interijera</span></span>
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
                            <template x-for="u in units" :key="'c' + u.code">
                                <div class="flex flex-col bg-cream text-soot">
                                <button type="button" class="group flex flex-1 flex-col text-left transition hover:bg-cream-50" @click="open(u.code)">
                                    <div class="relative aspect-[4/3] overflow-hidden border-b border-soot/10 bg-white p-6">
                                        <img :src="u.plan" :alt="'Tlocrt stana ' + u.code" loading="lazy" class="h-full w-full object-contain transition duration-700 group-hover:scale-[1.04]">
                                        <div class="absolute right-3 top-3 flex gap-1.5">
                                            <span x-show="u.tour" class="flex items-center gap-1.5 rounded-full bg-clay px-2.5 py-1.5 font-mono text-[10px] uppercase tracking-[0.14em] text-cream"><x-icon-cube />360°<span class="sr-only">virtualna šetnja</span></span>
                                            <span x-show="u.interiors.length" class="flex items-center gap-1.5 rounded-full bg-soot px-2.5 py-1.5 font-mono text-[10px] tracking-[0.14em] text-cream" title="Prikazi interijera"><x-icon-photos /><span x-text="u.interiors.length"></span><span class="sr-only">prikaza interijera</span></span>
                                        </div>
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
                                <a :href="u.sheet" target="_blank" rel="noopener" class="flex items-center justify-between border-t border-soot/10 px-6 py-4 font-mono text-[11px] uppercase tracking-[0.16em] text-soot/70 transition hover:bg-soot hover:text-cream" :aria-label="'Preuzmi PDF prezentaciju stana ' + u.code">
                                    <span>Preuzmi PDF prezentaciju</span><span aria-hidden="true">↓</span>
                                </a>
                                </div>
                            </template>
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
                <div class="relative flex max-h-full w-full max-w-6xl flex-col overflow-y-auto bg-cream text-soot lg:grid lg:grid-cols-[1.15fr_1fr] lg:grid-rows-[minmax(0,1fr)] lg:overflow-hidden">
                    {{-- Tlocrt s prostorijama --}}
                    <div class="sticky top-0 z-10 flex items-center justify-between border-b border-soot/10 bg-cream/95 px-5 py-3 backdrop-blur lg:hidden">
                        <p class="eyebrow text-soot" x-text="'Stan ' + active.code"></p>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="openShare()" class="eyebrow flex h-10 items-center gap-2 rounded-full border border-soot/15 px-4"><x-icon-share />Podijeli</button>
                            <button type="button" @click="close()" class="flex h-10 w-10 items-center justify-center rounded-full border border-soot/15" aria-label="Zatvori">
                                <svg viewBox="0 0 20 20" fill="none" class="h-5 w-5"><path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="relative bg-white p-6 sm:p-10 lg:overflow-y-auto">
                        <p class="eyebrow text-soot/50">Tlocrt</p>
                        <img :src="active.plan" :alt="'Tlocrt stana ' + active.code" class="mx-auto mt-4 block max-h-[58vh] w-auto max-w-full lg:max-h-[max(20rem,calc(100vh-19rem))]">
                        <div class="mt-6 flex flex-wrap items-center gap-x-8 gap-y-4">
                            <button type="button" x-show="active.tour" @click="tourOpen = true" class="pl-btn gap-2 bg-clay text-cream hover:bg-soot"><x-icon-cube class="h-4 w-4" />Virtualna šetnja 360°</button>
                            <button type="button" x-show="active.interiors.length" @click="showRender(0)" class="pl-btn gap-2 bg-soot text-cream hover:bg-clay">
                                <x-icon-photos class="h-4 w-4" />Prostorni prikazi interijera <span class="text-cream/60" x-text="active.interiors.length"></span>
                            </button>
                        </div>
                    </div>

                    {{-- Podaci --}}
                    <div class="flex flex-col p-6 sm:p-10 lg:overflow-y-auto">
                        <div class="flex items-start justify-between gap-4">
                            <p class="eyebrow text-soot/60" x-text="'Stan ' + active.code + ' · ' + active.building + ' · ' + active.floor"></p>
                            <div class="-mr-2 -mt-2 hidden shrink-0 items-center gap-2 lg:flex">
                                <button type="button" @click="openShare()" class="eyebrow flex h-10 items-center gap-2 rounded-full border border-soot/20 px-4 transition hover:border-soot hover:bg-soot hover:text-cream"><x-icon-share />Podijeli</button>
                                <button type="button" @click="close()" class="flex h-10 w-10 items-center justify-center rounded-full hover:bg-sand" aria-label="Zatvori">
                                    <svg viewBox="0 0 20 20" fill="none" class="h-5 w-5"><path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                </button>
                            </div>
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
                                    <li class="flex justify-between gap-4 px-2 py-2.5">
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
                                        <li class="flex justify-between gap-4 px-2 py-2.5" x-show="active.yard"><span>Privatno dvorište</span><span class="tabular-nums text-soot/70" x-text="active.yard ? area(active.yard) + ' m²' : ''"></span></li>
                                    </ul>
                                </div>
                            </template>
                        </div>

                        <div class="mt-auto flex flex-col gap-3 pt-10 sm:flex-row sm:flex-wrap sm:items-center">
                            <button type="button" class="pl-btn bg-clay text-cream hover:bg-soot disabled:cursor-not-allowed disabled:opacity-40" :disabled="active.status === 'prodano'" @click="inquire(active.code)">
                                <span x-text="active.status === 'prodano' ? 'Stan je prodan' : 'Pošalji upit za stan ' + active.code"></span>
                            </button>
                            <a :href="active.sheet" target="_blank" rel="noopener" class="pl-btn gap-2 border border-soot/30 text-soot hover:border-soot hover:bg-soot hover:text-cream">
                                <svg viewBox="0 0 20 20" fill="none" class="h-4 w-4" aria-hidden="true"><path d="M10 3v10m0 0l-4-4m4 4l4-4M4 17h12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                Preuzmi PDF
                            </a>
                            <div class="flex gap-2 sm:ml-auto">
                                <button type="button" class="flex h-11 w-11 items-center justify-center rounded-full border border-soot/20 hover:border-soot" @click="step(-1)" aria-label="Prethodni stan">←</button>
                                <button type="button" class="flex h-11 w-11 items-center justify-center rounded-full border border-soot/20 hover:border-soot" @click="step(1)" aria-label="Sljedeći stan">→</button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        {{-- Dijeljenje stana --}}
        <div x-show="shareOpen" x-cloak x-transition.opacity class="fixed inset-0 z-[60] flex items-end justify-center bg-soot-900/70 sm:items-center sm:p-6" @click.self="shareOpen = false" role="dialog" aria-modal="true" aria-label="Podijeli stan">
            <template x-if="shareOpen && active">
                <div class="w-full max-w-md bg-cream p-6 text-soot sm:p-8">
                    <div class="flex items-center justify-between gap-4">
                        <p class="font-display text-3xl font-light" x-text="'Podijeli stan ' + active.code"></p>
                        <button type="button" @click="shareOpen = false" class="-mr-2 flex h-10 w-10 shrink-0 items-center justify-center rounded-full hover:bg-sand" aria-label="Zatvori dijeljenje">
                            <svg viewBox="0 0 20 20" fill="none" class="h-5 w-5"><path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        </button>
                    </div>
                    <div class="mt-6 grid grid-cols-2 gap-2">
                        <template x-for="target in shareTargets(active)" :key="target.name">
                            <a :href="target.href" :target="target.newTab ? '_blank' : null" rel="noopener" class="flex items-center gap-3 border border-soot/20 px-4 py-3.5 text-sm font-semibold transition hover:border-soot">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full" :style="`background:${target.color}`"></span><span x-text="target.name"></span>
                            </a>
                        </template>
                    </div>
                    <div class="mt-4 flex border border-soot/20">
                        <input type="text" readonly x-ref="shareLink" :value="active.url" @focus="$el.select()" aria-label="Poveznica na stan" class="min-w-0 flex-1 border-0 bg-white px-3 py-3 text-[13px] text-soot-600 focus:ring-0">
                        <button type="button" @click="copyLink()" class="eyebrow shrink-0 bg-soot px-4 text-cream transition hover:bg-clay" x-text="copied ? 'Kopirano' : 'Kopiraj'"></button>
                    </div>
                    <button type="button" x-show="canShareNatively" @click="shareNatively()" class="pl-btn mt-4 w-full justify-center border border-soot/30 text-soot hover:bg-soot hover:text-cream">Više opcija…</button>
                </div>
            </template>
        </div>

        {{-- Virtualna šetnja preko cijelog zaslona --}}
        <div x-show="tourOpen" x-cloak x-transition.opacity class="fixed inset-0 z-[60] flex flex-col bg-soot-900 p-4 sm:p-8" role="dialog" aria-modal="true" aria-label="Virtualna šetnja 360°">
            <template x-if="tourOpen && active">
                <div class="flex min-h-0 flex-1 flex-col">
                    <div class="flex items-center justify-between gap-4 text-cream">
                        <p class="eyebrow" x-text="'Stan ' + active.code + ' · Virtualna šetnja 360°'"></p>
                        <button type="button" @click="tourOpen = false" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-cream/20 hover:border-cream" aria-label="Zatvori virtualnu šetnju">
                            <svg viewBox="0 0 20 20" fill="none" class="h-5 w-5"><path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        </button>
                    </div>
                    <iframe :src="active.tour" :title="'Virtualna šetnja 360° — stan ' + active.code" allow="xr-spatial-tracking; gyroscope; accelerometer; fullscreen" allowfullscreen class="mt-4 min-h-0 w-full flex-1 border-0"></iframe>
                </div>
            </template>
        </div>

        {{-- Prostorni prikazi interijera --}}
        <div x-show="render !== null" x-cloak x-transition.opacity class="fixed inset-0 z-[60] flex flex-col bg-soot-900 p-4 sm:p-8" role="dialog" aria-modal="true" aria-label="Prostorni prikazi interijera">
            <template x-if="currentRender">
                <div class="flex min-h-0 flex-1 flex-col">
                    <div class="flex items-center justify-between gap-4 text-cream">
                        <p class="eyebrow"><span x-text="'Stan ' + active.code + ' · ' + currentRender.caption"></span><span class="ml-3 text-cream/50" x-text="(render + 1) + ' / ' + active.interiors.length"></span></p>
                        <button type="button" @click="render = null" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-cream/20 hover:border-cream" aria-label="Zatvori prikaze">
                            <svg viewBox="0 0 20 20" fill="none" class="h-5 w-5"><path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        </button>
                    </div>
                    <div class="relative flex min-h-0 flex-1 items-center justify-center py-4" @click.self="render = null">
                        <img :src="currentRender.src" :alt="'Stan ' + active.code + ' — ' + currentRender.caption" class="max-h-full max-w-full object-contain">
                        <button type="button" @click="stepRender(-1)" class="absolute left-0 top-1/2 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-cream/20 bg-soot-900/60 text-cream hover:border-cream" aria-label="Prethodni prikaz">←</button>
                        <button type="button" @click="stepRender(1)" class="absolute right-0 top-1/2 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-cream/20 bg-soot-900/60 text-cream hover:border-cream" aria-label="Sljedeći prikaz">→</button>
                    </div>
                    <div class="no-scrollbar flex shrink-0 gap-2 overflow-x-auto" x-ref="thumbs">
                        <template x-for="(image, i) in active.interiors" :key="image.src">
                            <button type="button" @click="showRender(i)" class="shrink-0 border-2 transition" :class="render === i ? 'border-cream' : 'border-transparent opacity-50 hover:opacity-100'" :aria-label="image.caption + ' ' + (i + 1)">
                                <img :src="image.thumb" alt="" loading="lazy" class="h-14 w-auto sm:h-16">
                            </button>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </section>

    {{-- ============================================================
         PRIČA
         ============================================================ --}}
    @if (filled($story['title']))
    <section id="projekt" class="relative bg-cream">
        <div class="mx-auto max-w-[1440px] px-5 py-24 sm:px-8 sm:py-32 lg:px-12">
            <div class="grid gap-12 lg:grid-cols-12">
                <div class="lg:col-span-7" data-reveal>
                    <p class="eyebrow text-clay">{{ $sectionNumber() }} — Projekt</p>
                    <h2 class="mt-6 font-display text-4xl font-light leading-[1.05] tracking-tight text-balance sm:text-6xl">{{ $story['title'] }}</h2>
                </div>
                <div class="space-y-5 text-[16px] leading-[1.8] text-soot-600 lg:col-span-4 lg:col-start-9 lg:pt-14" data-reveal style="--reveal-delay:150ms">
                    @foreach ($story['paragraphs'] as $p)
                        <p>{{ $p }}</p>
                    @endforeach
                </div>
            </div>

            <dl class="mt-20 grid grid-cols-2 border-t border-soot/15 empty:hidden lg:grid-cols-4">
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
    @endif

    {{-- ============================================================
         GALERIJA
         ============================================================ --}}
    @if ($gallery->isNotEmpty())
    <section id="galerija" class="border-t border-soot/10 bg-cream" x-data="{ open: null, images: @js($gallery) }" @keydown.escape.window="open = null"
        @keydown.arrow-right.window="if (open !== null) open = (open + 1) % images.length"
        @keydown.arrow-left.window="if (open !== null) open = (open + images.length - 1) % images.length">
        <div class="mx-auto max-w-[1440px] px-5 py-24 sm:px-8 sm:py-32 lg:px-12">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between" data-reveal>
                <div>
                    <p class="eyebrow text-clay">{{ $sectionNumber() }} — Galerija</p>
                    <h2 class="mt-6 font-display text-5xl font-light leading-[1.02] tracking-tight sm:text-7xl">{{ $galleryIntro['title'] }}<br><em class="italic text-clay">{{ $galleryIntro['accent'] }}</em></h2>
                </div>
                <p class="max-w-sm text-[15px] leading-relaxed text-soot-600">{{ $galleryIntro['text'] }}</p>
            </div>

            <div class="mt-14 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                @foreach ($gallery as $i => $image)
                    <button type="button" @click="open = {{ $i }}" data-reveal style="--reveal-delay: {{ ($i % 4) * 80 }}ms"
                        class="group relative overflow-hidden bg-sand text-left {{ $galleryTile($i) }}">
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
    @endif

    {{-- ============================================================
         GRADNJA — tehnički opis
         ============================================================ --}}
    @if ($specs)
    <section id="gradnja" class="bg-soot-800 text-cream" x-data="{ index: 0, total: {{ count($specs) }}, go(dir) { const el = $refs.track; const card = el.querySelector('article'); el.scrollBy({ left: dir * (card.offsetWidth + 16), behavior: 'smooth' }); }, sync() { const el = $refs.track; const card = el.querySelector('article'); this.index = Math.round(el.scrollLeft / (card.offsetWidth + 16)); } }">
        <div class="mx-auto max-w-[1440px] px-5 py-24 sm:px-8 sm:py-32 lg:px-12">
            <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between" data-reveal>
                <div>
                    <p class="eyebrow text-clay-light">{{ $sectionNumber() }} — Gradnja</p>
                    <h2 class="mt-6 font-display text-5xl font-light leading-[1.02] tracking-tight sm:text-7xl">{{ $construction['title'] }}</h2>
                    <p class="mt-6 max-w-lg text-[15px] leading-relaxed text-cream/70">{{ $construction['intro'] }}</p>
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
    @endif

    {{-- ============================================================
         LOKACIJA
         ============================================================ --}}
    <section id="lokacija" class="bg-sand">
        <div class="mx-auto grid max-w-[1440px] gap-12 px-5 py-24 sm:px-8 sm:py-32 lg:grid-cols-12 lg:px-12">
            <div class="lg:col-span-5" data-reveal>
                <p class="eyebrow text-clay">{{ $sectionNumber() }} — Lokacija</p>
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
         KONTAKT
         ============================================================ --}}
    <section id="kontakt" class="scroll-mt-[72px] bg-clay text-cream">
        <div class="mx-auto grid max-w-[1440px] gap-14 px-5 py-24 sm:px-8 sm:py-32 lg:grid-cols-12 lg:px-12">
            <div class="lg:col-span-5" data-reveal>
                <p class="eyebrow text-cream/70">{{ $sectionNumber() }} — Kontakt</p>
                <h2 class="mt-6 font-display text-5xl font-light leading-[1.02] tracking-tight sm:text-7xl">{{ $contactIntro['title'] }}<br><em class="italic">{{ $contactIntro['accent'] }}</em></h2>
                <p class="mt-8 max-w-sm text-[15px] leading-relaxed text-cream/85">{{ $contactIntro['text'] }}</p>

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
