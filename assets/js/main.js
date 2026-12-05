/* ==========================================================
   Main script: nav, slider, tabs, carousel, picker, pesan WA, kredit
   ========================================================== */
const $  = (s, el = document) => el.querySelector(s);
const $$ = (s, el = document) => [...el.querySelectorAll(s)];
const rupiah = n => 'Rp' + Math.round(n).toLocaleString('id-ID');
const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

/* ---------- Dropdown custom (menggantikan tampilan <select> bawaan browser) ----------
   <select> asli tetap ada (tersembunyi) sehingga form, onchange, dan script lain tetap jalan.
   Pilihan di dropdown custom -> select.value + event 'change'. Tambah data-native untuk mengecualikan. */
const CHEVRON = '<svg class="cs-chev" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
const CHECK = '<svg class="cs-check" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
let csOpen = null;
const enhanceSelect = sel => {
    // data-native = selalu pakai pilihan bawaan HP/browser; data-native="mobile" = hanya di layar kecil
    const nat = sel.dataset.native;
    if ((nat !== undefined && (nat !== 'mobile' || matchMedia('(max-width: 860px)').matches)) || sel.multiple || sel.closest('.cs')) return;
    const wrap = document.createElement('div');
    wrap.className = 'cs' + (sel.classList.contains('input-sm') ? ' cs-sm' : '');
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = sel.className + ' cs-trigger';
    btn.setAttribute('aria-haspopup', 'listbox');
    btn.setAttribute('aria-expanded', 'false');
    if (sel.getAttribute('aria-label')) btn.setAttribute('aria-label', sel.getAttribute('aria-label'));
    const list = document.createElement('ul');
    list.className = 'cs-list';
    list.setAttribute('role', 'listbox');
    list.tabIndex = -1;
    sel.parentNode.insertBefore(wrap, sel);
    wrap.append(btn, list, sel);           // tombol duluan: klik teks <label> membuka dropdown
    sel.classList.add('cs-native');
    sel.tabIndex = -1;
    sel.setAttribute('aria-hidden', 'true');

    let active = -1;
    const opts = () => [...sel.options];
    const label = () => {
        const o = sel.options[sel.selectedIndex];
        btn.innerHTML = `<span class="cs-value">${esc(o ? o.text : '')}</span>${CHEVRON}`;
    };
    const build = () => {
        list.innerHTML = opts().map((o, i) =>
            `<li role="option" data-i="${i}" class="cs-opt${o.selected ? ' is-selected' : ''}${o.disabled ? ' is-disabled' : ''}" aria-selected="${o.selected}">${CHECK}<span>${esc(o.text)}</span></li>`).join('');
        label();
    };
    const highlight = i => {
        const items = $$('.cs-opt', list);
        if (!items.length) return;
        active = Math.max(0, Math.min(items.length - 1, i));
        items.forEach((li, n) => li.classList.toggle('is-active', n === active));
        items[active].scrollIntoView({ block: 'nearest' });
    };
    const open = () => {
        if (csOpen && csOpen !== close) csOpen();
        build();
        // buka ke atas bila ruang di bawah tidak cukup
        const r = btn.getBoundingClientRect();
        wrap.classList.toggle('is-up', window.innerHeight - r.bottom < 280 && r.top > window.innerHeight - r.bottom);
        list.style.top = wrap.classList.contains('is-up') ? '' : (btn.offsetTop + btn.offsetHeight + 6) + 'px';
        list.style.bottom = wrap.classList.contains('is-up') ? (wrap.offsetHeight - btn.offsetTop + 6) + 'px' : '';
        wrap.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
        highlight(sel.selectedIndex);
        csOpen = close;
    };
    const close = () => {
        wrap.classList.remove('is-open');
        btn.setAttribute('aria-expanded', 'false');
        if (csOpen === close) csOpen = null;
    };
    const pick = i => {
        const o = sel.options[i];
        if (!o || o.disabled) return;
        const changed = sel.selectedIndex !== i;
        sel.selectedIndex = i;
        label();
        close();
        btn.focus();
        if (changed) {                       // sama seperti <select> bawaan: 'input' lalu 'change'
            sel.dispatchEvent(new Event('input', { bubbles: true }));
            sel.dispatchEvent(new Event('change', { bubbles: true }));
        }
    };

    btn.addEventListener('click', () => wrap.classList.contains('is-open') ? close() : open());
    list.addEventListener('mousedown', e => e.preventDefault());   // jangan curi fokus
    list.addEventListener('click', e => { const li = e.target.closest('.cs-opt'); if (li) pick(+li.dataset.i); });
    list.addEventListener('mousemove', e => { const li = e.target.closest('.cs-opt'); if (li && +li.dataset.i !== active) highlight(+li.dataset.i); });
    btn.addEventListener('keydown', e => {
        const isOpen = wrap.classList.contains('is-open');
        if (['ArrowDown', 'ArrowUp'].includes(e.key)) {
            e.preventDefault();
            if (!isOpen) return open();
            highlight(active + (e.key === 'ArrowDown' ? 1 : -1));
        } else if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            isOpen ? pick(active) : open();
        } else if (e.key === 'Escape' && isOpen) {
            e.preventDefault(); close();
        } else if (e.key === 'Tab') {
            close();
        } else if (e.key.length === 1 && isOpen) {           // ketik huruf -> lompat ke pilihan
            const i = opts().findIndex(o => o.text.toLowerCase().startsWith(e.key.toLowerCase()));
            if (i >= 0) highlight(i);
        }
    });
    sel.addEventListener('change', label);                    // perubahan dari script lain
    new MutationObserver(build).observe(sel, { childList: true, subtree: true, attributes: true });
    build();
};
$$('select').forEach(enhanceSelect);

/* ---------- Kalender custom (menggantikan <input type="date"> bawaan browser) ----------
   Input asli tetap ada (tersembunyi) sehingga nilai YYYY-MM-DD, min/max dan required tetap jalan.
   Tambah data-native untuk mengecualikan. */
const BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
const CAL_ICON = '<svg class="dp-ico" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>';
const navIcon = d => `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="${d}"/></svg>`;
const ymd = d => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
const parseYmd = s => { const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(s || ''); return m ? new Date(+m[1], m[2] - 1, +m[3]) : null; };

const enhanceDate = inp => {
    if (inp.dataset.native !== undefined || inp.closest('.dp')) return;
    const wrap = document.createElement('div');
    wrap.className = 'dp cs';
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = inp.className + ' cs-trigger dp-trigger';
    btn.setAttribute('aria-haspopup', 'dialog');
    btn.setAttribute('aria-expanded', 'false');
    const pop = document.createElement('div');
    pop.className = 'cs-list dp-pop';
    pop.setAttribute('role', 'dialog');
    pop.setAttribute('aria-label', 'Pilih tanggal');
    inp.parentNode.insertBefore(wrap, inp);
    wrap.append(btn, pop, inp);
    inp.classList.add('cs-native');
    inp.tabIndex = -1;
    inp.setAttribute('aria-hidden', 'true');

    const today = new Date(); today.setHours(0, 0, 0, 0);
    let view = new Date(today.getFullYear(), today.getMonth(), 1);
    let focus = null;
    const min = () => parseYmd(inp.min), max = () => parseYmd(inp.max);
    const allowed = d => (!min() || d >= min()) && (!max() || d <= max());

    const label = () => {
        const d = parseYmd(inp.value);
        btn.innerHTML = `<span class="cs-value${d ? '' : ' dp-placeholder'}">${d ? `${HARI[d.getDay()]}, ${d.getDate()} ${BULAN[d.getMonth()]} ${d.getFullYear()}` : 'Pilih tanggal'}</span>${CAL_ICON}`;
    };

    const render = (slide = 0) => {
        const y = view.getFullYear(), m = view.getMonth();
        const first = new Date(y, m, 1);
        const lead = (first.getDay() + 6) % 7;            // minggu mulai Senin
        const days = new Date(y, m + 1, 0).getDate();
        const sel = inp.value;
        const prevOk = !min() || new Date(y, m, 0) >= new Date(min().getFullYear(), min().getMonth(), 1);
        const nextOk = !max() || new Date(y, m + 1, 1) <= max();
        let cells = '';
        for (let i = 0; i < lead; i++) cells += '<span class="dp-empty"></span>';
        for (let n = 1; n <= days; n++) {
            const d = new Date(y, m, n), key = ymd(d), ok = allowed(d);
            const cls = ['dp-day', key === sel && 'is-selected', +d === +today && 'is-today', focus && key === ymd(focus) && 'is-focus'].filter(Boolean).join(' ');
            cells += `<button type="button" class="${cls}" data-d="${key}"${ok ? '' : ' disabled'} tabindex="-1" aria-label="${HARI[d.getDay()]}, ${n} ${BULAN[m]} ${y}"${key === sel ? ' aria-pressed="true"' : ''}>${n}</button>`;
        }
        pop.innerHTML = `
            <div class="dp-head">
                <button type="button" class="dp-nav" data-nav="-1" aria-label="Bulan sebelumnya"${prevOk ? '' : ' disabled'}>${navIcon('m15 18-6-6 6-6')}</button>
                <strong>${BULAN[m]} ${y}</strong>
                <button type="button" class="dp-nav" data-nav="1" aria-label="Bulan berikutnya"${nextOk ? '' : ' disabled'}>${navIcon('m9 18 6-6-6-6')}</button>
            </div>
            <div class="dp-week">${['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'].map(h => `<span>${h}</span>`).join('')}</div>
            <div class="dp-grid${slide ? (slide > 0 ? ' slide-next' : ' slide-prev') : ''}">${cells}</div>
            <div class="dp-foot">
                <button type="button" class="dp-link" data-clear>Hapus</button>
                <button type="button" class="dp-link" data-first>Tanggal terdekat</button>
            </div>`;
    };

    const go = delta => { view = new Date(view.getFullYear(), view.getMonth() + delta, 1); render(delta); };
    const open = () => {
        if (csOpen && csOpen !== close) csOpen();
        const d = parseYmd(inp.value) || (min() && min() > today ? min() : today);
        view = new Date(d.getFullYear(), d.getMonth(), 1);
        focus = d;
        render();
        const r = btn.getBoundingClientRect();
        wrap.classList.toggle('is-up', window.innerHeight - r.bottom < 380 && r.top > window.innerHeight - r.bottom);
        pop.style.top = wrap.classList.contains('is-up') ? '' : (btn.offsetTop + btn.offsetHeight + 6) + 'px';
        pop.style.bottom = wrap.classList.contains('is-up') ? (wrap.offsetHeight - btn.offsetTop + 6) + 'px' : '';
        wrap.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
        csOpen = close;
    };
    const close = () => {
        wrap.classList.remove('is-open');
        btn.setAttribute('aria-expanded', 'false');
        if (csOpen === close) csOpen = null;
    };
    const pick = key => {
        const changed = inp.value !== key;
        inp.value = key;
        label(); close(); btn.focus();
        if (changed) {
            inp.dispatchEvent(new Event('input', { bubbles: true }));
            inp.dispatchEvent(new Event('change', { bubbles: true }));
        }
    };
    const firstAllowed = () => { const d = new Date(Math.max(+today, +(min() || today))); return allowed(d) ? d : null; };

    btn.addEventListener('click', () => wrap.classList.contains('is-open') ? close() : open());
    pop.addEventListener('mousedown', e => e.preventDefault());   // jangan curi fokus dari tombol
    pop.addEventListener('click', e => {
        e.preventDefault();                                      // popup ada di dalam <label>: jangan ikut "klik" tombol pemicu
        const t = e.target.closest('button');
        if (!t || t.disabled) return;
        if (t.dataset.nav) go(+t.dataset.nav);
        else if (t.dataset.d) pick(t.dataset.d);
        else if (t.hasAttribute('data-clear')) { inp.value = ''; label(); close(); btn.focus(); inp.dispatchEvent(new Event('change', { bubbles: true })); }
        else if (t.hasAttribute('data-first')) { const d = firstAllowed(); if (d) pick(ymd(d)); }
    });
    btn.addEventListener('keydown', e => {
        const isOpen = wrap.classList.contains('is-open');
        const step = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 }[e.key];
        if (step !== undefined) {
            e.preventDefault();
            if (!isOpen) return open();
            const n = new Date(focus); n.setDate(n.getDate() + step);
            if (!allowed(n)) return;
            focus = n;
            const delta = (n.getFullYear() - view.getFullYear()) * 12 + n.getMonth() - view.getMonth();
            if (delta) { view = new Date(n.getFullYear(), n.getMonth(), 1); render(delta); } else render();
        } else if (e.key === 'PageUp' || e.key === 'PageDown') {
            if (!isOpen) return;
            e.preventDefault(); go(e.key === 'PageDown' ? 1 : -1);
        } else if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            isOpen && focus && allowed(focus) ? pick(ymd(focus)) : open();
        } else if (e.key === 'Escape' && isOpen) {
            e.preventDefault(); close();
        } else if (e.key === 'Tab') close();
    });
    // Form tidak valid (required kosong) -> tandai tombolnya, bukan input tersembunyi
    inp.addEventListener('invalid', () => { btn.classList.add('is-invalid'); btn.focus(); });
    inp.addEventListener('change', () => { btn.classList.toggle('is-invalid', inp.required && !inp.value); label(); });
    label();
};
$$('input[type="date"]').forEach(enhanceDate);

document.addEventListener('click', e => { if (csOpen && !e.target.closest('.cs.is-open')) csOpen(); });
window.addEventListener('resize', () => csOpen && csOpen());

/* ---------- Mobile nav ---------- */
$('#navToggle')?.addEventListener('click', e => {
    const open = $('#mainNav').classList.toggle('is-open');
    e.currentTarget.classList.toggle('is-open', open);
    document.documentElement.classList.toggle('nav-open', open);    // kunci scroll halaman saat menu HP terbuka
    e.currentTarget.setAttribute('aria-expanded', open ? 'true' : 'false');
});

/* ---------- Header: garis & bayangan tipis muncul setelah halaman di-scroll ---------- */
(() => {
    const hdr = $('[data-header]');
    if (!hdr) return;
    const set = () => hdr.classList.toggle('is-scrolled', scrollY > 8);
    addEventListener('scroll', set, { passive: true });
    set();
})();
/* Footer: titik halftone yang bergerak abstrak (ukuran titik mengikuti gelombang yang mengalir) */
$$('[data-ft-dots]').forEach(cv => {
    const ctx = cv.getContext('2d');
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const GAP = 13, MAXR = GAP * 0.42, ALPHA = 0.1;
    let W = 0, H = 0, raf = 0, visible = false, last = 0;

    const size = () => {
        const dpr = Math.min(devicePixelRatio || 1, 2);
        W = cv.clientWidth; H = cv.clientHeight;
        cv.width = W * dpr; cv.height = H * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    };
    const draw = t => {
        t /= 1000;
        ctx.clearRect(0, 0, W, H);
        ctx.fillStyle = `rgba(255,255,255,${ALPHA})`;
        ctx.beginPath();
        // dua "gumpalan" yang berkeliling pelan
        const bx = W * (0.5 + 0.35 * Math.sin(t * 0.21)), by = H * (0.3 + 0.2 * Math.cos(t * 0.17));
        const cx = W * (0.5 + 0.4 * Math.cos(t * 0.13 + 2)), cy = H * (0.25 + 0.2 * Math.sin(t * 0.19 + 1));
        for (let y = GAP / 2; y < H; y += GAP) {
            const fade = Math.max(0, 1 - y / (H * 0.95));           // makin ke bawah makin kecil
            if (fade <= 0) break;
            for (let x = GAP / 2; x < W; x += GAP) {
                const v = Math.sin(x * 0.011 + t * 0.6) + Math.sin(y * 0.017 - t * 0.45)
                        + Math.sin((x + y) * 0.007 + t * 0.3)
                        + 1.6 * Math.cos(Math.hypot(x - bx, y - by) * 0.018 - t * 0.9)
                        + 1.2 * Math.cos(Math.hypot(x - cx, y - cy) * 0.022 - t * 0.7);
                const n = (v / 6.8 + 1) / 2;                          // 0..1
                const r = MAXR * fade * Math.max(0, n * 1.25 - 0.15);
                if (r < 0.35) continue;
                ctx.moveTo(x + r, y);
                ctx.arc(x, y, r, 0, Math.PI * 2);
            }
        }
        ctx.fill();
    };
    const loop = t => {
        raf = 0;
        if (!visible) return;
        if (t - last > 33) { draw(t); last = t; }                    // ~30fps cukup halus & hemat
        raf = requestAnimationFrame(loop);
    };
    const start = () => { if (!raf && !calm) raf = requestAnimationFrame(loop); };

    size(); draw(performance.now());
    addEventListener('resize', () => { size(); draw(performance.now()); });
    let inView = false;
    const update = () => { visible = inView && !document.hidden; if (visible) start(); };
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(es => es.forEach(en => { inView = en.isIntersecting; update(); })).observe(cv);
    }
    document.addEventListener('visibilitychange', update);
});

/* Wordmark footer: huruf naik berurutan saat footer terlihat */
$$('[data-ft-word]').forEach(el => {
    if (!('IntersectionObserver' in window)) return el.classList.add('is-in');
    const io = new IntersectionObserver(es => es.forEach(en => {
        if (en.isIntersecting) { el.classList.add('is-in'); io.disconnect(); }
    }), { threshold: 0.2 });
    io.observe(el);
});
$$('[data-to-top]').forEach(a => a.addEventListener('click', e => { e.preventDefault(); scrollTo({ top: 0, behavior: 'smooth' }); }));
$$('.nav-item > .nav-link').forEach(btn => btn.addEventListener('click', () => {
    if (window.innerWidth <= 1100) btn.parentElement.classList.toggle('is-open');
}));

/* ---------- Hero slider ---------- */
$$('[data-slider]').forEach(slider => {
    const slides = $$('.hero-slide', slider), dots = $$('.dot', slider);
    if (slides.length < 2) return;
    let i = 0, timer;
    const go = n => {
        slides[i].classList.remove('is-active'); dots[i].classList.remove('is-active');
        i = (n + slides.length) % slides.length;
        slides[i].classList.add('is-active'); dots[i].classList.add('is-active');
    };
    const play = () => { clearInterval(timer); timer = setInterval(() => go(i + 1), 6000); };
    dots.forEach((d, n) => d.addEventListener('click', () => { go(n); play(); }));
    play();
});

/* ---------- Tabs filter (data-tabs="x" -> data-tabs-target="x") ---------- */
$$('[data-tabs]').forEach(tabs => {
    const target = $(`[data-tabs-target="${tabs.dataset.tabs}"]`, tabs.parentElement) || $(`[data-tabs-target="${tabs.dataset.tabs}"]`);
    $$('.tab', tabs).forEach(tab => tab.addEventListener('click', () => {
        $$('.tab', tabs).forEach(t => t.classList.toggle('is-active', t === tab));
        const f = tab.dataset.filter;
        $$('[data-cat]', target).forEach(el => el.hidden = f !== 'all' && el.dataset.cat !== f);
        target.scrollLeft = 0;
        target.dispatchEvent(new CustomEvent('tabs:filter', { detail: f }));
    }));
});

/* ---------- Katalog menu Model: kartu muncul berurutan lagi saat ganti tab ---------- */
$$('.mega-grid').forEach(grid => grid.addEventListener('tabs:filter', () => {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    $$('.mega-card:not([hidden])', grid).forEach((c, k) => {
        c.animate([{ opacity: 0, transform: 'translateY(10px)' }, { opacity: 1, transform: 'none' }],
            { duration: 500, delay: k * 45, easing: 'cubic-bezier(.2,.7,.2,1)', fill: 'backwards' });
        const im = $('img', c);
        im && im.animate([{ transform: 'translateX(-14px) scale(.97)' }, { transform: 'none' }],
            { duration: 800, delay: 50 + k * 45, easing: 'cubic-bezier(.2,.7,.2,1)', fill: 'backwards' });
    });
}));

/* ---------- Sorotan resmi (detail model): panggung sticky, slide berganti mengikuti scroll ---------- */
$$('[data-hl]').forEach(sec => {
    const track = $('.hl-track', sec);
    const steps = $$('.hl-step', sec);
    const n = steps.length;
    const desk = matchMedia('(min-width: 900px)');
    let cur = -1, ticking = false;

    const show = (i, p = 0) => {
        if (i !== cur) {
            cur = i;
            ['.hl-bg', '.hl-text', '.hl-img'].forEach(sel => $$(sel, sec).forEach(el => el.classList.toggle('is-on', +el.dataset.i === i)));
            steps.forEach((s, k) => {
                s.classList.toggle('is-on', k === i);
                s.classList.toggle('is-done', k < i);
                s.setAttribute('aria-selected', k === i ? 'true' : 'false');
            });
        }
        steps.forEach((s, k) => s.style.setProperty('--p', k === i ? p.toFixed(3) : k < i ? 1 : 0));
    };

    // Posisi scroll di dalam track -> slide aktif + progres slide itu (0..1)
    const update = () => {
        ticking = false;
        if (!desk.matches) return;
        const r = track.getBoundingClientRect();
        const run = r.height - (innerHeight - parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--header-h') || 68));
        const prog = Math.min(Math.max(-r.top / Math.max(run, 1), 0), 0.9999);
        const f = prog * n;
        show(Math.floor(f), f - Math.floor(f));
    };
    const onScroll = () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } };
    addEventListener('scroll', onScroll, { passive: true });
    addEventListener('resize', onScroll);
    desk.addEventListener?.('change', () => { show(Math.max(cur, 0), 0); update(); });

    steps.forEach((s, i) => s.addEventListener('click', () => {
        if (!desk.matches) return show(i, 1);
        const head = parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--header-h')) || 68;
        const run = track.offsetHeight - (innerHeight - head);
        const top = track.getBoundingClientRect().top + scrollY - head;
        scrollTo({ top: top + run * (i + 0.02) / n, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
    }));

    // HP: geser kiri/kanan di panggung untuk ganti sorotan
    let x0 = null;
    sec.addEventListener('touchstart', e => { x0 = e.touches[0].clientX; }, { passive: true });
    sec.addEventListener('touchend', e => {
        if (desk.matches || x0 === null) return;
        const dx = e.changedTouches[0].clientX - x0; x0 = null;
        if (Math.abs(dx) > 50) show(Math.min(Math.max(cur + (dx < 0 ? 1 : -1), 0), n - 1), 1);
    });

    show(0, 0);
    update();
});

/* ---------- Detail fitur: tab kelompok + rel kartu (geser / tombol) ---------- */
$$('[data-fd]').forEach(sec => {
    const tabs = $$('[data-fd-tab]', sec);
    const panels = $$('[data-fd-panel]', sec);
    const prev = $('[data-fd-prev]', sec), next = $('[data-fd-next]', sec);
    const count = $('[data-fd-count]', sec), bar = $('[data-fd-bar]', sec);
    const pad = v => String(v).padStart(2, '0');
    let rail = $('[data-fd-rail]', panels[0]);

    const step = () => { const c = rail.firstElementChild; return c ? c.getBoundingClientRect().width + parseFloat(getComputedStyle(rail).columnGap || 0) : rail.clientWidth; };
    const sync = () => {
        const total = rail.children.length;
        const max = rail.scrollWidth - rail.clientWidth;
        const first = Math.min(Math.round(rail.scrollLeft / step()), total - 1);
        const visible = Math.max(1, Math.round(rail.clientWidth / step()));
        const last = max <= 2 ? total : Math.min(total, first + visible);
        count.textContent = `${pad(last)} / ${pad(total)}`;
        bar.style.setProperty('--p', (last / total).toFixed(3));
        prev.disabled = rail.scrollLeft <= 2;
        next.disabled = rail.scrollLeft >= max - 2;
    };

    panels.forEach(p => $('[data-fd-rail]', p).addEventListener('scroll', () => requestAnimationFrame(sync), { passive: true }));
    prev.addEventListener('click', () => rail.scrollBy({ left: -step() }));
    next.addEventListener('click', () => rail.scrollBy({ left: step() }));

    tabs.forEach(t => t.addEventListener('click', () => {
        const i = +t.dataset.fdTab;
        tabs.forEach(x => { x.classList.toggle('is-active', x === t); x.setAttribute('aria-selected', x === t ? 'true' : 'false'); });
        panels.forEach(p => {
            const on = +p.dataset.fdPanel === i;
            p.hidden = !on;
            p.classList.remove('is-enter');
            if (on) {
                rail = $('[data-fd-rail]', p);
                rail.scrollLeft = 0;
                [...rail.children].forEach((c, k) => c.style.setProperty('--k', Math.min(k, 5)));
                void p.offsetWidth;
                p.classList.add('is-enter');
                setTimeout(() => p.classList.remove('is-enter'), 1100);
            }
        });
        t.scrollIntoView({ block: 'nearest', inline: 'nearest' });
        sync();
    }));
    addEventListener('resize', sync);
    sync();
});

/* ---------- Sorotan Fitur (detail model): kartu besar, cahaya ikut kursor, animasi ganti tab ---------- */
$$('[data-feat]').forEach(grid => {
    const cards = $$('.feat-card', grid);
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Animasi masuk: aktif begitu grid mulai terlihat (threshold 0, aman untuk grid yang sangat tinggi di HP).
    // Setelah selesai, kelas reveal dilepas agar efek hover kembali cepat.
    if ('IntersectionObserver' in window && !calm) {
        grid.classList.add('will-reveal');
        const io = new IntersectionObserver(([en]) => {
            if (!en.isIntersecting) return;
            io.disconnect();
            grid.classList.add('is-in');
            setTimeout(() => { grid.classList.remove('will-reveal', 'is-in'); cards.forEach(c => c.classList.remove('rv')); }, cards.length * 80 + 1000);
        }, { threshold: 0, rootMargin: '0px 0px -12% 0px' });
        io.observe(grid);
    }

    // Kartu pertama yang terlihat jadi kartu besar; animasi ulang saat ganti tab
    grid.addEventListener('tabs:filter', () => {
        const shown = cards.filter(c => !c.hidden);
        cards.forEach(c => c.classList.remove('is-lead', 'is-solo'));
        shown.forEach((c, n) => c.style.setProperty('--n', n));
        if (shown[0]) shown[0].classList.add('is-lead');
        if (shown.length === 1) shown[0].classList.add('is-solo');
        if (calm) return;
        grid.classList.remove('is-switching'); void grid.offsetWidth; grid.classList.add('is-switching');
        clearTimeout(grid._sw);
        grid._sw = setTimeout(() => grid.classList.remove('is-switching'), shown.length * 70 + 700); // pengaman: kartu pasti terlihat
    });

    // Cahaya merah mengikuti kursor
    if (matchMedia('(hover: hover)').matches) cards.forEach(c => c.addEventListener('pointermove', e => {
        const r = c.getBoundingClientRect();
        c.style.setProperty('--mx', (e.clientX - r.left) + 'px');
        c.style.setProperty('--my', (e.clientY - r.top) + 'px');
    }));
});

/* ---------- Carousel ---------- */
$$('[data-carousel]').forEach(c => {
    const track = $('.carousel-track', c);
    const step = () => track.clientWidth * 0.75;
    $('.prev', c)?.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
    $('.next', c)?.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));
});

/* ---------- Model picker (home) ---------- */
$$('[data-picker]').forEach(p => {
    $('[data-picker-select]', p).addEventListener('change', e => {
        $$('[data-slug]', p).forEach(el => el.hidden = el.dataset.slug !== e.target.value);
    });
});

/* ---------- Urutkan katalog (data-sort="x" -> data-sort-target="x") ---------- */
$$('[data-sort]').forEach(sel => {
    const grid = $(`[data-sort-target="${sel.dataset.sort}"]`);
    sel.addEventListener('change', () => {
        const [key, dir] = sel.value === 'order' ? ['order', 'asc'] : sel.value.split('-');
        [...grid.children]
            .sort((a, b) => (a.dataset[key] - b.dataset[key]) * (dir === 'desc' ? -1 : 1))
            .forEach(el => grid.appendChild(el));
    });
});

/* ---------- Bandingkan dari katalog (maks. 3) ---------- */
$$('[data-compare-tray]').forEach(tray => {
    const boxes = $$('[data-compare]');
    const update = () => {
        const picked = boxes.filter(b => b.checked);
        boxes.forEach(b => b.disabled = !b.checked && picked.length >= 3);
        tray.hidden = !picked.length;
        $('[data-compare-count]', tray).textContent = picked.length;
        $('[data-compare-names]', tray).textContent = picked.map(b => b.dataset.compare).join(', ');
        const q = picked.map((b, i) => 'abc'[i] + '=' + encodeURIComponent(b.value)).join('&');
        $('[data-compare-go]', tray).href = BASE_URL + 'bandingkan?' + q;
    };
    boxes.forEach(b => b.addEventListener('change', update));
    $('[data-compare-clear]', tray).addEventListener('click', () => { boxes.forEach(b => b.checked = false); update(); });
});

/* ---------- Lightbox galeri (hanya foto yang sudah ada) ---------- */
$$('[data-lightbox]').forEach(gal => {
    const view = $('[data-lightbox-view]'), img = $('img', view);
    const items = $$('[data-full]', gal).filter(b => $('img', b));
    let i = 0;
    const show = n => { i = (n + items.length) % items.length; img.src = items[i].dataset.full; view.hidden = false; };
    items.forEach((b, n) => b.addEventListener('click', () => show(n)));
    $('[data-lightbox-close]', view).addEventListener('click', () => view.hidden = true);
    $('[data-lightbox-prev]', view).addEventListener('click', () => show(i - 1));
    $('[data-lightbox-next]', view).addEventListener('click', () => show(i + 1));
    view.addEventListener('click', e => { if (e.target === view) view.hidden = true; });
    document.addEventListener('keydown', e => {
        if (view.hidden) return;
        if (e.key === 'Escape') view.hidden = true;
        if (e.key === 'ArrowLeft') show(i - 1);
        if (e.key === 'ArrowRight') show(i + 1);
    });
});

/* ---------- Galeri Customer: coverflow otomatis + dinding foto + lightbox ---------- */
$$('[data-cust-carousel]').forEach(root => {
    const slides = $$('.cg-slide', root);
    const backs = $$('.cg-backdrop-img');
    const counter = $('[data-cg-current]', root);
    const n = slides.length;
    const DELAY = 4500;
    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
    let cur = 0, elapsed = 0, last = 0;
    let hover = false, offscreen = false, lbOpen = false;

    // posisi tiap slide relatif ke slide tengah (jarak melingkar terpendek)
    const LAYOUT = {
        0: { x: 0,    s: 1,   ry: 0,  z: 0,    op: 1,   br: 1,   zi: 10 },
        1: { x: 74,   s: .8,  ry: 16, z: -120, op: .9,  br: .55, zi: 9 },
        2: { x: 132,  s: .62, ry: 24, z: -240, op: .5,  br: .35, zi: 8 },
        3: { x: 170,  s: .5,  ry: 28, z: -320, op: 0,   br: .3,  zi: 7 },
    };
    const render = () => {
        slides.forEach((el, i) => {
            let d = i - cur;
            if (d > n / 2) d -= n;
            if (d < -n / 2) d += n;
            const L = LAYOUT[Math.min(Math.abs(d), 3)], sign = Math.sign(d);
            el.style.setProperty('--x', sign * L.x + '%');
            el.style.setProperty('--s', L.s);
            el.style.setProperty('--ry', -sign * L.ry + 'deg');
            el.style.setProperty('--z', L.z + 'px');
            el.style.setProperty('--op', L.op);
            el.style.setProperty('--br', L.br);
            el.style.setProperty('--zi', L.zi);
            el.classList.toggle('is-center', d === 0);
            el.setAttribute('aria-hidden', d === 0 ? 'false' : 'true');
        });
        backs.forEach((b, i) => b.classList.toggle('is-active', i === cur));
        counter.textContent = String(cur + 1).padStart(2, '0');
    };
    const go = i => { cur = (i + n) % n; elapsed = 0; render(); };

    // autoplay (berhenti saat hover / tidak terlihat / lightbox terbuka; mati bila pengguna minta gerak minimal)
    const paused = () => reduced || hover || offscreen || lbOpen || document.hidden;
    const tick = t => {
        const dt = last ? t - last : 0; last = t;
        if (!paused() && n > 1) {
            elapsed += dt;
            if (elapsed >= DELAY) go(cur + 1);
        }
        requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);

    $('[data-cg-prev]', root).addEventListener('click', () => go(cur - 1));
    $('[data-cg-next]', root).addEventListener('click', () => go(cur + 1));
    const stage = $('.cg-stage', root);
    stage.addEventListener('mouseenter', () => hover = true);
    stage.addEventListener('mouseleave', () => hover = false);
    new IntersectionObserver(([e]) => offscreen = !e.isIntersecting, { threshold: .2 }).observe(root);
    root.addEventListener('keydown', e => {
        if (e.key === 'ArrowLeft') go(cur - 1);
        if (e.key === 'ArrowRight') go(cur + 1);
    });

    // geser (swipe / drag) + klik: slide samping -> pindah, slide tengah -> lightbox
    let startX = null, moved = false;
    stage.addEventListener('pointerdown', e => { startX = e.clientX; moved = false; });
    stage.addEventListener('pointermove', e => { if (startX !== null && Math.abs(e.clientX - startX) > 8) moved = true; });
    stage.addEventListener('pointerup', e => {
        if (startX === null) return;
        const dx = e.clientX - startX; startX = null;
        if (Math.abs(dx) > 40) return go(cur + (dx < 0 ? 1 : -1));
        if (moved) return;
        const slide = e.target.closest('.cg-slide');
        if (!slide) return;
        const i = +slide.dataset.index;
        i === cur ? openLb(i) : go(i);
    });
    stage.addEventListener('pointercancel', () => startX = null);

    // lightbox
    const lb = $('[data-cg-lightbox]'), lbImg = $('img', lb), lbCount = $('[data-cg-lb-count]', lb);
    let lbI = 0;
    const showLb = i => {
        lbI = (i + n) % n;
        const img = $('img', slides[lbI]);
        lbImg.src = img.src; lbImg.alt = img.alt;
        lbCount.textContent = `${lbI + 1} / ${n}`;
    };
    const openLb = i => { showLb(i); lb.hidden = false; lbOpen = true; };
    const closeLb = () => { lb.hidden = true; lbOpen = false; go(lbI); };
    $('[data-cg-close]', lb).addEventListener('click', closeLb);
    $('[data-cg-lb-prev]', lb).addEventListener('click', () => showLb(lbI - 1));
    $('[data-cg-lb-next]', lb).addEventListener('click', () => showLb(lbI + 1));
    lb.addEventListener('click', e => { if (e.target === lb) closeLb(); });
    document.addEventListener('keydown', e => {
        if (lb.hidden) return;
        if (e.key === 'Escape') closeLb();
        if (e.key === 'ArrowLeft') showLb(lbI - 1);
        if (e.key === 'ArrowRight') showLb(lbI + 1);
    });
    $$('[data-cg-open]').forEach(t => t.addEventListener('click', () => openLb(+t.dataset.cgOpen)));

    render();
});

/* ---------- Sub-nav aktif saat scroll (detail model) ---------- */
$$('[data-subnav]').forEach(nav => {
    const links = $$('.subnav-links a', nav);
    const obs = new IntersectionObserver(entries => entries.forEach(en => {
        if (en.isIntersecting) links.forEach(a => a.classList.toggle('is-active', a.hash === '#' + en.target.id));
    }), { rootMargin: '-40% 0px -55% 0px' });
    links.forEach(a => { const s = $(a.hash); if (s) obs.observe(s); });
});

/* ---------- Konfigurator varian x warna (detail model) ---------- */
$$('[data-config]').forEach(box => {
    const cfg = JSON.parse(box.dataset.config);
    const img = $('[data-config-img]', box), ph = $('[data-config-ph]', box);
    const swatches = $$('[data-color]', box), items = $$('[data-variant]', box);
    const state = { v: cfg.variants[0], c: cfg.colors[0] };
    const preloaded = new Set();
    let loadToken = 0, slideDir = 1, slideMode = 'fade';

    // mode 'wipe' = ganti warna (mobil diam, warna tersapu), 'fade' = ganti tipe/varian (pudar silang)
    const slideTo = (src, dir, mode) => {
        const first = img.hidden || !img.getAttribute('src');
        const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
        $$('.config-ghost', img.parentNode).forEach(g => g.remove());
        img.getAnimations?.().forEach(a => a.cancel());
        if (first || calm || !img.animate) {
            img.src = src; img.hidden = false;
            img.animate?.([{ opacity: 0 }, { opacity: 1 }], { duration: 400, easing: 'ease-out' });
            return;
        }
        // Mobil diam di tempat; hanya warnanya yang tersapu.
        // Salinan foto lama ditaruh di atas, lalu "dipotong" dari satu sisi sehingga warna baru terlihat.
        const ghost = img.cloneNode();
        ghost.removeAttribute('data-config-img');
        ghost.className = 'config-ghost';
        img.parentNode.appendChild(ghost);
        img.src = src;
        if (mode === 'fade') {
            const opt = { duration: 450, easing: 'ease-in-out', fill: 'forwards' };
            ghost.animate([{ opacity: 1 }, { opacity: 0 }], opt).onfinish = () => ghost.remove();
            img.animate([{ opacity: 0 }, { opacity: 1 }], { ...opt, fill: 'backwards' });
            setTimeout(() => ghost.remove(), 700); // pengaman
            return;
        }
        const from = 'inset(0 0 0 0)';
        const to = dir > 0 ? 'inset(0 100% 0 0)' : 'inset(0 0 0 100%)'; // warna baru datang dari sisi yang diklik
        const done = () => ghost.remove();
        setTimeout(done, 1300); // pengaman: salinan lama pasti hilang walau animasi/decode macet
        const run = () => {
            if (!ghost.isConnected) return;
            ghost.animate([{ clipPath: from }, { clipPath: to }], { duration: 750, easing: 'cubic-bezier(.65, 0, .35, 1)', fill: 'forwards' }).onfinish = done;
        };
        // Tunggu foto baru siap ditampilkan (maks. 250 ms) agar tidak ada kedipan kosong
        const ready = img.decode ? img.decode().catch(() => {}) : Promise.resolve();
        Promise.race([ready, new Promise(r => setTimeout(r, 250))]).then(run);
    };

    const render = () => {
        const { v, c } = state;
        const allowed = v.colors || cfg.colors.map(x => x.key);
        if (!allowed.includes(c.key)) state.c = cfg.colors.find(x => allowed.includes(x.key));

        swatches.forEach(s => {
            s.hidden = !allowed.includes(s.dataset.color);     // warna yang tidak tersedia di varian ini disembunyikan
            s.classList.toggle('is-active', s.dataset.color === state.c.key);
        });
        items.forEach(i => i.classList.toggle('is-active', i.dataset.variant === v.key));
        $('[data-color-name]', box).textContent = state.c.name;
        const extra = $('[data-color-extra]', box);
        extra.hidden = !state.c.extra;
        extra.textContent = state.c.extra ? '+ ' + rupiah(state.c.extra) + ' untuk warna ini' : '';

        // Foto: slide halus saat berganti (arah ikut urutan warna/varian)
        const photo = cfg.images[v.key]?.[state.c.key];
        const src = photo?.src;
        const note = $('[data-photo-note]', box);
        note.hidden = !photo || photo.exact;
        if (photo?.note) note.textContent = photo.note;
        if (src) {
            ph.hidden = true;
            if (img.getAttribute('src') !== src) {
                const token = ++loadToken, dir = slideDir, mode = slideMode;
                const pre = new Image();
                pre.onload = () => { if (token === loadToken) slideTo(src, dir, mode); };
                pre.src = src;
            }
        } else {
            img.hidden = true;
            ph.hidden = false;
            $('span', ph).textContent = cfg.path + state.c.key + '.webp';
        }

        $('[data-variant-name]', box).textContent = cfg.variants.length > 1 ? v.name : '';
        $('[data-config-price]', box).textContent = v.price ? rupiah(v.price + state.c.extra) : 'Hubungi kami';
        const diff = $('[data-price-diff]', box);
        if (diff) {
            diff.hidden = !v.diff;
            diff.innerHTML = v.diff ? `<b>+${rupiah(v.diff.amount)}</b> dari ${esc(v.diff.from)}` : '';
        }

        // Fitur tambahan varian (mis. Premium Package)
        // Fitur dibangun ulang hanya saat varian berganti, supaya animasi "mendarat" tidak terulang saat ganti warna
        const feat = $('[data-config-features]', box);
        if (feat.dataset.for !== v.key) {
            feat.dataset.for = v.key;
            feat.hidden = !v.features?.length;
            feat.innerHTML = v.features?.length
                ? '<p class="feat-title">Termasuk fitur tambahan:</p><ul>' + v.features.map((f, i) => `<li style="--i:${i}">${esc(f)}</li>`).join('') + '</ul>'
                : '';
        }
    };

    const order = (list, a, b) => Math.sign(list.indexOf(b) - list.indexOf(a)) || 1;
    swatches.forEach(s => s.addEventListener('click', () => {
        const next = cfg.colors.find(x => x.key === s.dataset.color);
        if (next === state.c) return;
        slideDir = order(cfg.colors, state.c, next);
        slideMode = 'wipe';
        state.c = next; render();
    }));
    items.forEach(i => i.addEventListener('click', () => {
        const next = cfg.variants.find(x => x.key === i.dataset.variant);
        if (next === state.v) return;
        slideDir = order(cfg.variants, state.v, next);
        slideMode = 'fade';
        state.v = next; render();
    }));

    // Muat semua foto di belakang layar agar pergantian warna instan
    Object.values(cfg.images).forEach(row => Object.values(row).forEach(p => {
        if (p && !preloaded.has(p.src)) { preloaded.add(p.src); new Image().src = p.src; }
    }));
    render();
});

/* ---------- Color swatches (detail model) ---------- */
$$('[data-colors]').forEach(box => {
    $$('[data-swatch]', box).forEach(sw => sw.addEventListener('click', () => {
        $$('[data-swatch]', box).forEach(s => s.classList.toggle('is-active', s === sw));
        $$('[data-color]', box).forEach(img => img.hidden = img.dataset.color !== sw.dataset.swatch);
        $('[data-color-name]', box).textContent = sw.dataset.label;
    }));
});

/* ---------- Qty stepper ---------- */
$$('[data-qty]').forEach(q => {
    const input = $('input', q);
    $$('[data-step]', q).forEach(b => b.addEventListener('click', () => {
        const max = +input.max || 99;
        input.value = Math.min(max, Math.max(1, (+input.value || 1) + +b.dataset.step));
        input.dispatchEvent(new Event('change'));
    }));
});

/* ---------- Pesan produk via WhatsApp (pengganti keranjang) ----------
   Link dibuat di PHP (wa_order_link). Di detail produk, jumlah dari [data-qty] ikut ditambahkan ke pesan. */
document.addEventListener('click', e => {
    const a = e.target.closest('[data-wa-order][data-qty-source]');
    if (!a) return;
    const qty = +$('[data-qty] input')?.value || 1;
    const url = new URL(a.href);
    url.searchParams.set('text', a.dataset.waOrder.replace('{qty}', qty > 1 ? ' sebanyak ' + qty + ' pcs' : ''));
    a.href = url.toString();
});
/* ---------- Simulasi kredit (pages/credit.php) ----------
   Bunga flat: cicilan = (pokok + pokok × bunga × tahun) / bulan */
$$('[data-credit]').forEach(box => {
    const { cars, init, wa, sales } = JSON.parse(box.dataset.credit);
    const q = s => $(s, box), qa = s => $$(s, box);
    const dp = q('[data-dp]'), rate = q('[data-rate]'), vbox = q('[data-variants]');
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const st = { car: cars.find(c => c.slug === init.model) || cars[0], price: 0, variant: '', months: 36 };
    const jt = n => n >= 1e6 ? 'Rp' + (n / 1e6).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' jt' : rupiah(n);
    const calc = months => {
        const dpAmt = st.price * dp.value / 100, loan = st.price - dpAmt;
        const interest = loan * ((+rate.value || 0) / 100) * (months / 12);
        return { dpAmt, loan, interest, monthly: (loan + interest) / months };
    };

    // Angka cicilan naik/turun halus
    const out = q('[data-r-monthly]');
    let shown = 0, raf = 0, safety = 0;
    const countTo = to => {
        cancelAnimationFrame(raf);
        clearTimeout(safety);
        safety = setTimeout(() => { cancelAnimationFrame(raf); out.textContent = rupiah(to); shown = to; }, 600); // pastikan angka akhir benar
        if (calm) { out.textContent = rupiah(to); shown = to; return; }
        const from = shown, t0 = performance.now(), dur = 450;
        const tick = now => {
            const p = Math.min(1, Math.max(0, (now - t0) / dur)), v = from + (to - from) * (1 - Math.pow(1 - p, 3));
            out.textContent = rupiah(v); shown = v;
            if (p < 1) raf = requestAnimationFrame(tick);
        };
        raf = requestAnimationFrame(tick);
    };

    // Ganti mobil di kartu hasil: fade out → ganti → fade in
    const carBox = q('.result-car'), rImg = q('[data-r-img]');
    let carToken = 0;
    const showCar = (first = false) => {
        const c = st.car, token = ++carToken;
        const swap = () => {
            if (token !== carToken) return;
            if (c.thumb) rImg.src = c.thumb; else rImg.removeAttribute('src');
            rImg.alt = c.name;
            q('[data-r-cat]').textContent = c.category;
            q('[data-r-name]').textContent = 'Mitsubishi ' + c.name + (st.variant && st.variant !== 'Mulai dari' ? ' ' + st.variant : '');
        };
        if (first || calm) return swap();
        carBox.classList.add('is-out');                       // fade out (transisi CSS)
        setTimeout(() => {
            if (token !== carToken) return;
            swap();
            let shownIn = false;
            const fadeIn = () => { if (!shownIn && token === carToken) { shownIn = true; carBox.classList.remove('is-out'); } };
            if (rImg.src && !rImg.complete) { rImg.onload = rImg.onerror = fadeIn; setTimeout(fadeIn, 600); } // jangan tunggu selamanya
            else fadeIn();
        }, 200);
    };

    const renderVariants = (animate = true) => {
        vbox.innerHTML = st.car.variants.map((v, i) =>
            `<button type="button" class="var-opt" role="radio" aria-checked="${v.price === st.price && v.name === st.variant}" data-i="${i}" style="animation-delay:${animate ? i * 40 : 0}ms${animate ? '' : ';animation:none'}"><span>${esc(v.name)}</span><small>${rupiah(v.price)}</small></button>`).join('');
    };

    const update = () => {
        const r = calc(st.months);
        dp.style.setProperty('--fill', ((dp.value - dp.min) / (dp.max - dp.min) * 100) + '%');
        q('[data-dp-amount]').textContent = rupiah(r.dpAmt);
        q('[data-dp-pct]').textContent = dp.value + '%';
        qa('[data-dp-set]').forEach(b => b.classList.toggle('is-active', b.dataset.dpSet === dp.value));
        qa('[data-tenor]').forEach(b => {
            b.setAttribute('aria-checked', +b.dataset.tenor === st.months);
            $('[data-est]', b).textContent = jt(calc(+b.dataset.tenor).monthly) + '/bln';
        });
        countTo(r.monthly);
        const yrs = st.months / 12;
        q('[data-r-sub]').textContent = `selama ${st.months} bulan (${yrs} tahun) · DP ${dp.value}%`;
        q('[data-r-dp]').textContent = rupiah(r.dpAmt);
        q('[data-r-loan]').textContent = rupiah(r.loan);
        q('[data-r-int]').textContent = rupiah(r.interest);
        q('[data-r-price]').textContent = rupiah(st.price);
        const total = r.dpAmt + r.loan + r.interest || 1;
        q('[data-bar-dp]').style.flexBasis = (r.dpAmt / total * 100) + '%';
        q('[data-bar-loan]').style.flexBasis = (r.loan / total * 100) + '%';
        q('[data-bar-int]').style.flexBasis = (r.interest / total * 100) + '%';
        $('[data-m-monthly]').textContent = rupiah(r.monthly) + '/bln';
        $('[data-m-sub]').textContent = `${st.months} bulan · DP ${dp.value}%`;

        const carName = 'Mitsubishi ' + st.car.name + (st.variant !== 'Mulai dari' ? ' ' + st.variant : '');
        const msg = `Halo Mas ${sales}, saya mau ajukan kredit:\n` +
            `• Mobil: ${carName}\n• Harga OTR: ${rupiah(st.price)}\n• DP ${dp.value}%: ${rupiah(r.dpAmt)}\n` +
            `• Tenor: ${st.months} bulan\n• Perkiraan cicilan: ${rupiah(r.monthly)}/bulan\n\nMohon info lebih lanjut. Terima kasih.`;
        q('[data-r-wa]').href = 'https://wa.me/' + wa + '?text=' + encodeURIComponent(msg);
    };

    const pickCar = (slug, first = false) => {
        st.car = cars.find(c => c.slug === slug) || cars[0];
        const v = (first && st.car.variants.find(x => x.price === init.price)) || st.car.variants[0];
        st.price = v.price; st.variant = v.name;
        qa('[data-car]').forEach(b => b.setAttribute('aria-checked', b.dataset.car === st.car.slug));
        renderVariants(!first);
        showCar(first);
        update();
    };

    box.addEventListener('click', e => {
        const car = e.target.closest('[data-car]'), vr = e.target.closest('.var-opt'),
              ten = e.target.closest('[data-tenor]'), chip = e.target.closest('[data-dp-set]');
        if (car && car.dataset.car !== st.car.slug) {
            pickCar(car.dataset.car);
            car.scrollIntoView({ behavior: calm ? 'auto' : 'smooth', block: 'nearest', inline: 'nearest' });
        } else if (vr) {
            const v = st.car.variants[+vr.dataset.i];
            st.price = v.price; st.variant = v.name;
            qa('.var-opt').forEach(b => b.setAttribute('aria-checked', b === vr));
            q('[data-r-name]').textContent = 'Mitsubishi ' + st.car.name + (v.name !== 'Mulai dari' ? ' ' + v.name : '');
            update();
        } else if (ten) { st.months = +ten.dataset.tenor; update(); }
        else if (chip) { dp.value = chip.dataset.dpSet; update(); }
    });
    dp.addEventListener('input', update);
    rate.addEventListener('input', update);

    // Bar ringkas HP: sembunyikan saat kartu hasil sudah terlihat
    const mbar = $('[data-mbar]');
    if (mbar && 'IntersectionObserver' in window) {
        new IntersectionObserver(([en]) => mbar.classList.toggle('is-hidden', en.isIntersecting), { threshold: .25 }).observe(q('.result-card'));
    }

    pickCar(st.car.slug, true);
    // Mobil terpilih langsung terlihat di deretan kartu
    const sel = q('.car-opt[aria-checked="true"]');
    if (sel) sel.parentNode.scrollLeft = sel.offsetLeft - sel.parentNode.offsetLeft - 2;
});
/* ---------- Profil sales: animasi masuk + zoom/tilt ikut kursor ---------- */
(() => {
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

    $$('[data-reveal]').forEach(sec => {
        if (calm || !('IntersectionObserver' in window)) return;
        sec.classList.add('will-reveal');
        const io = new IntersectionObserver(([en]) => {
            if (en.isIntersecting) { sec.classList.add('is-in'); io.disconnect(); }
        }, { threshold: .2 });
        io.observe(sec);
    });

    if (calm || !matchMedia('(hover: hover) and (pointer: fine)').matches) return;
    $$('[data-tilt]').forEach(el => {
        const frame = $('.sales-frame', el) || el;
        let raf = 0;
        const set = (x, y) => {
            cancelAnimationFrame(raf);
            raf = requestAnimationFrame(() => {
                el.style.setProperty('--mx', x.toFixed(3));
                el.style.setProperty('--my', y.toFixed(3));
                el.style.setProperty('--ry', ((x - .5) * 8).toFixed(2) + 'deg');
                el.style.setProperty('--rx', ((.5 - y) * 8).toFixed(2) + 'deg');
            });
        };
        frame.addEventListener('pointerenter', () => el.classList.add('is-hover'));
        frame.addEventListener('pointermove', e => {
            const r = frame.getBoundingClientRect();
            set((e.clientX - r.left) / r.width, (e.clientY - r.top) / r.height);
        });
        frame.addEventListener('pointerleave', () => { el.classList.remove('is-hover'); set(.5, .5); });
    });
})();

/* ---------- Pratinjau 360° (detail model) ----------
   Eksterior: frame putar sendiri (geser kiri/kanan + inersia, tombol, panah keyboard).
   Interior : panorama resmi dimuat ke iframe hanya saat tombol "Masuk ke kabin" ditekan (hemat kuota HP).
   Foto     : galeri sudut untuk model yang belum punya versi 360°. */
$$('[data-p360]').forEach(sec => {
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const stage = $('[data-p360-stage]', sec);
    const tabs = $$('[data-p360-tab]', sec), views = $$('[data-p360-view]', sec), ind = $('.p360-seg-ind', sec);

    // tab Eksterior / Interior + indikator yang bergeser
    const placeInd = () => {
        const on = tabs.find(t => t.classList.contains('is-on'));
        if (!on || !ind) return;
        ind.style.width = on.offsetWidth + 'px';
        ind.style.transform = `translateX(${on.offsetLeft}px)`;
    };
    tabs.forEach(t => t.addEventListener('click', () => {
        if (t.classList.contains('is-on')) return;
        tabs.forEach(x => { const on = x === t; x.classList.toggle('is-on', on); x.setAttribute('aria-selected', on); });
        views.forEach(v => {
            const on = v.dataset.p360View === t.dataset.p360Tab;
            v.hidden = !on; v.classList.toggle('is-on', on);
            if (on && !calm) v.animate?.([{ opacity: 0, transform: 'scale(.985)' }, { opacity: 1, transform: 'none' }], { duration: 420, easing: 'cubic-bezier(.2,.7,.2,1)' });
        });
        placeInd();
    }));
    placeInd();
    addEventListener('resize', placeInd);
    document.fonts?.ready.then(placeInd);
    if (tabs.length < 2) stage.classList.add('is-single');

    // layar penuh (overlay CSS: jalan juga di iPhone yang tidak mendukung Fullscreen API)
    const fullBtn = $('[data-p360-full]', sec);
    const setFull = on => {
        stage.classList.toggle('is-full', on);
        document.documentElement.classList.toggle('p360-lock', on);
        fullBtn.setAttribute('aria-label', on ? 'Tutup layar penuh' : 'Layar penuh');
        requestAnimationFrame(placeInd);
    };
    fullBtn?.addEventListener('click', () => setFull(!stage.classList.contains('is-full')));
    addEventListener('keydown', e => { if (e.key === 'Escape' && stage.classList.contains('is-full')) setFull(false); });

    /* --- Eksterior: putar 360° --- */
    $$('[data-p360-spin]', sec).forEach(box => {
        // dua set frame: HD (laptop/PC, layar penuh) & ringan (HP). Dipilih dari lebar tampilan × kepadatan layar.
        const hd = JSON.parse(box.dataset.p360Spin), n = hd.length;
        const sd = box.dataset.p360Small ? JSON.parse(box.dataset.p360Small) : hd;
        const want = () => box.clientWidth * Math.min(2, devicePixelRatio || 1) > 1000 ? hd : sd;
        let urls = sd;
        const view = box.closest('[data-p360-view]'), img = $('img', box);
        const degEl = $('[data-p360-deg]', view), prog = $('[data-p360-prog]', view);
        let pos = 0, shown = 0, loaded = false, ready = false, touched = false, raf = 0;

        // Setelah semua frame termuat, gambar lewat <canvas>: frame sudah ter-decode sehingga putaran mulus tanpa kedip.
        // Sebelum itu (atau kalau canvas gagal) cukup ganti src <img>.
        const frames = [];
        let cv = null, ctx = null;
        const draw = i => {
            const w = cv.clientWidth, h = cv.clientHeight, dpr = Math.min(2, devicePixelRatio || 1);
            if (cv.width !== Math.round(w * dpr) || cv.height !== Math.round(h * dpr)) { cv.width = Math.round(w * dpr); cv.height = Math.round(h * dpr); }
            const im = frames[i], s = Math.min(cv.width / im.naturalWidth, cv.height / im.naturalHeight);
            const dw = im.naturalWidth * s, dh = im.naturalHeight * s;
            ctx.clearRect(0, 0, cv.width, cv.height);
            ctx.drawImage(im, (cv.width - dw) / 2, (cv.height - dh) / 2, dw, dh);
        };
        const useCanvas = () => {
            if (frames.some(f => !f.naturalWidth)) return;
            cv = document.createElement('canvas');
            cv.setAttribute('aria-hidden', 'true');
            ctx = cv.getContext('2d');
            if (!ctx) { cv = null; return; }
            box.appendChild(cv);
            img.hidden = true;
            draw(shown);
            new ResizeObserver(() => { draw(shown); if (urls !== hd && want() === hd) upgrade(); }).observe(cv);
        };
        // tampilan membesar (mis. layar penuh): muat set HD di latar, tukar setelah semua siap
        let upgrading = false;
        const upgrade = () => {
            if (upgrading) return; upgrading = true;
            const next = []; let done = 0;
            hd.forEach((u, i) => {
                const im = new Image();
                im.onload = im.onerror = () => {
                    if (++done < n || next.some(f => !f.naturalWidth)) return;
                    next.forEach((f, k) => { frames[k] = f; });
                    urls = hd; draw(shown);
                };
                im.src = u; next[i] = im;
            });
        };

        const render = () => {
            const i = ((Math.round(pos) % n) + n) % n;
            if (i !== shown) {
                if (ctx) { shown = i; draw(i); }
                // frame belum termuat (koneksi lambat): tahan frame sekarang, jangan sampai mobil hilang
                else if (frames[i]?.naturalWidth) { shown = i; img.removeAttribute('srcset'); img.src = urls[i]; }
            }
            const a = Math.round((((pos % n) + n) % n) / n * 360) % 360;
            view.style.setProperty('--a', a);
            degEl.textContent = String(a).padStart(3, '0') + '°';
            box.setAttribute('aria-valuenow', a);
        };
        // animasi pos → target (untuk intro & tombol)
        const tween = (to, ms, ease = t => t < .5 ? 2 * t * t : 1 - (-2 * t + 2) ** 2 / 2) => {
            cancelAnimationFrame(raf);
            const from = pos, t0 = performance.now();
            const step = () => { const now = performance.now();
                const t = Math.min(1, Math.max(0, (now - t0) / ms));
                pos = from + (to - from) * ease(t); render();
                if (t < 1) raf = requestAnimationFrame(step);
            };
            raf = requestAnimationFrame(step);
        };
        const touch = () => { if (!touched) { touched = true; view.classList.add('is-touched'); } };

        // muat semua frame saat mendekati layar, lalu putar sekali sebagai petunjuk
        const load = () => {
            if (loaded) return; loaded = true;
            urls = want();
            let done = 0;
            urls.forEach((u, i) => {
                const im = new Image();
                const fin = () => {
                    prog.style.transform = `scaleX(${++done / n})`;
                    if (done === n) { useCanvas(); ready = true; view.classList.add('is-ready'); maybeIntro(); }
                };
                im.onload = () => { im.decode?.().catch(() => {}); fin(); };   // decode di latar, tidak ditunggu
                im.onerror = fin;
                im.src = u;
                frames[i] = im;
            });
        };
        let visible = false, introDone = false;
        const maybeIntro = () => {
            if (!ready || !visible || introDone || touched || calm) return;
            introDone = true;
            setTimeout(() => { if (!touched) tween(pos + n, 2600); }, 250);
        };
        new IntersectionObserver(([en]) => { if (en.isIntersecting) load(); }, { rootMargin: '400px 0px' }).observe(box);
        new IntersectionObserver(([en]) => { visible = en.isIntersecting; maybeIntro(); }, { threshold: .6 }).observe(box);

        // geser (mouse & sentuh). touch-action: pan-y → gulir halaman ke atas/bawah tetap jalan di HP
        let drag = null, vel = 0, lastX = 0, lastT = 0;
        box.addEventListener('pointerdown', e => {
            if (e.button) return;
            cancelAnimationFrame(raf); load(); touch();
            drag = { x: e.clientX, p: pos }; vel = 0; lastX = e.clientX; lastT = performance.now();
            try { box.setPointerCapture(e.pointerId); } catch {}
            box.classList.add('is-drag');
        });
        box.addEventListener('pointermove', e => {
            if (!drag) return;
            const perFrame = Math.max(14, box.clientWidth / n * .85);  // satu lebar layar ≈ satu putaran
            pos = drag.p + (e.clientX - drag.x) / perFrame;
            const now = performance.now(), dt = Math.max(1, now - lastT);
            vel = vel * .6 + ((e.clientX - lastX) / perFrame / dt) * .4;
            lastX = e.clientX; lastT = now;
            render();
        });
        const end = () => {
            if (!drag) return;
            drag = null; box.classList.remove('is-drag');
            if (calm || Math.abs(vel) < .002) return;
            // inersia: putaran melambat perlahan setelah dilepas
            let t0 = performance.now();
            const glide = () => { const now = performance.now();
                const dt = Math.max(0, now - t0); t0 = Math.max(t0, now);
                pos += vel * dt; vel *= Math.pow(.93, dt / 16); render();
                if (Math.abs(vel) > .0015) raf = requestAnimationFrame(glide);
            };
            raf = requestAnimationFrame(glide);
        };
        box.addEventListener('pointerup', end);
        box.addEventListener('pointercancel', end);
        box.addEventListener('keydown', e => {
            const d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
            if (!d) return;
            e.preventDefault(); touch(); load(); tween(Math.round(pos) + d, 220);
        });
        $$('[data-p360-step]', view).forEach(b => b.addEventListener('click', () => {
            touch(); load();
            tween(Math.round(pos) + Math.max(1, Math.round(n / 8)) * +b.dataset.p360Step, 520);
        }));
        render();
    });

    /* --- Interior: panorama resmi, dimuat sesuai permintaan --- */
    $$('[data-p360-pano]', sec).forEach(box => {
        $('[data-p360-enter]', box).addEventListener('click', () => {
            if (box.classList.contains('is-live')) return;
            const f = document.createElement('iframe');
            f.className = 'p360-frame';
            f.title = 'Panorama interior 360 derajat';
            f.allow = 'fullscreen; gyroscope; accelerometer; xr-spatial-tracking';
            f.addEventListener('load', () => box.classList.add('is-loaded'));
            f.src = box.dataset.p360Pano;
            box.appendChild(f);
            box.classList.add('is-live');
        });
    });
});
