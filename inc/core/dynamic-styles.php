<?php
/**
 * Codersly Shop - Dynamic Styles
 * Text Domain: codersly-shop
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_enqueue_scripts', function() {
    $bg = get_theme_mod( 'codersly_shop_bg_color', '#ffffff' );

    // Premium colors
    $add_to_cart = get_theme_mod( 'codersly_shop_add_to_cart_color', '' );
    $add_to_cart_hover = get_theme_mod( 'codersly_shop_add_to_cart_hover_color', '' );

    $buy_now  = get_theme_mod( 'codersly_shop_buy_now_color', '' );
    $buy_now_hover = get_theme_mod( 'codersly_shop_buy_now_hover_color', '' );

    $checkout = get_theme_mod( 'codersly_shop_checkout_btn_color', '' );
    $checkout_hover = get_theme_mod( 'codersly_shop_checkout_btn_hover_color', '' );

    $header_bg = get_theme_mod( 'codersly_shop_header_bg_color', '' );
    $footer_bg = get_theme_mod( 'codersly_shop_footer_bg_color', '' );

    $css = '';

    if ( $bg ) {
        $css .= 'body{background-color:' . esc_attr( $bg ) . ';}' . "\n";
    }

    // Header/footer background (premium, but safe if empty)
    if ( $header_bg ) {
        $css .= 'header.site-header, .site-header{background-color:' . esc_attr( $header_bg ) . ';}' . "\n";
    }
    if ( $footer_bg ) {
        $css .= 'footer.site-footer, .site-footer{background-color:' . esc_attr( $footer_bg ) . ';}' . "\n";
    }

    // Add to cart
    if ( $add_to_cart ) {
        $css .= '.woocommerce a.button.add_to_cart_button, .woocommerce button.single_add_to_cart_button{background-color:' . esc_attr( $add_to_cart ) . ';}' . "\n";
    }
    if ( $add_to_cart_hover ) {
        $css .= '.woocommerce a.button.add_to_cart_button:hover, .woocommerce button.single_add_to_cart_button:hover{background-color:' . esc_attr( $add_to_cart_hover ) . ';}' . "\n";
    }

    // Buy now (theme should add this class/button)
    if ( $buy_now ) {
        $css .= '.codersly-buy-now, .codersly-buy-now-button, button.codersly-buy-now{background-color:' . esc_attr( $buy_now ) . ';}' . "\n";
    }
    if ( $buy_now_hover ) {
        $css .= '.codersly-buy-now:hover, .codersly-buy-now-button:hover, button.codersly-buy-now:hover{background-color:' . esc_attr( $buy_now_hover ) . ';}' . "\n";
    }

    // Checkout
    if ( $checkout ) {
        $css .= '.woocommerce #place_order, .woocommerce a.checkout-button{background-color:' . esc_attr( $checkout ) . ';}' . "\n";
    }
    if ( $checkout_hover ) {
        $css .= '.woocommerce #place_order:hover, .woocommerce a.checkout-button:hover{background-color:' . esc_attr( $checkout_hover ) . ';}' . "\n";
    }

    if ( '' === trim( $css ) ) {
        return;
    }

    if ( wp_style_is( 'codersly-shop-main', 'registered' ) || wp_style_is( 'codersly-shop-main', 'enqueued' ) ) {
        wp_add_inline_style( 'codersly-shop-main', $css );
        return;
    }

    wp_register_style( 'codersly-shop-dynamic-inline', false, array(), CODERSLY_SHOP_VERSION );
    wp_enqueue_style( 'codersly-shop-dynamic-inline' );
    wp_add_inline_style( 'codersly-shop-dynamic-inline', $css );
}, 99 );
