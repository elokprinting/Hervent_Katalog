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

  /* ===== Promo pelanggan baru: evergreen 1 x 24 jam (auto-reset saat habis) ===== */
  var PROMO = { duration: 24 * 60 * 60 * 1000, up: 1.25 };
  var VISIT_KEY = 'hervent_new_customer_offer_first_view_v2';
  function saveStart(ts) {
    try {
      localStorage.setItem(VISIT_KEY, String(ts));
    } catch (e) {
      try { sessionStorage.setItem(VISIT_KEY, String(ts)); } catch (e2) {}
    }
  }
  var START = (function () {
    var now = Date.now();
    var saved = null;
    try {
      saved = localStorage.getItem(VISIT_KEY);
    } catch (e) {
      try { saved = sessionStorage.getItem(VISIT_KEY); } catch (e2) {}
    }
    if (saved && isFinite(+saved) && now < (+saved + PROMO.duration)) {
      return +saved;
    }
    saveStart(now);
    return now;
  })();

  var END = new Date(START + PROMO.duration);
  var ACT = true;
  window.HERVENT_PROMO = { active: ACT, start: START, end: END.getTime() };

  function sr(n) {
    return Math.round((n * PROMO.up) / 100) * 100;
  }

  Object.keys(P).forEach(function (k) {
    var p = P[k];
    p.nlo = sr(p.lo);
    p.nhi = sr(p.hi);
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

  function syncFloatWa() {
    var fw = $('.pc-float-wa');
    if (!fw) return;
    if (cur && ob && ob.classList.contains('on')) {
      var h = ob.offsetHeight || 116;
      fw.style.bottom = Math.max(138, h + 18) + 'px';
      fw.style.zIndex = '65';
    } else {
      fw.style.bottom = '';
      fw.style.zIndex = '';
    }
  }

  function upd() {
    if (!ob) return;
    if (!cur) {
      ob.classList.remove('on');
      document.body.classList.remove('has-ob');
      syncFloatWa();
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
        : ('Produk dipilih: ' + p.name + '\nJumlah: ' + q + ' ' + unit + '\nEstimasi total: ' + rp(p.lo * q) + ' – ' + rp(p.hi * q));
      var directMsg = PROMO_RAW + ' Halo HERVENT, saya ingin meminta penawaran untuk ' + (cfg.waProduct || 'produk custom') + ' berikut:\n' +
        ctx +
        '\nMohon bantu konfirmasi ketersediaan, mockup gratis, dan penawaran resminya. Terima kasih.';

      obw.href = 'https://wa.me/' + WA + '?text=' + encodeURIComponent(directMsg);
    }

    ob.classList.add('on');
    document.body.classList.add('has-ob');
    promoOb();
    requestAnimationFrame(syncFloatWa);

    if (typeof cfg.onSelectChange === 'function') cfg.onSelectChange(p, P);
  }
  window.addEventListener('resize', syncFloatWa);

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
      var directBud = PROMO_RAW + ' Halo HERVENT, saya ingin konsultasi rekomendasi ' + (cfg.waProduct || 'produk custom') + ' sesuai budget berikut:\n' +
        ctx +
        (ok.length ? ('\nPilihan yang masuk budget: ' + ok.join(', ')) : '') +
        '\nMohon bantu rekomendasinya. Terima kasih.';

      bw.href = 'https://wa.me/' + WA + '?text=' + encodeURIComponent(directBud);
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
      var directJad = PROMO_RAW + ' Halo HERVENT, saya ingin cek jadwal produksi Seminar Kit:\n' + ctx + '\nMohon bantu konfirmasi estimasi pengerjaan dan penawarannya. Terima kasih.';

      jw.href = 'https://wa.me/' + WA + '?text=' + encodeURIComponent(directJad);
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
      START = Date.now();
      saveStart(START);
      END = new Date(START + PROMO.duration);
      window.HERVENT_PROMO.start = START;
      window.HERVENT_PROMO.end = END.getTime();
      ms = PROMO.duration;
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
