/* ============================================================
   JahanPaiwand (جهان پیوند) — main.js
   Lightweight vanilla JS — no libraries required
   ============================================================ */

/* ===== 1. HEADER: scroll class + transparency ===== */
(function () {
  const header = document.querySelector('.site-header');
  if (!header) return;
  const heroEl = document.querySelector('.hero');

  function updateHeader() {
    const scrolled = window.scrollY > 60;
    header.classList.toggle('scrolled', scrolled);
    // On hero pages, keep transparent until scrolled past hero
    if (heroEl) {
      header.classList.toggle('transparent', !scrolled);
    }
  }
  updateHeader();
  window.addEventListener('scroll', updateHeader, { passive: true });
})();

/* ===== 2. MOBILE NAV TOGGLE ===== */
(function () {
  const toggle = document.getElementById('navToggle');
  const nav    = document.getElementById('mainNav');
  if (!toggle || !nav) return;

  toggle.addEventListener('click', function () {
    const open = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', String(open));
    // lock body scroll when nav is open
    document.body.style.overflow = open ? 'hidden' : '';
  });

  // Close nav when a link is clicked
  nav.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', function () {
      nav.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    });
  });

  // Close nav on outside click
  document.addEventListener('click', function (e) {
    if (!nav.contains(e.target) && !toggle.contains(e.target) && nav.classList.contains('open')) {
      nav.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    }
  });
})();

/* ===== 3. SCROLL REVEAL (IntersectionObserver) ===== */
(function () {
  const selectors = '.reveal, .fade-in, .reveal-left, .reveal-right, .reveal-scale';
  const els = document.querySelectorAll(selectors);
  if (!els.length) return;

  const observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('active', 'visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.13, rootMargin: '0px 0px -40px 0px' });

  els.forEach(function (el) { observer.observe(el); });
})();

/* ===== 4. ANIMATED STAT COUNTERS ===== */
(function () {
  const counters = document.querySelectorAll('.stat-num[data-target]');
  if (!counters.length) return;

  const observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      const el     = entry.target;
      const target = parseInt(el.dataset.target, 10);
      const suffix = el.dataset.suffix || '';
      const duration = 1800;
      const step   = target / (duration / 16);
      let current  = 0;
      el.textContent = '0' + suffix;

      const timer = setInterval(function () {
        current += step;
        if (current >= target) {
          el.textContent = target + suffix;
          clearInterval(timer);
        } else {
          el.textContent = Math.floor(current) + suffix;
        }
      }, 16);

      observer.unobserve(el);
    });
  }, { threshold: 0.5 });

  counters.forEach(function (c) { observer.observe(c); });
})();

/* ===== 5. NEWS LIVE SEARCH FILTER ===== */
(function () {
  const searchInput = document.getElementById('newsSearch');
  if (!searchInput) return;

  searchInput.addEventListener('input', function () {
    const q = searchInput.value.toLowerCase().trim();
    document.querySelectorAll('.news-card').forEach(function (card) {
      const text = card.textContent.toLowerCase();
      card.style.display = (!q || text.includes(q)) ? '' : 'none';
    });
  });
})();

/* ===== 6. DELETE CONFIRMATION ===== */
(function () {
  document.querySelectorAll('.confirm-delete').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      if (!confirm('Are you sure you want to delete this item? This cannot be undone.')) {
        e.preventDefault();
      }
    });
  });
})();

/* ===== 7. CARD PARALLAX / TILT (subtle, desktop only) ===== */
(function () {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if (window.innerWidth < 1024) return;

  document.querySelectorAll('.card, .country-card, .news-card').forEach(function (card) {
    card.addEventListener('mousemove', function (e) {
      const rect   = card.getBoundingClientRect();
      const cx     = rect.left + rect.width  / 2;
      const cy     = rect.top  + rect.height / 2;
      const dx     = (e.clientX - cx) / (rect.width  / 2);
      const dy     = (e.clientY - cy) / (rect.height / 2);
      const rotX   = dy * -3;
      const rotY   = dx * 3;
      card.style.transform = 'translateY(-6px) rotateX(' + rotX + 'deg) rotateY(' + rotY + 'deg)';
    });
    card.addEventListener('mouseleave', function () {
      card.style.transform = '';
    });
  });
})();

/* ===== 8. SMOOTH ANCHOR SCROLL (offset for fixed header) ===== */
(function () {
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      const target = document.querySelector(anchor.getAttribute('href'));
      if (!target) return;
      e.preventDefault();
      const offset = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--header-h'), 10) || 72;
      const top    = target.getBoundingClientRect().top + window.scrollY - offset - 16;
      window.scrollTo({ top: top, behavior: 'smooth' });
    });
  });
})();

/* ===== 9. IMAGE LAZY LOAD (native fallback) ===== */
(function () {
  if ('loading' in HTMLImageElement.prototype) return; // native support

  const imgs = document.querySelectorAll('img[data-src]');
  if (!imgs.length) return;

  const observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        const img = entry.target;
        img.src = img.dataset.src;
        img.removeAttribute('data-src');
        observer.unobserve(img);
      }
    });
  });

  imgs.forEach(function (img) { observer.observe(img); });
})();
