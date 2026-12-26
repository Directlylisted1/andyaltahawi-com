(function () {
  "use strict";

  // Header shadow on scroll
  var header = document.getElementById("siteHeader");
  var onScroll = function () {
    header.classList.toggle("scrolled", window.scrollY > 24);
  };
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  // Mobile nav
  var toggle = document.getElementById("navToggle");
  var nav = document.getElementById("mainNav");
  if (toggle && nav) {
    toggle.addEventListener("click", function () {
      var open = nav.classList.toggle("open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }
  // Dropdowns (tap on mobile, hover handled by CSS on desktop)
  document.querySelectorAll(".nav-drop > button").forEach(function (btn) {
    btn.addEventListener("click", function (e) {
      e.stopPropagation();
      var drop = btn.parentElement;
      var open = drop.classList.toggle("open");
      btn.setAttribute("aria-expanded", open ? "true" : "false");
    });
  });
  document.addEventListener("click", function () {
    document.querySelectorAll(".nav-drop.open").forEach(function (d) {
      d.classList.remove("open");
    });
  });

  // WhatsApp card
  var waFloat = document.getElementById("waFloat");
  var waCard = document.getElementById("waCard");
  var waClose = document.getElementById("waClose");
  if (waFloat && waCard) {
    waFloat.addEventListener("click", function (e) {
      e.preventDefault();
      waCard.hidden = !waCard.hidden;
    });
    if (waClose) waClose.addEventListener("click", function () { waCard.hidden = true; });
  }

  var reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  // Scroll reveal — add .reveal to common blocks on inner pages too
  document.querySelectorAll(".entry .callout, .entry .faq-item, .gphoto, .contact-action").forEach(function (el, i) {
    if (!el.classList.contains("reveal")) {
      el.classList.add("reveal");
      el.style.transitionDelay = ((i % 3) * 0.07) + "s";
    }
  });
  var revealEls = document.querySelectorAll(".reveal");
  if (reduced || !("IntersectionObserver" in window)) {
    revealEls.forEach(function (el) { el.classList.add("in"); });
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add("in");
          io.unobserve(entry.target);
        }
      });
    }, { rootMargin: "0px 0px -8% 0px", threshold: 0.08 });
    revealEls.forEach(function (el) { io.observe(el); });
  }

  // Count-up for stats like "40", "30+", "100s"
  if (!reduced && "IntersectionObserver" in window) {
    var statIO = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        statIO.unobserve(entry.target);
        var el = entry.target;
        var m = /^(\D*)(\d+)(.*)$/.exec(el.textContent.trim());
        if (!m) return;
        var target = parseInt(m[2], 10);
        var start = null;
        var dur = 1200;
        function step(ts) {
          if (!start) start = ts;
          var p = Math.min((ts - start) / dur, 1);
          var eased = 1 - Math.pow(1 - p, 3);
          el.textContent = m[1] + Math.round(target * eased) + m[3];
          if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
      });
    }, { threshold: 0.5 });
    document.querySelectorAll("[data-count]").forEach(function (el) { statIO.observe(el); });
  }
})();
