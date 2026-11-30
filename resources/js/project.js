/**
 * Javna stranica projekta: hero s maskom "11 · 13", zaglavlje, pojavljivanje
 * sekcija i Alpine komponenta za odabir stanova (fasada / popis / detalj).
 *
 * Alpine dolazi s Livewireom (obrazac za upit je Livewire komponenta), pa se
 * komponenta registrira na 'alpine:init'.
 */

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const clamp = (v, min = 0, max = 1) => Math.min(max, Math.max(min, v));
const easeInCubic = (t) => t * t * t;

/* ------------------------------------------------------------------ */
/* Hero: krem ploha s izrezanim brojevima raste dok render ne ispuni ekran */
/* ------------------------------------------------------------------ */
function initHero() {
    const hero = document.querySelector('[data-hero]');
    if (!hero) return;

    const mask = hero.querySelector('[data-hero-mask]');
    const image = hero.querySelector('[data-hero-image]');
    const scrim = hero.querySelector('[data-hero-scrim]');
    const intro = hero.querySelector('[data-hero-intro]');
    const final = hero.querySelector('[data-hero-final]');

    if (prefersReducedMotion) {
        image.style.transform = 'none';
        scrim.style.opacity = 1;
        return;
    }

    const svg = hero.querySelector('[data-hero-svg]');
    const textA = hero.querySelector('[data-hero-a]');
    const textB = hero.querySelector('[data-hero-b]');
    const dot = hero.querySelector('[data-hero-dot]');

    // Široko: "11 ● 13" u retku (viewBox 1600x900). Usko (mobitel): "11" iznad "13", točka između.
    const layouts = {
        wide: { w: 1600, h: 900, dot: [800, 470], a: { x: 700, y: 455, anchor: 'end' }, b: { x: 902, y: 455, anchor: 'start' } },
        tall: { w: 900, h: 1400, dot: [450, 700], a: { x: 450, y: 445, anchor: 'middle' }, b: { x: 450, y: 955, anchor: 'middle' } },
    };
    const R = 62;

    // Koliko treba povećati krug "●" da prekrije cijeli ekran?
    let maxScale = 30;
    const measure = () => {
        const vw = window.innerWidth;
        const vh = window.innerHeight;
        const l = vw / vh < 0.85 ? layouts.tall : layouts.wide;

        svg.setAttribute('viewBox', `0 0 ${l.w} ${l.h}`);
        for (const [el, pos] of [[textA, l.a], [textB, l.b]]) {
            el.setAttribute('x', pos.x);
            el.setAttribute('y', pos.y);
            el.setAttribute('text-anchor', pos.anchor);
        }
        dot.setAttribute('cx', l.dot[0]);
        dot.setAttribute('cy', l.dot[1]);

        const unit = Math.min(vw / l.w, vh / l.h);
        const radius = R * unit;
        const cx = vw / 2 + (l.dot[0] - l.w / 2) * unit;
        const cy = vh / 2 + (l.dot[1] - l.h / 2) * unit;
        const far = Math.max(Math.hypot(cx, cy), Math.hypot(vw - cx, vh - cy));
        maxScale = (far / radius) * 1.08;
        mask.style.transformOrigin = `${cx}px ${cy}px`;
    };

    let ticking = false;
    const update = () => {
        ticking = false;
        const total = hero.offsetHeight - window.innerHeight;
        const p = clamp((window.scrollY - hero.offsetTop) / total);

        const grow = clamp((p - 0.04) / 0.62);
        const scale = 1 + (maxScale - 1) * easeInCubic(grow);
        mask.style.transform = `scale(${scale})`;
        mask.style.opacity = String(1 - clamp((p - 0.6) / 0.08));
        mask.style.visibility = p > 0.7 ? 'hidden' : 'visible';

        image.style.transform = `scale(${1.12 - 0.12 * clamp(p / 0.7)})`;
        intro.style.opacity = String(1 - clamp(p / 0.12));
        scrim.style.opacity = String(clamp((p - 0.55) / 0.25));
        final.style.opacity = String(clamp((p - 0.68) / 0.2));
        final.style.transform = `translateY(${(1 - clamp((p - 0.68) / 0.2)) * 30}px)`;
        final.style.pointerEvents = p > 0.75 ? 'auto' : 'none';
    };

    const onScroll = () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(update);
        }
    };

    measure();
    update();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', () => { measure(); update(); });
    // Fraunces se učitava asinkrono -- maska se iscrta ponovno kad font stigne.
    document.fonts?.ready.then(update);
}

/* ------------------------------------------------------------------ */
/* Zaglavlje + mobilni izbornik                                        */
/* ------------------------------------------------------------------ */
function initHeader() {
    const header = document.querySelector('[data-site-header]');
    if (!header) return;

    const sync = () => {
        const solid = window.scrollY > 40;
        header.classList.toggle('bg-cream/90', solid);
        header.classList.toggle('backdrop-blur-md', solid);
        header.classList.toggle('shadow-[0_1px_0_rgba(30,23,20,.08)]', solid);
    };
    sync();
    window.addEventListener('scroll', sync, { passive: true });

    const toggle = header.querySelector('[data-menu-toggle]');
    const menu = header.querySelector('[data-menu]');
    toggle?.addEventListener('click', () => {
        const open = menu.classList.toggle('hidden') === false;
        toggle.setAttribute('aria-expanded', String(open));
        header.classList.toggle('bg-cream', open);
    });
    menu?.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => {
        menu.classList.add('hidden');
        toggle.setAttribute('aria-expanded', 'false');
    }));
}

/* ------------------------------------------------------------------ */
/* Pojavljivanje sekcija i blagi parallax                              */
/* ------------------------------------------------------------------ */
function initReveal() {
    const items = document.querySelectorAll('[data-reveal]');
    if (!('IntersectionObserver' in window) || prefersReducedMotion) {
        items.forEach((el) => el.classList.add('is-in'));
        return;
    }

    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-in');
                io.unobserve(entry.target);
            }
        });
    }, { rootMargin: '0px 0px -10% 0px', threshold: 0.08 });

    items.forEach((el) => io.observe(el));

    const parallax = document.querySelectorAll('[data-parallax]');
    if (!parallax.length) return;
    const move = () => parallax.forEach((img) => {
        const rect = img.parentElement.getBoundingClientRect();
        const p = clamp((window.innerHeight - rect.top) / (window.innerHeight + rect.height));
        img.style.transform = `translateY(${-p * 13}%)`;
    });
    move();
    window.addEventListener('scroll', () => requestAnimationFrame(move), { passive: true });
}

/* ------------------------------------------------------------------ */
/* Odabir stanova                                                      */
/* ------------------------------------------------------------------ */
const STATUS = {
    dostupno: { label: 'Dostupno', dot: 'bg-leaf-light', dotLight: 'bg-leaf' },
    rezervirano: { label: 'Rezervirano', dot: 'bg-ochre', dotLight: 'bg-ochre' },
    prodano: { label: 'Prodano', dot: 'bg-cream/30', dotLight: 'bg-soot/30' },
};

const fmt = (n, digits = 2) => Number(n).toLocaleString('hr-HR', { minimumFractionDigits: digits, maximumFractionDigits: digits });

function explorer({ units, facades }) {
    const areas = units.map((u) => u.area);
    const areaBounds = areas.length ? [Math.floor(Math.min(...areas)), Math.ceil(Math.max(...areas))] : [0, 100];

    const blank = () => ({ building: '', floor: '', rooms: [], status: [], areaMin: areaBounds[0], areaMax: areaBounds[1] });

    return {
        units,
        facades,
        areaBounds,
        filters: blank(),
        view: 'fasada',
        filtersOpen: false,
        hover: null,
        hoverRoom: null,
        activeCode: null,

        init() {
            this.readUrl();
            this.$watch('filters', () => this.writeUrl(), { deep: true });
            this.$watch('view', () => this.writeUrl());
            this.$watch('activeCode', (code) => {
                document.documentElement.classList.toggle('overflow-hidden', !!code);
                this.hoverRoom = null;
                this.writeUrl();
            });
        },

        /* --- opcije filtera --- */
        get buildingOptions() {
            const seen = new Map();
            this.units.forEach((u) => seen.set(u.buildingId, { id: u.buildingId, name: u.building, short: u.building.split(' ').pop() }));
            return [...seen.values()];
        },
        get floorOptions() {
            const seen = new Map();
            this.units.forEach((u) => seen.set(u.floorOrder, {
                order: u.floorOrder,
                label: u.floor,
                short: /^\d/.test(u.floor) ? u.floor.match(/^\d+/)[0] + '.' : u.floor.charAt(0),
            }));
            return [...seen.values()].sort((a, b) => a.order - b.order);
        },
        get roomOptions() {
            return [...new Set(this.units.map((u) => u.rooms).filter(Boolean))].sort((a, b) => a - b);
        },
        get statusOptions() {
            return Object.entries(STATUS).map(([value, s]) => ({ value, label: s.label }));
        },

        /* --- filtriranje --- */
        matches(u) {
            const f = this.filters;
            return (f.building === '' || u.buildingId === f.building)
                && (f.floor === '' || u.floorOrder === f.floor)
                && (!f.rooms.length || f.rooms.includes(u.rooms))
                && (!f.status.length || f.status.includes(u.status))
                && u.area >= f.areaMin - 0.5 && u.area <= f.areaMax + 0.5;
        },
        get filtered() {
            return this.units.filter((u) => this.matches(u));
        },
        get activeFilterCount() {
            const f = this.filters;
            return (f.building !== '') + (f.floor !== '') + (f.rooms.length > 0) + (f.status.length > 0)
                + (f.areaMin !== this.areaBounds[0] || f.areaMax !== this.areaBounds[1]);
        },
        reset() {
            this.filters = blank();
        },
        toggle(list, value) {
            const i = list.indexOf(value);
            i === -1 ? list.push(value) : list.splice(i, 1);
        },
        applyExternal(detail) {
            this.filters = { ...blank(), ...detail };
            this.view = 'fasada';
        },

        /* --- fasada --- */
        unit(code) {
            return this.units.find((u) => u.code === code);
        },
        get hoverUnit() {
            return this.hover ? this.unit(this.hover) : null;
        },
        floorMatches(fl) {
            return fl.units.some((code) => this.matches(this.unit(code) ?? {}));
        },
        floorFill(fl) {
            if (!this.floorMatches(fl)) return 'rgba(21,16,16,.62)';
            if (fl.units.includes(this.hover)) return 'rgba(181,80,47,.55)';
            const u = this.unit(fl.units[0]);
            return u?.status === 'prodano' ? 'rgba(21,16,16,.35)' : 'rgba(181,80,47,0)';
        },
        floorStroke(fl) {
            if (fl.units.includes(this.hover)) return '#F4EEE5';
            return this.floorMatches(fl) ? 'rgba(244,238,229,.55)' : 'rgba(244,238,229,0)';
        },
        labelClass(fl) {
            if (!this.floorMatches(fl)) return 'bg-soot/70 text-cream/50';
            return fl.units.includes(this.hover) ? 'bg-cream text-soot scale-110' : 'bg-soot/85 text-cream';
        },
        dotClass(status, light = false) {
            const s = STATUS[status];
            return s ? (light ? s.dotLight : s.dot) : '';
        },
        toPoints(points) {
            return (points || []).map((p) => p.join(',')).join(' ');
        },
        centroid(points) {
            if (!points?.length) return [50, 50];
            // Središte bounding boxa izgleda mirnije od prosjeka točaka kod nepravilnih poligona.
            const xs = points.map((p) => p[0]);
            const ys = points.map((p) => p[1]);
            return [(Math.min(...xs) + Math.max(...xs)) / 2, (Math.min(...ys) + Math.max(...ys)) / 2];
        },
        pct(value) {
            const [min, max] = this.areaBounds;
            return max === min ? 0 : ((value - min) / (max - min)) * 100;
        },
        chip(on) {
            return on ? 'border-cream bg-cream text-clay-dark' : 'border-cream/35 text-cream hover:border-cream';
        },

        /* --- detalj stana --- */
        get active() {
            return this.activeCode ? this.unit(this.activeCode) : null;
        },
        open(code) {
            if (this.unit(code)) this.activeCode = code;
        },
        close() {
            this.activeCode = null;
        },
        step(dir) {
            const list = this.filtered.some((u) => u.code === this.activeCode) ? this.filtered : this.units;
            const i = list.findIndex((u) => u.code === this.activeCode);
            this.activeCode = list[(i + dir + list.length) % list.length].code;
        },
        facts(u) {
            return [
                ['Neto površina', fmt(u.area) + ' m²'],
                ['Vanjski prostor', u.outdoor ? fmt(u.outdoor) + ' m²' : '—'],
                ['Sobnost', u.rooms ? u.rooms + '-sobni' : '—'],
                ['Etaža', u.floor],
                ['Zgrada', u.building],
                ['Cijena', u.price ? fmt(u.price, 0) + ' €' : 'Na upit'],
            ];
        },
        area(n) {
            return fmt(n);
        },
        inquire(code) {
            this.close();
            window.Livewire?.dispatch('inquire-unit', { code });
            requestAnimationFrame(() => document.getElementById('kontakt')?.scrollIntoView({ behavior: 'smooth' }));
        },

        /* --- URL (?zgrada=…&kat=…&sobe=…&status=…&povrsina=…&prikaz=…&stan=…) --- */
        readUrl() {
            const q = new URLSearchParams(window.location.search);
            const building = this.buildingOptions.find((b) => b.short === q.get('zgrada'));
            const floor = this.floorOptions.find((f) => String(f.order) === q.get('kat'));
            if (building) this.filters.building = building.id;
            if (floor) this.filters.floor = floor.order;
            if (q.get('sobe')) this.filters.rooms = q.get('sobe').split(',').map(Number).filter((n) => this.roomOptions.includes(n));
            if (q.get('status')) this.filters.status = q.get('status').split(',').filter((s) => STATUS[s]);
            if (q.get('povrsina')) {
                const [min, max] = q.get('povrsina').split('-').map(Number);
                if (!Number.isNaN(min)) this.filters.areaMin = clamp(min, ...this.areaBounds);
                if (!Number.isNaN(max)) this.filters.areaMax = clamp(max, ...this.areaBounds);
            }
            if (q.get('prikaz') === 'popis') this.view = 'lista';
            if (q.get('stan')) this.open(q.get('stan'));
        },
        writeUrl() {
            const q = new URLSearchParams();
            const f = this.filters;
            const building = this.buildingOptions.find((b) => b.id === f.building);
            if (building) q.set('zgrada', building.short);
            if (f.floor !== '') q.set('kat', f.floor);
            if (f.rooms.length) q.set('sobe', [...f.rooms].sort().join(','));
            if (f.status.length) q.set('status', f.status.join(','));
            if (f.areaMin !== this.areaBounds[0] || f.areaMax !== this.areaBounds[1]) q.set('povrsina', `${f.areaMin}-${f.areaMax}`);
            if (this.view === 'lista') q.set('prikaz', 'popis');
            if (this.activeCode) q.set('stan', this.activeCode);
            const qs = q.toString();
            history.replaceState(null, '', window.location.pathname + (qs ? '?' + qs : '') + window.location.hash);
        },
    };
}

document.addEventListener('alpine:init', () => {
    window.Alpine.data('explorer', explorer);
});

initHeader();
initHero();
initReveal();
