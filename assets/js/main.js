/* ==========================================================
   Main script: nav, slider, tabs, carousel, picker, cart, kredit
   ========================================================== */
const $  = (s, el = document) => el.querySelector(s);
const $$ = (s, el = document) => [...el.querySelectorAll(s)];
const rupiah = n => 'Rp' + Math.round(n).toLocaleString('id-ID');
const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

/* ---------- Mobile nav ---------- */
$('#navToggle')?.addEventListener('click', () => $('#mainNav').classList.toggle('is-open'));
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

    const render = () => {
        const { v, c } = state;
        const allowed = v.colors || cfg.colors.map(x => x.key);
        if (!allowed.includes(c.key)) state.c = cfg.colors.find(x => allowed.includes(x.key));

        swatches.forEach(s => {
            s.disabled = !allowed.includes(s.dataset.color);
            s.classList.toggle('is-active', s.dataset.color === state.c.key);
        });
        items.forEach(i => i.classList.toggle('is-active', i.dataset.variant === v.key));
        $('[data-color-name]', box).textContent = state.c.name;
        const extra = $('[data-color-extra]', box);
        extra.hidden = !state.c.extra;
        extra.textContent = state.c.extra ? '+ ' + rupiah(state.c.extra) + ' untuk warna ini' : '';

        // Foto: fade halus saat berganti
        const photo = cfg.images[v.key]?.[state.c.key];
        const src = photo?.src;
        $('[data-photo-note]', box).hidden = !photo || photo.exact;
        if (src) {
            ph.hidden = true;
            if (img.getAttribute('src') !== src) {
                img.classList.add('is-loading');
                const pre = new Image();
                pre.onload = () => { img.src = src; img.hidden = false; requestAnimationFrame(() => img.classList.remove('is-loading')); };
                pre.src = src;
            }
        } else {
            img.hidden = true;
            ph.hidden = false;
            $('span', ph).textContent = cfg.path + state.c.key + '.webp';
        }

        $('[data-variant-name]', box).textContent = cfg.variants.length > 1 ? v.name : '';
        $('[data-config-price]', box).textContent = v.price ? rupiah(v.price + state.c.extra) : 'Hubungi kami';

        // Fitur tambahan varian (mis. Premium Package)
        const feat = $('[data-config-features]', box);
        feat.hidden = !v.features?.length;
        feat.innerHTML = v.features?.length
            ? '<p>Termasuk fitur tambahan:</p><ul>' + v.features.map(f => '<li>' + esc(f) + '</li>').join('') + '</ul>'
            : '';
    };

    swatches.forEach(s => s.addEventListener('click', () => {
        state.c = cfg.colors.find(x => x.key === s.dataset.color); render();
    }));
    items.forEach(i => i.addEventListener('click', () => {
        state.v = cfg.variants.find(x => x.key === i.dataset.variant); render();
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

/* ==========================================================
   Cart (localStorage) — tahap 2 bisa dipindah ke session/DB
   ========================================================== */
const Cart = {
    key: 'cart_v1',
    get() { try { return JSON.parse(localStorage.getItem(this.key)) || []; } catch { return []; } },
    save(items) { localStorage.setItem(this.key, JSON.stringify(items)); this.render(); },
    add(item, qty = 1) {
        const items = this.get();
        const found = items.find(i => i.slug === item.slug);
        found ? found.qty += qty : items.push({ ...item, qty });
        this.save(items);
    },
    setQty(slug, qty) { this.save(this.get().map(i => i.slug === slug ? { ...i, qty: Math.max(1, qty) } : i)); },
    remove(slug) { this.save(this.get().filter(i => i.slug !== slug)); },
    clear() { localStorage.removeItem(this.key); this.render(); },
    count() { return this.get().reduce((s, i) => s + i.qty, 0); },
    subtotal() { return this.get().reduce((s, i) => s + i.price * i.qty, 0); },

    render() {
        const n = this.count();
        $$('[data-cart-count]').forEach(el => { el.textContent = n; el.hidden = !n; });
        $$('[data-cart-subtotal]').forEach(el => el.textContent = rupiah(this.subtotal()));
        this.renderList();
        this.renderCheckout();
    },

    renderList() {
        const list = $('[data-cart-list]');
        if (!list) return;
        const items = this.get();
        $('[data-cart-empty]').hidden = items.length > 0;
        $('[data-cart-summary]').hidden = !items.length;
        list.innerHTML = items.map(i => `
            <div class="cart-item">
                <div class="ph"><span>${esc(i.slug)}</span></div>
                <div>
                    <a href="${BASE_URL}shop/${encodeURIComponent(i.slug)}"><h3>${esc(i.name)}</h3></a>
                    <span class="muted small">${rupiah(i.price)}</span>
                </div>
                <div class="qty sm">
                    <button data-dec="${esc(i.slug)}">−</button>
                    <input type="number" value="${i.qty}" min="1" data-set="${esc(i.slug)}">
                    <button data-inc="${esc(i.slug)}">+</button>
                </div>
                <button class="icon-btn" data-remove="${esc(i.slug)}" aria-label="Hapus">
                    <svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                </button>
            </div>`).join('');
    },

    renderCheckout() {
        const box = $('[data-checkout-items]');
        if (!box) return;
        const items = this.get();
        box.innerHTML = items.length
            ? items.map(i => `<div class="summary-item"><span>${esc(i.name)} × ${i.qty}</span><span>${rupiah(i.price * i.qty)}</span></div>`).join('')
            : `<p class="muted">Keranjang kosong. <a href="${BASE_URL}shop">Belanja dulu</a></p>`;
        $('[data-cart-input]').value = JSON.stringify(items.map(({ slug, qty }) => ({ slug, qty })));
        const ship = +($('input[name=kirim]:checked')?.dataset.ship || 0);
        $('[data-ship-cost]').textContent = ship ? rupiah(ship) : 'Gratis';
        $('[data-grand-total]').textContent = rupiah(this.subtotal() + ship);
    },
};
window.Cart = Cart;

// Tombol "Tambah ke Keranjang"
document.addEventListener('click', e => {
    const add = e.target.closest('[data-add-cart]');
    if (add) {
        const qtyInput = add.hasAttribute('data-qty-source') ? $('[data-qty] input') : null;
        Cart.add(JSON.parse(add.dataset.addCart), qtyInput ? +qtyInput.value || 1 : 1);
        const html = add.innerHTML;
        add.textContent = '✓ Ditambahkan';
        setTimeout(() => add.innerHTML = html, 1200);
        return;
    }
    const t = e.target.closest('[data-inc],[data-dec],[data-remove]');
    if (!t) return;
    const item = Cart.get().find(i => i.slug === (t.dataset.inc || t.dataset.dec || t.dataset.remove));
    if (!item) return;
    if (t.dataset.remove) Cart.remove(item.slug);
    else Cart.setQty(item.slug, item.qty + (t.dataset.inc ? 1 : -1));
});
document.addEventListener('change', e => {
    if (e.target.dataset.set) Cart.setQty(e.target.dataset.set, +e.target.value || 1);
    if (e.target.name === 'kirim') Cart.renderCheckout();
});
$('[data-checkout]')?.addEventListener('submit', e => {
    if (!Cart.count()) { e.preventDefault(); alert('Keranjang masih kosong.'); }
});
Cart.render();

/* ---------- Simulasi kredit ---------- */
$$('[data-credit]').forEach(box => {
    const model = $('[data-credit-model]', box), dp = $('[data-credit-dp]', box),
          tenor = $('[data-credit-tenor]', box), rate = $('[data-credit-rate]', box);
    const calc = () => {
        const price = +model.value, dpAmt = price * dp.value / 100, loan = price - dpAmt;
        const months = +tenor.value, interest = loan * (+rate.value / 100) * (months / 12);
        $('[data-dp-label]', box).textContent = dp.value + '%';
        $('[data-out-price]', box).textContent = rupiah(price);
        $('[data-out-dp]', box).textContent = rupiah(dpAmt);
        $('[data-out-loan]', box).textContent = rupiah(loan);
        $('[data-out-monthly]', box).textContent = rupiah((loan + interest) / months);
    };
    [model, dp, tenor, rate].forEach(el => el.addEventListener('input', calc));
    calc();
});
