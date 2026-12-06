/* ============================================================
   JahanPaiwand (جهان پیوند) — main.js  v3.0
   Premium animation system — no external libraries
   ============================================================ */

'use strict';

/* ── Respect prefers-reduced-motion throughout ── */
const REDUCED = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ─────────────────────────────────────────────────────────
   1. SCROLL PROGRESS BAR
───────────────────────────────────────────────────────── */
(function () {
  const bar = document.createElement('div');
  bar.id = 'scrollProgress';
  bar.setAttribute('role', 'progressbar');
  bar.setAttribute('aria-label', 'Page scroll progress');
  bar.setAttribute('aria-valuenow', '0');
  bar.setAttribute('aria-valuemin', '0');
  bar.setAttribute('aria-valuemax', '100');
  document.body.appendChild(bar);

  if (REDUCED) return;

  function update() {
    const docH  = document.documentElement.scrollHeight - window.innerHeight;
    const pct   = docH > 0 ? Math.round((window.scrollY / docH) * 100) : 0;
    bar.style.width = pct + '%';
    bar.setAttribute('aria-valuenow', pct);
  }
  window.addEventListener('scroll', update, { passive: true });
  update();
})();

/* ─────────────────────────────────────────────────────────
   2. HEADER: scroll class + transparency
───────────────────────────────────────────────────────── */
(function () {
  const header = document.querySelector('.site-header');
  if (!header) return;
  const heroEl = document.querySelector('.hero');

  function updateHeader() {
    const scrolled = window.scrollY > 60;
    header.classList.toggle('scrolled', scrolled);
    if (heroEl) header.classList.toggle('transparent', !scrolled);
  }
  updateHeader();
  window.addEventListener('scroll', updateHeader, { passive: true });
})();

/* ─────────────────────────────────────────────────────────
   3. MOBILE NAV TOGGLE
───────────────────────────────────────────────────────── */
(function () {
  const toggle = document.getElementById('navToggle');
  const nav    = document.getElementById('mainNav');
  if (!toggle || !nav) return;

  toggle.addEventListener('click', function () {
    const open = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', String(open));
    document.body.style.overflow = open ? 'hidden' : '';
  });
  nav.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', function () {
      nav.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    });
  });
  document.addEventListener('click', function (e) {
    if (!nav.contains(e.target) && !toggle.contains(e.target) && nav.classList.contains('open')) {
      nav.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    }
  });
})();

/* ─────────────────────────────────────────────────────────
   4. SCROLL REVEAL — IntersectionObserver with stagger
───────────────────────────────────────────────────────── */
(function () {
  const selectors = '.reveal,.fade-in,.reveal-left,.reveal-right,.reveal-scale,.reveal-up,.story-step';
  const els = document.querySelectorAll(selectors);
  if (!els.length) return;

  if (REDUCED) {
    els.forEach(function (el) { el.classList.add('active', 'visible'); });
    return;
  }

  const observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('active', 'visible');
      observer.unobserve(entry.target);
    });
  }, { threshold: 0.10, rootMargin: '0px 0px -48px 0px' });

  els.forEach(function (el) { observer.observe(el); });
})();

/* ─────────────────────────────────────────────────────────
   5. ANIMATED STAT COUNTERS
───────────────────────────────────────────────────────── */
(function () {
  const counters = document.querySelectorAll('.stat-num[data-target]');
  if (!counters.length) return;

  const easeOut = function (t) { return 1 - Math.pow(1 - t, 3); };

  const observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      const el       = entry.target;
      const target   = parseInt(el.dataset.target, 10);
      const suffix   = el.dataset.suffix || '';
      const duration = REDUCED ? 0 : 1800;
      const start    = performance.now();

      if (duration === 0) { el.textContent = target + suffix; return; }

      function tick(now) {
        const elapsed = now - start;
        const progress= Math.min(elapsed / duration, 1);
        el.textContent = Math.floor(easeOut(progress) * target) + suffix;
        if (progress < 1) requestAnimationFrame(tick);
        else el.textContent = target + suffix;
      }
      requestAnimationFrame(tick);
      observer.unobserve(el);
    });
  }, { threshold: 0.5 });

  counters.forEach(function (c) { observer.observe(c); });
})();

/* ─────────────────────────────────────────────────────────
   6. PARALLAX — scroll-based vertical shift
───────────────────────────────────────────────────────── */
(function () {
  if (REDUCED || window.innerWidth < 768) return;

  const items = document.querySelectorAll('[data-parallax]');
  if (!items.length) return;

  let ticking = false;
  function onScroll() {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(function () {
      items.forEach(function (el) {
        const speed  = parseFloat(el.dataset.parallax) || 0.15;
        const rect   = el.getBoundingClientRect();
        const center = rect.top + rect.height / 2 - window.innerHeight / 2;
        el.style.transform = 'translateY(' + (center * speed) + 'px)';
      });
      ticking = false;
    });
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();

/* ─────────────────────────────────────────────────────────
   7. AIRPLANE SVG ANIMATION — scroll-driven path
───────────────────────────────────────────────────────── */
(function () {
  const airplane  = document.getElementById('svgAirplane');
  const pathEl    = document.getElementById('flightPathLine');
  const trailEl   = document.getElementById('flightTrail');
  if (!airplane || !pathEl) return;
  if (REDUCED) return;

  const hero = document.querySelector('.hero');
  if (!hero) return;

  let lastRaf = null;

  function update() {
    if (lastRaf) return;
    lastRaf = requestAnimationFrame(function () {
      lastRaf = null;
      const heroH   = hero.offsetHeight;
      const scrollY = window.scrollY;
      // progress 0→1 while scrolling through the hero
      const progress= Math.min(Math.max(scrollY / (heroH * 0.8), 0), 1);

      // Move airplane along the path
      try {
        const pathLen   = pathEl.getTotalLength();
        const point     = pathEl.getPointAtLength(progress * pathLen);
        const nextPoint = pathEl.getPointAtLength(Math.min(progress * pathLen + 2, pathLen));
        const angle     = Math.atan2(nextPoint.y - point.y, nextPoint.x - point.x) * (180 / Math.PI);

        airplane.setAttribute('transform', 'translate(' + (point.x - 20) + ',' + (point.y - 14) + ') rotate(' + angle + ' 20 14)');

        // Animate trail: reveal stroke up to current position
        if (trailEl) {
          const trailLen = trailEl.getTotalLength();
          trailEl.style.strokeDashoffset = trailLen - (progress * trailLen);
        }
      } catch (e) { /* SVG not in DOM yet */ }
    });
  }

  window.addEventListener('scroll', update, { passive: true });
  // Initial position
  setTimeout(update, 100);
})();

/* ─────────────────────────────────────────────────────────
   8. FLOATING IMMIGRATION OBJECTS — subtle bob + drift
───────────────────────────────────────────────────────── */
(function () {
  if (REDUCED) return;

  const floaters = document.querySelectorAll('.imm-float');
  floaters.forEach(function (el, i) {
    const dur   = 4 + (i % 4) * 1.5;   // 4s to 9.5s
    const delay = -(i * 1.2);           // staggered start
    const amp   = 8 + (i % 3) * 5;     // 8px to 23px
    el.style.animation = 'immFloat ' + dur + 's ' + delay + 's ease-in-out infinite';
    el.style.setProperty('--float-amp', amp + 'px');
  });
})();

/* ─────────────────────────────────────────────────────────
   9. SECTION SCROLL STORYTELLING — story-step reveal with progress line
───────────────────────────────────────────────────────── */
(function () {
  if (REDUCED) return;

  const steps = document.querySelectorAll('.story-step');
  if (!steps.length) return;

  const line = document.querySelector('.story-progress-line-fill');

  const observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      const step = entry.target;
      if (entry.isIntersecting) {
        step.classList.add('active');
        step.classList.remove('past');
      } else {
        // if scrolled past
        const rect = step.getBoundingClientRect();
        if (rect.top < 0) step.classList.add('past');
      }
    });

    // Update progress line
    if (line) {
      const activeCount = document.querySelectorAll('.story-step.active').length;
      line.style.height = ((activeCount / steps.length) * 100) + '%';
    }
  }, { threshold: 0.35 });

  steps.forEach(function (s) { observer.observe(s); });
})();

/* ─────────────────────────────────────────────────────────
   10. CARD PARALLAX / TILT — subtle 3D
───────────────────────────────────────────────────────── */
(function () {
  if (REDUCED || window.innerWidth < 1024) return;

  document.querySelectorAll('.card, .country-card, .news-card').forEach(function (card) {
    card.addEventListener('mousemove', function (e) {
      const rect = card.getBoundingClientRect();
      const cx   = rect.left + rect.width  / 2;
      const cy   = rect.top  + rect.height / 2;
      const dx   = (e.clientX - cx) / (rect.width  / 2);
      const dy   = (e.clientY - cy) / (rect.height / 2);
      card.style.transform = 'translateY(-6px) rotateX(' + (dy * -4) + 'deg) rotateY(' + (dx * 4) + 'deg)';
      card.style.boxShadow = '0 20px 60px rgba(5,48,140,' + (0.14 + Math.abs(dx) * 0.06) + ')';
    });
    card.addEventListener('mouseleave', function () {
      card.style.transform = '';
      card.style.boxShadow = '';
    });
  });
})();

/* ─────────────────────────────────────────────────────────
   11. NEWS LIVE SEARCH FILTER
───────────────────────────────────────────────────────── */
(function () {
  const searchInput = document.getElementById('newsSearch');
  if (!searchInput) return;
  searchInput.addEventListener('input', function () {
    const q = searchInput.value.toLowerCase().trim();
    document.querySelectorAll('.news-card').forEach(function (card) {
      card.style.display = (!q || card.textContent.toLowerCase().includes(q)) ? '' : 'none';
    });
  });
})();

/* ─────────────────────────────────────────────────────────
   12. DELETE CONFIRMATION
───────────────────────────────────────────────────────── */
(function () {
  document.querySelectorAll('.confirm-delete').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      if (!confirm('Are you sure you want to delete this item? This cannot be undone.')) {
        e.preventDefault();
        e.stopPropagation();
      }
    });
  });
})();

/* ─────────────────────────────────────────────────────────
   13. SMOOTH ANCHOR SCROLL
───────────────────────────────────────────────────────── */
(function () {
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      const target = document.querySelector(anchor.getAttribute('href'));
      if (!target) return;
      e.preventDefault();
      const offset = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--header-h'), 10) || 72;
      window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY - offset - 16, behavior: 'smooth' });
    });
  });
})();

/* ─────────────────────────────────────────────────────────
   14. LOCATION PIN PULSE — animate markers on entrance
───────────────────────────────────────────────────────── */
(function () {
  if (REDUCED) return;
  const pins = document.querySelectorAll('.deco-pin, .map-pin');
  if (!pins.length) return;
  const obs = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('pin-active');
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });
  pins.forEach(function (p) { obs.observe(p); });
})();

/* ─────────────────────────────────────────────────────────
   15. SCROLL SPEED — passive scroll position tracker
       (used by CSS custom property for parallax layers)
───────────────────────────────────────────────────────── */
(function () {
  if (REDUCED) return;
  let last = 0, ticking = false;
  function update() {
    const y = window.scrollY;
    document.documentElement.style.setProperty('--scroll-y', y + 'px');
    document.documentElement.style.setProperty('--scroll-pct',
      ((y / (document.documentElement.scrollHeight - window.innerHeight)) * 100).toFixed(2) + '%');
    last = y;
    ticking = false;
  }
  window.addEventListener('scroll', function () {
    if (!ticking) { requestAnimationFrame(update); ticking = true; }
  }, { passive: true });
  update();
})();

/* ─────────────────────────────────────────────────────────
   16. BOARDING PASS / DOCUMENT FLIP on hover
───────────────────────────────────────────────────────── */
(function () {
  if (REDUCED || window.innerWidth < 768) return;
  document.querySelectorAll('.imm-doc, .imm-passport-obj').forEach(function (el) {
    el.addEventListener('mouseenter', function () {
      el.style.transform = 'scale(1.08) rotate(-3deg)';
      el.style.zIndex    = '10';
    });
    el.addEventListener('mouseleave', function () {
      el.style.transform = '';
      el.style.zIndex    = '';
    });
  });
})();

/* ─────────────────────────────────────────────────────────
   17. AI CONSULTANT CHAT
───────────────────────────────────────────────────────── */
(function () {
  const chat = document.getElementById('aiChat');
  if (!chat) return;

  const launcher = document.getElementById('aiChatLauncher');
  const panel = document.getElementById('aiChatPanel');
  const close = document.getElementById('aiChatClose');
  const form = document.getElementById('aiChatForm');
  const input = document.getElementById('aiChatInput');
  const messages = document.getElementById('aiChatMessages');
  const clear = document.getElementById('aiChatClear');
  const csrf = chat.querySelector('input[name="_csrf_token"]');
  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  const rtl = document.documentElement.dir === 'rtl';

  function setOpen(open) {
    panel.hidden = !open;
    launcher.setAttribute('aria-expanded', String(open));
    if (open) setTimeout(function () { input.focus(); }, 50);
  }

  launcher.addEventListener('click', function () { setOpen(panel.hidden); });
  close.addEventListener('click', function () { setOpen(false); launcher.focus(); });

  function addMessage(text, role) {
    const node = document.createElement('div');
    node.className = 'ai-message ai-message-' + role;
    node.textContent = text;
    messages.insertBefore(node, messages.querySelector('.ai-suggestions'));
    messages.scrollTop = messages.scrollHeight;
    return node;
  }

  chat.querySelectorAll('[data-question]').forEach(function (button) {
    button.addEventListener('click', function () {
      input.value = button.dataset.question;
      form.requestSubmit();
    });
  });

  form.addEventListener('submit', async function (event) {
    event.preventDefault();
    const message = input.value.trim();
    if (!message) return;

    addMessage(message, 'user');
    input.value = '';
    input.style.height = '44px';

    const loading = addMessage(rtl ? 'در حال بررسی...' : 'Checking...', 'assistant');
    loading.classList.add('ai-chat-loading');
    const send = document.getElementById('aiChatSend');
    send.disabled = true;

    const body = new URLSearchParams();
    body.set('action', 'chat');
    body.set('message', message);
    body.set('_csrf_token', csrf ? csrf.value : (csrfMeta ? csrfMeta.content : ''));

    try {
      const response = await fetch(chat.dataset.endpoint, { method: 'POST', body: body });
      const data = await response.json();
      loading.remove();
      if (data.ok) {
        const answer = addMessage(data.answer, 'assistant');
        if (Array.isArray(data.sources) && data.sources.length) {
          const sourceBox = document.createElement('div');
          sourceBox.className = 'ai-suggestions ai-sources';
          data.sources.forEach(function (source) {
            const link = document.createElement('a');
            link.className = 'ai-source-link';
            link.href = source.url;
            link.textContent = source.title;
            sourceBox.appendChild(link);
          });
          messages.insertBefore(sourceBox, messages.querySelector('.ai-suggestions'));
        }
      } else {
        const errorNode = addMessage(data.message || (rtl ? 'پاسخ دریافت نشد.' : 'No response was received.'), 'assistant');
        if (data.handoff_url) {
          const handoff = document.createElement('a');
          handoff.href = data.handoff_url;
          handoff.textContent = rtl ? 'ارتباط با مشاور انسانی' : 'Contact a human consultant';
          handoff.style.display = 'block';
          handoff.style.marginTop = '8px';
          handoff.style.fontWeight = '800';
          errorNode.appendChild(handoff);
        }
      }
    } catch (error) {
      loading.remove();
      addMessage(rtl
        ? 'ارتباط برقرار نشد. لطفاً دوباره تلاش کنید یا با مشاور انسانی تماس بگیرید.'
        : 'Connection failed. Please try again or contact a human consultant.', 'assistant');
    } finally {
      send.disabled = false;
      messages.scrollTop = messages.scrollHeight;
    }
  });

  input.addEventListener('input', function () {
    input.style.height = '44px';
    input.style.height = Math.min(input.scrollHeight, 120) + 'px';
  });

  clear.addEventListener('click', function () {
    const formData = new URLSearchParams();
    formData.set('action', 'clear');
    formData.set('_csrf_token', csrf ? csrf.value : (csrfMeta ? csrfMeta.content : ''));
    fetch(chat.dataset.endpoint, { method: 'POST', body: formData }).catch(function () {});
    messages.querySelectorAll('.ai-message').forEach(function (node) { node.remove(); });
    messages.querySelectorAll('.ai-sources').forEach(function (node) { node.remove(); });
    const welcome = document.createElement('div');
    welcome.className = 'ai-message ai-message-assistant';
    welcome.textContent = rtl
      ? 'گفتگوی تازه شروع شد. لطفاً سوال خود را بنویسید.'
      : 'A new conversation has started. Please write your question.';
    const suggestions = messages.querySelector('.ai-suggestions');
    messages.insertBefore(welcome, suggestions);
  });
})();
