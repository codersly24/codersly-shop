<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Ensure a few core theme_mods never get stuck as empty strings.
 * (If a theme_mod exists but is '', WP treats it as a real value and hides the default in Customizer.)
 */
add_action( 'after_setup_theme', function() {
    $defaults = [
        'codersly_color_site_title' => '#111111',
        'codersly_color_site_bg'    => '#ffffff',
        'codersly_color_header_bg'  => '#ffffff',
        'codersly_color_footer_bg'  => '#111111',
    ];

    foreach ( $defaults as $k => $fallback ) {
        $v = get_theme_mod( $k, null );
        if ( $v === '' ) {
            remove_theme_mod( $k );
        }
        if ( get_theme_mod( $k, '' ) === '' ) {
            // still empty or missing
            set_theme_mod( $k, $fallback );
        }
    }
}, 20 );

/**
 * Build the CSS string (variables + selector bindings).
 */
function codersly_wc_build_colors_css() : string {
    $get = function( string $id, string $fallback ) : string {
        $v = get_theme_mod( $id, $fallback );
        return ( is_string( $v ) && $v !== '' ) ? $v : $fallback;
    };

    // Get primary key, falling back to legacy key when primary is empty.
    $getm = function( string $primary, string $legacy, string $default ) use ( $get ) : string {
        $v = $get( $primary, '' );
        if ( is_string( $v ) && trim( $v ) !== '' ) {
            return $v;
        }
        $v2 = $get( $legacy, '' );
        if ( is_string( $v2 ) && trim( $v2 ) !== '' ) {
            return $v2;
        }
        return $default;
    };

    $darken_hex = function( string $hex, float $amount = 0.10 ) : string {
        $hex = trim( $hex );
        if ( ! preg_match( '/^#([a-fA-F0-9]{3}|[a-fA-F0-9]{6})$/', $hex ) ) {
            return $hex;
        }
        $h = ltrim( $hex, '#' );
        if ( strlen( $h ) === 3 ) {
            $h = $h[0] . $h[0] . $h[1] . $h[1] . $h[2] . $h[2];
        }
        $r = hexdec( substr( $h, 0, 2 ) );
        $g = hexdec( substr( $h, 2, 2 ) );
        $b = hexdec( substr( $h, 4, 2 ) );

        $r = max( 0, min( 255, (int) round( $r * ( 1 - $amount ) ) ) );
        $g = max( 0, min( 255, (int) round( $g * ( 1 - $amount ) ) ) );
        $b = max( 0, min( 255, (int) round( $b * ( 1 - $amount ) ) ) );

        return sprintf( '#%02x%02x%02x', $r, $g, $b );
    };

    // Base colors (normal state)
    $add_to_cart  = $getm('codersly_color_add_to_cart', 'codersly_shop_color_add_to_cart', '#111111');
    $buy_now      = $getm('codersly_color_buy_now', 'codersly_shop_color_buy_now', '#ff6a00');
    $cart_btn     = $getm('codersly_color_cart_btn', 'codersly_shop_color_primary', '#111111');
    $checkout_btn = $getm('codersly_color_checkout_btn', 'codersly_shop_color_checkout', '#111111');
    $free_dl      = $getm('codersly_color_free_download', 'codersly_shop_color_free_download', '#10b981');
    $download_now = $getm('codersly_color_download_now', 'codersly_shop_color_download_now', '#10b981');
    $related_btn  = $getm('codersly_color_related_product', 'codersly_shop_color_related_product', '#111111');

    // Hover colors: user can set exact hover colors via theme_mods.
    // If empty, we auto-darken the normal color by 10%.
    $add_to_cart_h   = $get( 'codersly_color_add_to_cart_hover', '' );
    $buy_now_h       = $get( 'codersly_color_buy_now_hover', '' );
    $cart_btn_h      = $get( 'codersly_color_cart_btn_hover', '' );
    $checkout_btn_h  = $get( 'codersly_color_checkout_btn_hover', '' );
    $free_dl_h       = $get( 'codersly_color_free_download_hover', '' );
    $download_now_h  = $get( 'codersly_color_download_now_hover', '' );
    $related_btn_h   = $get( 'codersly_color_related_product_hover', '' );

    /**
     * NEW: Header menu text colors
     * - If hover is empty, auto-darken normal color by 10% (same pattern as other colors).
     */
    $menu_text   = $get( 'codersly_color_header_menu_text', '' );
    $menu_text   = ( $menu_text !== '' ) ? $menu_text : $get( 'codersly_color_site_title', '#111111' );
    $menu_hover  = $get( 'codersly_color_header_menu_text_hover', '' );
    $menu_hover  = ( $menu_hover !== '' ) ? $menu_hover : $darken_hex( $menu_text );

    $vars = [
        '--codersly-site-bg'              => $get('codersly_color_site_bg', '#ffffff'),
        '--codersly-header-bg'            => $get('codersly_color_header_bg', '#ffffff'),
        '--codersly-header-top-bg'        => $get('codersly_color_header_top_bg', '#f7f7f7'),
        '--codersly-topbar-bg'            => $get('codersly_color_header_top_bg', '#f7f7f7'),
        '--codersly-topbar-text'          => $get('codersly_color_header_top_text', '#000000'),
        '--codersly-site-title'           => $get('codersly_color_site_title', '#111111'),

        // NEW: header menu text vars
        '--codersly-header-menu-text'     => $menu_text,
        '--codersly-header-menu-text-hover'=> $menu_hover,

        '--codersly-search-box'           => $get('codersly_color_search_box', '#ffffff'),
        '--codersly-search-btn'           => $get('codersly_color_search_btn', '#111111'),
        '--codersly-search-btn-hover'     => ( $get('codersly_color_search_btn_hover', '') !== '' ) ? $get('codersly_color_search_btn_hover', '') : $darken_hex( $get('codersly_color_search_btn', '#111111') ),
        '--codersly-cart-icon'            => $get('codersly_color_cart_icon', '#111111'),
        '--codersly-cart-icon-hover'      => ( $get('codersly_color_cart_icon_hover', '') !== '' ) ? $get('codersly_color_cart_icon_hover', '') : $darken_hex( $get('codersly_color_cart_icon', '#111111') ),
        '--codersly-cart-count-bg'        => $get('codersly_color_cart_count_bg', '#ff2d55'),
        '--codersly-cart-count-text'      => $get('codersly_color_cart_count_text', '#ffffff'),
        '--codersly-account-icon'         => $get('codersly_color_account_icon', '#111111'),
        '--codersly-account-icon-hover'   => ( $get('codersly_color_account_icon_hover', '') !== '' ) ? $get('codersly_color_account_icon_hover', '') : $darken_hex( $get('codersly_color_account_icon', '#111111') ),

        '--codersly-add-to-cart'          => $add_to_cart,
        '--codersly-buy-now'              => $buy_now,
        '--codersly-cart-btn'             => $cart_btn,
        '--codersly-checkout-btn'         => $checkout_btn,
        '--codersly-free-download'        => $free_dl,
        '--codersly-download-now'         => $download_now,
        '--codersly-related-product'      => $related_btn,
        '--codersly-add-to-cart-hover'    => ( $add_to_cart_h !== '' ) ? $add_to_cart_h : $darken_hex( $add_to_cart ),
        '--codersly-buy-now-hover'        => ( $buy_now_h !== '' ) ? $buy_now_h : $darken_hex( $buy_now ),
        '--codersly-cart-btn-hover'       => ( $cart_btn_h !== '' ) ? $cart_btn_h : $darken_hex( $cart_btn ),
        '--codersly-checkout-btn-hover'   => ( $checkout_btn_h !== '' ) ? $checkout_btn_h : $darken_hex( $checkout_btn ),
        '--codersly-free-download-hover'  => ( $free_dl_h !== '' ) ? $free_dl_h : $darken_hex( $free_dl ),
        '--codersly-download-now-hover'   => ( $download_now_h !== '' ) ? $download_now_h : $darken_hex( $download_now ),
        '--codersly-related-product-hover'=> ( $related_btn_h !== '' ) ? $related_btn_h : $darken_hex( $related_btn ),

        '--bt-color-add-to-cart'      => $add_to_cart,
        '--bt-color-buy-now'          => $buy_now,
        '--bt-color-checkout'         => $checkout_btn,
        '--bt-color-accent'           => $add_to_cart,
        '--bt-color-accent-hover'     => ( $add_to_cart_h !== '' ) ? $add_to_cart_h : $darken_hex( $add_to_cart ),
        '--bt-color-add-to-cart-hover'=> ( $add_to_cart_h !== '' ) ? $add_to_cart_h : $darken_hex( $add_to_cart ),
        '--bt-color-buy-now-hover'    => ( $buy_now_h !== '' ) ? $buy_now_h : $darken_hex( $buy_now ),
        '--bt-color-checkout-hover'   => ( $checkout_btn_h !== '' ) ? $checkout_btn_h : $darken_hex( $checkout_btn ),

        '--codersly-footer-bg'             => $get('codersly_color_footer_bg', '#111111'),
        '--codersly-footer-text'           => $get('codersly_color_footer_text', '#d9d9d9'),
        '--codersly-copyright-bg'          => $get('codersly_color_copyright_bg', '#0b0b0b'),
        '--codersly-copyright-text'        => $get('codersly_color_copyright_text', '#d9d9d9'),
    ];

    $css = ":root{";
    foreach ( $vars as $k => $v ) {
        $css .= $k . ":" . esc_html( $v ) . ";";
    }
    $css .= "}";

    // Base + core colors
    $css .= "body{background:var(--codersly-site-bg)!important;}";

    // Header backgrounds
    $css .= ".bt-header, .bt-header-inner, header.site-header, .site-header{background:var(--codersly-header-bg)!important;}";
    $css .= ".bt-header-search--mobile{background:var(--codersly-header-bg)!important;}";
    $css .= ".header-top, .topbar, .site-header .topbar, .bt-header-top{background:var(--codersly-header-top-bg)!important;}";

    // Site title / logo text
    $css .= ".site-title, .site-title a, .bt-logo a, .bt-logo-text, .bt-branding a, .navbar-brand, .logo a{color:var(--codersly-site-title)!important;}";

    /**
     * NEW: Header menu text color bindings
     * Covers desktop + sticky + header variations + mobile drawer menu.
     */
    $css .= ".bt-primary-menu a, .bt-primary-menu a:visited, .main-navigation a, .main-navigation a:visited, .bt-header-nav a, .bt-header-nav a:visited, .bt-nav a, .bt-nav a:visited{color:var(--codersly-header-menu-text)!important;}";
    $css .= ".bt-primary-menu a:hover, .main-navigation a:hover, .bt-header-nav a:hover, .bt-nav a:hover{color:var(--codersly-header-menu-text-hover)!important;}";
    // Current/active item
    $css .= ".bt-primary-menu .current-menu-item > a, .bt-primary-menu .current_page_item > a, .main-navigation .current-menu-item > a, .main-navigation .current_page_item > a{color:var(--codersly-header-menu-text-hover)!important;}";
    // Submenus
    $css .= ".bt-primary-menu .sub-menu a, .main-navigation .sub-menu a{color:var(--codersly-header-menu-text)!important;}";
    $css .= ".bt-primary-menu .sub-menu a:hover, .main-navigation .sub-menu a:hover{color:var(--codersly-header-menu-text-hover)!important;}";
    // Mobile / drawer
    $css .= ".bt-drawer-menu a, .bt-mobile-menu a, .bt-offcanvas a{color:var(--codersly-header-menu-text)!important;}";
    $css .= ".bt-drawer-menu a:hover, .bt-mobile-menu a:hover, .bt-offcanvas a:hover{color:var(--codersly-header-menu-text-hover)!important;}";

    // Search box + button
    $css .= "input[type='search'], .search-field, .bt-header-search input[type='search'], .bt-header-search .search-field{background:var(--codersly-search-box)!important;}";
    $css .= "button.search-submit, .search-submit, .bt-header-search button, .codersly-search-btn, .bt-search-btn{background:var(--codersly-search-btn)!important;border-color:var(--codersly-search-btn)!important;color:#fff!important;}";
    $css .= "button.search-submit:hover, .search-submit:hover, .bt-header-search button:hover, .codersly-search-btn:hover, .bt-search-btn:hover{background:var(--codersly-search-btn-hover)!important;border-color:var(--codersly-search-btn-hover)!important;color:#fff!important;}";

    // Cart + account icons (support SVG icons AND Dashicons fallback)
    // Some header variants use .bt-cart-icon / .bt-account-icon (so include them too).
    $css .= ".bt-cart-link, .bt-cart-icon, .bt-cart-link i, .bt-cart-icon i, .bt-cart-link .dashicons, .bt-cart-icon .dashicons, .bt-cart-link svg, .bt-cart-icon svg, .bt-cart-link svg *, .bt-cart-icon svg *{color:var(--codersly-cart-icon)!important;fill:var(--codersly-cart-icon)!important;stroke:var(--codersly-cart-icon)!important;}";
    $css .= ".bt-cart-link:hover, .bt-cart-icon:hover, .bt-cart-link:hover i, .bt-cart-icon:hover i, .bt-cart-link:hover .dashicons, .bt-cart-icon:hover .dashicons, .bt-cart-link:hover svg, .bt-cart-icon:hover svg, .bt-cart-link:hover svg *, .bt-cart-icon:hover svg *{color:var(--codersly-cart-icon-hover)!important;fill:var(--codersly-cart-icon-hover)!important;stroke:var(--codersly-cart-icon-hover)!important;}";
    $css .= ".bt-account-link, .bt-account-icon, .bt-account-link i, .bt-account-icon i, .bt-account-link .dashicons, .bt-account-icon .dashicons, .bt-account-link svg, .bt-account-icon svg, .bt-account-link svg *, .bt-account-icon svg *{color:var(--codersly-account-icon)!important;fill:var(--codersly-account-icon)!important;stroke:var(--codersly-account-icon)!important;}";
    $css .= ".bt-account-link:hover, .bt-account-icon:hover, .bt-account-link:hover i, .bt-account-icon:hover i, .bt-account-link:hover .dashicons, .bt-account-icon:hover .dashicons, .bt-account-link:hover svg, .bt-account-icon:hover svg, .bt-account-link:hover svg *, .bt-account-icon:hover svg *{color:var(--codersly-account-icon-hover)!important;fill:var(--codersly-account-icon-hover)!important;stroke:var(--codersly-account-icon-hover)!important;}";

    // Cart count badge
    $css .= ".bt-cart-count, .cart-count, .mini-cart-count{background:var(--codersly-cart-count-bg)!important;color:var(--codersly-cart-count-text)!important;}";

    // Bridge icon variables for components that use internal tokens (cart.css / header styles).
    $css .= ".bt-header-cart{--bt-cart-color:var(--codersly-cart-icon);--bt-cart-accent:var(--codersly-cart-icon-hover);}";
    $css .= ".bt-header-account .bt-account-link{color:var(--codersly-account-icon)!important;}";
    $css .= ".bt-header-account .bt-account-link:hover{color:var(--codersly-account-icon-hover)!important;}";

    // Buttons - Add to cart / Buy now / Cart / Checkout
    $css .= ".single-product form.cart .single_add_to_cart_button, .single-product form.cart button[name='add-to-cart'], .woocommerce a.button.add_to_cart_button, .woocommerce button.button.add_to_cart_button, .woocommerce a.button.product_type_simple, .woocommerce button.button.alt.add_to_cart_button, .woocommerce a.button.ajax_add_to_cart, .wp-block-button__link.add_to_cart_button{background:var(--codersly-add-to-cart)!important;border-color:var(--codersly-add-to-cart)!important;color:#fff!important;}";
    $css .= ".single-product form.cart .single_add_to_cart_button:hover, .single-product form.cart button[name='add-to-cart']:hover, .woocommerce a.button.add_to_cart_button:hover, .woocommerce button.button.add_to_cart_button:hover, .woocommerce a.button.product_type_simple:hover, .woocommerce button.button.alt.add_to_cart_button:hover, .woocommerce a.button.ajax_add_to_cart:hover, .wp-block-button__link.add_to_cart_button:hover{background:var(--codersly-add-to-cart-hover)!important;border-color:var(--codersly-add-to-cart-hover)!important;color:#fff!important;}";
    $css .= ".woocommerce ul.products li.product .button:not(.codersly-buy-now):not(.bt-buy-now-single):not(.bt-buy-now):not(.buy-now):not(.bt-free-download-loop):not(.bt-free-download-single):not(.bt-related-products):not(.bt-related-btn):not(.checkout-button), .woocommerce a.button:not(.codersly-buy-now):not(.bt-buy-now-single):not(.bt-buy-now):not(.buy-now):not(.bt-free-download-loop):not(.bt-free-download-single):not(.bt-related-products):not(.bt-related-btn):not(.checkout-button), .woocommerce button.button:not(.codersly-buy-now):not(.bt-buy-now-single):not(.bt-buy-now):not(.buy-now):not(.bt-free-download-loop):not(.bt-free-download-single):not(.bt-related-products):not(.bt-related-btn):not(.checkout-button), .woocommerce input.button, .woocommerce #respond input#submit{background:var(--codersly-add-to-cart)!important;border-color:var(--codersly-add-to-cart)!important;color:#fff!important;}";
    $css .= ".woocommerce ul.products li.product .button:not(.codersly-buy-now):not(.bt-buy-now-single):not(.bt-buy-now):not(.buy-now):not(.bt-free-download-loop):not(.bt-free-download-single):not(.bt-related-products):not(.bt-related-btn):not(.checkout-button):hover, .woocommerce a.button:not(.codersly-buy-now):not(.bt-buy-now-single):not(.bt-buy-now):not(.buy-now):not(.bt-free-download-loop):not(.bt-free-download-single):not(.bt-related-products):not(.bt-related-btn):not(.checkout-button):hover, .woocommerce button.button:not(.codersly-buy-now):not(.bt-buy-now-single):not(.bt-buy-now):not(.buy-now):not(.bt-free-download-loop):not(.bt-free-download-single):not(.bt-related-products):not(.bt-related-btn):not(.checkout-button):hover, .woocommerce input.button:hover, .woocommerce #respond input#submit:hover{background:var(--codersly-add-to-cart-hover)!important;border-color:var(--codersly-add-to-cart-hover)!important;color:#fff!important;}";

    $css .= ".woocommerce .codersly-buy-now, .woocommerce a.codersly-buy-now, .woocommerce a.button.codersly-buy-now, .woocommerce button.codersly-buy-now, .woocommerce .bt-buy-now-single, .woocommerce a.bt-buy-now-single, .woocommerce .bt-buy-now, .woocommerce a.bt-buy-now, .woocommerce .buy-now, .woocommerce a.buy-now, a.button.bt-buy-now, button.bt-buy-now, a.button.buy-now, button.buy-now{background:var(--codersly-buy-now)!important;border-color:var(--codersly-buy-now)!important;color:#fff!important;}";
    $css .= ".woocommerce .codersly-buy-now:hover, .woocommerce a.codersly-buy-now:hover, .woocommerce a.button.codersly-buy-now:hover, .woocommerce button.codersly-buy-now:hover, .woocommerce .bt-buy-now-single:hover, .woocommerce a.bt-buy-now-single:hover, .woocommerce .bt-buy-now:hover, .woocommerce a.bt-buy-now:hover, .woocommerce .buy-now:hover, .woocommerce a.buy-now:hover, a.button.bt-buy-now:hover, button.bt-buy-now:hover, a.button.buy-now:hover, button.buy-now:hover{background:var(--codersly-buy-now-hover)!important;border-color:var(--codersly-buy-now-hover)!important;color:#fff!important;}";

    $css .= ".woocommerce-cart .wc-proceed-to-checkout a.checkout-button, .woocommerce-cart .wc-proceed-to-checkout a.button.checkout-button, .woocommerce-cart .wc-block-cart__submit-container a.wc-block-components-button, .woocommerce-cart .wc-block-cart__submit-container .wc-block-components-button{background:var(--codersly-cart-btn)!important;border-color:var(--codersly-cart-btn)!important;color:#fff!important;}";
    $css .= ".woocommerce-cart .wc-proceed-to-checkout a.checkout-button:hover, .woocommerce-cart .wc-proceed-to-checkout a.button.checkout-button:hover, .woocommerce-cart .wc-block-cart__submit-container a.wc-block-components-button:hover, .woocommerce-cart .wc-block-cart__submit-container .wc-block-components-button:hover{background:var(--codersly-cart-btn-hover)!important;border-color:var(--codersly-cart-btn-hover)!important;color:#fff!important;}";

    $css .= ".woocommerce-checkout #place_order, .woocommerce-checkout button#place_order, .woocommerce-checkout input#place_order, .woocommerce-checkout .woocommerce-checkout-payment button.button, .woocommerce-checkout .wc-block-components-checkout-place-order-button, .woocommerce-checkout .wc-block-components-checkout-place-order-button .wc-block-components-button, .wc-block-checkout__actions_row .wc-block-components-button{background:var(--codersly-checkout-btn)!important;border-color:var(--codersly-checkout-btn)!important;color:#fff!important;}";
    $css .= ".woocommerce #payment #place_order:hover, .woocommerce-page #payment #place_order:hover, .woocommerce-checkout #place_order:hover, .woocommerce-checkout button#place_order:hover, .woocommerce-checkout input#place_order:hover, .woocommerce-checkout .woocommerce-checkout-payment button.button:hover, .woocommerce-checkout .wc-block-components-checkout-place-order-button:hover, .woocommerce-checkout .wc-block-components-checkout-place-order-button .wc-block-components-button:hover, .wc-block-checkout__actions_row .wc-block-components-button:hover{background:var(--codersly-checkout-btn-hover)!important;border-color:var(--codersly-checkout-btn-hover)!important;color:#fff!important;}";

    $css .= ".woocommerce a.checkout-button:hover, .woocommerce button.checkout-button:hover{background:var(--codersly-cart-btn-hover)!important;border-color:var(--codersly-cart-btn-hover)!important;color:#fff!important;}";
    $css .= ".woocommerce-mini-cart__buttons a.button.wc-forward{background:var(--codersly-cart-btn)!important;border-color:var(--codersly-cart-btn)!important;color:#fff!important;}";
    $css .= ".woocommerce-mini-cart__buttons a.button.wc-forward:hover{background:var(--codersly-cart-btn-hover)!important;border-color:var(--codersly-cart-btn-hover)!important;color:#fff!important;}";
    $css .= ".woocommerce-mini-cart__buttons a.checkout{background:var(--codersly-checkout-btn)!important;border-color:var(--codersly-checkout-btn)!important;color:#fff!important;}";
    $css .= ".woocommerce-mini-cart__buttons a.checkout:hover{background:var(--codersly-checkout-btn-hover)!important;border-color:var(--codersly-checkout-btn-hover)!important;color:#fff!important;}";

    // Footer (ONLY site footer; avoid styling <footer class='entry-footer'> in posts)
    $css .= ".site-footer, footer.site-footer, #colophon, .bt-footer{background:var(--codersly-footer-bg)!important;color:var(--codersly-footer-text)!important;}";
    $css .= ".site-footer a, footer.site-footer a, #colophon a, .bt-footer a{color:var(--codersly-footer-text)!important;}";

    // Fix blog/meta footer black bars (because main.css styles all <footer>)
    $css .= "footer.entry-footer{background:transparent!important;color:inherit!important;padding:0!important;}";
    $css .= "footer.entry-footer .cat-links, footer.entry-footer .tags-links{background:transparent!important;}";
    $css .= ".site-main.section{padding-bottom:var(--bt-space-10)!important;}";
    $css .= "body.page .site-main.section{padding-bottom:var(--bt-space-10)!important;}";
    $css .= "body.single .site-main.section{padding-bottom:var(--bt-space-10)!important;}";

    // Copyright bar (full section)
    $css .= ".bt-footer-copyright,.footer-credits{background:var(--codersly-copyright-bg)!important;}";
    $css .= ".site-footer{padding-bottom:0!important;}";
    $css .= ".footer-credits{margin:0!important;padding:12px 0!important;}";
    $css .= ".footer-credits .container{padding-top:0!important;padding-bottom:0!important;background:transparent!important;}";
    $css .= ".footer-credits, .footer-credits *{color:var(--codersly-copyright-text)!important;}";
    $css .= ".footer-credits .container, .bt-footer-copyright-wrap{background:transparent!important;}";

    // Free / download / related buttons
    $css .= ".bt-free-download-loop, a.bt-free-download-loop, .woocommerce a.bt-free-download-loop, .woocommerce a.button.bt-free-download-loop, .woocommerce ul.products li.product a.button.bt-free-download-loop{background:var(--codersly-free-download)!important;border-color:var(--codersly-free-download)!important;color:#fff!important;}";
    $css .= ".bt-free-download-loop:hover, a.bt-free-download-loop:hover, .woocommerce a.bt-free-download-loop:hover, .woocommerce a.button.bt-free-download-loop:hover, .woocommerce ul.products li.product a.button.bt-free-download-loop:hover{background:var(--codersly-free-download-hover)!important;border-color:var(--codersly-free-download-hover)!important;color:#fff!important;filter:none!important;}";

    $css .= ".bt-free-download-single, a.bt-free-download-single, .woocommerce div.product form.cart .bt-free-download-single, .woocommerce div.product form.cart a.bt-free-download-single{background:var(--codersly-download-now)!important;border-color:var(--codersly-download-now)!important;color:#fff!important;}";
    $css .= ".bt-free-download-single:hover, a.bt-free-download-single:hover{background:var(--codersly-download-now-hover)!important;border-color:var(--codersly-download-now-hover)!important;color:#fff!important;filter:none!important;}";

    $css .= ".bt-related-products, a.bt-related-products, .bt-related-btn, a.bt-related-btn{background:var(--codersly-related-product)!important;border-color:var(--codersly-related-product)!important;color:#fff!important;}";
    $css .= ".bt-related-products:hover, a.bt-related-products:hover, .bt-related-btn:hover, a.bt-related-btn:hover{background:var(--codersly-related-product-hover)!important;border-color:var(--codersly-related-product-hover)!important;color:#fff!important;filter:none!important;}";

    // Topbar: keep colors driven by CSS vars / presets (no inline styles required).
    $css .= ".bt-topbar,.bt-topbar-wrap,.bt-header-top{background:var(--codersly-topbar-bg,var(--codersly-header-top-bg))!important;color:var(--codersly-topbar-text,#ffffff)!important;}";
    $css .= ".bt-topbar a,.bt-topbar-wrap a,.bt-header-top a{color:inherit!important;}";

    return $css;
}

/**
 * Attach inline CSS to a real stylesheet handle so it is printed AFTER that stylesheet.
 * This avoids edge cases where other styles load after wp_head, and fixes button/hover overrides.
 */
add_action( 'wp_enqueue_scripts', function() {
    $css = codersly_wc_build_colors_css();
    if ( empty( $css ) ) {
        return;
    }

    // Prefer the Woo stylesheet (covers most button styles).
    if ( wp_style_is( 'codersly-shop-woo', 'registered' ) || wp_style_is( 'codersly-shop-woo', 'enqueued' ) ) {
        wp_add_inline_style( 'codersly-shop-main', $css );
        return;
    }

    // Fallbacks.
    if ( wp_style_is( 'codersly-shop-main', 'registered' ) || wp_style_is( 'codersly-shop-main', 'enqueued' ) ) {
        wp_add_inline_style( 'codersly-shop-main', $css );
        return;
    }
    if ( wp_style_is( 'codersly-shop-footer', 'registered' ) || wp_style_is( 'codersly-shop-footer', 'enqueued' ) ) {
        wp_add_inline_style( 'codersly-shop-footer', $css );
        return;
    }
    // Absolute fallback: attach to a lightweight inline style handle.
    wp_register_style( 'codersly-wc-colors-inline', false, array(), CODERSLY_SHOP_VERSION );
    wp_enqueue_style( 'codersly-wc-colors-inline' );
    wp_add_inline_style( 'codersly-wc-colors-inline', $css );
}, 999 );
