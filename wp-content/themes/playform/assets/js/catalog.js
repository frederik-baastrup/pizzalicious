/*
 * Filtre, sortering og sider med filtre i browseren (9. dec. 2026). Data: én statisk JSON-fil pr. kategori
 * (inc/catalog-js.php). Valgene står efter # i adressen (#maerke=sony&pris=…&side=2), som aldrig når serveren.
 */
(function () {
	'use strict';
	var C = window.PF_CAT;
	var cat = document.getElementById('katalog');
	if (!C || !C.src || !cat) return;
	var T = C.t, I = C.icons, data = null, loading = null;
	// Item-felter (samme rækkefølge som playform_catalog_json_data)
	var ID = 0, HREF = 1, NAME = 2, BRAND = 3, IMG = 4, PRICE = 5, KR = 6, WAS = 7, WSRC = 8, SALE = 9, FOLD = 10, STOCK = 11, SHOP = 12, SHOPS = 13, PCT = 14, SAVE = 15, MULTI = 16, F = 17, CPCT = 18, LOW = 19;
	var chev = (cat.querySelector('.fsec summary svg') || {}).outerHTML || '';
	[].forEach.call(cat.querySelectorAll('.empty'), function (n) { n.classList.add('empty--server'); });

	function esc(s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
	function fmt(s) { var a = [].slice.call(arguments, 1); return s.replace(/%[sd]/g, function () { return a.shift(); }); }
	function base() { return location.pathname.replace(/\/(page|side|sida)\/\d+\/?$/, '/'); }

	// Tilstand <-> tekst ("maerke=a,b&pris=x&sortering=y&side=2")
	function parse(str) {
		var st = { f: {}, sort: '', page: 1 };
		(str || '').replace(/^[#?]/, '').split('&').forEach(function (kv) {
			if (!kv) return;
			var i = kv.indexOf('='), k = decodeURIComponent(i < 0 ? kv : kv.slice(0, i)), v = i < 0 ? '' : decodeURIComponent(kv.slice(i + 1).replace(/\+/g, ' '));
			if (k === 'sortering') st.sort = v;
			else if (k === 'side' || k === 'paged') st.page = Math.max(1, parseInt(v, 10) || 1);
			else if (k === 'tilbud') { if (v) add(st, 'egenskab', 'tilbud'); }
			else if (C.keys.indexOf(k) !== -1 && v) v.split(',').forEach(function (x) { if (x) add(st, k, x); });
		});
		return st;
	}
	function add(st, g, v) { (st.f[g] = st.f[g] || []); if (st.f[g].indexOf(v) === -1) st.f[g].push(v); }
	function str(st) {
		var p = [];
		Object.keys(st.f).forEach(function (g) { if (st.f[g].length) p.push(g + '=' + st.f[g].map(encodeURIComponent).join(',')); });
		if (st.sort && st.sort !== C.sort) p.push('sortering=' + st.sort);
		if (st.page > 1) p.push('side=' + st.page);
		return p.join('&');
	}
	function href(st) { var s = str(st); return s ? '#' + s : base(); }
	function clone(st) { var c = { f: {}, sort: st.sort, page: 1 }; Object.keys(st.f).forEach(function (g) { c.f[g] = st.f[g].slice(); }); return c; }
	function active(st) { return Object.keys(st.f).some(function (g) { return st.f[g].length; }) || (st.sort && st.sort !== C.sort) || st.page > 1; }

	function load() {
		if (data) return Promise.resolve(data);
		if (!loading) {
			cat.classList.add('is-loading');
			loading = fetch(C.src, { credentials: 'same-origin' }).then(function (r) { if (!r.ok) throw r; return r.json(); }).then(function (d) {
				d.byG = {};
				d.groups.forEach(function (g) { g.lab = {}; g.options.forEach(function (o) { g.lab[o[0]] = o[1]; }); d.byG[g.g] = g; });
				data = d; cat.classList.remove('is-loading'); return d;
			});
		}
		return loading;
	}

	function passes(it, st, skip) {
		for (var g in st.f) {
			var want = st.f[g], def = data.byG[g];
			if (g === skip || !def || !want.length) continue;
			var have = it[F][g] || [], known = want.filter(function (k) { return k in def.lab; });
			if (!known.length) continue;
			var hits = known.filter(function (k) { return have.indexOf(k) !== -1; }).length;
			if (def.all ? hits < known.length : !hits) return false;
		}
		return true;
	}

	function sorted(list, sort) {
		var stock = function (a, b) { return b[STOCK] - a[STOCK]; };
		var cmp;
		if (sort === 'pris-lav') cmp = function (a, b) { return stock(a, b) || a[PRICE] - b[PRICE] || a[ID] - b[ID]; };
		else if (sort === 'pris-hoj') cmp = function (a, b) { return stock(a, b) || b[PRICE] - a[PRICE] || a[ID] - b[ID]; };
		else if (sort === 'nyeste') cmp = function (a, b) { return stock(a, b) || b[ID] - a[ID]; };
		else if (sort === 'besparelse') cmp = function (a, b) { return stock(a, b) || b[SAVE] - a[SAVE] || b[PCT] - a[PCT] || a[ID] - b[ID]; };
		else if (sort === 'rabat') cmp = function (a, b) { return stock(a, b) || b[PCT] - a[PCT] || a[ID] - b[ID]; };
		else {
			// "Mest populære" som playform_catalog_state(): pris tæt på det typiske, flere butikker, tilbud
			var pr = list.filter(function (i) { return i[STOCK] && i[PRICE] > 0; }).map(function (i) { return i[PRICE]; }).sort(function (a, b) { return a - b; });
			var med = pr.length ? pr[Math.floor(pr.length / 2)] : 0;
			list.forEach(function (i) { i.pop = (i[PRICE] > 0 && med > 0 ? -Math.abs(Math.log(i[PRICE] / (med * 1.3))) : -5) + 0.35 * i[MULTI] + (i[PCT] ? 0.3 : 0); });
			cmp = function (a, b) { return stock(a, b) || b.pop - a.pop || a[ID] - b[ID]; };
		}
		return list.slice().sort(cmp);
	}

	function card(it, n) {
		var was = it[WAS], badges = '';
		var pct = it[CPCT];
		if (it[SALE]) badges += '<span class="badge badge--sale">' + (pct > 0 ? '−' + pct + ' %' : esc(T.sale)) + '</span>';
		if (it[LOW]) badges += '<span class="badge badge--low">' + esc(fmt(T.low, it[LOW])) + '</span>';
		if (it[FOLD]) badges += '<span class="badge">' + esc(T.fold) + '</span>';
		if (!it[STOCK]) badges += '<span class="badge badge--muted">' + esc(T.out) + '</span>';
		var img = it[IMG] ? '<img src="' + esc(/^https?:/.test(it[IMG]) ? it[IMG] : C.home + it[IMG]) + '" alt="' + esc(it[NAME]) + '"' + (n > 2 ? ' loading="lazy"' : '') + ' decoding="async">' : '<span class="pcard__ph">' + I.ph + '</span>';
		var price = was ? '<span class="is-sale">' + esc(it[KR]) + '</span><s title="' + esc(it[WSRC] === 2 ? T.shopWas : T.refWas) + '">' + esc(was) + '</s>' : '<span>' + esc(it[KR]) + '</span>';
		var shop = it[SALE] ? fmt(T.saleAt, it[SHOP]) : (it[SHOPS] > 1 ? fmt(T.cheapest, it[SHOP], it[SHOPS]) : fmt(T.at, it[SHOP]));
		return '<a href="' + esc(it[HREF]) + '" class="pcard"><span class="pcard__img">' + img + '<span class="pcard__badges">' + badges + '</span></span><span class="pcard__body">' +
			(it[BRAND] ? '<span class="pcard__brand">' + esc(it[BRAND]) + '</span>' : '') + '<span class="pcard__name">' + esc(it[NAME]) + '</span><span class="pcard__price">' + price + '</span><span class="pcard__shop">' + esc(shop) + '</span></span></a>';
	}

	function toggle(st, g, k) {
		var c = clone(st), cur = c.f[g] || [], on = cur.indexOf(k) !== -1, def = data.byG[g];
		c.f[g] = def && def.single ? (on ? [] : [k]) : (on ? cur.filter(function (x) { return x !== k; }) : cur.concat(k));
		return c;
	}
	function opt(st, g, o, n) {
		var on = (st.f[g] || []).indexOf(o[0]) !== -1;
		return '<a class="opt' + (on ? ' is-checked' : '') + '" href="' + esc(href(toggle(st, g, o[0]))) + '" rel="nofollow" role="checkbox" aria-checked="' + on + '"><span class="opt__box">' + (on ? I.check : '') + '</span>' + esc(o[1]) + '<span class="opt__n">' + n + '</span></a>';
	}

	function render(st) {
		var items = data.items, sort = st.sort || C.sort;
		var match = items.filter(function (it) { return passes(it, st, null); });
		// Filtre: tal pr. valg ud fra de ANDRE filtre (som på serveren)
		var facets = {};
		data.groups.forEach(function (def) {
			var counts = {};
			items.forEach(function (it) { if (passes(it, st, def.all ? null : def.g)) (it[F][def.g] || []).forEach(function (k) { counts[k] = (counts[k] || 0) + 1; }); });
			var opts = def.options.filter(function (o) { return !(o[0] === 'tilbud' && C.offer) && (counts[o[0]] || (st.f[def.g] || []).indexOf(o[0]) !== -1); });
			if (opts.length) facets[def.g] = { def: def, opts: opts, counts: counts };
		});

		var box = cat.querySelector('.filters__mobile');
		if (box) {
			[].forEach.call(box.querySelectorAll('.fsec'), function (n) { n.remove(); });
			var h = '';
			Object.keys(facets).forEach(function (g) {
				if (g === 'kat') return;
				var fc = facets[g], def = fc.def, sel = st.f[g] || [];
				var cut = def.collapse && fc.opts.length > def.collapse + 2 ? def.collapse : 0, extra = [];
				h += '<details class="fsec"' + (g === 'brugervaegt' && !sel.length ? '' : ' open') + '><summary>' + esc(def.label) + chev + '</summary><div class="fsec__opts">';
				fc.opts.forEach(function (o, i) {
					if (cut && i >= cut && sel.indexOf(o[0]) === -1) extra.push(o); else h += opt(st, g, o, fc.counts[o[0]] || 0);
				});
				if (extra.length) {
					h += '<details class="fmore"><summary><span class="fmore__more">' + esc(fmt(T.more, extra.length)) + '</span><span class="fmore__less">' + esc(T.less) + '</span></summary>';
					extra.forEach(function (o) { h += opt(st, g, o, fc.counts[o[0]] || 0); });
					h += '</details>';
				}
				h += '</div></details>';
			});
			box.insertAdjacentHTML('beforeend', h);
			var head = box.querySelector('.filters__head'), reset = head && head.querySelector('a');
			var tagsN = 0;
			Object.keys(st.f).forEach(function (g) { st.f[g].forEach(function (v) { if (data.byG[g] && v in data.byG[g].lab) tagsN++; }); });
			if (head) {
				if (tagsN && !reset) head.insertAdjacentHTML('beforeend', '<a href="' + esc(base()) + '">' + esc(T.resetShort) + '</a>');
				else if (!tagsN && reset) reset.remove();
			}
			var fb = cat.querySelector('[data-filter-btn]');
			if (fb) {
				var b = fb.querySelector('.filterbtn__n');
				if (tagsN) { if (!b) { fb.insertAdjacentHTML('beforeend', '<span class="filterbtn__n"></span>'); b = fb.querySelector('.filterbtn__n'); } b.textContent = tagsN; } else if (b) b.remove();
			}
		}

		// Kategorifaner (kun på tilbuds- og kampagnesider)
		var tabs = document.querySelector('nav.tabs[aria-label="Kategorier"]');
		if (tabs && facets.kat) {
			var sk = st.f.kat || [], all = tabs.querySelector('.tab');
			var c0 = clone(st); delete c0.f.kat;
			var th = '<a href="' + esc(href(c0)) + '" class="tab' + (sk.length ? '' : ' is-active') + '">' + (all ? all.innerHTML.replace(/<span class="tab__n.*$/, '') : '') + '</a>';
			facets.kat.opts.forEach(function (o) {
				var on = sk.indexOf(o[0]) !== -1, c = clone(st); c.f.kat = on ? [] : [o[0]];
				th += '<a href="' + esc(href(c)) + '" class="tab' + (on ? ' is-active' : '') + '">' + esc(o[1]) + '<span class="tab__n">' + (facets.kat.counts[o[0]] || 0) + '</span></a>';
			});
			tabs.innerHTML = th;
		}

		// Prisknapper
		var pills = cat.querySelector('.pricepills');
		if (pills && facets.pris) {
			var pon = st.f.pris || [], cp = clone(st); delete cp.f.pris;
			var ph = '<a href="' + esc(href(cp)) + '" class="pricepill' + (pon.length ? '' : ' is-active') + '" rel="nofollow">' + esc(T.allPrices) + '</a>';
			facets.pris.opts.forEach(function (o) {
				var on = pon.length === 1 && pon[0] === o[0], c = clone(st); c.f.pris = [o[0]];
				ph += '<a href="' + esc(href(c)) + '" class="pricepill' + (on ? ' is-active' : '') + '" rel="nofollow">' + esc(o[1]) + '</a>';
			});
			pills.innerHTML = ph;
		}

		var n = cat.querySelector('.results__n b');
		if (n) n.textContent = match.length;
		var sel = document.getElementById('sortering');
		if (sel) sel.value = sort;

		// Valgte filtre som mærker
		var tags = cat.querySelector('.tags'), th2 = '';
		Object.keys(st.f).forEach(function (g) {
			st.f[g].forEach(function (v) {
				if (!data.byG[g] || !(v in data.byG[g].lab)) return;
				var c = clone(st); c.f[g] = c.f[g].filter(function (x) { return x !== v; });
				th2 += '<a class="tag" href="' + esc(href(c)) + '" rel="nofollow" aria-label="' + esc(fmt(T.remove, data.byG[g].lab[v])) + '">' + esc(data.byG[g].lab[v]) + I.close + '</a>';
			});
		});
		if (!tags && th2) { cat.querySelector('.results__bar').insertAdjacentHTML('afterend', '<div class="tags"></div>'); tags = cat.querySelector('.tags'); }
		if (tags) { tags.innerHTML = th2; tags.hidden = !th2; }

		// Produkter og sider
		var list = sorted(match, sort), per = C.per, pages = Math.max(1, Math.ceil(list.length / per)), cur = Math.min(st.page, pages);
		[].forEach.call(cat.querySelectorAll('.empty--server'), function (x) { x.remove(); });
		var grid = cat.querySelector('.grid'), pager = cat.querySelector('.pager'), empty = cat.querySelector('.empty');
		var html = list.slice((cur - 1) * per, cur * per).map(card).join('');
		if (!grid) { (cat.querySelector('.tags') || cat.querySelector('.results__bar')).insertAdjacentHTML('afterend', '<div class="grid"></div>'); grid = cat.querySelector('.grid'); }
		grid.innerHTML = html;
		grid.hidden = !list.length;
		if (empty) empty.hidden = !!list.length;
		if (!list.length && !empty) {
			grid.insertAdjacentHTML('afterend', '<div class="empty"><b>' + esc(T.none) + '</b><span>' + esc(T.noneSub) + '</span><a class="btn" href="' + esc(base()) + '">' + esc(T.reset) + '</a></div>');
		}
		var pg = '';
		if (pages > 1) {
			var link = function (p, inner, cls, lab) { var c = clone(st); c.sort = st.sort; c.page = p; return '<a class="pg' + (cls || '') + '" href="' + esc(href(c)) + '"' + (lab ? ' aria-label="' + esc(lab) + '"' : '') + '>' + inner + '</a>'; };
			pg = '<div class="pager__row">' + (cur > 1 ? link(cur - 1, I.left, '', T.prev) : '');
			var win = [1, cur - 1, cur, cur + 1, pages].filter(function (x, i, a) { return x >= 1 && x <= pages && a.indexOf(x) === i; }).sort(function (a, b) { return a - b; }), prev = 0;
			win.forEach(function (x) { if (prev && x > prev + 1) pg += '<span class="pg pg--gap">…</span>'; pg += link(x, x, x === cur ? ' is-on' : ''); prev = x; });
			pg += (cur < pages ? link(cur + 1, I.right, '', T.next) : '') + '</div><span class="muted">' + esc(fmt(T.page, cur, pages, per)) + '</span>';
		}
		if (!pager && pg) { grid.insertAdjacentHTML('afterend', '<nav class="pager"></nav>'); pager = cat.querySelector('.pager'); }
		if (pager) { pager.innerHTML = pg; pager.hidden = !pg; }
	}

	function apply(st, scroll) {
		return load().then(function () {
			render(st);
			if (scroll) { var t = cat.querySelector('.pricepills') || cat.querySelector('.results'); if (t && t.getBoundingClientRect().top < 0) t.scrollIntoView({ block: 'start' }); }
		}).catch(function () { cat.classList.remove('is-loading'); loading = null; });
	}

	function go(st) {
		var s = str(st);
		history.pushState(null, '', s ? base() + '#' + s : base());
		apply(st, true);
	}

	// Klik på filtre, prisknapper, faner, mærker, sider og "Nulstil": læs valget ud af linket
	document.addEventListener('click', function (e) {
		var a = e.target.closest && e.target.closest('#katalog a.opt, #katalog a.pricepill, #katalog a.tag, #katalog a.pg, #katalog .filters__head a, #katalog .empty a.btn, nav.tabs[aria-label="Kategorier"] a.tab');
		if (!a || e.metaKey || e.ctrlKey || e.shiftKey) return;
		var u = new URL(a.href, location.href);
		if (u.origin !== location.origin) return;
		var path = u.pathname.replace(/\/(page|side|sida)\/(\d+)\/?$/, '/');
		if (path !== base()) return;
		e.preventDefault();
		var st = parse(u.search.slice(1) + '&' + (u.hash === '#produkter' ? '' : u.hash.slice(1)));
		var m = u.pathname.match(/\/(page|side|sida)\/(\d+)\/?$/);
		if (m && !u.hash) {
			st = parse(location.hash);
			st.page = +m[2];
		}
		// Server-sidernes sidelinks (uden filtre) beholder sorteringen fra adressen
		if (!u.hash && !u.search && a.classList.contains('pg') === false) st = { f: {}, sort: '', page: 1 };
		go(st);
	});

	// Sortering uden at sende formularen (capture: før main.js' autosubmit)
	document.addEventListener('change', function (e) {
		if (!e.target || e.target.id !== 'sortering') return;
		e.stopPropagation();
		var st = parse(location.hash);
		st.sort = e.target.value;
		st.page = 1;
		go(st);
	}, true);
	var sform = cat.querySelector('form.sort');
	if (sform) sform.addEventListener('submit', function (e) { e.preventDefault(); });

	window.addEventListener('popstate', function () { apply(parse(location.hash), false); });

	// Adresse med filtre (#… eller gammelt ?… omdirigeret af .htaccess): vis dem med det samme
	var start = parse(location.hash);
	if (active(start)) apply(start, false);
	else {
		// Hent data, når brugeren nærmer sig filtrene (så første klik er hurtigt)
		var pre = function () { load().catch(function () { loading = null; }); };
		cat.addEventListener('pointerover', pre, { once: true });
		cat.addEventListener('touchstart', pre, { once: true, passive: true });
		cat.addEventListener('focusin', pre, { once: true });
	}
})();
