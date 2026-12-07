=== Codersly Shop ===
Contributors: Codersly Development
Requires at least: 6.3
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 1.3.2
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: codersly-shop
Domain Path: /languages
Tags: e-commerce, woocommerce, elementor, custom-logo, custom-menu, footer-widgets, theme-options, one-column, two-columns, wide-blocks, rtl-language-support, block-styles, editor-style

== Description ==
**Codersly Shop** is a clean, modern WooCommerce theme for single-store shops.

It comes with:
- Flexible headers (multiple layouts with component-based structure)
- Elementor-friendly hero section (Premium: prebuilt template pack)
- Widgetized, customizable footer with subscribe section
- User-friendly Customizer (WordPress Site Identity, sticky header and layout options)
- WooCommerce integration (cart/account icons, product-focused layouts)
- Responsive, accessible, lightweight, and SEO-friendly

The free version includes the primary header layout, standard Customizer options, and core WooCommerce integration.  
The optional **Codersly Shop Premium** unlocks extra header layouts, Elementor templates, advanced subscribe/footer features, header logo/title/tagline visibility and logo sizing, footer logo/title sizing controls, premium Cart & Checkout UI, mega menu, and more.

== Installation ==
1. Upload the `codersly-shop` folder to `/wp-content/themes/`.
2. Activate **Codersly Shop** in Appearance → Themes.
3. Go to **Appearance → Customize** to adjust logo, header, footer, etc.
4. Install & activate recommended plugins:
   - WooCommerce (shop functionality)
   - Elementor (optional, for hero and custom layouts)

== Frequently Asked Questions ==

= Does it work without WooCommerce? =
Yes, Codersly Shop works as a standard WordPress theme, but most features are tailored for WooCommerce stores.

= How do I unlock Premium features? =
For more details, please visit the Codersly website.

= How can I customize the header/footer? =
Go to **Appearance → Customize → Header** and **Appearance → Customize → Footer**.  
You can configure logo, menu, search, cart/account icons, sticky behavior, and footer widgets/credits. Under **Site Identity**, upload a logo and edit the site title or tagline. For premium logo/title/tagline visibility toggles and logo height, activate the licensed Codersly Shop Add-on, then open **General → Header Branding (Add-on)**. Footer logo/site-title sizing is also available with a licensed add-on.

== Changelog ==

= 1.3.2 =
* The button loading spinner (Add to Cart, Buy Now, Read more, Free Download, Related Products, mini cart, Cart and Checkout buttons) is now a Pro feature provided by the Codersly Shop Add-on and is managed in Customize > WooCommerce > Button Spinner. The spinner code and styles were removed from the theme.
* The theme keeps calling window.CoderslyBtnLoading only when the add-on provides it, so the theme works the same without the add-on.
* Files changed: assets/js/woo-enhancements.js, assets/css/woocommerce.css (and woocommerce.min.css), inc/compatibility/woocommerce.php. Theme version metadata is 1.3.2.

= 1.3.1 =
* Header options moved to a dedicated Header panel in the Customizer; the layout options are now in Header Layout. Saved settings are unchanged.
* New Customizer option: Show Login / Register in mobile sidebar (all five header layouts, live preview).
* Fixed the hamburger (three-line) button turning white after a tap; its color is now set for every state.
* Added Menu Alignment (Desktop) to Customizer > General > Headers: Layout default, Left, Center or Right.
* Added header slots to all five header layouts so add-ons can place custom header buttons and links.
* Updated the theme version metadata to 1.3.1.

= 1.3.0 =
* Fixed duplicate mobile search on Shop, product category/tag archives and product-only search results.
* Kept the product search in the Shop content and suppressed the extra mobile header search across all five header layouts.
* The fix works with the Codersly Shop Add-on active or inactive, including saved header-search rules.
* Prevented desktop header search from appearing at mobile widths when desktop markup is served from cache, including the 768px breakpoint.
* Preserved desktop search and search behaviour on other pages.
* Updated the theme version metadata to 1.3.0.

= 1.2.9 =
* Blog listing post titles now display as blue, underlined links, including standard post category and tag archives.
* Darker blue hover/focus styling improves link affordance; product titles and single-post headings remain unchanged.
* Updated the theme version metadata to 1.2.9.

= 1.2.8 =
* Added independent Desktop and Mobile Sticky Header toggles in Customizer > Headers; mobile defaults off after upgrade.
* Increased the mobile header left padding from 8px to 18px, giving the logo and site title more space from the screen edge.
* Updated the theme release version metadata to 1.2.8.

= 1.2.7 =
* Maintenance: moved the header Show Logo, Show Site Title, Show Tagline and Logo Max Height settings out of the free theme Customizer and into the separately licensed add-on.
* Preserved free Site Identity fields, header duplication fix and default branding; premium choices remain saved but only apply while licensed.
* Fixed duplicate site-title text when a custom logo is not uploaded.
* Added Site Identity > Show Logo to control uploaded logo visibility independently of the existing Show Title (text) toggle.
* Retained the existing tagline option and supported logo-only, title-only, both, or neither in all header layouts.
* Updated the theme and supporting release version metadata to 1.2.7.

= 1.2.6 =
* Improved main product-image quality using full-size originals where available.
* Added theme-owned mouse-position hover zoom on WooCommerce single-product images.
* Kept thumbnail presentation and click-to-switch gallery navigation in the companion add-on.

= 1.2.5 =
* Changed the review notice Share your review button to a lighter orange with a yellow tone.
* Changed the No thanks button text and border to the same lighter orange accent.
* Changed the review notice star icon to the same lighter orange with a soft warm icon background.
* Added matching lighter-orange hover and keyboard-focus states for the review actions.
* Updated release metadata to version 1.2.5.

= 1.2.4 =
* Added Appearance -> Theme Info with a clean, responsive WordPress admin resource page.
* Added direct links for Codersly support and WordPress.org theme reviews.
* Added Codersly Shop Add-on documentation only when the companion add-on is active, so free-theme users are not shown an unrelated premium resource.
* Removed the legacy Codersly Shop Setup admin screen and its unused demo-import routing script.
* Updated release metadata to version 1.2.4.

= 1.2.3 =
* Existing installations upgraded to 1.2.3 now become eligible for the review request after two days; fresh activations continue to wait seven days.
* Added a respectful, usage-aware WordPress.org review request for administrators.
* The review notice asks for an honest review and sends no telemetry or tracking data.
* Changed No thanks to snooze the review request for seven days; Share your review permanently stops future prompts, and the standard close button permanently dismisses the notice.
* Refined the review request with a cleaner, accessible admin card and clearer honest-feedback wording.
* Removed the optional Elementor installation recommendation admin notice while keeping Elementor compatibility intact.
* Updated release metadata to version 1.2.3.

= 1.2.2 =
* Mobile product search below the theme header now appears only on the Home/front page across all header layouts.
* Other pages no longer render the mobile header product-search row.
* Refined the Shop page mobile product-search UI with a cleaner card, larger field, icon button, focus state, and improved spacing.
* Updated release metadata to version 1.2.2.

= 1.2.1 =
* Mobile drawer now uses 50% of the viewport width so the uncovered left side can be tapped to close it.
* Added an independently scrollable mobile menu region for long menus.
* Kept Site Info above the fixed mobile bottom navigation and renamed the drawer heading from Contact Info to Site Info.
* Fixed the pre-install Theme Preview fatal error when WooCommerce is not active in the preview environment.
* WooCommerce compatibility integrations now load only when WooCommerce is available.
* Added defensive checks around WooCommerce conditionals used by theme integration code.
* Replaced PHP 8-only `str_starts_with()` usage with PHP 7.4-compatible `strpos()` logic.
* Updated release metadata to version 1.2.1.

= 1.2.0 =
* Improved the free-theme WooCommerce cart coupon input/button baseline styling when the Pro add-on is inactive.
* Renamed the Footer Contact widget area to Site Info and changed its sidebar ID to `footer-info`.
* Added automatic migration of existing widgets from the legacy `footer-contact` sidebar to `footer-info`.
* Reordered footer widget areas so Site Info appears before Footer Column 1.
* Added the site title directly below the footer logo.
* Added a ready-made default footer for new sites when no footer widgets are configured, without overwriting existing widget setups.
* Moved Footer Logo Size and Footer Site Title Size controls out of the free theme and into the licensed Codersly Shop Add-on as Premium features.
* Moved premium Cart and Checkout presentation responsibilities to the licensed Codersly Shop Add-on so the free theme keeps WooCommerce core page behavior.
* Kept the free theme compatible with WooCommerce classic shortcodes and block-based Cart/Checkout content while the Premium Add-on can enhance their presentation.
* Updated release metadata to version 1.2.0.

= 1.1.9 =
* Renamed Footer Contact to Site Info with the new footer-info sidebar ID.
* Migrates legacy footer-contact widgets automatically.
* Shows the site name below the footer logo.
* Seeds a ready-made footer when a site has no footer widgets, while preserving existing widget setups.
* Premium cart and checkout presentation is now supplied by the licensed Codersly Shop Add-on.

= 1.1.7 =
* Added a stronger mobile fallback so desktop-only header elements stay hidden at 768px and below, preventing a duplicate search box if stale or partially loaded CSS is encountered.
* Synchronized the safeguard across style.css, header.css, and header.min.css.
* Bumped release metadata to 1.1.7.

= 1.1.6 =
* Fixed: On variable products, Color/Size attribute selectors now display below the Add to Cart/Buy Now buttons and above the product Categories, instead of above the buttons. CSS-only visual reorder (no template/DOM changes), so AJAX price/stock updates and variation selection continue to work normally.
* Styled the Color/Size attribute table to match the theme (rounded 8px select boxes, 42px height, consistent label width/spacing, focus state, disabled-option state, and a stacked layout on small screens) — previously it rendered with unstyled default browser dropdowns.
* Fixed Color/Size label vertical alignment with their select boxes, and increased spacing between the Add to Cart/Buy Now buttons and the attribute table.
* Fixed missing gap between Add to Cart and Buy Now buttons on variable products (they sit one level deeper in the DOM than on simple products, inside .woocommerce-variation-add-to-cart, so the existing button gap rule never reached them).
* Fixed Add to Cart/Buy Now buttons appearing squeezed/wrapped on variable products by forcing full width and removing stray float on the wrapping elements (.single_variation_wrap, .woocommerce-variation-add-to-cart) so the buttons now match the size/width used on simple products.
* Free/0-price products are unaffected and continue to show the Free Download button flow.
* Bumped release metadata to 1.1.6.

= 1.1.4 =
* Bumped release metadata to 1.1.4.
* Refined desktop header dropdown menu spacing and sizing for a cleaner visual appearance.
* Added minified front-end CSS assets and updated enqueue paths for improved performance scan results.

= 1.1.2 =
* Added complete screenshot image license information to readme.txt.
* Removed AJAX product review/comment submission assets and handlers so comment/review submission remains WordPress/WooCommerce core behavior.
* Added featured image output for blog post cards on the posts page/home blog loop.
* Removed automatic front-page creation/assignment from activation and normal page loads.
* Moved bundled Elementor demo JSON out of the theme package; demo import is handled by the companion add-on.
* Moved template style/script blocks into enqueued CSS/JS assets.
* Added visible keyboard focus indicators and long-title overflow handling.

= 1.0.8 =
* Added a plugin-free default homepage so the site remains fully browsable immediately after theme activation.
* Added an Appearance -> Codersly Shop Setup screen that routes demo import to the optional Codersly Shop Add-on plugin.
* Kept Elementor limited to the optional demo import flow instead of basic page rendering.

= 1.0.7 =
* Reverted product review and blog comment submission to the original non-AJAX flow for smoother, more reliable posting.
* Product reviews now require manual approval instead of auto-approving on the frontend.
* Preserved the review star rating while refining the product review form styling.
* Refined the single post comment section on desktop to use a narrower, more compact layout with reduced textarea height.

= 1.0.5 =
* Fixed Theme Check warnings caused by local download file handlers in WooCommerce compatibility.
* Removed `fopen()`, `fread()`, and `fclose()` based streaming from the local download response.
* Updated release metadata for the 1.0.5 review upload.

= 1.0.4 =
* Refreshed packaged release files after review feedback.
* Synced screenshot and readme/package metadata for the WordPress.org submission flow.
* Continued cleanup from earlier review issues before the next upload.

= 1.0.3 =
* Replaced the theme screenshot with the latest homepage preview.
* Removed `readfile()`-based download streaming to avoid Theme Check warnings.
* Reworked image origin marker handling to store marker metadata without filesystem writes.
* Updated release metadata for the next review upload.

= 1.0.2 =
* Applied second-round WordPress.org review fixes.
* Continued cleanup of submission-related warnings and package metadata.
* Prepared the theme for another resubmission cycle.

= 1.0.1 =
* Applied first-round WordPress.org review fixes after the initial submission.
* Adjusted submission/package details and addressed early warning items.
* Prepared the first corrected upload for directory review.

= 1.0.0 =
* Initial release.
* Header-1 (logo, menu, search/button, account, cart).
* Customizer: logo size, site title toggle, sticky header.
* Footer: subscribe section, 4 widgetized columns, copyright.
* WooCommerce support.
* Elementor Hero placeholder (Premium: premium templates).

== Upgrade Notice ==

= 1.0.8 =
Recommended update for WordPress.org resubmission: fixes the default homepage usability flow, removes mandatory plugin dependency for basic rendering, and moves demo import to the optional add-on plugin.

= 1.0.7 =
Recommended update with final review-driven fixes, synced version metadata, and improved related-products usability on mobile.

== Credits ==
Developed by Codersly Studio  
Icons: Heroicons (MIT)

= Screenshot Image Credits =
Screenshot file: screenshot.png
Screenshot license: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Copyright: 2026 Codersly Studio
Source: Custom-designed theme screenshot created by Codersly Studio for Codersly Shop.

Images visible inside screenshot.png:
* Electronics hero banner image - custom-created demo graphic by Codersly Studio - GPL-2.0-or-later.
* Power bank product image - custom-created demo/placeholder graphic by Codersly Studio - GPL-2.0-or-later.
* Headphones product image - custom-created demo/placeholder graphic by Codersly Studio - GPL-2.0-or-later.
* Wi-Fi router product image - custom-created demo/placeholder graphic by Codersly Studio - GPL-2.0-or-later.
* Charger product image - custom-created demo/placeholder graphic by Codersly Studio - GPL-2.0-or-later.
* Header/logo/cart/account/search/social icons shown in the screenshot are theme UI/icons and are distributed with the theme under GPL-2.0-or-later unless noted otherwise.

No third-party stock photos are bundled with the theme package. The screenshot is for preview only and all visible demo/placeholder graphics in the screenshot are distributed under the same GPL-2.0-or-later license as the theme.

Header Search Integration (1.2.2 maintenance)
- The theme renders generic Desktop/Mobile header search slots.
- Page-specific Product / Blog / All / No Search rules can be supplied by Codersly Shop Add-on.
- Shop content retains its own mobile product search below the archive title.
