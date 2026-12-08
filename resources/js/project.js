/**
 * Javna stranica projekta: zaglavlje, izmjena fotografija u naslovnoj, pojavljivanje
 * sekcija i Alpine komponenta za odabir stanova (pročelje / tlocrti / detalj).
 *
 * Alpine dolazi s Livewireom (obrazac za upit je Livewire komponenta), pa se
 * komponenta registrira na 'alpine:init'.
 */

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const clamp = (v, min = 0, max = 1) => Math.min(max, Math.max(min, v));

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
/* Naslovna: vizualizacije eksterijera u pozadini                      */
/* ------------------------------------------------------------------ */
function initHeroSlides() {
    const slides = [...document.querySelectorAll('[data-hero-slide]')];
    const dots = [...document.querySelectorAll('[data-hero-dot]')];
    if (slides.length < 2) return;

    let current = 0;
    let wanted = 0;
    let timer = null;

    const load = (img) => {
        if (img.dataset.src) {
            img.src = img.dataset.src;
            delete img.dataset.src;
        }
        return img.decode().catch(() => {});
    };
    const show = async (index) => {
        wanted = (index + slides.length) % slides.length;
        const next = wanted;
        await load(slides[next]);
        if (next !== wanted) return;
        slides[current].classList.replace('opacity-100', 'opacity-0');
        slides[next].classList.replace('opacity-0', 'opacity-100');
        dots[current]?.setAttribute('aria-current', 'false');
        dots[next]?.setAttribute('aria-current', 'true');
        current = next;
        schedule();
    };
    const schedule = () => {
        clearTimeout(timer);
        if (prefersReducedMotion || document.hidden) return;
        timer = setTimeout(() => show(current + 1), 5500);
    };

    dots.forEach((dot, i) => dot.addEventListener('click', () => show(i)));
    document.addEventListener('visibilitychange', schedule);
    schedule();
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

function explorer({ units, facades, project }) {
    return {
        units,
        facades,
        view: 'fasada',
        hover: null,
        floorFocus: null,
        activeCode: null,
        render: null,
        tourOpen: false,
        shareOpen: false,
        copied: false,
        canShareNatively: typeof navigator.share === 'function',

        init() {
            this.readUrl();
            // Stan otvoren iz poslane poveznice: stranica ispod detalja ne smije se pomicati.
            document.documentElement.classList.toggle('overflow-hidden', !!this.activeCode);
            this.$watch('view', () => this.writeUrl());
            this.$watch('activeCode', (code) => {
                document.documentElement.classList.toggle('overflow-hidden', !!code);
                this.render = null;
                this.tourOpen = false;
                this.shareOpen = false;
                this.writeUrl();
            });
        },

        get floorOptions() {
            const seen = new Map();
            this.units.forEach((u) => seen.set(u.floorOrder, { order: u.floorOrder, label: u.floor }));
            return [...seen.values()].sort((a, b) => a.order - b.order);
        },
        /* Kartica etaže vodi na pročelje s tom etažom istaknutom. */
        focusFloor(order) {
            this.view = 'fasada';
            this.hover = null;
            this.floorFocus = order;
        },

        /* --- fasada --- */
        unit(code) {
            return this.units.find((u) => u.code === code);
        },
        get hoverUnit() {
            return this.hover ? this.unit(this.hover) : null;
        },
        floorActive(fl) {
            return fl.units.includes(this.hover) || (this.floorFocus === fl.order);
        },
        floorDimmed(fl) {
            return this.floorFocus !== null && this.floorFocus !== fl.order;
        },
        floorFill(fl) {
            if (this.floorDimmed(fl)) return 'rgba(21,16,16,.62)';
            if (this.floorActive(fl)) return 'rgba(181,80,47,.55)';
            const u = this.unit(fl.units[0]);
            return u?.status === 'prodano' ? 'rgba(21,16,16,.35)' : 'rgba(181,80,47,0)';
        },
        floorStroke(fl) {
            if (this.floorActive(fl)) return '#F4EEE5';
            return this.floorDimmed(fl) ? 'rgba(244,238,229,0)' : 'rgba(244,238,229,.55)';
        },
        labelClass(fl) {
            if (this.floorDimmed(fl)) return 'bg-soot/70 text-cream/50';
            return this.floorActive(fl) ? 'bg-cream text-soot scale-110' : 'bg-soot/85 text-cream';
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
            const list = this.units;
            const i = list.findIndex((u) => u.code === this.activeCode);
            this.activeCode = list[(i + dir + list.length) % list.length].code;
        },
        /* --- prostorni prikazi interijera --- */
        get currentRender() {
            return this.render === null ? null : this.active?.interiors[this.render] ?? null;
        },
        showRender(index) {
            this.render = index;
            this.$nextTick(() => this.$root.querySelector('[x-ref="thumbs"] [class~="border-cream"]')?.scrollIntoView({ block: 'nearest', inline: 'center' }));
        },
        stepRender(dir) {
            if (this.render === null) return;
            const count = this.active.interiors.length;
            this.showRender((this.render + dir + count) % count);
        },
        escape() {
            if (this.shareOpen) {
                this.shareOpen = false;
                return;
            }
            if (this.tourOpen) {
                this.tourOpen = false;
                return;
            }
            if (this.render !== null) {
                this.render = null;
                return;
            }
            this.close();
        },
        /* --- dijeljenje --- */
        openShare() {
            this.copied = false;
            this.shareOpen = true;
        },
        shareText(u) {
            return `Stan ${u.code} · ${u.roomLabel || 'Stan'}, ${fmt(u.area)} m² — ${project}`;
        },
        shareTargets(u) {
            const url = encodeURIComponent(u.url);
            const subject = encodeURIComponent(this.shareText(u));
            const message = encodeURIComponent(`${this.shareText(u)} ${u.url}`);

            return [
                { name: 'WhatsApp', color: '#25D366', href: `https://wa.me/?text=${message}`, newTab: true },
                { name: 'Viber', color: '#7360F2', href: `viber://forward?text=${message}`, newTab: false },
                { name: 'Facebook', color: '#1877F2', href: `https://www.facebook.com/sharer/sharer.php?u=${url}`, newTab: true },
                { name: 'E-mail', color: '#B5502F', href: `mailto:?subject=${subject}&body=${message}`, newTab: false },
            ];
        },
        async copyLink() {
            try {
                await navigator.clipboard.writeText(this.active.url);
                this.copied = true;
            } catch {
                this.$root.querySelector('[x-ref="shareLink"]')?.select();
            }
        },
        async shareNatively() {
            try {
                await navigator.share({ title: this.shareText(this.active), url: this.active.url });
                this.shareOpen = false;
            } catch {
                // Korisnik je zatvorio izbornik uređaja.
            }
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

        /* --- URL (?prikaz=…&kat=…&stan=…) --- */
        readUrl() {
            const q = new URLSearchParams(window.location.search);
            const floor = this.floorOptions.find((f) => String(f.order) === q.get('kat'));
            if (floor) this.floorFocus = floor.order;
            if (q.get('prikaz') === 'popis') this.view = 'lista';
            if (q.get('stan')) this.open(q.get('stan'));
        },
        writeUrl() {
            const q = new URLSearchParams();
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
initHeroSlides();
initReveal();
