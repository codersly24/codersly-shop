/**
 * Codersly Shop – Main JS (CLEAN)
 * File: assets/js/main.js
 *
 * Scope:
 * - Mobile menu fallback (only if no drawer exists)
 * - Sticky header shadow
 * - Mobile search toggle
 * - Mini-cart toggle
 * - Global ESC to close open UI
 * - Woo products slider arrows (jQuery)
 */
(function () {
  'use strict';

  const qs  = (s, r = document) => r.querySelector(s);
  const qsa = (s, r = document) => Array.from(r.querySelectorAll(s));
  const on  = (t, h, o = document, opt = { passive: true }) => o.addEventListener(t, h, opt);
  const isMobile = () => matchMedia('(max-width: 768px)').matches;

  /* ---------------- Mobile Menu (fallback if no drawer) ---------------- */
  if (!qs('.bt-drawer')) {
    const mobileToggle = qs('.bt-menu-toggle');
    const menu = qs('.bt-primary-menu');

    const closeMenu = () => {
      if (!menu) return;
      menu.classList.remove('is-open');
      document.documentElement.classList.remove('bt-menu-open');
      mobileToggle?.setAttribute('aria-expanded', 'false');
    };

    if (mobileToggle && menu) {
      mobileToggle.addEventListener('click', (e) => {
        e.preventDefault();
        const expanded = mobileToggle.getAttribute('aria-expanded') === 'true';
        mobileToggle.setAttribute('aria-expanded', String(!expanded));
        menu.classList.toggle('is-open');
        document.documentElement.classList.toggle('bt-menu-open', !expanded);
      });

      // Outside click
      on('click', (e) => {
        if (!menu.classList.contains('is-open')) return;
        if (menu.contains(e.target) || mobileToggle.contains(e.target)) return;
        closeMenu();
      });

      // ESC to close
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeMenu();
      });
    }
  }

  /* ---------------- Sticky Header Shadow ---------------- */
  const header = qs('.bt-header');
  if (header) {
    const onScroll = () => {
      const active = (window.innerWidth <= 768)
        ? header.classList.contains('bt-header--sticky-mobile')
        : header.classList.contains('bt-header--sticky');
      header.classList.toggle('bt-header-scrolled', active && window.scrollY > 10);
    };
    on('scroll', onScroll, window);
    on('resize', onScroll, window);
    onScroll();
  }

  /* ---------------- Search Toggle (mobile only) ---------------- */
  const toggleSearch = (btn) => {
    const host = btn.closest('.bt-header-search');
    if (!host) return;
    const dd = host.querySelector('.bt-search-dropdown');
    if (!dd) return;

    const willOpen = dd.hasAttribute('hidden');
    dd.hidden = !willOpen ? true : false;
    btn.setAttribute('aria-expanded', String(willOpen));
    if (willOpen) {
      dd.querySelector('input,textarea,select')?.focus?.({ preventScroll: true });
    }
  };

  qsa('.bt-search-toggle').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      if (!isMobile()) return; // desktop handled by header.js
      toggleSearch(btn);
    });
  });

  // Close mobile search on outside click
  on('click', (e) => {
    if (!isMobile()) return;
    qsa('.bt-search-dropdown').forEach((dd) => {
      const host   = dd.closest('.bt-header-search');
      const toggle = host?.querySelector('.bt-search-toggle');
      const inside = host?.contains(e.target);
      if (!inside && !dd.hasAttribute('hidden')) {
        dd.hidden = true;
        toggle?.setAttribute('aria-expanded', 'false');
      }
    });
  });

  /* ---------------- Mini Cart Toggle ---------------- */
  const cartLink = qs('.bt-cart-link');
  const miniCart = qs('.bt-mini-cart');
  if (cartLink && miniCart) {
    cartLink.addEventListener('click', (e) => {
      e.preventDefault();
      const visible = miniCart.classList.toggle('is-visible');
      miniCart.hidden = !visible; // keep [hidden] in sync
      cartLink.setAttribute('aria-expanded', String(visible));
    });

    // Close on outside click
    on('click', (e) => {
      if (!miniCart.classList.contains('is-visible')) return;
      if (miniCart.contains(e.target) || cartLink.contains(e.target)) return;
      miniCart.classList.remove('is-visible');
      miniCart.hidden = true;
      cartLink.setAttribute('aria-expanded', 'false');
    });
  }

  /* ---------------- Global ESC ---------------- */
  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;

    // Close all search dropdowns
    qsa('.bt-search-dropdown').forEach((dd) => {
      dd.hidden = true;
    });

    // Close mini-cart
    if (miniCart) {
      miniCart.classList.remove('is-visible');
      miniCart.hidden = true;
      cartLink?.setAttribute('aria-expanded', 'false');
    }

    // Close fallback mobile menu (if used)
    const menu = qs('.bt-primary-menu.is-open');
    if (menu && !qs('.bt-drawer')) {
      menu.classList.remove('is-open');
      document.documentElement.classList.remove('bt-menu-open');
      qs('.bt-menu-toggle')?.setAttribute('aria-expanded', 'false');
    }
  });
})();

/* ================= Woo Products Slider Controls ================= */
(function ($) {
  // Arrow controls placed in an HTML widget next to the shortcode widget
  $(document).on('click', '.bt-ps-prev, .bt-ps-next', function (e) {
    e.preventDefault();

    const $wrap      = $(this).closest('.elementor-widget-html, .bt-ps-arrows');
    const $shortcode = $wrap.nextAll('.elementor-widget-shortcode').first();
    const $track     = $shortcode.find('.bt-product-slider ul.products').first();
    if (!$track.length) return;

    const $firstCard = $track.find('li.product').first();
    const cardW      = $firstCard.outerWidth(true) || 260;
    const visible    = Math.max(1, Math.floor($track.innerWidth() / cardW));
    const jump       = cardW * Math.min(3, visible); // up to 3 cards (or visible count)
    const dir        = $(this).hasClass('bt-ps-prev') ? -1 : 1;

    $track.animate({ scrollLeft: $track.scrollLeft() + dir * jump }, 280);
  });
})(jQuery);


/* bt_fb_whatsapp_intercept: prevent FB in-app warning by offering copy instead of auto app open */
(function(){
  function isFBInApp(){
    var ua = navigator.userAgent || '';
    return /FBAN|FBAV|FB_IAB|Instagram|Line\/|FBMD|FBDV/i.test(ua);
  }
  function ready(fn){
    if(document.readyState === 'loading'){ document.addEventListener('DOMContentLoaded', fn); }
    else{ fn(); }
  }
  function ensureModal(){
    var existing = document.getElementById('btFbModal');
    if(existing) return existing;
    var wrap = document.createElement('div');
    wrap.id = 'btFbModal';
    wrap.className = 'bt-fb-modal';
    wrap.innerHTML =
      '<div class="bt-fb-card" role="dialog" aria-modal="true" aria-label="WhatsApp">'+
        '<p class="bt-fb-title">Facebook ব্রাউজারে WhatsApp খোলা হলে “Go back / Continue” আসতে পারে</p>'+
        '<p class="bt-fb-text">এখান থেকে নম্বর কপি করে WhatsApp-এ পেস্ট করুন, অথবা চাইলে সরাসরি খুলুন।</p>'+
        '<div class="bt-fb-actions">'+
          '<button type="button" class="bt-fb-btn secondary" id="btFbClose">Close</button>'+
          '<button type="button" class="bt-fb-btn" id="btFbCopy">Copy Number</button>'+
          '<a class="bt-fb-btn" id="btFbOpen" href="#" style="text-decoration:none;display:inline-flex;align-items:center;justify-content:center;">Open WhatsApp</a>'+
        '</div>'+
      '</div>';
    document.body.appendChild(wrap);
    wrap.addEventListener('click', function(e){
      if(e.target === wrap){ wrap.classList.remove('is-open'); }
    });
    qs('#btFbClose', wrap).onclick = function(){ wrap.classList.remove('is-open'); };
    return wrap;
  }
  function qs(sel, ctx){ return (ctx||document).querySelector(sel); }

  function extractPhone(href){
    // supports wa.me/<num> , api.whatsapp.com/send?phone=<num> , whatsapp://send?phone=<num>
    var m;
    m = href.match(/wa\.me\/(\+?\d+)/i);
    if(m && m[1]) return m[1];
    m = href.match(/[?&]phone=(\+?\d+)/i);
    if(m && m[1]) return m[1];
    return '';
  }

  function copyText(txt){
    try{
      if(navigator.clipboard && navigator.clipboard.writeText){
        return navigator.clipboard.writeText(txt);
      }
    }catch(e){}
    // fallback
    var ta = document.createElement('textarea');
    ta.value = txt;
    ta.setAttribute('readonly','');
    ta.style.position='fixed';
    ta.style.left='-9999px';
    document.body.appendChild(ta);
    ta.select();
    try{ document.execCommand('copy'); }catch(e){}
    document.body.removeChild(ta);
    return Promise.resolve();
  }

  ready(function(){
    if(!isFBInApp()) return;

    document.addEventListener('click', function(e){
      var a = e.target;
      while(a && a.tagName !== 'A'){ a = a.parentNode; }
      if(!a || !a.href) return;

      var href = a.href;
      var isWA = /wa\.me\/|api\.whatsapp\.com\/send|whatsapp:\/\//i.test(href);
      if(!isWA) return;

      // intercept
      e.preventDefault();

      var modal = ensureModal();
      var phone = extractPhone(href);
      var openLink = href;

      // prefer web link (reduces app-jump a bit)
      if(phone){
        openLink = 'https://wa.me/' + phone.replace(/\+/g,'');
      }

      var openA = qs('#btFbOpen', modal);
      openA.href = openLink;

      var copyBtn = qs('#btFbCopy', modal);
      copyBtn.onclick = function(){
        if(!phone){ phone = openLink; }
        copyText(phone).then(function(){
          copyBtn.textContent = 'Copied!';
          setTimeout(function(){ copyBtn.textContent = 'Copy Number'; }, 1400);
        });
      };

      modal.classList.add('is-open');
    }, true);
  });
})();


/* Codersly Shop quantity buttons: delegated so WooCommerce fragments work too. */
(function () {
  document.addEventListener('click', function (event) {
    var button = event.target && event.target.closest ? event.target.closest('[data-qty-minus],[data-qty-plus]') : null;
    if (!button) {
      return;
    }

    var wrap = button.closest('[data-qty]');
    if (!wrap) {
      return;
    }

    var input = wrap.querySelector('input.bt-qty__input');
    if (!input) {
      return;
    }

    var step = parseFloat(input.getAttribute('step')) || 1;
    var minAttr = input.getAttribute('min');
    var maxAttr = input.getAttribute('max');
    var min = minAttr === null || minAttr === '' ? null : parseFloat(minAttr);
    var max = maxAttr === null || maxAttr === '' ? null : parseFloat(maxAttr);
    var val = parseFloat(input.value);

    if (isNaN(val)) {
      val = min !== null && !isNaN(min) ? min : 1;
    }

    var dir = button.hasAttribute('data-qty-minus') ? -1 : 1;
    var next = val + (dir * step);

    if (min !== null && !isNaN(min)) {
      next = Math.max(next, min);
    }
    if (max !== null && !isNaN(max) && max > 0) {
      next = Math.min(next, max);
    }

    if (next !== val) {
      input.value = String(next);
      input.dispatchEvent(new Event('change', { bubbles: true }));
    }
  });
})();
