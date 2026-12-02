document.addEventListener('DOMContentLoaded', function () {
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

  // Menu category smooth navigation
  var tabs = document.querySelectorAll('[data-menu-tab]');
  if (tabs.length) {
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function (e) {
        var targetId = tab.getAttribute('data-menu-tab');
        var targetEl = document.getElementById('cat-' + targetId);
        if (targetEl) {
          e.preventDefault();
          tabs.forEach(function (t) { t.classList.remove('is-active'); });
          tab.classList.add('is-active');
          targetEl.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
        }
      });
    });
  }
});
