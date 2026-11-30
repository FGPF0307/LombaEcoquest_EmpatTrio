/* =========================================================
   core.js — layout bersama (header/footer), helper, interaksi UI
   BACKEND(PHP): header & footer → ubah jadi partial `header.php` / `footer.php`
   ========================================================= */
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const fmt = n => typeof n === 'number' ? n.toLocaleString('id-ID') : n;
const tgl = d => new Date(d + 'T00:00:00').toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
const tglParts = d => { const x = new Date(d + 'T00:00:00'); return [x.getDate(), x.toLocaleDateString('id-ID', { month: 'short' })]; };
const rp = n => 'Rp ' + n.toLocaleString('id-ID');
const TONES = [['#2e9e6b', '#0c3b2c'], ['#f2b84a', '#c4721a'], ['#4aa3c7', '#1d5f86'], ['#a97be0', '#5a3a92'], ['#ee7d6f', '#a8322a'], ['#8dcc5a', '#3b7d1e']];

// Library Ikon Vektor SVG (Lucide-style)
const ICONS = {
  landmark: '<path d="M3 22h18"/><path d="M6 18v-7"/><path d="M10 18v-7"/><path d="M14 18v-7"/><path d="M18 18v-7"/><polygon points="12 2 20 7 4 7"/>',
  news: '<path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/>',
  chart: '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
  theater: '<path d="M2 10s3-3 3-8"/><path d="M22 10s-3-3-3-8"/><path d="M10 2c0 4.4-3.6 8-8 8"/><path d="M14 2c0 4.4 3.6 8 8 8"/><path d="M2 10s2 2 2 5"/><path d="M22 10s-2 2-2 5"/><path d="M8 15h8"/><path d="M2 22v-1a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v1"/><path d="M14 22v-1a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v1"/>',
  mountain: '<path d="m8 3 4 8 5-5 5 15H2L8 3z"/>',
  users: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
  bag: '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
  image: '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>',
  sprout: '<path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/>',
  home: '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
  map: '<polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/>',
  pin: '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
  calendar: '<rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
  megaphone: '<path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>',
  folder: '<path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"/>',
  wallet: '<path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>',
  download: '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
  file: '<path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/>',
  user: '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
  phone: '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
  mail: '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
  clock: '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
  chat: '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
  search: '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
  compass: '<circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>',
  shield: '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
  heart: '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
  grad: '<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>',
  briefcase: '<rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
  road: '<path d="M4 19 8 5"/><path d="m16 5 4 14"/><line x1="12" y1="8" x2="12" y2="6"/><line x1="12" y1="13" x2="12" y2="11"/><line x1="12" y1="18" x2="12" y2="16"/>',
  building: '<rect width="16" height="20" x="4" y="2" rx="2" ry="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/><path d="M12 10h.01"/><path d="M12 14h.01"/><path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/>',
  scroll: '<path d="M8 21h12a2 2 0 0 0 2-2v-2H10v2a2 2 0 1 1-4 0V5a2 2 0 1 0-4 0v3h4"/><path d="M19 17V5a2 2 0 0 0-2-2H4"/>',
  target: '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
  info: '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>',
  tag: '<path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/><path d="M7 7h.01"/>',
  share: '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>',
  ticket: '<path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/>',
  droplet: '<path d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5C6 11.1 5 13 5 15a7 7 0 0 0 7 7z"/>',
  zap: '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
  book: '<path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>',
  check: '<polyline points="20 6 9 17 4 12"/>',
  globe: '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
  instagram: '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>',
  youtube: '<path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/>',
  arrowUp: '<line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/>'
};

const ico = (name, cls = '') => `<svg class="ic ${cls}" viewBox="0 0 24 24" aria-hidden="true">${ICONS[name] || ICONS.sprout}</svg>`;

// Cadangan foto sesuai kategori agar relevan jika URL utama gagal dimuat
const FALLBACK_BY_CAT = {
  umkm: 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=800&q=80',
  makanan: 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=800&q=80',
  kerajinan: 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800&q=80',
  fashion: 'https://images.unsplash.com/photo-1528459801416-a9e53bbf4e17?w=800&q=80',
  pertanian: 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=800&q=80',
  orang: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=80',
  alam: 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=900&q=80'
};

window.imgFallback = (el, cat = 'alam') => {
  if (el.dataset.tried) return;
  el.dataset.tried = '1';
  el.src = FALLBACK_BY_CAT[cat] || FALLBACK_BY_CAT.alam;
};

const ph = (imgUrl, i = 0, cls = '', st = '', alt = 'Foto Desa Marga Mulya', cat = 'alam') => {
  const [a, b] = TONES[i % TONES.length];
  const src = imgUrl || FALLBACK_BY_CAT[cat] || FALLBACK_BY_CAT.alam;
  return `<div class="ph ${cls}" style="--a:${a};--b:${b};${st}"><img src="${src}" alt="${alt.replace(/"/g, '&quot;')}" onerror="imgFallback(this,'${cat}')"></div>`;
};


function toast(msg) { const t = $('.toast'); t.textContent = msg; t.classList.add('show'); clearTimeout(toast._t); toast._t = setTimeout(() => t.classList.remove('show'), 3200); }

/* ---------- Komponen / helper tampilan ---------- */
const heroBgSlides = (imgs = []) => {
  const list = imgs.length ? imgs : [FALLBACK_BY_CAT.alam];
  return `<div class="hero-bg" aria-hidden="true">${list.map((src, idx) => `<div class="slide ${idx === 0 ? 'active' : ''}" style="background-image:url('${src}')"></div>`).join('')}</div>`;
};

const pageHero = (title, sub, iconName, crumb, bgImgs = []) => `
<section class="phero">
  ${bgImgs.length ? heroBgSlides(bgImgs) : ''}
  <div class="container"><div class="crumb"><a href="index.html">Beranda</a> / <span>${crumb || title}</span></div><h1>${title}</h1><p>${sub}</p></div>
  <div class="em" aria-hidden="true">${ico(iconName)}</div>
</section>`;

const secHead = (k, t, d, cls = '') => `<div class="sec-head ${cls} reveal"><div><span class="kicker">${k}</span><h2>${t}</h2></div>${d ? `<p style="max-width:52ch">${d}</p>` : ''}</div>`;
const COL = ['#1b6b4a', '#e8a838', '#4aa3c7', '#e86a5c', '#9b6bd1', '#7cbf4a', '#f08cb0', '#8a8f98'];
const bars = (items, unit = '', cls = '') => { const m = Math.max(...items.map(i => i.v), 1); return `<div class="bars ${cls}">${items.map(i => `<div class="bar"><span class="bl">${i.l}</span><div class="bt"><div class="fill" style="--w:${(i.v / m * 100).toFixed(1)}%"></div></div><span class="bv">${fmt(i.v)}${unit}</span></div>`).join('')}</div>`; };
const donut = (items, unit = '') => { const t = items.reduce((a, i) => a + i.v, 0); let acc = 0; const seg = items.map((i, k) => { const s = acc / t * 100; acc += i.v; return `${COL[k % 8]} ${s}% ${acc / t * 100}%`; }).join(','); return `<div class="donut-wrap"><div class="donut" style="background:conic-gradient(${seg})"><div><b>${fmt(t)}</b><small>${unit}</small></div></div><ul class="legend">${items.map((i, k) => `<li><i style="background:${COL[k % 8]}"></i>${i.l}<b>${fmt(i.v)}</b><em>${(i.v / t * 100).toFixed(1)}%</em></li>`).join('')}</ul></div>`; };
const tbl = (head, rows) => `<div class="tbl-wrap"><table><thead><tr>${head.map(h => `<th>${h}</th>`).join('')}</tr></thead><tbody>${rows.map(r => `<tr>${r.map(c => `<td>${fmt(c)}</td>`).join('')}</tr>`).join('')}</tbody></table></div>`;
const minis = list => `<div class="minis">${list.map(m => `<div class="mini reveal"><i>${ico(m[0])}</i><div><b>${fmt(m[1])}</b><small>${m[2]}</small></div></div>`).join('')}</div>`;
const box = (iconName, title, sub, inner) => `<div class="box reveal"><h3><span>${ico(iconName)}</span>${title}</h3><p class="sub">${sub || ''}</p>${inner}</div>`;
const secTitle = (iconName, t, s) => `<div class="sec-title reveal"><i>${ico(iconName)}</i><div><h2 style="font-size:1.5rem">${t}</h2><small>${s || ''}</small></div></div>`;
const newsCard = n => `<button class="card reveal" data-news="${n.id}" aria-label="Baca ${n.j}"><div class="media">${ph(n.img, n.id, '', '', n.j, 'alam')}</div><div class="card-body"><span class="badge">${n.k}</span><h3>${n.j}</h3><p style="font-size:.86rem">${n.r}</p><div class="meta"><span>${ico('calendar')} ${tgl(n.t)}</span></div><span class="link">Baca selengkapnya <span>→</span></span></div></button>`;
const agendaItem = a => { const [d, m] = tglParts(a.t); return `<div class="ag"><div class="d"><b>${d}</b><small>${m}</small></div><div><h4>${a.j}</h4><p>${ico('pin')} ${a.l}</p></div></div>`; };
const umkmCard = u => `<article class="card reveal" data-cat="${u.k}" data-text="${(u.n + ' ' + u.p).toLowerCase()}"><div class="media">${ph(u.img, u.i, '', '', u.n, u.k.toLowerCase())}</div><div class="card-body"><span class="badge gold">${u.k}</span><h3>${u.n}</h3><p style="font-size:.84rem">${u.d}</p><div class="meta"><span>${ico('user')} ${u.p}</span></div><div><span class="price">${rp(u.h)}</span> <small style="color:var(--mut)">${u.s}</small></div><a class="btn btn-sm" style="margin-top:6px;justify-content:center" ${B('tombol pesan → link wa.me dari kolom no_wa')} href="https://wa.me/${DESA.wa}?text=${encodeURIComponent('Halo, saya tertarik dengan ' + u.n)}" target="_blank" rel="noopener">${ico('chat')} Pesan via WhatsApp</a></div></article>`;

/* ---------- Modal / lightbox ---------- */
function openModal(html, cls = '') {
  let m = $('.modal'); if (!m) { m = document.createElement('div'); m.className = 'modal'; document.body.appendChild(m); m.addEventListener('click', e => { if (e.target === m) closeModal(); }); }
  m.innerHTML = `<div class="modal-box ${cls}" role="dialog" aria-modal="true"><button class="x" aria-label="Tutup">✕</button>${html}</div>`;
  $('.x', m).onclick = closeModal; requestAnimationFrame(() => m.classList.add('show')); document.body.style.overflow = 'hidden'; $('.x', m).focus(); return m;
}
function closeModal() { const m = $('.modal'); if (m) { m.classList.remove('show'); document.body.style.overflow = ''; } openModal.nav = null; }
document.addEventListener('keydown', e => { if (!$('.modal.show')) return; if (e.key === 'Escape') closeModal(); if (openModal.nav) { if (e.key === 'ArrowRight') openModal.nav(1); if (e.key === 'ArrowLeft') openModal.nav(-1); } });

/* ---------- Slideshow Latar Belakang Otomatis ---------- */
function initHeroSlideshow() {
  $$('.hero-bg').forEach(bg => {
    const slides = $$('.slide', bg);
    if (slides.length < 2) return;
    const gap = Math.max(1500, +(bg.dataset.interval || 3000));
    slides.forEach(sl => { const m = /url\(['"]?(.*?)['"]?\)/.exec(sl.style.backgroundImage); if (m) new Image().src = m[1]; });
    let cur = 0, timer;
    const next = () => {
      slides.forEach(sl => sl.classList.remove('prev'));
      slides[cur].classList.remove('active');
      slides[cur].classList.add('prev');
      cur = (cur + 1) % slides.length;
      slides[cur].classList.add('active');
    };
    const start = () => { clearInterval(timer); timer = setInterval(next, gap); };
    document.addEventListener('visibilitychange', () => document.hidden ? clearInterval(timer) : start());
    start();
  });
}

/* ---------- Interaksi umum ---------- */
function initHeader() {
  const hdr = $('.hdr'), nav = $('#nav'), burger = $('.burger'), ovl = $('.ovl');
  const onScroll = () => {
    const y = scrollY;
    hdr.classList.toggle('scrolled', y > 10);
    $('.totop').classList.toggle('show', y > 500);
  };
  addEventListener('scroll', onScroll, { passive: true }); onScroll();
  const toggle = f => {
    const o = f ?? !nav.classList.contains('open');
    nav.classList.toggle('open', o); ovl.classList.toggle('show', o);
    hdr.classList.toggle('menu-open', o);               // header di atas overlay supaya panel menu bisa diklik
    if (o) hdr.classList.remove('hide');
    burger.setAttribute('aria-expanded', o); burger.setAttribute('aria-label', o ? 'Tutup menu' : 'Buka menu');
    document.body.style.overflow = o ? 'hidden' : '';
  };
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && nav.classList.contains('open')) toggle(false); });
  // kembali ke layar lebar saat menu terbuka → tutup supaya halaman tidak terkunci
  matchMedia('(min-width:1121px)').addEventListener('change', e => { if (e.matches) toggle(false); });
  burger.onclick = () => toggle(); ovl.onclick = () => toggle(false);
  const desktop = () => matchMedia('(min-width:1121px)').matches;
  const closeDd = except => $$('.dd.open').forEach(d => { if (d !== except) { d.classList.remove('open'); $('button', d).setAttribute('aria-expanded', 'false'); } });
  $$('.dd').forEach(d => {
    const b = $('button', d);
    b.onclick = () => { const o = !d.classList.contains('open'); closeDd(d); d.classList.toggle('open', o); b.setAttribute('aria-expanded', o); };
    d.addEventListener('mouseenter', () => { if (desktop()) closeDd(d); });
    d.addEventListener('mouseleave', () => { if (desktop()) { d.classList.remove('open'); b.setAttribute('aria-expanded', 'false'); b.blur(); } });
  });
  document.addEventListener('click', e => { if (!e.target.closest('.dd')) closeDd(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDd(); });
  $$('.nav a').forEach(a => a.addEventListener('click', () => toggle(false)));
  $('.totop').onclick = () => scrollTo({ top: 0 });
}
function initReveal() {
  const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }), { threshold: .12 });
  $$('.reveal').forEach(el => io.observe(el)); initReveal.io = io;
}
function initCounters() {
  const io = new IntersectionObserver(es => es.forEach(e => {
    if (!e.isIntersecting) return; io.unobserve(e.target);
    const el = e.target, end = +el.dataset.count, dec = +(el.dataset.dec || 0), t0 = performance.now();
    const step = t => { const p = Math.min((t - t0) / 1400, 1), v = end * (1 - Math.pow(1 - p, 3)); el.textContent = v.toLocaleString('id-ID', { minimumFractionDigits: dec, maximumFractionDigits: dec }); if (p < 1) requestAnimationFrame(step); }; requestAnimationFrame(step);
  }), { threshold: .4 });
  $$('[data-count]').forEach(el => io.observe(el));
}
function initTabs() {
  const bs = $$('[data-tab]'); if (!bs.length) return;
  const show = (id, scroll) => {
    bs.forEach(b => { const on = b.dataset.tab === id; b.classList.toggle('active', on); b.setAttribute('aria-selected', on); if (on && scroll) b.scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'smooth' }); });
    $$('[data-panel]').forEach(p => { const on = p.dataset.panel === id; p.hidden = !on; if (on) { p.classList.remove('pin'); void p.offsetWidth; p.classList.add('pin'); setTimeout(() => $$('.reveal', p).forEach(r => r.classList.add('in')), 40); } });
  };
  bs.forEach(b => b.onclick = () => { show(b.dataset.tab, true); history.replaceState(null, '', '#' + b.dataset.tab); const sec = $('.tabs-bar')?.nextElementSibling; if (sec) { const y = sec.getBoundingClientRect().top + scrollY - 140; if (scrollY > y) scrollTo({ top: y, behavior: 'smooth' }); } });
  const h = location.hash.slice(1); show(bs.some(b => b.dataset.tab === h) ? h : bs[0].dataset.tab);
}
function initSpy() {
  const links = $$('.subnav a[href^="#"]'); if (!links.length) return;
  const map = links.map(a => [a, $(a.getAttribute('href'))]).filter(x => x[1]);
  // Geser bar subnav saja (bukan scrollIntoView, yang memotong scroll halaman saat link subnav diklik)
  const center = a => { const nav = a.parentElement; nav.scrollTo({ left: a.offsetLeft - (nav.clientWidth - a.offsetWidth) / 2 }); };
  const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) links.forEach(a => { const on = a.getAttribute('href') === '#' + e.target.id; a.classList.toggle('active', on); if (on) center(a); }); }), { rootMargin: '-35% 0px -60% 0px' });
  map.forEach(([, s]) => io.observe(s));
}
function initFilter(chipSel, itemSel, inputSel, emptySel) {
  const chips = $$(chipSel), input = inputSel ? $(inputSel) : null; let cat = 'Semua';
  const run = () => { const q = input ? input.value.trim().toLowerCase() : ''; let n = 0; $$(itemSel).forEach(it => { const ok = (cat === 'Semua' || it.dataset.cat === cat) && (!q || (it.dataset.text || '').includes(q)); it.classList.toggle('hide', !ok); it.hidden = !ok; if (ok) { n++; it.classList.add('in'); } }); const em = $(emptySel); if (em) em.style.display = n ? 'none' : 'block'; };
  chips.forEach(c => c.onclick = () => { cat = c.dataset.f; chips.forEach(x => x.classList.toggle('active', x === c)); run(); });
  if (input) input.oninput = run; run();
}
function initCarousel() {
  $$('.car-wrap').forEach(w => { const c = $('.car', w); $$('[data-dir]', w).forEach(b => b.onclick = () => c.scrollBy({ left: b.dataset.dir * 310, behavior: 'smooth' })); });
}
function initAll() { initHeader(); initHeroSlideshow(); initReveal(); initCounters(); initTabs(); initSpy(); initCarousel(); }