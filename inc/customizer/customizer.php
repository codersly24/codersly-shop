<?php
/**
 * Customizer Bootstrap (Clean)
 *
 * Sets up the Customizer framework (General panel, containers, header/footer,
 * Site Identity helpers, shell sections, and utilities (live preview,
 * CSS variables, etc.).
 *
 * Panel ID:
 *   codersly_general_panel
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Sanitizers (lightweight, dependency-free)
 * ------------------------------------------------------------------------- */
if ( ! function_exists( 'codersly_shop_sanitize_checkbox' ) ) {
	function codersly_shop_sanitize_checkbox( $val ) {
		return ( isset( $val ) && ( true === $val || '1' === $val || 1 === $val ) );
	}
}

if ( ! function_exists( 'codersly_shop_sanitize_int_range' ) ) {
	function codersly_shop_sanitize_int_range( $val, $min = 0, $max = 9999, $fallback = 0 ) {
		$val = is_numeric( $val ) ? (int) $val : (int) $fallback;
		if ( $val < $min ) {
			$val = $min;
		}
		if ( $val > $max ) {
			$val = $max;
		}
		return $val;
	}
}

if ( ! function_exists( 'codersly_shop_sanitize_hex_color' ) ) {
	function codersly_shop_sanitize_hex_color( $color ) {
		$color = trim( (string) $color );
		return ( '' === $color ) ? '' : sanitize_hex_color( $color );
	}
}

/* -------------------------------------------------------------------------
 * Register main panel, sections, and core controls
 * ------------------------------------------------------------------------- */
function codersly_shop_customize_register( WP_Customize_Manager $wp_customize ) {
	$premium_active = (bool) get_option( 'codersly_premium_active', false );

	$is_pro = $premium_active || apply_filters(
		'codersly_shop/is_pro_active',
		( defined( 'CODERSLY_SHOP_PRO_ACTIVE' ) && CODERSLY_SHOP_PRO_ACTIVE )
	);
// Single top-level panel requested by client.
	$wp_customize->add_panel(
		'codersly_general_panel',
		array(
			'title'       => __( 'General', 'codersly-shop' ),
			'description' => __( 'Theme-wide layout & styling options.', 'codersly-shop' ),
			'priority'    => 30,
		)
	);

	// WordPress core Site Identity remains free: logo upload, site title, tagline and icon.
	// Premium header branding controls are registered only by the licensed add-on.

	// Do not register selective refresh partials for Site Identity here.
	// We use full preview refresh for title/tagline-related settings to avoid
	// duplicate rendering across header variants and overlapping partials.


	// Use preview reload for Site Identity fields/toggles to avoid selector drift across header variants.
	if ( $wp_customize->get_setting( 'blogname' ) ) {
		$wp_customize->get_setting( 'blogname' )->transport = 'refresh';
	}
	if ( $wp_customize->get_setting( 'blogdescription' ) ) {
		$wp_customize->get_setting( 'blogdescription' )->transport = 'refresh';
	}
	if ( $wp_customize->get_setting( 'display_header_text' ) ) {
		$wp_customize->get_setting( 'display_header_text' )->transport = 'refresh';
	}

	// Note: Header/Footer/Colors/Containers sections are registered in their respective option files.
}
add_action( 'customize_register', 'codersly_shop_customize_register' );

/* -------------------------------------------------------------------------
 * Cleanup: remove legacy/duplicate controls and core Colors section
 * ------------------------------------------------------------------------- */
add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp_customize ) {

		// Remove legacy IDs (if present).
		foreach ( array( 'codersly_show_site_title', 'codersly_show_tagline', 'codersly_show_site_icon', 'codersly_show_site_icon_header' ) as $id ) {
			if ( $wp_customize->get_control( $id ) ) {
				$wp_customize->remove_control( $id );
			}
			if ( $wp_customize->get_setting( $id ) ) {
				$wp_customize->remove_setting( $id );
			}
		}

		// Remove WP core "Display Site Title & Tagline" control (we use our own).
		if ( $wp_customize->get_control( 'display_header_text' ) ) {
			$wp_customize->remove_control( 'display_header_text' );
		}

		// Remove core Colors section to avoid duplication (we provide our own).
		if ( $wp_customize->get_section( 'colors' ) ) {
			$wp_customize->remove_section( 'colors' );
		}

		// Remove core Header Image section (not used in this theme UI).
		if ( $wp_customize->get_section( 'header_image' ) ) {
			$wp_customize->remove_section( 'header_image' );
		}

		// Strip identity-like controls that might slip into General.
		foreach ( $wp_customize->controls() as $control ) {
			$label   = is_string( $control->label ) ? $control->label : '';
			$section = $control->section;

			if ( 'codersly_shop_section_general' === $section ) {
				if ( stripos( $label, 'Site Title' ) !== false
					|| stripos( $label, 'Tagline' ) !== false
					|| stripos( $label, 'Site Icon' ) !== false ) {
					$wp_customize->remove_control( $control->id );
					if ( $wp_customize->get_setting( $control->id ) ) {
						$wp_customize->remove_setting( $control->id );
					}
				}
			}
		}
	},
	999
);

/* -------------------------------------------------------------------------
 * Include option files (if present)
 * ------------------------------------------------------------------------- */
function codersly_shop_customize_include_option_files() {
	$base  = trailingslashit( get_template_directory() ) . 'inc/customizer/';
	$files = array(
		'sanitize.php',
		'options-general.php',
		'options-header.php',
		'options-topbar.php',   // if present
		'options-footer.php',
		'options-hero.php',
		'controls/class-sortable-control.php',
	);

	foreach ( $files as $rel ) {
		$path = $base . ltrim( $rel, '/' );
		if ( file_exists( $path ) ) {
			require_once $path;
		}
	}
}
add_action( 'after_setup_theme', 'codersly_shop_customize_include_option_files', 20 );

/* -------------------------------------------------------------------------
 * Output CSS variables for colors
 * ------------------------------------------------------------------------- */
function codersly_shop_customizer_colors_css() {
	$primary = get_theme_mod( 'codersly_shop_color_primary', '#2563eb' );
	$accent  = get_theme_mod( 'codersly_shop_color_accent', '#10b981' );
	$text    = get_theme_mod( 'codersly_shop_color_text', '#111827' );
	$bg      = get_theme_mod( 'codersly_shop_color_bg', '#ffffff' );

	// NOTE: This theme supports two generations of theme_mod keys.
	// Newer keys (codersly_shop_color_*) were used in early versions,
	// while demo presets + current Customizer color section use codersly_color_*.
	// Prefer codersly_color_* when present so Buy Now / Checkout colors reflect correctly.
	$add_to_cart = get_theme_mod( 'codersly_color_add_to_cart', get_theme_mod( 'codersly_shop_color_add_to_cart', $primary ) );
	$buy_now     = get_theme_mod( 'codersly_color_buy_now', get_theme_mod( 'codersly_shop_color_buy_now', $accent ) );
	$checkout    = get_theme_mod( 'codersly_color_checkout_btn', get_theme_mod( 'codersly_shop_color_checkout', $text ) );

	$css = sprintf(
		':root{--bt-color-primary:%1$s;--bt-color-accent:%2$s;--bt-color-text:%3$s;--bt-color-bg:%4$s;--bt-color-add-to-cart:%5$s;--bt-color-buy-now:%6$s;--bt-color-checkout:%7$s}',
		esc_attr( $primary ),
		esc_attr( $accent ),
		esc_attr( $text ),
		esc_attr( $bg ),
		esc_attr( $add_to_cart ),
		esc_attr( $buy_now ),
		esc_attr( $checkout )
	);

	if ( wp_style_is( 'codersly-shop-main', 'registered' ) || wp_style_is( 'codersly-shop-main', 'enqueued' ) ) {
		wp_add_inline_style( 'codersly-shop-main', $css );
		return;
	}

	wp_register_style( 'codersly-shop-customizer-inline', false, array(), CODERSLY_SHOP_VERSION );
	wp_enqueue_style( 'codersly-shop-customizer-inline' );
	wp_add_inline_style( 'codersly-shop-customizer-inline', $css );
}
add_action( 'wp_enqueue_scripts', 'codersly_shop_customizer_colors_css', 35 );

/* -------------------------------------------------------------------------
 * Small “Pro” row in Customizer header
 * ------------------------------------------------------------------------- */

add_action(
	'customize_controls_enqueue_scripts',
	function () {
		$addon_url = apply_filters( 'codersly_shop/addon_url', 'https://codersly.com/product/codersly-shop-addon-wordpress-plugin' );
		$script = <<<'JS'
(function(){
	var addonUrl = "";
	var label = "";
			function byId(id){ return document.getElementById(id); }

			function buildAddonRow(){
				var li = document.createElement('li');
				li.id = 'accordion-section-codersly-shop-addon';
				li.className = 'accordion-section control-section control-section-default';
				li.innerHTML = '<h3 class="accordion-section-title" tabindex="0" role="button">' + label + '</h3>';
				li.addEventListener('click', function(e){
					if(e.target && e.target.closest('.accordion-section-title')){
						window.open('' + addonUrl + '', '_blank', 'noopener');
					}
				});
				li.addEventListener('keydown', function(e){
					if((e.key === 'Enter' || e.key === ' ') && e.target && e.target.classList.contains('accordion-section-title')){
						e.preventDefault();
						window.open('' + addonUrl + '', '_blank', 'noopener');
					}
				});
				return li;
			}

			function insertCoderslyAddonRow(){
				var themes = byId('accordion-section-themes');
				if(!themes || !themes.parentNode){ return; }
				var parent = themes.parentNode;
				var addon = byId('accordion-section-codersly-shop-addon') || buildAddonRow();
				if(addon.parentNode !== parent){
					parent.insertBefore(addon, themes.nextSibling);
				}
				if(themes.nextElementSibling !== addon){
					parent.insertBefore(addon, themes.nextElementSibling);
				}
			}

			document.addEventListener('DOMContentLoaded', insertCoderslyAddonRow);
			window.addEventListener('load', insertCoderslyAddonRow);
			if (window.wp && wp.customize && wp.customize.bind) {
				wp.customize.bind('ready', function(){
					insertCoderslyAddonRow();
					setTimeout(insertCoderslyAddonRow, 150);
					setTimeout(insertCoderslyAddonRow, 600);
				});
			}
		})();
JS;
		$script = str_replace(
			array( 'var addonUrl = "";', 'var label = "";' ),
			array(
				'var addonUrl = ' . wp_json_encode( esc_url( $addon_url ) ) . ';',
				'var label = ' . wp_json_encode( __( 'More Options in Codersly Add-on!', 'codersly-shop' ) ) . ';',
			),
			$script
		);
		wp_add_inline_script( 'customize-controls', $script, 'after' );
	}
);

add_action(
	'customize_controls_enqueue_scripts',
	function () {
		$css = <<<'CSS'
/* One unified spacing system around the Active theme row. */
			#customize-info {
				margin-bottom: 2px !important;
				padding-bottom: 0 !important;
				border-bottom: 0 !important;
			}
			#customize-info .accordion-section-title {
				padding-bottom: 10px !important;
				margin-bottom: 0 !important;
			}
			#accordion-section-themes {
				margin: 0 !important;
				padding: 0 !important;
				min-height: 0 !important;
				height: auto !important;
				border-top: 0 !important;
				border-bottom: 0 !important;
				overflow: hidden !important;
			}
			#accordion-section-themes > :not(.accordion-section-title) {
				display: none !important;
			}
			#accordion-section-themes .accordion-section-title {
				margin: 0 !important;
				padding-top: 10px !important;
				padding-bottom: 10px !important;
				border-top: 0 !important;
				border-bottom: 1px solid #dcdcde !important;
				box-shadow: none !important;
			}
			#accordion-section-codersly-shop-addon {
				margin: 0 !important;
				padding: 0 !important;
				min-height: 0 !important;
				height: auto !important;
				border-top: 0 !important;
				border-bottom: 0 !important;
				background: #fff !important;
			}
			#accordion-section-codersly-shop-addon .accordion-section-title {
				margin: 0 !important;
				padding: 10px 14px !important;
				border-top: 0 !important;
				border-bottom: 1px solid #dcdcde !important;
				color: #c2410c !important;
				font-weight: 600 !important;
				background: #fff !important;
				box-shadow: none !important;
				cursor: pointer;
			}
			#accordion-section-codersly-shop-addon .accordion-section-title:hover,
			#accordion-section-codersly-shop-addon .accordion-section-title:focus {
				background: #fff7ed !important;
				color: #9a3412 !important;
			}
			#accordion-section-codersly-shop-addon .accordion-section-title:after {
				display: block !important;
				content: "\f345" !important;
			}
CSS;
		wp_add_inline_style( 'customize-controls', $css );
	}
);
