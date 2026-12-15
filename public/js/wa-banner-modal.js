/* ---------- WhatsApp Banner Modal (Hervent Azqia CS HERVENT) ---------- */
(function () {
  if (window.__waBannerModalInit) return;
  window.__waBannerModalInit = true;

  function initWaBannerModal() {
    var modal = document.getElementById('waBannerModal');
    if (!modal || modal.dataset.waBound === '1') return;
    modal.dataset.waBound = '1';

    var form = document.getElementById('waModalForm');
    var closeBtn = document.getElementById('waModalClose');
    var nameInput = document.getElementById('waInputName');
    var budgetSelect = document.getElementById('waSelectBudget');
    var productSelect = document.getElementById('waSelectProduct');
    var codeInput = document.getElementById('waCurrentPromoCode');
    var submitBtn = document.getElementById('waSubmitBtn');
    var contextBox = document.getElementById('waContextBox');
    var whatsappNumber = '62811367905';
    var currentContext = '';

    function getPageDefaultCode() {
      if (productSelect && productSelect.getAttribute('data-page-code')) {
        return productSelect.getAttribute('data-page-code').replace(/[\[\]]/g, '').trim().toUpperCase();
      }
      var path = window.location.pathname;
      if (path.indexOf('souvenir-kantor-perusahaan') !== -1) return 'HG';
      if (path.indexOf('lp-paket-souvenir') !== -1) return 'HP';
      if (path.indexOf('seminar-kit') !== -1) return 'HS';
      if (path.indexOf('tumbler') !== -1 || path.indexOf('thumbler') !== -1) return 'HT';
      if (path.indexOf('buku-agenda') !== -1) return 'HA';
      if (path.indexOf('flashdisk') !== -1) return 'FD';
      return 'HG';
    }

    function pad2(n) {
      return ('0' + n).slice(-2);
    }

    function wibNow() {
      return new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
    }

    function formatWibDateTime(d) {
      return d.toLocaleString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        timeZone: 'Asia/Jakarta',
        hour12: false
      }) + ' WIB';
    }

    function formatClaimTime(d) {
      var months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
      return d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear() + ', ' + pad2(d.getHours()) + '.' + pad2(d.getMinutes()) + ' WIB';
    }

    function updateSubmitUrl() {
      var name = nameInput ? nameInput.value.trim() : '';
      var budget = budgetSelect ? budgetSelect.value : 'Rp10 – 25 jt';
      var product = productSelect ? productSelect.value : 'Corporate Gift';
      var code = codeInput && codeInput.value
        ? codeInput.value.replace(/[\[\]]/g, '').trim().toUpperCase()
        : getPageDefaultCode();

      var autotext = 'Halo Hervent Azqia, saya ' + (name || '...') +
        ', ingin tanya produk ' + product +
        '. Perkiraan budget: ' + budget +
        '. Bisa tolong dibantu? Kode Promo: [' + code + ']';

      if (currentContext) {
        autotext += '\n' + currentContext;
      }

      var promo = window.HERVENT_PROMO;
      if (promo && promo.active && promo.end) {
        var endDate = new Date(promo.end);
        var startDate = new Date(promo.start);
        var nowWib = wibNow();
        autotext += '\nPenawaran khusus pelanggan baru berlaku sampai ' + formatWibDateTime(endDate) + ' (1 x 24 jam sejak pertama kali melihat penawaran).';
        autotext += '\nPertama melihat penawaran: ' + formatWibDateTime(startDate);
        autotext += '\nBatas akhir penawaran 24 jam: ' + formatWibDateTime(endDate);
        autotext += '\nWaktu klaim WhatsApp: ' + formatClaimTime(nowWib);
      }

      var targetUrl = 'https://wa.me/' + whatsappNumber + '?text=' + encodeURIComponent(autotext);

      if (submitBtn) {
        submitBtn.setAttribute('href', targetUrl);
      }

      return {
        name: name,
        budget: budget,
        product: product,
        code: code,
        targetUrl: targetUrl
      };
    }

    function openWaModal(initialProduct, initialCode, extraContext, contextLabel) {
      if (initialProduct && productSelect) {
        var found = false;
        for (var i = 0; i < productSelect.options.length; i++) {
          var optVal = productSelect.options[i].value.toLowerCase();
          if (optVal === initialProduct.toLowerCase() || optVal.indexOf(initialProduct.toLowerCase()) !== -1) {
            productSelect.selectedIndex = i;
            found = true;
            break;
          }
        }
        if (!found) {
          for (var j = 0; j < productSelect.options.length; j++) {
            if (productSelect.options[j].text.toLowerCase().indexOf(initialProduct.toLowerCase()) !== -1) {
              productSelect.selectedIndex = j;
              break;
            }
          }
        }
      }

      if (initialCode && codeInput) {
        codeInput.value = initialCode.replace(/[\[\]]/g, '').trim().toUpperCase();
      } else if (codeInput) {
        var selectedOpt = productSelect ? productSelect.options[productSelect.selectedIndex] : null;
        var optCode = selectedOpt ? selectedOpt.getAttribute('data-code') : '';
        codeInput.value = optCode || getPageDefaultCode();
      }

      currentContext = extraContext ? String(extraContext).trim() : '';

      if (contextBox) {
        var labelText = contextLabel ? String(contextLabel).trim() : '';
        if (labelText) {
          contextBox.textContent = labelText;
          contextBox.hidden = false;
        } else {
          contextBox.textContent = '';
          contextBox.hidden = true;
        }
      }

      modal.style.display = 'flex';
      requestAnimationFrame(function () {
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
      });
      document.body.style.overflow = 'hidden';

      updateSubmitUrl();

      if (nameInput) {
        setTimeout(function () {
          nameInput.focus();
        }, 150);
      }
    }

    function closeWaModal() {
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
      setTimeout(function () {
        if (!modal.classList.contains('is-open')) {
          modal.style.display = 'none';
        }
      }, 280);
    }

    window.openWaModal = openWaModal;
    window.closeWaModal = closeWaModal;

    if (closeBtn) {
      closeBtn.addEventListener('click', closeWaModal);
    }

    modal.addEventListener('click', function (e) {
      if (e.target === modal) {
        closeWaModal();
      }
    });

    document.addEventListener('keydown', function (e) {
      if ((e.key === 'Escape' || e.key === 'Esc') && modal.classList.contains('is-open')) {
        closeWaModal();
      }
    });

    if (nameInput) {
      nameInput.addEventListener('input', function () {
        if (nameInput.value.trim()) {
          nameInput.style.borderColor = '';
        }
        updateSubmitUrl();
      });
    }

    if (budgetSelect) {
      budgetSelect.addEventListener('change', updateSubmitUrl);
    }

    if (productSelect) {
      productSelect.addEventListener('change', function () {
        var opt = productSelect.options[productSelect.selectedIndex];
        var code = opt ? opt.getAttribute('data-code') : '';
        var pageCode = getPageDefaultCode();
        // If user is on an LP and picks Produk lainnya / Beberapa produk sekaligus, or if LP code should be preserved when switching
        if (!code || opt.value === 'Produk lainnya' || opt.value === 'Beberapa produk sekaligus' || modal.dataset.preservePageCode === '1') {
          code = pageCode;
        }
        if (codeInput) {
          codeInput.value = code;
        }
        updateSubmitUrl();
      });
    }

    function handleSubmit(e) {
      var info = updateSubmitUrl();

      if (!info.name) {
        if (e) e.preventDefault();
        if (nameInput) {
          nameInput.focus();
          nameInput.style.borderColor = '#e53e3e';
          nameInput.placeholder = 'Mohon isi nama Anda / perusahaan';
        }
        return false;
      }

      if (nameInput) {
        nameInput.style.borderColor = '';
      }

      try {
        if (window.dataLayer && Array.isArray(window.dataLayer)) {
          window.dataLayer.push({
            event: 'whatsapp_consultation',
            product_name: info.product,
            budget_range: info.budget,
            promo_code: info.code,
            click_url: info.targetUrl
          });
        }
        if (typeof window.gtag === 'function') {
          window.gtag('event', 'generate_lead', {
            event_category: 'Consultation',
            event_label: info.product + ' [' + info.code + ']'
          });
        }
      } catch (err) {}

      // Keep default <a> navigation to wa.me so GTM Link Click listener catches it natively
      setTimeout(function () {
        closeWaModal();
      }, 400);

      return true;
    }

    if (submitBtn) {
      submitBtn.addEventListener('click', handleSubmit);
    }

    if (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (submitBtn) {
          submitBtn.click();
        }
      });
    }

    document.addEventListener('click', function (e) {
      var trigger = e.target.closest('[data-open-wa-modal], a[href*="wa.me/"]');
      if (!trigger) return;
      if (trigger.closest('#waBannerModal')) return;

      var interceptAll = document.body.hasAttribute('data-wa-intercept-all') || modal.dataset.interceptAll === '1';
      if (!trigger.hasAttribute('data-open-wa-modal') && !interceptAll) {
        return;
      }

      e.preventDefault();

      var href = trigger.getAttribute('href') || '';
      var dataProduct = trigger.getAttribute('data-product');
      var dataCode = trigger.getAttribute('data-promo-code');
      var dataContext = trigger.getAttribute('data-wa-context') || '';
      var dataContextLabel = trigger.getAttribute('data-wa-label') || '';

      if (!dataCode && href.indexOf('text=') !== -1) {
        try {
          var match = decodeURIComponent(href).match(/\[(H[GPSAT]|FD)\]/i);
          if (match) dataCode = match[1].toUpperCase();
        } catch (err) {}
      }

      if (!dataProduct && href.indexOf('text=') !== -1) {
        try {
          var decoded = decodeURIComponent(href).toLowerCase();
          if (decoded.indexOf('tumbler') !== -1) dataProduct = 'Tumbler';
          else if (decoded.indexOf('corporate gift') !== -1) dataProduct = 'Corporate Gift';
          else if (decoded.indexOf('paket souvenir') !== -1) dataProduct = 'Paket Souvenir';
          else if (decoded.indexOf('seminar kit') !== -1) dataProduct = 'Seminar Kit';
          else if (decoded.indexOf('agenda') !== -1 || decoded.indexOf('notebook') !== -1) dataProduct = 'Buku Agenda';
          else if (decoded.indexOf('flashdisk') !== -1) dataProduct = 'Flashdisk';
        } catch (err) {}
      }

      if (!dataCode) {
        dataCode = getPageDefaultCode();
      }

      openWaModal(dataProduct, dataCode, dataContext, dataContextLabel);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initWaBannerModal);
  } else {
    initWaBannerModal();
  }
})();
