// Public (server-rendered) site: progressive enhancements. Everything works without JS except the slider auto-play.
import 'flag-icons/css/flag-icons.min.css';

const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ---------- header, mobile menu, back to top ---------- */
const header = $('.site-header');
const toTop = $('#to-top');
const onScroll = () => {
    header?.classList.toggle('is-scrolled', window.scrollY > 8);
    toTop?.classList.toggle('opacity-0', window.scrollY < 700);
    toTop?.classList.toggle('pointer-events-none', window.scrollY < 700);
};
window.addEventListener('scroll', onScroll, { passive: true });
onScroll();
toTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }));

const toggle = $('#menu-toggle');
const mobileMenu = $('#mobile-menu');
toggle?.addEventListener('click', () => {
    const open = mobileMenu.classList.toggle('hidden') === false;
    toggle.setAttribute('aria-expanded', String(open));
});

/* ---------- scroll reveal ---------- */
if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => entries.forEach((e) => {
        if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
    }), { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    $$('.reveal').forEach((el) => io.observe(el));
} else {
    $$('.reveal').forEach((el) => el.classList.add('is-visible'));
}

/* ---------- animated counters ---------- */
$$('[data-count]').forEach((el) => {
    const target = parseFloat(el.dataset.count);
    const run = () => {
        if (reduceMotion) { el.textContent = target; return; }
        const start = performance.now();
        const tick = (now) => {
            const p = Math.min((now - start) / 1200, 1);
            el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((en) => en[0].isIntersecting && (run(), io.disconnect()));
        io.observe(el);
    } else run();
});

/* ---------- hero slider ---------- */
$$('[data-slider]').forEach((root) => {
    const slides = $$('[data-slide]', root);
    if (slides.length < 2) return;
    const dots = $$('[data-dot]', root);
    const bar = $('[data-progress]', root);
    const counter = $('[data-counter]', root);
    const delay = parseInt(root.dataset.autoplay || '7000', 10);
    let index = 0;
    let timer = null;
    let paused = false;
    if (bar) bar.style.setProperty('--dur', delay + 'ms');

    const restart = () => {
        clearTimeout(timer);
        if (bar) { bar.classList.remove('run'); void bar.offsetWidth; if (!paused && !reduceMotion) bar.classList.add('run'); }
        if (!paused && !reduceMotion) timer = setTimeout(() => go(index + 1), delay);
    };
    const go = (n) => {
        index = (n + slides.length) % slides.length;
        slides.forEach((s, k) => {
            const on = k === index;
            s.classList.toggle('is-active', on);
            s.setAttribute('aria-hidden', String(!on));
            $$('a, button', s).forEach((el) => (el.tabIndex = on ? 0 : -1));
        });
        dots.forEach((d, k) => { d.classList.toggle('is-active', k === index); d.setAttribute('aria-current', String(k === index)); });
        if (counter) counter.textContent = String(index + 1).padStart(2, '0') + ' / ' + String(slides.length).padStart(2, '0');
        restart();
    };
    const pause = () => { paused = true; restart(); };
    const resume = () => { paused = false; restart(); };

    $('[data-prev]', root)?.addEventListener('click', () => go(index - 1));
    $('[data-next]', root)?.addEventListener('click', () => go(index + 1));
    dots.forEach((d, k) => d.addEventListener('click', () => go(k)));
    root.addEventListener('mouseenter', pause);
    root.addEventListener('mouseleave', resume);
    root.addEventListener('focusin', pause);
    root.addEventListener('focusout', resume);
    root.addEventListener('keydown', (e) => { if (e.key === 'ArrowLeft') go(index - 1); if (e.key === 'ArrowRight') go(index + 1); });

    let x0 = null;
    root.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; }, { passive: true });
    root.addEventListener('touchend', (e) => {
        if (x0 === null) return;
        const dx = e.changedTouches[0].clientX - x0;
        if (Math.abs(dx) > 45) go(index + (dx < 0 ? 1 : -1));
        x0 = null;
    });
    document.addEventListener('visibilitychange', () => (document.hidden ? pause() : resume()));
    go(0);
});

/* ---------- carousels (testimonials) ---------- */
$$('[data-carousel]').forEach((root) => {
    const track = $('[data-track]', root);
    const dotsBox = $('[data-dots]', root);
    const pages = () => Math.max(1, Math.round(track.scrollWidth / track.clientWidth));
    const build = () => {
        if (!dotsBox) return;
        dotsBox.innerHTML = '';
        for (let i = 0; i < pages(); i++) {
            const b = document.createElement('button');
            b.type = 'button'; b.className = 'carousel-dot'; b.setAttribute('aria-label', 'Go to page ' + (i + 1));
            b.addEventListener('click', () => track.scrollTo({ left: i * track.clientWidth, behavior: 'smooth' }));
            dotsBox.appendChild(b);
        }
        sync();
    };
    const sync = () => {
        if (!dotsBox) return;
        const i = Math.round(track.scrollLeft / track.clientWidth);
        [...dotsBox.children].forEach((d, k) => d.classList.toggle('is-active', k === i));
    };
    $('[data-prev]', root)?.addEventListener('click', () => track.scrollBy({ left: -track.clientWidth * 0.9, behavior: 'smooth' }));
    $('[data-next]', root)?.addEventListener('click', () => track.scrollBy({ left: track.clientWidth * 0.9, behavior: 'smooth' }));
    track.addEventListener('scroll', sync, { passive: true });
    window.addEventListener('resize', build);
    build();
});

/* ---------- lite YouTube ---------- */
$$('[data-yt]').forEach((el) => {
    el.addEventListener('click', () => {
        const iframe = document.createElement('iframe');
        iframe.src = `https://www.youtube-nocookie.com/embed/${el.dataset.yt}?autoplay=1&rel=0`;
        iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
        iframe.allowFullscreen = true;
        iframe.title = el.dataset.title || 'Video';
        el.innerHTML = '';
        el.appendChild(iframe);
    }, { once: true });
});

/* ---------- services filters ---------- */
const grid = $('#service-grid');
if (grid) {
    const cards = $$('.svc-card', grid);
    const qInput = $('#svc-search');
    const sortSel = $('#svc-sort');
    const typeRadios = $$('input[name="type"]');
    const countryBoxes = $$('input[name="country"]');
    const count = $('#svc-count');
    const empty = $('#svc-empty');
    const clear = $$('[data-clear]');
    const panel = $('#filters');
    $('[data-filter-toggle]')?.addEventListener('click', (e) => {
        const open = panel.classList.toggle('hidden') === false;
        e.currentTarget.setAttribute('aria-expanded', String(open));
    });

    const params = new URLSearchParams(location.search);
    if (params.get('q')) qInput.value = params.get('q');
    typeRadios.forEach((r) => (r.checked = r.value === (params.get('type') || '')));
    const initialCountries = (params.get('country') || '').split(',').filter(Boolean);
    countryBoxes.forEach((c) => (c.checked = initialCountries.includes(c.value)));
    if (params.get('sort') && sortSel) sortSel.value = params.get('sort');

    const apply = () => {
        const q = qInput.value.trim().toLowerCase();
        const type = (typeRadios.find((r) => r.checked) || {}).value || '';
        const chosen = countryBoxes.filter((c) => c.checked).map((c) => c.value);
        let shown = 0;
        cards.forEach((card) => {
            const ok = (!q || card.dataset.title.includes(q)) && (!type || card.dataset.type === type) && (!chosen.length || chosen.includes(card.dataset.country));
            card.classList.toggle('hidden', !ok);
            if (ok) shown++;
        });
        const sort = sortSel ? sortSel.value : '';
        const ordered = [...cards].sort((a, b) => (sort === 'az' ? a.dataset.title.localeCompare(b.dataset.title) : a.dataset.order - b.dataset.order));
        ordered.forEach((c) => grid.appendChild(c));
        count.textContent = `${shown} ${shown === 1 ? 'service' : 'services'}`;
        empty.classList.toggle('hidden', shown !== 0);

        const next = new URLSearchParams();
        if (q) next.set('q', q);
        if (type) next.set('type', type);
        if (chosen.length) next.set('country', chosen.join(','));
        if (sort) next.set('sort', sort);
        history.replaceState(null, '', location.pathname + (next.toString() ? '?' + next : ''));
        clear.forEach((c) => c.classList.toggle('hidden', !(q || type || chosen.length)));
    };
    [qInput, sortSel, ...typeRadios, ...countryBoxes].filter(Boolean).forEach((el) => el.addEventListener('input', apply));
    clear.forEach((c) => c.addEventListener('click', () => {
        qInput.value = ''; typeRadios.forEach((r) => (r.checked = r.value === '')); countryBoxes.forEach((b) => (b.checked = false)); apply();
    }));
    $('[data-more-countries]')?.addEventListener('click', (e) => {
        $$('[data-extra-country]').forEach((el) => el.classList.remove('hidden'));
        e.currentTarget.remove();
    });
    apply();
}

/* ---------- contact: branch tabs + lazy maps ---------- */
const tabs = $$('[data-branch-tab]');
if (tabs.length) {
    const panels = $$('[data-branch-panel]');
    const show = (id) => {
        tabs.forEach((t) => { const on = t.dataset.branchTab === id; t.classList.toggle('is-active', on); t.setAttribute('aria-selected', String(on)); });
        panels.forEach((p) => {
            const on = p.dataset.branchPanel === id;
            p.classList.toggle('hidden', !on);
            const frame = $('iframe[data-src]', p);
            if (on && frame && !frame.src) frame.src = frame.dataset.src;
        });
    };
    tabs.forEach((t) => t.addEventListener('click', () => show(t.dataset.branchTab)));
    show(tabs[0].dataset.branchTab);
}

/* ---------- table of contents ---------- */
const tocBox = $('[data-toc]');
const prose = $('[data-prose]');
if (tocBox && prose) {
    const heads = $$('h2, h3', prose);
    if (heads.length >= 3) {
        const links = heads.map((h, i) => {
            h.id = h.id || 's-' + i;
            const a = document.createElement('a');
            a.href = '#' + h.id; a.textContent = h.textContent;
            if (h.tagName === 'H3') a.style.paddingLeft = '1.5rem';
            tocBox.appendChild(a);
            return a;
        });
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => entries.forEach((e) => {
                if (e.isIntersecting) links.forEach((l) => l.classList.toggle('is-active', l.getAttribute('href') === '#' + e.target.id));
            }), { rootMargin: '-20% 0px -70% 0px' });
            heads.forEach((h) => io.observe(h));
        }
    } else {
        tocBox.closest('[data-toc-wrap]')?.classList.add('hidden');
    }
}
