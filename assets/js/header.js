/**
 * Codersly Shop — Header JS (FINAL)
 * - Drawer: open/close, focus trap, scroll lock, click-outside
 * - Drawer: smooth scrolling + multi-level accordion (no auto-close on parents)
 * - Sticky shadow on scroll
 * - Desktop search dropdown (toggle + outside/ESC close)
 * - Drawer offset: auto match header height
 */

(function () {
  'use strict';

  /* ----------------- Helpers ----------------- */
  const qs  = (s, r = document) => r.querySelector(s);
  const qsa = (s, r = document) => Array.from(r.querySelectorAll(s));
  const on  = (t, h, o = document, opt = { passive: true }) => o.addEventListener(t, h, opt);
  const isDesktop = () => matchMedia('(min-width: 769px)').matches;
  const FOCUSABLE = 'a,button,input,select,textarea,[tabindex]:not([tabindex="-1"])';

  /* ----------------- Nodes ------------------- */
  const header      = qs('.bt-header') || qs('header.site-header');
  const drawer      = qs('.bt-drawer');
  const drawerInner  = drawer ? qs('.bt-drawer-inner', drawer) : null;
  const drawerScroll = drawer ? qs('.bt-drawer-scroll', drawer) : null;
  const toggleBtn     = qs('.bt-menu-toggle');
  const closeBtn    = qs('.bt-drawer-close');

  /* ---------------- Drawer offset ------------- */
  function headerHeight() {
    const h = header || qs('.site-header') || qs('header');
    return h ? Math.round(h.getBoundingClientRect().height) : 64;
  }
  function bottomNavHeight() {
    const bottomNav = qs('.bt-mbnv');
    if (!bottomNav || isDesktop()) return 0;

    const styles = window.getComputedStyle(bottomNav);
    if (styles.display === 'none' || styles.visibility === 'hidden') return 0;

    return Math.ceil(bottomNav.getBoundingClientRect().height);
  }

  function setDrawerOffset() {
    const off       = headerHeight();
    const bottomNav = bottomNavHeight();

    document.documentElement.style.setProperty('--drawer-offset', off + 'px');
    document.documentElement.style.setProperty('--bt-bottom-nav-h', bottomNav + 'px');

    // Layout/height is controlled by CSS. Keep only the menu region scrollable.
    if (drawerInner) {
      drawerInner.style.maxHeight = '';
      drawerInner.style.overflowY = 'hidden';
    }
    if (drawerScroll) {
      drawerScroll.style.overflowY = 'auto';
      drawerScroll.style.webkitOverflowScrolling = 'touch';
      drawerScroll.style.overscrollBehavior = 'contain';
      drawerScroll.style.scrollBehavior = 'smooth';
    }
  }

  /* -------------- Scroll lock utils ----------- */
  let scrollY = 0, lastFocus = null;
  const lockScroll = () => {
    scrollY = window.scrollY || 0;
    Object.assign(document.body.style, {
      position: 'fixed',
      top: `-${scrollY}px`,
      left: '0',
      right: '0',
      width: '100%'
    });
  };
  const unlockScroll = () => {
    Object.assign(document.body.style, {
      position: '',
      top: '',
      left: '',
      right: '',
      width: ''
    });
    window.scrollTo(0, scrollY);
  };

  /* -------------- Drawer open/close ----------- */
  const openDrawer = () => {
    if (!drawer) return;
    lastFocus = document.activeElement;
    drawer.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
    toggleBtn?.setAttribute('aria-expanded', 'true');
    lockScroll();
    setDrawerOffset();
    // focus first focusable element inside drawer
    (drawerInner?.querySelector(FOCUSABLE) || drawer)?.focus?.();
  };

  const closeDrawer = () => {
    if (!drawer) return;
    drawer.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    toggleBtn?.setAttribute('aria-expanded', 'false');
    unlockScroll();
    (toggleBtn || lastFocus)?.focus?.();
  };

  // Init ARIA
  if (drawer && !drawer.hasAttribute('aria-hidden')) {
    drawer.setAttribute('aria-hidden', 'true');
  }
  if (toggleBtn && !toggleBtn.hasAttribute('aria-controls')) {
    toggleBtn.setAttribute('aria-controls', drawer?.id || 'bt-drawer');
  }

  // Open/close triggers
  toggleBtn?.addEventListener('click', (e) => {
    e.preventDefault();
    openDrawer();
  });
  closeBtn?.addEventListener('click', (e) => {
    e.preventDefault();
    closeDrawer();
  });

  // Outside click closes drawer
  on('click', (e) => {
    if (!drawer?.classList.contains('is-open')) return;
    const inside   = drawerInner?.contains(e.target);
    const onToggle = toggleBtn?.contains(e.target);
    if (!inside && !onToggle) closeDrawer();
  });

  // Build accessible, independent dropdown controls for every nested drawer item.
  // Parent links remain links; their arrow buttons expand/collapse submenus.
  qsa('.bt-drawer-menu li', drawerInner || document).forEach((item, index) => {
    const submenu = Array.from(item.children).find((child) =>
      child.matches('ul.sub-menu, ul.children')
    );
    if (!submenu) return;

    const link = Array.from(item.children).find((child) => child.matches('a'));
    if (!link) return;

    item.classList.add('menu-item-has-children');
    const submenuId = submenu.id || `bt-drawer-submenu-${index + 1}`;
    submenu.id = submenuId;

    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'bt-submenu-toggle';
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-controls', submenuId);
    toggle.setAttribute('aria-label', `Expand submenu: ${link.textContent.trim()}`);
    toggle.dataset.menuName = link.textContent.trim();
    link.insertAdjacentElement('afterend', toggle);
  });

  drawerInner?.addEventListener('click', (e) => {
    const toggle = e.target.closest('.bt-submenu-toggle');
    if (toggle && drawerInner.contains(toggle)) {
      e.preventDefault();
      const item = toggle.closest('li.menu-item-has-children');
      if (!item) return;
      const open = item.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label',
        `${open ? 'Collapse' : 'Expand'} submenu: ${toggle.dataset.menuName}`);
      return;
    }

    const link = e.target.closest('.bt-drawer-menu a');
    if (!link || !drawerInner.contains(link)) return;
    const item = link.parentElement?.matches('li.menu-item-has-children')
      ? link.parentElement : null;
    const href = (link.getAttribute('href') || '').trim();
    // A placeholder parent URL opens the submenu; real parent URLs still work.
    if (item && (!href || href === '#')) {
      const arrow = Array.from(item.children).find((child) =>
        child.matches('button.bt-submenu-toggle')
      );
      if (arrow) {
        e.preventDefault();
        arrow.click();
        return;
      }
    }

    // Real destination links navigate normally. Close on in-page anchors too.
    if (href.startsWith('#')) {
      setTimeout(closeDrawer, 0);
    } else {
      closeDrawer();
    }
  });

  // Keyboard (ESC + focus trap)
  document.addEventListener('keydown', (e) => {
    if (!drawer?.classList.contains('is-open')) return;

    if (e.key === 'Escape') {
      e.preventDefault();
      closeDrawer();
      return;
    }
    if (e.key !== 'Tab') return;

    // Focus trap inside drawer
    const focusables = qsa(FOCUSABLE, drawer).filter((el) => el.getClientRects().length > 0);
    if (!focusables.length) return;
    const first = focusables[0];
    const last  = focusables.at(-1);

    if (e.shiftKey && document.activeElement === first) {
      e.preventDefault();
      last.focus();
    } else if (!e.shiftKey && document.activeElement === last) {
      e.preventDefault();
      first.focus();
    }
  });

  // Close on desktop resize
  on('resize', () => {
    setDrawerOffset();
    if (isDesktop() && drawer?.classList.contains('is-open')) {
      closeDrawer();
    }
  }, window);

  // Update offset on load/orientation change
  ['load', 'orientationchange'].forEach((ev) =>
    on(ev, setDrawerOffset, window)
  );

  // Watch header height (logo load, font swap, etc.)
  if (header && 'ResizeObserver' in window) {
    const ro = new ResizeObserver(setDrawerOffset);
    ro.observe(header);
  }

  /* -------- Responsive Sticky Shadow -------- */
  if (header) {
    const applyShadow = () => {
      const stickyClass = isDesktop()
        ? 'bt-header--sticky' : 'bt-header--sticky-mobile';
      header.classList.toggle('bt-header-scrolled',
        header.classList.contains(stickyClass) && window.scrollY > 10);
    };
    applyShadow();
    on('scroll', applyShadow, window);
    on('resize', applyShadow, window);
  }

  /* -------- Desktop Search Dropdown -------- */
  const closeAllSearchDropdowns = () => {
    qsa('.bt-search-dropdown').forEach((dd) => {
      dd.hidden = true;
      dd
        .closest('.bt-header-search')
        ?.querySelector('.bt-search-toggle')
        ?.setAttribute('aria-expanded', 'false');
    });
  };

  qsa('.bt-search-toggle').forEach((btn) => {
    btn.setAttribute('aria-expanded', 'false');
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      if (!isDesktop()) return;

      const host     = btn.closest('.bt-header-search');
      const dropdown = host?.querySelector('.bt-search-dropdown');
      if (!dropdown) return;

      const willOpen = dropdown.hidden;
      closeAllSearchDropdowns();
      if (willOpen) {
        dropdown.hidden = false;
        btn.setAttribute('aria-expanded', 'true');
        dropdown
          .querySelector('input[type="search"],input[type="text"]')
          ?.focus?.();
      }
    });
  });

  document.addEventListener(
    'click',
    (e) => {
      if (!isDesktop()) return;
      const inside = e.target.closest(
        '.bt-search-dropdown, .bt-search-toggle'
      );
      if (!inside) closeAllSearchDropdowns();
    },
    { passive: true }
  );

  document.addEventListener('keydown', (e) => {
    if (!isDesktop()) return;
    if (e.key === 'Escape') closeAllSearchDropdowns();
  });
})();
