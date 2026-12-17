(function () {
  var cfg = window.LP_CONFIG;
  if (!cfg || !cfg.P) return;

  var P = cfg.P;
  var WA = '62811367905';
  var PROMO_RAW = String(cfg.promoCode || '[HT]');
  var CODE_CLEAN = PROMO_RAW.replace(/[\[\]]/g, '').trim().toUpperCase();

  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  function rp(n) {
    return 'Rp' + Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

  /* ===== Promo pelanggan baru: masa berlaku personal 1 x 24 jam ===== */
  var PROMO = { duration: 24 * 60 * 60 * 1000, up: 1.25 };
  var VISIT_KEY = 'hervent_new_customer_offer_first_view_v2';
  var START = (function () {
    try {
      var v = localStorage.getItem(VISIT_KEY);
      if (v && isFinite(+v)) return +v;
      var n = Date.now();
      localStorage.setItem(VISIT_KEY, String(n));
      return n;
    } catch (e) {
      try {
        var v2 = sessionStorage.getItem(VISIT_KEY);
        if (v2 && isFinite(+v2)) return +v2;
        var n2 = Date.now();
        sessionStorage.setItem(VISIT_KEY, String(n2));
        return n2;
      } catch (e2) {
        return Date.now();
      }
    }
  })();

  var END = new Date(START + PROMO.duration);
  var ACT = Date.now() < END.getTime();
  window.HERVENT_PROMO = { active: ACT, start: START, end: END.getTime() };

  function sr(n) {
    return Math.round((n * PROMO.up) / 100) * 100;
  }

  Object.keys(P).forEach(function (k) {
    var p = P[k];
    p.nlo = sr(p.lo);
    p.nhi = sr(p.hi);
    if (!ACT) {
      p.lo = p.nlo;
      p.hi = p.nhi;
    }
  });

  /* ===== Tabs & Scroll ===== */
  var cur = null;
  var ob = $('.ob');
  var qty = $('#qty');
  var showTab = null;

  $$('.tabs').forEach(function (tb) {
    var sec = tb.closest('[data-sec]');
    function show(g) {
      $$('.tab', tb).forEach(function (t) { t.classList.toggle('on', t.dataset.g === g); });
      $$('.pk', sec).forEach(function (c) { c.classList.toggle('show', c.dataset.g === g); });
    }
    showTab = show;
    $$('.tab', tb).forEach(function (t) {
      t.addEventListener('click', function () { show(t.dataset.g); });
    });
    show(tb.dataset.first);
  });

  $$('[data-go]').forEach(function (b) {
    b.addEventListener('click', function (e) {
      var g = b.dataset.go;
      if (showTab) showTab(g);
      if (b.tagName === 'A') e.preventDefault();
      var target = document.getElementById(cfg.catalogId || 'katalog');
      if (target) target.scrollIntoView({ behavior: 'smooth' });
    });
  });

  function mn() {
    return cur ? (P[cur].min || 25) : 25;
  }

  /* ===== Order Bar ===== */
  function promoOb() {
    if (!cur || !ob) return;
    var es = $('.es', ob);
    var obt = $('#obt');
    var p = P[cur];
    var q = Math.max(mn(), parseInt(qty.value, 10) || mn());
    var o = $('#obo');
    if (!o && es && obt) {
      o = document.createElement('s');
      o.id = 'obo';
      o.className = 'so';
      es.insertBefore(o, obt);
    }
    if (o) {
      o.style.display = ACT ? '' : 'none';
      o.textContent = rp(p.nlo * q) + ' – ' + rp(p.nhi * q);
    }
    var cd = $('#obcd');
    if (cd) cd.hidden = !ACT;
  }

  function upd() {
    if (!ob) return;
    if (!cur) {
      ob.classList.remove('on');
      document.body.classList.remove('has-ob');
      if (typeof cfg.onSelectChange === 'function') cfg.onSelectChange(null, P);
      return;
    }

    var p = P[cur];
    var q = Math.max(mn(), parseInt(qty.value, 10) || mn());
    var unit = p.unit || cfg.unitDefault || 'pcs';
    var imgEl = $('.pk[data-no="' + cur + '"] img');

    if ($('#obn')) $('#obn').textContent = typeof cfg.orderTitle === 'function' ? cfg.orderTitle(p) : p.name;
    if ($('#obi') && imgEl) $('#obi').src = imgEl.src;
    if ($('#obs')) $('#obs').textContent = rp(p.lo) + ' – ' + rp(p.hi) + ' /' + unit;
    if ($('#obu')) $('#obu').textContent = 'Jumlah ' + unit;
    if ($('#obt')) $('#obt').textContent = rp(p.lo * q) + ' – ' + rp(p.hi * q);

    var obw = $('#obw');
    if (obw) {
      var ctx = typeof cfg.buildOrderContext === 'function'
        ? cfg.buildOrderContext(p, q, rp)
        : ('Detail pilihan: ' + p.name + ' (' + q + ' ' + unit + ', estimasi ' + rp(p.lo * q) + ' – ' + rp(p.hi * q) + ')');
      var lbl = typeof cfg.buildOrderLabel === 'function'
        ? cfg.buildOrderLabel(p, q, rp)
        : ('Pilihan: ' + p.name + ' · ' + q + ' ' + unit + ' (' + rp(p.lo * q) + ' – ' + rp(p.hi * q) + ')');

      obw.setAttribute('data-open-wa-modal', '1');
      obw.setAttribute('data-product', cfg.waProduct || '');
      obw.setAttribute('data-promo-code', CODE_CLEAN);
      obw.setAttribute('data-wa-context', ctx);
      obw.setAttribute('data-wa-label', lbl);
      obw.href = 'https://wa.me/' + WA + '?text=' + encodeURIComponent(PROMO_RAW + ' ' + ctx);
    }

    ob.classList.add('on');
    document.body.classList.add('has-ob');
    promoOb();

    if (typeof cfg.onSelectChange === 'function') cfg.onSelectChange(p, P);
  }

  function pick(k) {
    cur = (cur === k) ? null : k;
    if (cur && qty && (parseInt(qty.value, 10) || 0) < mn()) qty.value = mn();
    $$('.pk[data-no]').forEach(function (c) { c.classList.toggle('on', c.dataset.no === cur); });
    upd();
  }

  $$('.pk[data-no]').forEach(function (c) {
    c.addEventListener('click', function () { pick(c.dataset.no); });
    c.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        pick(c.dataset.no);
      }
    });
  });

  if ($('#qm') && qty) {
    $('#qm').addEventListener('click', function () {
      qty.value = Math.max(mn(), (parseInt(qty.value, 10) || mn()) - 25);
      upd();
    });
  }
  if ($('#qp') && qty) {
    $('#qp').addEventListener('click', function () {
      qty.value = (parseInt(qty.value, 10) || 25) + 25;
      upd();
    });
  }
  if (qty) {
    qty.addEventListener('input', upd);
    qty.addEventListener('change', function () {
      qty.value = Math.max(mn(), parseInt(qty.value, 10) || mn());
      upd();
    });
  }
  if ($('#obx')) {
    $('#obx').addEventListener('click', function () { pick(cur); });
  }

  /* ===== Budget Planner ===== */
  var bn = $('#bn');
  var bb = $('#bb');
  var br = $('#br');

  function bud() {
    if (!bn || !bb) return;
    var n = Math.max(1, parseInt(bn.value, 10) || 1);
    var b = parseInt(bb.value, 10) || 0;
    var r = br ? (parseInt(br.value, 10) || 0) : 0;
    var tot = n * b + r;

    if ($('#bt')) $('#bt').textContent = rp(tot);

    var ok = Object.keys(P).filter(function (k) {
      if (cfg.budgetFilter === 'gift') {
        return P[k].sec === 'gift' && P[k].lo <= b;
      }
      return P[k].lo <= b && n >= (P[k].min || 25);
    }).sort(function (a, c) {
      return P[a].lo - P[c].lo;
    }).map(function (k) {
      return P[k].name;
    });

    if ($('#bok')) {
      if (cfg.minBudgetQty && n < cfg.minBudgetQty) {
        $('#bok').textContent = cfg.minBudgetQtyMsg;
      } else if (ok.length) {
        $('#bok').textContent = (cfg.budgetFoundLabel || 'Model dalam budget: ') + ok.join(', ') + '.';
      } else {
        $('#bok').textContent = typeof cfg.budgetBelowMsg === 'function'
          ? cfg.budgetBelowMsg(P, rp)
          : 'Budget di bawah harga termurah.';
      }
    }

    var bw = $('#bw');
    if (bw) {
      var ctx = typeof cfg.buildBudgetContext === 'function'
        ? cfg.buildBudgetContext(n, b, r, tot, rp, ok)
        : ('Perencanaan budget: ' + n + ' ' + (cfg.unitDefault || 'pcs') + ', budget ' + rp(b) + ', estimasi total ' + rp(tot));
      var lbl = 'Rekomendasi Budget: ' + n + ' ' + (cfg.unitDefault || 'pcs') + ' × ' + rp(b) + ' (Total ' + rp(tot) + ')';

      bw.setAttribute('data-open-wa-modal', '1');
      bw.setAttribute('data-product', cfg.waProduct || '');
      bw.setAttribute('data-promo-code', CODE_CLEAN);
      bw.setAttribute('data-wa-context', ctx);
      bw.setAttribute('data-wa-label', lbl);
      bw.href = 'https://wa.me/' + WA + '?text=' + encodeURIComponent(PROMO_RAW + ' ' + ctx);
    }
  }

  [bn, bb, br].forEach(function (e) {
    if (e) e.addEventListener('input', bud);
  });

  /* ===== Schedule Checker (Seminar Kit) ===== */
  var jd = $('#jd');
  var jq = $('#jq');
  var jh = $('#jh');
  var jw = $('#jw');

  if (jd && jq && jw) {
    var t0 = new Date();
    jd.min = t0.getFullYear() + '-' + ('0' + (t0.getMonth() + 1)).slice(-2) + '-' + ('0' + t0.getDate()).slice(-2);
    var BL = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    function jad() {
      var d = jd.value;
      var q = parseInt(jq.value, 10) || '';
      var txt = '-';
      var hint = '';
      if (d) {
        var parts = d.split('-');
        var dt = new Date(+parts[0], +parts[1] - 1, +parts[2]);
        txt = parts[2] + ' ' + BL[+parts[1] - 1] + ' ' + parts[0];
        var days = Math.round((dt - new Date(t0.getFullYear(), t0.getMonth(), t0.getDate())) / 864e5);
        hint = days >= 0 ? ('Acara ' + days + ' hari lagi. Tim kami cek kelayakan jadwal produksi dan pengirimannya.') : '';
      }
      if (jh) jh.textContent = hint;
      var nm = cur ? P[cur].name : '(belum dipilih)';
      var ctx = 'Cek jadwal produksi — Tanggal acara: ' + (d ? txt : 'Belum ditentukan') + ', Jumlah paket: ' + (q || '-') + ', Paket diminati: ' + nm;
      var lbl = 'Cek Jadwal: ' + (d ? txt : 'Tanggal fleksibel') + ' · ' + (q || '-') + ' paket';

      jw.setAttribute('data-open-wa-modal', '1');
      jw.setAttribute('data-product', cfg.waProduct || '');
      jw.setAttribute('data-promo-code', CODE_CLEAN);
      jw.setAttribute('data-wa-context', ctx);
      jw.setAttribute('data-wa-label', lbl);
      jw.href = 'https://wa.me/' + WA + '?text=' + encodeURIComponent(PROMO_RAW + ' ' + ctx);
    }

    [jd, jq].forEach(function (e) { e.addEventListener('input', jad); });
    var prevCb = cfg.onSelectChange;
    cfg.onSelectChange = function (sel, all) {
      if (typeof prevCb === 'function') prevCb(sel, all);
      jad();
    };
    jad();
  }

  /* ===== Countdown & Paint Prices ===== */
  function tick() {
    var ms = END.getTime() - Date.now();
    if (ms <= 0) {
      location.reload();
      return;
    }
    var h = Math.floor(ms / 36e5);
    var m = Math.floor((ms % 36e5) / 6e4);
    var sec = Math.floor((ms % 6e4) / 1000);
    var label = ('0' + h).slice(-2) + ':' + ('0' + m).slice(-2) + ':' + ('0' + sec).slice(-2);
    $$('[data-discount-timer]').forEach(function (el) { el.textContent = label; });
  }

  function paint() {
    Object.keys(P).forEach(function (k) {
      var c = $('.pk[data-no="' + k + '"]');
      if (!c) return;
      var pr = $('.pr', c);
      if (!pr) return;
      var spEl = $('span', pr);
      var sp = spEl ? spEl.textContent : '';
      var p = P[k];
      pr.innerHTML =
        (ACT ? '<s class="so">' + rp(p.nlo) + ' – ' + rp(p.nhi) + '</s>' : '') +
        '<b>' + rp(p.lo) + ' – ' + rp(p.hi) + '</b>' +
        '<span>' + sp + '</span>' +
        (ACT ? '<em class="dsc">BERAKHIR DALAM <b data-discount-timer>24:00:00</b></em>' : '');
    });

    var h = $('#hpb');
    var hk = cfg.headlineKey && P[cfg.headlineKey] ? P[cfg.headlineKey] : null;
    if (h && hk) {
      h.innerHTML = (ACT ? '<s class="so">' + rp(hk.nlo) + '</s>' : '') +
        (cfg.headlinePrefix || 'Mulai ') + rp(hk.lo) + (cfg.headlineSuffix || '/pcs');
    }

    $$('[data-pk]').forEach(function (e) {
      var item = P[e.dataset.pk];
      if (!item) return;
      if (e.dataset.pkMode === 'range') {
        e.textContent = rp(item.lo) + ' – ' + rp(item.hi);
        var fl = e.closest('.fl');
        if (fl) {
          var fls = fl.querySelector('s.so');
          if (!fls) {
            fls = document.createElement('s');
            fls.className = 'so';
            fl.insertBefore(fls, e);
          }
          fls.style.display = ACT ? '' : 'none';
          fls.textContent = rp(item.nlo) + ' – ' + rp(item.nhi);
        }
      } else {
        e.textContent = rp(item.lo);
      }
    });

    $$('[data-tg]').forEach(function (e) {
      var ks = $$('.pk[data-g="' + e.dataset.tg + '"]').map(function (c) { return P[c.dataset.no]; }).filter(Boolean);
      if (!ks.length) return;
      var lo = Math.min.apply(null, ks.map(function (p) { return p.lo; }));
      var hi = Math.max.apply(null, ks.map(function (p) { return p.hi; }));
      if (e.dataset.tgMode === 'from') {
        e.textContent = 'Mulai Rp' + Math.floor(lo / 1000) + ' rb';
      } else {
        e.textContent = 'Rp' + Math.floor(lo / 1000) + ' – ' + Math.ceil(hi / 1000) + ' rb';
      }
    });

    var promoText = 'Penawaran spesial pelanggan baru berlaku selama 1 x 24 jam sejak pertama kali halaman ini dibuka pada perangkat ini. Besaran diskon mengikuti harga coret dan harga promo yang ditampilkan pada masing-masing produk. Setelah waktu berakhir, harga kembali normal. Minimum order dan ketersediaan mengikuti quotation.';
    $$('.pt-note').forEach(function (pt) {
      if (ACT) {
        pt.textContent = promoText;
        pt.hidden = false;
      } else {
        pt.hidden = true;
      }
    });

    if (ACT) tick();
    bud();
    upd();
  }

  if (ACT) setInterval(tick, 1000);
  paint();

  /* ===== Horizontal Sliders ===== */
  $$('.sl-wrap').forEach(function (wrap) {
    var track = wrap.querySelector('.sl-track');
    var prev = wrap.querySelector('[data-sl-prev]');
    var next = wrap.querySelector('[data-sl-next]');
    if (!track) return;
    function step() {
      var el = track.firstElementChild;
      return el ? el.getBoundingClientRect().width + 18 : 340;
    }
    if (prev) prev.addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: 'smooth' }); });
    if (next) next.addEventListener('click', function () { track.scrollBy({ left: step(), behavior: 'smooth' }); });
  });
})();
