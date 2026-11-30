/*!
 * Language Switch for Elementor — button interaction
 * Event for integrations (e.g. a section navigation rail):
 *   document.addEventListener('lsfe:change', function (e) { e.detail.lang; e.detail.previous; });
 *   The active language is also exposed as <html data-lsfe-lang="..."> and window.lsfeCore.current
 */
(function () {
  var core = window.lsfeCore;
  if (!core) return;

  function readConfig(root) {
    try { return JSON.parse(root.getAttribute('data-lsfe-config') || '{}'); } catch (e) { return {}; }
  }

  function switchTo(cfg, code) {
    var prev = core.current;
    if (prev === code) return;
    core.apply(cfg, code);
    if (cfg.remember) core.storage(code);
    // Also rewrite an existing ?lang=, or a reload would bring the old language back
    if (cfg.param && window.history && history.replaceState) {
      try {
        var u = new URL(window.location.href);
        if (cfg.updateUrl || u.searchParams.has(cfg.param)) {
          u.searchParams.set(cfg.param, code);
          history.replaceState(history.state, '', u.toString());
        }
      } catch (e) {}
    }
    var ev;
    try { ev = new CustomEvent('lsfe:change', { detail: { lang: code, previous: prev } }); }
    catch (e) { ev = document.createEvent('CustomEvent'); ev.initCustomEvent('lsfe:change', false, false, { lang: code, previous: prev }); }
    document.dispatchEvent(ev);
    // Sliders/carousels in newly shown sections need to recalculate their size
    try { window.dispatchEvent(new Event('resize')); } catch (e) {}
  }

  function init(root) {
    if (!root || root.getAttribute('data-lsfe-ready')) return;
    root.setAttribute('data-lsfe-ready', '1');
    var cfg = readConfig(root);
    core.boot(cfg);
    root.addEventListener('click', function (e) {
      var btn = e.target.closest ? e.target.closest('[data-lsfe-code]') : null;
      if (!btn || !root.contains(btn)) return;
      e.preventDefault();
      switchTo(cfg, btn.getAttribute('data-lsfe-code'));
    });
    core.sync(); // switches rendered after the inline boot ran
  }

  function initAll() {
    var roots = document.querySelectorAll('.lsfe');
    for (var i = 0; i < roots.length; i++) init(roots[i]);
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initAll);
  else initAll();

  // Elementor editor: the widget re-renders whenever a setting changes
  function hookElementor() {
    if (window.elementorFrontend && elementorFrontend.hooks) {
      elementorFrontend.hooks.addAction('frontend/element_ready/lsfe-language-switch.default', function ($scope) {
        var el = $scope && $scope[0] ? $scope[0].querySelector('.lsfe') : null;
        if (el) init(el);
      });
    }
  }
  if (window.jQuery) jQuery(window).on('elementor/frontend/init', hookElementor);
})();
