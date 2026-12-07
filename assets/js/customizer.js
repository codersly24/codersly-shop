/**
 * Codersly Shop – Customizer Live Preview
 * Minimal preview helpers only for settings that still use postMessage.
 */
(function ($, api, d) {
  'use strict';
  if (!api) return;

  // Keep the saved desktop setting and the new mobile setting independent.
  const stickySettings = {
    codersly_shop_header_sticky: 'bt-header--sticky',
    codersly_shop_header_sticky_mobile: 'bt-header--sticky-mobile'
  };
  Object.entries(stickySettings).forEach(([settingId, className]) => {
    if (!api(settingId)) return;
    api(settingId, (value) => {
      const apply = (enabled) => {
        const isEnabled = enabled === true || enabled === 1 || enabled === '1';
        d.querySelectorAll('.bt-header').forEach((header) => {
          header.classList.toggle(className, isEnabled);
          const activeClass = window.matchMedia('(max-width: 768px)').matches
            ? 'bt-header--sticky-mobile' : 'bt-header--sticky';
          header.classList.toggle('bt-header-scrolled',
            header.classList.contains(activeClass) && window.scrollY > 10);
        });
      };
      apply(value.get());
      value.bind(apply);
    });
  });

  const componentMap = {
    codersly_shop_header_show_search: '.bt-header-search',
    codersly_shop_header_show_account: '.bt-header .bt-header-account, .bt-header .bt-account-link',
    codersly_shop_drawer_show_account: '.bt-drawer .account-mobile-only',
    codersly_shop_header_show_cart: '.bt-header-cart',
    codersly_shop_header_show_upload: '.bt-header-upload, .bt-header-cta'
  };

  function setVisible(selector, visible) {
    d.querySelectorAll(selector).forEach((el) => {
      el.style.display = visible ? '' : 'none';
      el.hidden = !visible;
      el.classList.toggle('bt-hidden', !visible);
    });
  }

  Object.keys(componentMap).forEach((settingId) => {
    if (!api(settingId)) return;
    api(settingId, (value) => {
      const apply = (v) => setVisible(componentMap[settingId], !!v && v !== '0');
      apply(value.get());
      value.bind(apply);
    });
  });

  if (api('codersly_shop_header_upload_label')) {
    api('codersly_shop_header_upload_label', (value) => {
      const apply = (label) => {
        if (typeof label !== 'string') return;
        d.querySelectorAll('.bt-header-upload .bt-btn, .bt-header-cta .bt-btn').forEach((btn) => {
          btn.textContent = label || btn.textContent;
        });
      };
      apply(value.get());
      value.bind(apply);
    });
  }
})(jQuery, window.wp && window.wp.customize, document);
