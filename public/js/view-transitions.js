(function(){
  // Progressive enhancement: only apply if supported (looser detection)
  let supportsVT = typeof document.startViewTransition === 'function';
  const prefetchCache = new Map(); // url -> { html: string, time: number }

  // Environment heuristics to avoid heavy effects on low-power / slow networks
  const connection = navigator.connection || navigator.mozConnection || navigator.webkitConnection || null;
  const effectiveType = connection ? connection.effectiveType : undefined;
  const saveData = connection ? connection.saveData : false;
  const deviceMemory = navigator.deviceMemory || 4;
  const lowPower = saveData || (deviceMemory && deviceMemory <= 1) || (/2g|slow-2g/.test(effectiveType || '')) || window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // If device is constrained, prefer a simpler behavior: avoid VT if very low power
  if (lowPower) {
    // keep supportsVT true for capable browsers but disable heavy prefetching and add reduced-effects class
    // If we want to fully disable VT on extremely constrained devices, uncomment next line:
    // supportsVT = false;
    try { document.documentElement.classList.add('reduced-fx'); } catch (e) {}
  }

  // Warm up hero image and promote a layer during idle to avoid first-frame jank
  function warmHero() {
    try {
      const hero = document.querySelector('.hero__bg');
      if (!hero) return;

      const doWarm = () => {
        try {
          // Try modern decode() first
          if (hero.decode && typeof hero.decode === 'function') {
            hero.decode().catch(() => {});
          } else {
            // Fallback: create an offscreen image to warm cache/decoder
            const img = new Image();
            img.src = hero.currentSrc || hero.src || hero.getAttribute('src');
          }

          // Promote to its own compositor layer briefly to avoid first-time promotion cost
          hero.style.willChange = 'transform, opacity';
          // Remove will-change after a short delay so it doesn't stay expensive
          setTimeout(() => { try { hero.style.willChange = ''; } catch (e) {} }, 800);
        } catch (e) {}
      };

      if ('requestIdleCallback' in window) requestIdleCallback(doWarm, { timeout: 1000 }); else setTimeout(doWarm, 600);
    } catch (e) {}
  }

  // Run warm-up on load
  if (document.readyState === 'complete' || document.readyState === 'interactive') warmHero(); else document.addEventListener('DOMContentLoaded', warmHero);

  // Find links we want to enhance (header, hero navigation, contact)
  function queryNavLinks(scope) {
    const root = scope || document;
    return root.querySelectorAll('a.site-nav__link, a.site-logo, a.contact-btn');
  }

  const vtRoot = document.querySelector('[data-vt-root]');

  async function getDocumentHtml(url) {
    // Prefer prefetched cache if fresh (<30s)
    const cached = prefetchCache.get(url);
    if (cached && (Date.now() - cached.time) < 30000) {
      return cached.html;
    }
    const response = await fetch(url, { headers: { 'X-Requested-With': 'view-transition' } });
    const html = await response.text();
    prefetchCache.set(url, { html, time: Date.now() });
    return html;
  }

  async function prefetch(url) {
    try {
      if (prefetchCache.has(url)) return;
      const html = await getDocumentHtml(url);
      prefetchCache.set(url, { html, time: Date.now() });
    } catch (e) { /* ignore */ }
  }

  // Idle prefetch of main routes to improve perceived navigation speed
  function idlePrefetchRoutes() {
    try {
      const routes = ['/', '/servicios', '/quienes_somos', '/contactanos'];
      const run = () => routes.forEach(r => {
        try {
          const url = new URL(r, window.location.href).href;
          if (url !== window.location.href) prefetch(url);
        } catch (e) {}
      });
      if ('requestIdleCallback' in window) {
        requestIdleCallback(run, { timeout: 2000 });
      } else {
        setTimeout(run, 1500);
      }
    } catch (e) {}
  }

  // Schedule idle prefetch unless on low-power
  if (!document.documentElement.classList.contains('reduced-fx')) {
    idlePrefetchRoutes();
  }

  function onNavigate(url, historyMode = 'push'){
    if (!supportsVT) { window.location.href = url; return; }

    // Reduce hero blur while transition runs to avoid costly repaints
    const heroBg = document.querySelector('.hero__bg');
    try {
      if (heroBg && !heroBg.classList.contains('is-preblur') && !heroBg.dataset.preblur) {
        // Double rAF to avoid layout thrash and let the browser batch style changes
        requestAnimationFrame(() => requestAnimationFrame(() => {
          try { heroBg.classList.add('reduced-blur'); } catch (e) {}
        }));
      }
    } catch (e) {}

    // Use the native view transition API with a full-document swap via fetch
    const vt = document.startViewTransition(async () => {
      const html = await getDocumentHtml(url);

      // Parse new document
      const parser = new DOMParser();
      const doc = parser.parseFromString(html, 'text/html');

      // Extract the new vt root (or fallback to body main)
      const currentRoot = document.querySelector('[data-vt-root]') || document.querySelector('main');
      const newRoot = doc.querySelector('[data-vt-root]') || doc.querySelector('main');
      if (!newRoot || !currentRoot) { window.location.href = url; return; }

      // Replace the root content using adoptNode to avoid cross-document reflow
      const frag = document.createDocumentFragment();
      Array.from(newRoot.childNodes).forEach(function(node){
        frag.appendChild(document.adoptNode(node));
      });
      currentRoot.replaceChildren(frag);

      // Update the URL without full reload
      if (historyMode === 'push') {
        window.history.pushState({}, '', url);
      } else if (historyMode === 'replace') {
        window.history.replaceState({}, '', url);
      }

      // Heavy work like re-binding handlers and re-running effects is moved to vt.finished below
    });

    // When the view transition finishes, restore blur and any reduced effects
    try {
      if (vt && vt.finished && typeof vt.finished.then === 'function') {
        vt.finished.then(() => {
          // Restore blur helper if applied
          try { if (heroBg) heroBg.classList.remove('reduced-blur'); } catch (e) {}
          // Re-bind link handlers on the newly injected header/hero
          bindHeaderLinks();
          // Re-run appearance effect if available
          try { if (window.initAnimateUp) window.initAnimateUp(); } catch (e) {}
          try { if (window.initServicioModal) window.initServicioModal(document); } catch (e) {}
          try { if (window.initServicesSelection) window.initServicesSelection(); } catch (e) {}
          try { if (window.initQsStatsCounter) window.initQsStatsCounter(document); } catch (e) {}
          // Scroll after the transition so it doesn't interfere with snapshots
          window.scrollTo({ top: 0, behavior: 'auto' });
        }).catch(() => { if (heroBg) heroBg.classList.remove('reduced-blur'); });
      } else {
        // Fallback: remove reduced blur after 600ms
        setTimeout(() => { try { if (heroBg) heroBg.classList.remove('reduced-blur'); } catch (e) {} }, 600);
      }
    } catch (e) {
      try { if (heroBg) heroBg.classList.remove('reduced-blur'); } catch (e2) {}
    }
  }

  function isSameOriginOrLocalEquivalent(targetUrl) {
    try {
      const here = new URL(window.location.href);
      const there = new URL(targetUrl);
      if (here.origin === there.origin) return true;
      // Treat localhost and 127.0.0.1 as equivalent for dev convenience
      const eqLocal = (
        (here.hostname === 'localhost' && there.hostname === '127.0.0.1') ||
        (here.hostname === '127.0.0.1' && there.hostname === 'localhost')
      );
      if (eqLocal && here.protocol === there.protocol && (here.port || '') === (there.port || '')) return true;
      return false;
    } catch { return false; }
  }

  function clickHandler(e){
    // Only left-click with no modifier keys
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

    const a = e.currentTarget;
    const url = a.getAttribute('href');
    if (!url || url.startsWith('#') || url.startsWith('mailto:') || url.startsWith('tel:')) return;

  // Same-origin (with localhost/127 convenience) only
  const target = new URL(url, window.location.href);
  if (!isSameOriginOrLocalEquivalent(target.href)) return;

    e.preventDefault();
    onNavigate(target.href, 'push');
  }

  function bindHeaderLinks() {
    const links = queryNavLinks(document);
    links.forEach(a => {
      // Avoid duplicate listeners
      a.removeEventListener('click', clickHandler);
      a.addEventListener('click', clickHandler);

      // Prefetch on hover/focus
      const href = a.getAttribute('href');
      if (href) {
        const targetHref = new URL(href, window.location.href).href;
        const onHover = () => prefetch(targetHref);
        a.removeEventListener('mouseenter', onHover);
        a.removeEventListener('focus', onHover);
        a.addEventListener('mouseenter', onHover, { passive: true });
        a.addEventListener('focus', onHover, { passive: true });
      }
    });
  }

  // Initial bind
  bindHeaderLinks();

  // Handle back/forward navigation
  window.addEventListener('popstate', () => onNavigate(window.location.href, 'replace'));
})();
