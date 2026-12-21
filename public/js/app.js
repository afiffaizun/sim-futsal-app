(function () {
  'use strict';

  /* ---------------- Theme ---------------- */
  var root = document.documentElement;
  var stored = localStorage.getItem('tf-theme');
  if (stored === 'dark' || stored === 'light') {
    root.setAttribute('data-theme', stored);
  } else {
    root.setAttribute('data-theme', 'light');
  }

  function syncThemeButtons() {
    var dark = root.getAttribute('data-theme') === 'dark';
    document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
      var sun = btn.querySelector('.ic-sun');
      var moon = btn.querySelector('.ic-moon');
      if (sun) sun.style.display = dark ? 'inline-block' : 'none';
      if (moon) moon.style.display = dark ? 'none' : 'inline-block';
    });
  }
  syncThemeButtons();

  document.addEventListener('click', function (e) {
    var toggle = e.target.closest('[data-theme-toggle]');
    if (toggle) {
      var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      localStorage.setItem('tf-theme', next);
      syncThemeButtons();
    }
  });

  /* ---------------- Menus ---------------- */
  document.addEventListener('click', function (e) {
    var navToggle = e.target.closest('[data-nav-toggle]');
    if (navToggle) {
      var links = document.querySelector('.nav-links');
      if (links) links.classList.toggle('open');
    }

    var sideToggle = e.target.closest('[data-sidebar-toggle]');
    if (sideToggle) {
      var sidebar = document.querySelector('.sidebar');
      if (sidebar) sidebar.classList.toggle('open');
    }

    var userBtn = e.target.closest('[data-user-menu]');
    var menu = document.querySelector('.user-menu');
    if (menu && userBtn) {
      menu.classList.toggle('open');
    } else if (menu && !e.target.closest('.user-menu-panel')) {
      menu.classList.remove('open');
    }
  });

  /* ---------------- Confirm dialogs ---------------- */
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (form.matches('[data-confirm]')) {
      if (!window.confirm(form.getAttribute('data-confirm'))) {
        e.preventDefault();
      }
    }
  });

  /* ---------------- Booking calculator ---------------- */
  var form = document.getElementById('booking-form');
  if (form) {
    var currency = function (n) {
      return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    };

    var vouchers = {};
    try {
      var dataEl = document.getElementById('voucher-data');
      if (dataEl) vouchers = JSON.parse(dataEl.getAttribute('data-vouchers') || '{}');
    } catch (err) { vouchers = {}; }

    var num = function (v) { return parseInt(v, 10) || 0; };

    function contiguous(hours) {
      for (var i = 1; i < hours.length; i++) {
        if (hours[i] !== hours[i - 1] + 1) return false;
      }
      return true;
    }

    function recalc() {
      var checked = Array.prototype.slice.call(form.querySelectorAll('input[name="hours[]"]:checked'));
      var hours = checked.map(function (i) { return num(i.value); }).sort(function (a, b) { return a - b; });

      var fieldSubtotal = 0;
      checked.forEach(function (i) {
        fieldSubtotal += num(i.getAttribute('data-price'));
      });

      var addonSubtotal = 0;
      form.querySelectorAll('[data-addon-price]').forEach(function (input) {
        addonSubtotal += num(input.value) * num(input.getAttribute('data-addon-price'));
      });

      var discount = 0;
      var codeInput = form.querySelector('input[name="voucher_code"]');
      if (codeInput) {
        var code = codeInput.value.trim().toUpperCase();
        if (code && vouchers[code]) {
          discount = Math.min(num(vouchers[code]), fieldSubtotal + addonSubtotal);
        }
      }

      var total = Math.max(0, fieldSubtotal + addonSubtotal - discount);

      var set = function (id, val) { var el = document.getElementById(id); if (el) el.textContent = val; };
      set('sum-field', currency(fieldSubtotal));
      set('sum-addons', currency(addonSubtotal));
      set('sum-discount', (discount > 0 ? '-' : '') + currency(discount));
      set('sum-total', currency(total));
      set('pkg-price', currency(total));

      var grouped = {};
      checked.forEach(function (b) {
        var d = b.getAttribute('data-date');
        var label = b.getAttribute('data-date-label') || d;
        var h = num(b.value);
        if (!grouped[d]) grouped[d] = { label: label, hours: [] };
        grouped[d].hours.push(h);
      });

      var sumHoursEl = document.getElementById('sum-hours');
      if (sumHoursEl) {
        var html = '';
        for (var d in grouped) {
          var sortedHours = grouped[d].hours.sort(function(a,b){return a-b;});
          var hStr = sortedHours.map(function (h) {
            var start = ('0' + h).slice(-2) + '.00';
            var end = ('0' + (h + 1)).slice(-2) + '.00';
            return start + ' – ' + end;
          }).join(', ');
          html += '<div style="background:#fff;border:1px solid var(--border);border-radius:10px;padding:10px 14px;margin-bottom:8px;box-shadow:0 1px 2px rgba(0,0,0,0.03)">' +
                  '<div style="display:flex;align-items:center;gap:8px;color:var(--brand);font-weight:600;font-size:.92rem">' +
                  '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4.5" width="18" height="16" rx="2.5"/><path d="M8 2.5v4M16 2.5v4M3 9.5h18"/></svg>' +
                  '<span>' + grouped[d].label + '</span>' +
                  '</div>' +
                  '<hr style="margin:8px 0;border:0;border-top:1px solid var(--border-light, #edf2f7)">' +
                  '<div style="display:flex;align-items:center;gap:8px;color:var(--text, #2d3748);font-size:.9rem">' +
                  '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></svg>' +
                  '<span>' + hStr + '</span>' +
                  '</div>' +
                  '</div>';
        }
        sumHoursEl.innerHTML = html || '<span class="text-muted">Pilih jam pada tabel</span>';
      }

      var pkgDuration = document.getElementById('pkg-duration');
      if (pkgDuration) {
        pkgDuration.textContent = checked.length + ' jam';
      }

      var warn = document.getElementById('slot-warning');
      var submitBtn = form.querySelector('[type="submit"]');
      if (warn) {
        warn.style.display = 'none';
        if (submitBtn) submitBtn.disabled = false;
      }

      if (checked.length === 0 && submitBtn) submitBtn.disabled = true;
    }

    form.addEventListener('change', recalc);
    form.addEventListener('input', recalc);
    recalc();
  }
})();
