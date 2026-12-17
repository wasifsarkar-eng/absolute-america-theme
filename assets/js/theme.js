/* =============================================================
   Absolute America theme script — vanilla, no deps.
   1 · hero video (bandwidth + motion aware)
   2 · sticky navbar state
   3 · drawer
   4 · divisions switcher (auto-advance + crossfade)
   5 · count-ups
   6 · footprint hover-sync
   7 · newsroom filter
   8 · scroll reveal
   ============================================================= */
(function () {
  "use strict";
  var $  = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  document.documentElement.classList.add("js-ready");
  /* failsafe: .rv elements are only hidden once this script has run (see .js-ready in CSS) */

  /* ---------- 1 · hero video -------------------------------------
     Ships with no src. We attach one only once we know the visitor
     can afford it; otherwise the still plate underneath IS the hero,
     and it is a perfectly good hero. Fades in on `playing` so a
     buffering file never cross-fades to a black rectangle. */
  (function heroVideo() {
    var v = $("[data-hero-video]");
    if (!v) return;
    var conn = navigator.connection || {};
    if (reduced || conn.saveData || (conn.effectiveType || "").indexOf("2g") > -1) return;

    function attach() {
      v.addEventListener("playing", function () { v.classList.add("is-playing"); }, { once: true });
      v.src = v.getAttribute("data-src");
      var p = v.play();
      if (p && p.catch) p.catch(function () { /* autoplay refused — plate stands in */ });
    }
    attach(); // poster image sits underneath and stays if autoplay is refused
  })();

  /* ---------- 2 · navbar state ---------- */
  (function navState() {
    var nav = $("[data-nav]");
    if (!nav) return;
    var tick = false;
    function onScroll() {
      if (tick) return;
      tick = true;
      requestAnimationFrame(function () {
        nav.classList.toggle("is-stuck", window.scrollY > window.innerHeight * 0.72);
        tick = false;
      });
    }
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  })();

  /* ---------- 3 · drawer ---------- */
  (function drawer() {
    var d = $("[data-drawer]"), open = $("[data-menu-open]");
    if (!d || !open) return;
    function set(on) {
      d.setAttribute("aria-hidden", on ? "false" : "true");
      open.setAttribute("aria-expanded", on ? "true" : "false");
      document.body.style.overflow = on ? "hidden" : "";
      if (on) { var f = $("a", d); if (f) f.focus(); } else { open.focus(); }
    }
    open.addEventListener("click", function () { set(true); });
    $$("[data-menu-close]").forEach(function (b) { b.addEventListener("click", function () { set(false); }); });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && d.getAttribute("aria-hidden") === "false") set(false);
    });
  })();

  /* ---------- 4 · divisions switcher ---------- */
  (function divisions() {
    var list = $("[data-dlist]");
    if (!list) return;
    var rows   = $$(".drow", list);
    var plate  = $("[data-dplate]");
    var imgs   = plate ? $$("img", plate) : [];
    var text   = $("[data-dtext]");
    var tags   = $("[data-dtags]");
    var specs  = $$("[data-dspec]");
    var lbls   = $$("[data-dspeclbl]");

    var DATA = [];
    try { DATA = JSON.parse(list.getAttribute("data-items") || "[]"); } catch (e) { DATA = []; }
    if (!DATA.length) return;

    var i = 0, timer = null, AUTO = 6200;

    function select(n, manual) {
      i = n;
      rows.forEach(function (r, k) { r.setAttribute("aria-selected", k === n ? "true" : "false"); });
      imgs.forEach(function (im, k) { im.classList.toggle("on", k === n); });
      var d = DATA[n];
      if (text) text.textContent = d.body;
      if (tags) tags.innerHTML = d.tags.map(function (t) {
        var li = document.createElement("li"); li.textContent = t; return li.outerHTML;
      }).join("");
      specs.forEach(function (el, k) { el.textContent = d.spec[k][0]; });
      lbls.forEach(function (el, k) { el.textContent = d.spec[k][1]; });
      if (manual) stop();
    }

    /* restart the CSS progress bar by reflowing the selected row */
    function restartBar() {
      var bar = $('.drow[aria-selected="true"] .drow__bar', list);
      if (!bar) return;
      list.classList.add("is-paused");
      bar.style.width = "0";
      void bar.offsetWidth;
      list.classList.remove("is-paused");
      bar.style.width = "";
    }
    function start() {
      if (reduced || timer) return;
      restartBar();
      timer = setInterval(function () { select((i + 1) % DATA.length); restartBar(); }, AUTO);
    }
    function stop() {
      list.classList.add("is-paused");
      if (timer) { clearInterval(timer); timer = null; }
    }

    rows.forEach(function (r, k) {
      r.addEventListener("click", function () { select(k, true); });
      r.addEventListener("mouseenter", function () { select(k, true); });
    });
    list.addEventListener("mouseleave", function () { /* stay where the visitor left it */ });

    /* only auto-advance while the section is actually on screen */
    if ("IntersectionObserver" in window) {
      new IntersectionObserver(function (es) {
        es.forEach(function (e) { e.isIntersecting ? start() : stop(); });
      }, { threshold: .35 }).observe(list);
    } else { start(); }
  })();

  /* ---------- 5 · count-ups ---------- */
  (function counters() {
    var els = $$("[data-count]");
    if (!els.length) return;
    function fmt(v, dec, pre, suf) {
      var s = dec > 0 ? v.toFixed(dec) : Math.round(v).toLocaleString("en-US");
      return (pre || "") + s + (suf || "");
    }
    function run(el) {
      var target = parseFloat(el.getAttribute("data-count"));
      var dec = parseInt(el.getAttribute("data-dec") || "0", 10);
      var pre = el.getAttribute("data-pre") || "";
      var suf = el.getAttribute("data-suf") || "";
      if (reduced) { el.textContent = fmt(target, dec, pre, suf); return; }
      var t0 = null, dur = 1500;
      (function step(t) {
        if (!t0) t0 = t;
        var p = Math.min((t - t0) / dur, 1);
        var e = 1 - Math.pow(1 - p, 3);
        el.textContent = fmt(target * e, dec, pre, suf);
        if (p < 1) requestAnimationFrame(step);
      })(performance.now());
    }
    if (!("IntersectionObserver" in window)) { els.forEach(run); return; }
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { run(e.target); io.unobserve(e.target); } });
    }, { threshold: .5 });
    els.forEach(function (el) { io.observe(el); });
  })();

  /* ---------- 6 · footprint hover-sync ---------- */
  (function footprint() {
    var wrap = $("[data-fp]");
    if (!wrap) return;
    var pins = $$(".pin", wrap), rows = $$("[data-row]", wrap);
    function set(key, on) {
      pins.forEach(function (p) { if (p.getAttribute("data-pin") === key) p.classList.toggle("on", on); });
      rows.forEach(function (r) { if (r.getAttribute("data-row") === key) r.classList.toggle("on", on); });
    }
    function bind(el, key) {
      el.addEventListener("mouseenter", function () { set(key, true); });
      el.addEventListener("mouseleave", function () { set(key, false); });
      el.addEventListener("focus", function () { set(key, true); });
      el.addEventListener("blur", function () { set(key, false); });
    }
    pins.forEach(function (p) { bind(p, p.getAttribute("data-pin")); });
    rows.forEach(function (r) { r.tabIndex = 0; bind(r, r.getAttribute("data-row")); });
  })();

  /* ---------- 7 · newsroom filter ---------- */
  (function news() {
    var btns = $$(".filters [data-cat]"), items = $$("[data-news] .na");
    if (!btns.length) return;
    btns.forEach(function (b) {
      b.addEventListener("click", function () {
        btns.forEach(function (x) { x.setAttribute("aria-pressed", "false"); });
        b.setAttribute("aria-pressed", "true");
        var c = b.getAttribute("data-cat");
        items.forEach(function (it) {
          it.style.display = (c === "all" || it.getAttribute("data-cat") === c) ? "" : "none";
        });
      });
    });
  })();

  /* ---------- 8 · scroll reveal ---------- */
  (function reveal() {
    var els = $$(".rv");
    if (!els.length) return;
    if (reduced || !("IntersectionObserver" in window)) { els.forEach(function (e) { e.classList.add("in"); }); return; }
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add("in"); io.unobserve(e.target); } });
    }, { threshold: .12, rootMargin: "0px 0px -40px" });
    els.forEach(function (e) { io.observe(e); });
  })();

  /* ---------- marquee: duplicate the track so the loop is seamless ---------- */
  (function marquee() {
    var t = $("[data-marquee]");
    if (t) t.innerHTML += t.innerHTML;
  })();
})();
