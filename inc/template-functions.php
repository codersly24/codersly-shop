<?php
/**
 * Template Functions / Helpers
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Identity helpers
 * ------------------------------------------------------------------------- */

/**
 * Free defaults always apply unless a licensed add-on hooks these filters.
 * This keeps premium settings inert when the add-on is absent or unlicensed.
 */
function codersly_shop_branding_show_logo() {
	return (bool) apply_filters( 'codersly_shop/header_branding/show_logo', true );
}

/** Maximum logo height in pixels (premium filter; free default: 40px). */
function codersly_shop_logo_max_height() {
	$height = (int) apply_filters( 'codersly_shop/header_branding/logo_max_height', 40 );
	return max( 16, min( 200, $height ) );
}

/** Maximum mobile header-logo height in pixels. */
function codersly_shop_mobile_logo_max_height() {
	$height = (int) get_theme_mod( 'codersly_shop_logo_height_mobile', 30 );
	return max( 16, min( 200, $height ) );
}

/** Whether the shared WordPress Site Identity logo is configured. */
function codersly_shop_has_header_logo() {
	return (bool) absint( get_theme_mod( 'custom_logo' ) );
}

/**
 * Return the single WordPress Site Identity logo used on all devices.
 * Desktop height comes from the existing premium Logo Max Height setting,
 * while mobile height is handled via responsive CSS.
 *
 * @param string $class CSS class of the logo image.
 * @return string Safe WordPress attachment-image markup.
 */
function codersly_shop_header_logo_images( $class = 'site-logo' ) {
	$logo_id = absint( get_theme_mod( 'custom_logo' ) );
	if ( ! $logo_id ) {
		return '';
	}

	$logo_h = codersly_shop_logo_max_height();
	$attrs = array(
		'class'    => $class,
		'style'    => 'max-height:' . $logo_h . 'px;height:auto;width:auto;',
		'loading'  => 'eager',
		'decoding' => 'async',
	);

	return wp_get_attachment_image( $logo_id, 'full', false, $attrs );
}

/** Whether site-title text should be displayed. */
function codersly_shop_should_show_site_title() {
	return (bool) apply_filters( 'codersly_shop/header_branding/show_title_text', true );
}

/** Whether site-description tagline should be displayed. */
function codersly_shop_should_show_tagline() {
	return (bool) apply_filters( 'codersly_shop/header_branding/show_tagline_text', false );
}

/**
 * Branding block:
 * - The uploaded logo is optional (premium add-on can override its visibility)
 * - The site title and optional tagline can appear with or without a logo
 *   Title color uses CSS var --bt-color-primary.
 */
function codersly_shop_site_branding() {
	$home         = esc_url( home_url( '/' ) );
	$has_logo     = codersly_shop_branding_show_logo() && codersly_shop_has_header_logo();
	$show_title   = codersly_shop_should_show_site_title();
	$show_tagline = codersly_shop_should_show_tagline();
	$logo_h       = codersly_shop_logo_max_height();

	$wrap_class = 'bt-brand-grid ' . ( $has_logo ? 'has-logo' : 'no-logo' );

	echo '<div class="site-branding ' . esc_attr( $wrap_class ) . '" style="--bt-logo-h:' . esc_attr( $logo_h ) . 'px">';

	// 1) Logo.
	if ( $has_logo ) {
		$logo = codersly_shop_header_logo_images( 'site-logo' );
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<a class="bt-brand-logo" href="' . $home . '" rel="home" aria-label="' . esc_attr__( 'Home', 'codersly-shop' ) . '">' . $logo . '</a>';
	}

	// 2) Title.
	if ( $show_title ) {
		$tag = ( is_front_page() && is_home() ) ? 'h1' : 'p';
		echo '<div class="bt-brand-title">';
		echo '<' . esc_attr( $tag ) . ' class="bt-text-logo site-title" style="margin:0;font-weight:800;font-size:1.15rem;line-height:1.2;">';
		echo '<a class="bt-text-logo__link" href="' . $home . '" rel="home" style="text-decoration:none;color:var(--bt-color-primary,#111827);">';
		echo esc_html( get_bloginfo( 'name' ) );
		echo '</a>';
		echo '</' . esc_attr( $tag ) . '>';
		echo '</div>';
	}

	// 3) Tagline.
	if ( $show_tagline ) {
		$desc = get_bloginfo( 'description', 'display' );
		if ( $desc ) {
			echo '<div class="bt-brand-tagline">';
			echo '<p class="bt-text-tagline site-description" style="margin:.2rem 0 0;font-size:.9rem;color:var(--bt-color-text,#111827);opacity:.85;overflow-wrap:anywhere;">' . esc_html( $desc ) . '</p>';
			echo '</div>';
		}
	}

	echo '</div>'; // .site-branding.bt-brand-grid
}

/**
 * Document title: append tagline with an em dash for context.
 */
add_filter(
	'pre_get_document_title',
	function ( $title ) {
		$desc = trim( get_bloginfo( 'description', 'display' ) );
		if ( $desc === '' ) {
			return $title;
		}
		if ( is_front_page() || is_home() ) {
			return get_bloginfo( 'name' ) . ' — ' . $desc;
		}
		return $title . ' — ' . $desc;
	}
);

/* -------------------------------------------------------------------------
 * Navigation
 * ------------------------------------------------------------------------- */

/**
 * Primary menu with fallback link to Menus screen.
 */
function codersly_shop_primary_menu() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location'  => 'primary',
				'container'       => 'nav',
				'container_class' => 'primary-nav',
				'menu_class'      => 'menu',
				'depth'           => 3,
				'fallback_cb'     => false,
				'link_before'     => '<span>',
				'link_after'      => '</span>',
			)
		);
	} else {
		wp_page_menu(
			array(
				'menu_class'  => 'menu',
				'container'   => 'nav',
				'container_class' => 'primary-nav',
				'show_home'   => true,
				'depth'       => 1,
				'echo'        => true,
			)
		);
	}
}

/* -------------------------------------------------------------------------
 * WooCommerce / account helpers
 * ------------------------------------------------------------------------- */

function codersly_shop_is_logged_in() {
	return is_user_logged_in();
}

/**
 * Get My Account URL or login URL.
 */
function codersly_shop_get_account_url() {
	if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_page_permalink' ) ) {
		$my = wc_get_page_permalink( 'myaccount' );
		if ( $my ) {
			return $my;
		}
	}
	return wp_login_url();
}

/**
 * Get cart URL.
 */
function codersly_shop_get_cart_url() {
	if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_cart_url' ) ) {
		return wc_get_cart_url();
	}
	return home_url( '/' );
}

/**
 * Get cart item count.
 */
function codersly_shop_get_cart_count() {
	if ( class_exists( 'WooCommerce' ) && function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}
	return 0;
}

/**
 * Header CTA payload based on user state.
 *
 * Single store focus:
 * - Logged-in users → "My Account"
 * - Guests → "Sign In"
 */
function codersly_shop_get_header_cta() {
	if ( codersly_shop_is_logged_in() ) {
		$out = array(
			'label' => __( 'My Account', 'codersly-shop' ),
			'url'   => codersly_shop_get_account_url(),
			'icon'  => 'account',
		);
	} else {
		$out = array(
			'label' => __( 'Sign In', 'codersly-shop' ),
			'url'   => codersly_shop_get_account_url(),
			'icon'  => 'account',
		);
	}

	/**
	 * Filter: codersly_shop/header_cta
	 *
	 * @param array $out {
	 *     @type string $label Button label.
	 *     @type string $url   Target URL.
	 *     @type string $icon  Icon key.
	 * }
	 */
	return (array) apply_filters( 'codersly_shop/header_cta', $out );
}

/* -------------------------------------------------------------------------
 * Icons (inline SVG)
 * ------------------------------------------------------------------------- */

function codersly_shop_icon( $name, $attrs = array() ) {
	$defaults  = array(
		'width'       => 20,
		'height'      => 20,
		'class'       => 'bt-icon',
		'aria-hidden' => 'true',
		'focusable'   => 'false',
	);
	$attrs     = wp_parse_args( $attrs, $defaults );
	$attr_html = '';

	foreach ( $attrs as $k => $v ) {
		$attr_html .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
	}

	$path = '';
	switch ( $name ) {
		case 'search':
			$path = '<path d="M21 21l-4.2-4.2M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15z" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>';
			break;
		case 'account':
			$path = '<path d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5zm0 2c-5 0-9 2.5-9 5.5V22h18v-2.5C21 16.5 17 14 12 14z" fill="currentColor"/>';
			break;
		case 'cart':
			$path = '<path d="M3 3h2l2.2 10.5a2 2 0 0 0 2 1.5h7.5a2 2 0 0 0 2-1.6L21 7H6" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/><circle cx="9" cy="20" r="1.5" fill="currentColor"/><circle cx="18" cy="20" r="1.5" fill="currentColor"/>';
			break;
		case 'upload':
			$path = '<path d="M12 3v10M8 7l4-4 4 4M4 14v3a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3v-3" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>';
			break;
		default:
			$path = '<circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="2" fill="none"/>';
	}

	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<svg viewBox="0 0 24 24"' . $attr_html . '>' . $path . '</svg>';
}

/* -------------------------------------------------------------------------
 * Header components loader
 * ------------------------------------------------------------------------- */

function codersly_shop_header_component( $slug, $args = array() ) {
	$allowed = array( 'logo', 'site-title', 'tagline', 'primary-menu', 'search', 'cta-button', 'account', 'cart', 'upload' );
	if ( ! in_array( $slug, $allowed, true ) ) {
		return;
	}

	if ( ! empty( $args ) ) {
		set_query_var( 'codersly_component_args', $args );
	}

	get_template_part( 'template-parts/headers/components/' . $slug );

	if ( isset( $GLOBALS['codersly_component_args'] ) ) {
		unset( $GLOBALS['codersly_component_args'] );
	}
}

/**
 * Header slot: a place inside the header where add-ons or child themes can print markup.
 *
 * Slots: left_end (after the logo), menu_after (after the primary menu),
 * right_start / right_end (before / after the action icons) and drawer_menu
 * (mobile menu drawer, above the footer).
 *
 * @param string     $slot    Slot name.
 * @param string|int $variant Header variant number.
 */
function codersly_shop_header_slot( $slot, $variant = '1' ) {
	$slot    = sanitize_key( (string) $slot );
	$variant = (string) $variant;

	if ( '' === $slot ) {
		return;
	}

	/**
	 * Action: codersly_shop/header/slot
	 *
	 * @param string $slot    Slot name.
	 * @param string $variant Header variant number.
	 */
	do_action( 'codersly_shop/header/slot', $slot, $variant );
	do_action( 'codersly_shop/header/slot/' . $slot, $variant );
}

/* -------------------------------------------------------------------------
 * Breadcrumbs (very lightweight)
 * ------------------------------------------------------------------------- */

function codersly_shop_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	echo '<nav class="bt-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'codersly-shop' ) . '" style="font-size:.9rem;margin-bottom:var(--bt-space-4);">';
	echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'codersly-shop' ) . '</a>';

	if ( is_singular() ) {
		$post_type = get_post_type();
		if ( 'post' !== $post_type ) {
			$obj = get_post_type_object( $post_type );
			if ( $obj && ! empty( $obj->has_archive ) ) {
				echo ' &raquo; <a href="' . esc_url( get_post_type_archive_link( $post_type ) ) . '">' . esc_html( $obj->labels->name ) . '</a>';
			}
		}
		echo ' &raquo; <span>' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_archive() ) {
		echo ' &raquo; <span>' . esc_html( get_the_archive_title() ) . '</span>';
	} elseif ( is_search() ) {
		/* translators: %s: search query */
		echo ' &raquo; <span>' . sprintf( esc_html__( 'Search: %s', 'codersly-shop' ), esc_html( get_search_query() ) ) . '</span>';
	} elseif ( is_404() ) {
		echo ' &raquo; <span>' . esc_html__( '404 Not Found', 'codersly-shop' ) . '</span>';
	}

	echo '</nav>';
}

/* -------------------------------------------------------------------------
 * Elementor presence helper
 * ------------------------------------------------------------------------- */

if ( ! function_exists( 'codersly_shop_is_elementor_active' ) ) {
	function codersly_shop_is_elementor_active() {
		return (bool) did_action( 'elementor/loaded' );
	}
}
