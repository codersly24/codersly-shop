/* Codersly Shop – review notice interactions. */
(function ($) {
  'use strict';

  /* The standard × close button permanently dismisses the notice. */
  $(document).on('click', '.codersly-shop-review-notice .notice-dismiss', function () {
    if (typeof window.CoderslyShopReviewNotice === 'undefined') {
      return;
    }

    $.post(window.CoderslyShopReviewNotice.ajaxUrl, {
      action: 'codersly_shop_dismiss_review_notice',
      nonce: window.CoderslyShopReviewNotice.nonce
    });
  });

  /* Hide immediately in the current tab; the server endpoint persists it. */
  $(document).on('click', '.codersly-shop-review-notice__review-link', function () {
    $(this).closest('.codersly-shop-review-notice').fadeOut(150);
  });
})(jQuery);
