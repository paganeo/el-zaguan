document.addEventListener('DOMContentLoaded', function () {
  // Initialize Lucide icons
  if (window.lucide && typeof window.lucide.createIcons === 'function') {
    window.lucide.createIcons();
  }

  // Closing-doors intro preloader animation (runs on every page load so guests see the full sequence)
  var preloader = document.getElementById('ez-preloader');
  if (preloader) {
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced) {
      preloader.classList.add('is-dismissed');
      setTimeout(function () {
        preloader.remove();
      }, 50);
    } else {
      setTimeout(function () {
        preloader.classList.add('is-leaving');
        setTimeout(function () {
          preloader.remove();
        }, 850);
      }, 2850);
    }
  }

  // Mobile navigation drawer
  var toggle = document.querySelector('.nav-toggle');
  var drawer = document.getElementById('mobile-drawer');
  if (toggle && drawer) {
    toggle.addEventListener('click', function () {
      var expanded = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
      drawer.hidden = expanded;
    });
    drawer.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        toggle.setAttribute('aria-expanded', 'false');
        drawer.hidden = true;
      });
    });
  }

  // Global Reservation Modal
  var reserveModal = document.getElementById('ez-reserve-modal');
  if (reserveModal) {
    var openButtons = document.querySelectorAll('[data-open-reserve]');
    var closeButtons = reserveModal.querySelectorAll('[data-close-reserve]');
    var nameInput = document.getElementById('modal_guest_name');

    var openModal = function (e) {
      if (e) { e.preventDefault(); }
      reserveModal.hidden = false;
      document.body.style.overflow = 'hidden';
      if (drawer && !drawer.hidden && toggle) {
        toggle.setAttribute('aria-expanded', 'false');
        drawer.hidden = true;
      }
      if (nameInput) {
        setTimeout(function () { nameInput.focus(); }, 40);
      }
    };

    var closeModal = function () {
      reserveModal.hidden = true;
      document.body.style.overflow = '';
    };

    openButtons.forEach(function (btn) {
      btn.addEventListener('click', openModal);
    });
    closeButtons.forEach(function (btn) {
      btn.addEventListener('click', closeModal);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !reserveModal.hidden) {
        closeModal();
      }
    });
  }

  // Menu category smooth navigation
  var tabs = document.querySelectorAll('[data-menu-tab]');
  if (tabs.length) {
    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function (e) {
        var targetId = tab.getAttribute('data-menu-tab');
        var targetEl = document.getElementById('cat-' + targetId);
        if (targetEl) {
          e.preventDefault();
          tabs.forEach(function (t) { t.classList.remove('is-active'); });
          tab.classList.add('is-active');
          targetEl.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'start' });
        }
      });
    });
  }

  // GA4 / dataLayer measurement events (menu views, directions, phone, WhatsApp, received reservations)
  var trackEvent = function (name, params) {
    if (typeof window.gtag === 'function') {
      window.gtag('event', name, params || {});
    }
  };

  var path = window.location.pathname || '/';
  if (path === '/menu/' || path === '/menu') {
    trackEvent('menu_view', { menu_page_type: 'full_menu', page_path: path });
  } else if (path.indexOf('/menu/') === 0) {
    trackEvent('menu_view', { menu_page_type: 'dish_detail', page_path: path });
  }

  var receivedAlert = document.querySelector('[data-reservation-received-id]');
  if (receivedAlert) {
    var reqId = parseInt(receivedAlert.getAttribute('data-reservation-received-id') || '0', 10);
    if (reqId > 0) {
      trackEvent('reservation_request_received', { request_id: reqId, page_path: path });
    }
  }

  document.addEventListener('click', function (e) {
    var link = e.target && e.target.closest ? e.target.closest('a[href]') : null;
    if (!link) { return; }
    var href = link.getAttribute('href') || '';
    if (href.indexOf('tel:') === 0) {
      trackEvent('phone_call_click', { phone_number: href.replace('tel:', ''), page_path: path });
    } else if (href.indexOf('api.whatsapp.com') !== -1 || href.indexOf('wa.me/') !== -1) {
      trackEvent('whatsapp_click', { link_url: href, page_path: path });
    } else if (href.indexOf('google.com/maps') !== -1) {
      trackEvent('directions_click', { provider: 'google_maps', page_path: path });
    } else if (href.indexOf('waze.com') !== -1) {
      trackEvent('directions_click', { provider: 'waze', page_path: path });
    } else if (href.indexOf('#directions') !== -1) {
      trackEvent('directions_click', { provider: 'onsite_directions', page_path: path });
    }
  });
});

// Show floating WhatsApp button once user scrolls to 75% of the page
(function () {
  var initFab = function () {
    var fab = document.getElementById('ez-whatsapp-fab');
    if (!fab) { return; }

    var update = function () {
      var doc = document.documentElement;
      var scrollTop = window.pageYOffset || doc.scrollTop || 0;
      var scrollable = Math.max(doc.scrollHeight - window.innerHeight, 0);
      var progress = scrollable > 0 ? scrollTop / scrollable : 0;
      if (progress >= 0.75) {
        fab.classList.add('is-visible');
      } else {
        fab.classList.remove('is-visible');
      }
    };

    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update, { passive: true });
    update();
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFab);
  } else {
    initFab();
  }
})();

// Live search filter inside staff dashboard menu table
(function () {
  var initStaffSearch = function () {
    var input = document.getElementById('staff-menu-search');
    var tbody = document.getElementById('staff-menu-tbody');
    if (!input || !tbody) { return; }
    var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
    input.addEventListener('input', function () {
      var q = input.value.trim().toLowerCase();
      rows.forEach(function (row) {
        var hay = row.getAttribute('data-search') || '';
        row.style.display = (q === '' || hay.indexOf(q) !== -1) ? '' : 'none';
      });
    });
  };
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initStaffSearch);
  } else {
    initStaffSearch();
  }
})();
