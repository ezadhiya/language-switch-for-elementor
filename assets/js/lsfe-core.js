/*!
 * Language Switch for Elementor — core
 * Picks the active language and hides other-language content via a single <style id="lsfe-rules">.
 * Inlined by the widget (so it runs before content paints) and also loaded as a file.
 */
window.lsfeCore = window.lsfeCore || (function () {
  var d = document;
  var KEY = 'lsfe_lang';

  function esc(c) {
    if (window.CSS && CSS.escape) return CSS.escape(c);
    return String(c).replace(/[^a-zA-Z0-9_-]/g, '\\$&');
  }

  function storage(val) {
    try {
      if (val === undefined) return window.localStorage.getItem(KEY);
      window.localStorage.setItem(KEY, val);
    } catch (e) { /* private mode / storage blocked */ }
    return null;
  }

  function codes(cfg) {
    var out = [];
    for (var i = 0; i < cfg.langs.length; i++) out.push(cfg.langs[i].code);
    return out;
  }

  function isEditor() {
    return !!(d.body && d.body.classList.contains('elementor-editor-active'));
  }

  // Priority: ?lang= in URL  >  saved choice  >  default language
  function pick(cfg) {
    var list = codes(cfg);
    if (cfg.param) {
      var q = null;
      try { q = new URLSearchParams(window.location.search).get(cfg.param); } catch (e) {}
      if (q && list.indexOf(q) > -1) {
        if (cfg.remember) storage(q); // keep a ?lang= choice on the next page
        return q;
      }
    }
    if (cfg.remember) {
      var s = storage();
      if (s && list.indexOf(s) > -1) return s;
    }
    return list.indexOf(cfg.def) > -1 ? cfg.def : list[0];
  }

  // Keep every switch on the page in sync (e.g. desktop header + mobile menu)
  function sync() {
    var btns = d.querySelectorAll('.lsfe [data-lsfe-code]');
    for (var i = 0; i < btns.length; i++) {
      var on = btns[i].getAttribute('data-lsfe-code') === core.current;
      btns[i].classList.toggle('is-active', on);
      btns[i].setAttribute('aria-pressed', on ? 'true' : 'false');
    }
  }

  function apply(cfg, code) {
    var el = d.getElementById('lsfe-rules');
    if (!el) {
      el = d.createElement('style');
      el.id = 'lsfe-rules';
      (d.head || d.documentElement).appendChild(el);
    }
    var css = '';
    // In the Elementor editor all languages stay visible unless "Apply in editor" is on
    if (!(isEditor() && !cfg.editor)) {
      for (var i = 0; i < cfg.langs.length; i++) {
        var l = cfg.langs[i];
        if (l.code !== code && l.cls) css += '.' + esc(l.cls) + '{display:none!important}';
      }
    }
    el.textContent = css;

    for (var j = 0; j < cfg.langs.length; j++) {
      if (cfg.langs[j].code === code && cfg.htmlLang && cfg.langs[j].html) {
        d.documentElement.setAttribute('lang', cfg.langs[j].html);
      }
    }
    d.documentElement.setAttribute('data-lsfe-lang', code);
    core.current = code;
    sync();
  }

  function boot(cfg) {
    if (!cfg || !cfg.langs || !cfg.langs.length) return;
    if (core.current === null || isEditor()) apply(cfg, core.current || pick(cfg));
  }

  var core = { current: null, pick: pick, apply: apply, boot: boot, sync: sync, storage: storage, isEditor: isEditor };
  return core;
})();
