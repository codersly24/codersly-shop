/**
 * Codersly Shop Theme: pointer-positioned hover zoom for main product images.
 * Thumbnails and slide selection are owned by the add-on/WooCommerce.
 */
(function () {
  'use strict';

  function initialize(gallery) {
    if (gallery.classList.contains('codersly-theme-product-zoom')) { return; }
    gallery.classList.add('codersly-theme-product-zoom');

    gallery.addEventListener('pointermove', function (event) {
      if ((event.pointerType && event.pointerType !== 'mouse' && event.pointerType !== 'pen') ||
          !event.target || !event.target.closest) { return; }
      var link = event.target.closest('.woocommerce-product-gallery__image > a');
      if (!link || !gallery.contains(link)) { return; }
      var rect = link.getBoundingClientRect();
      if (!rect.width || !rect.height) { return; }
      var x = Math.max(0, Math.min(100, ((event.clientX - rect.left) / rect.width) * 100));
      var y = Math.max(0, Math.min(100, ((event.clientY - rect.top) / rect.height) * 100));
      link.style.setProperty('--codersly-image-zoom-x', x + '%');
      link.style.setProperty('--codersly-image-zoom-y', y + '%');
    }, { passive: true });
  }

  function start() {
    if (!document.body.classList.contains('single-product')) { return; }
    document.querySelectorAll('.woocommerce-product-gallery').forEach(initialize);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', start);
  } else {
    start();
  }
})();
