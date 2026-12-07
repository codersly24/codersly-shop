<?php
/**
 * Enqueue Theme Assets (CSS/JS)
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Version helper (cache-busting via filemtime).
 * Note: If codersly_shop_file_version() is already defined in functions.php,
 * it will not be redeclared here.

 */
if ( ! function_exists( 'codersly_shop_file_version' ) ) {
	function codersly_shop_file_version( $relative_path ) {
		$path = trailingslashit( get_template_directory() ) . ltrim( $relative_path, '/' );
		return file_exists( $path ) ? (string) filemtime( $path ) : '1.3.2';
	}
}


/**
 * Return minified asset path when available, unless SCRIPT_DEBUG is enabled.
 * Original unminified files remain bundled as source files for review/debugging.
 *
 * @param string $relative_path Relative asset path.
 * @return string
 */
if ( ! function_exists( 'codersly_shop_asset_relative_path' ) ) {
	function codersly_shop_asset_relative_path( $relative_path ) {
		$relative_path = ltrim( $relative_path, '/' );

		if ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
			return $relative_path;
		}

		$extension = pathinfo( $relative_path, PATHINFO_EXTENSION );
		if ( ! in_array( $extension, array( 'css', 'js' ), true ) ) {
			return $relative_path;
		}

		$min_relative_path = preg_replace( '/\.' . preg_quote( $extension, '/' ) . '$/', '.min.' . $extension, $relative_path );
		$min_path          = trailingslashit( get_template_directory() ) . $min_relative_path;

		return file_exists( $min_path ) ? $min_relative_path : $relative_path;
	}
}

/**
 * Detect if current queried page is built with Elementor.
 */
if ( ! function_exists( 'codersly_shop_current_page_is_elementor' ) ) {
	function codersly_shop_current_page_is_elementor() {
		if ( ! class_exists( '\Elementor\Plugin' ) ) {
			return false;
		}
		$id = get_queried_object_id();
		if ( ! $id ) {
			return false;
		}
		if ( get_post_meta( $id, '_elementor_edit_mode', true ) ) {
			return true;
		}
		$data = get_post_meta( $id, '_elementor_data', true );
		return ! empty( $data );
	}
}

/**
 * Frontend assets enqueue.
 */
/**
 * Detect Facebook/Instagram in-app browsers.
 * These WebViews sometimes freeze on heavy JS. We keep a minimal JS set.
 */
function codersly_shop_is_fb_inapp() {
	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
	return (bool) preg_match( '/FBAN|FBAV|FB_IAB|Instagram/i', $ua );
}

function codersly_shop_enqueue_frontend_assets() {

	// Dashicons (for header/action icons, etc.).
	wp_enqueue_style( 'dashicons' );

	// If other plugins register styles, keep ours loading after them.
	$style_deps = array();
	foreach ( array( 'woocommerce-general', 'dokan-style', 'elementor-frontend' ) as $maybe ) {
		if ( wp_style_is( $maybe, 'registered' ) || wp_style_is( $maybe, 'enqueued' ) ) {
			$style_deps[] = $maybe;
		}
	}

	// === CSS ===
	$css_files = array(
		'assets/css/main.css',
		'assets/css/header.css',
	);

	foreach ( $css_files as $rel ) {
		$slug   = sanitize_title( basename( $rel, '.css' ) ); // main, header
		$handle = 'codersly-shop-' . $slug;
		$asset_rel = codersly_shop_asset_relative_path( $rel );
		$uri       = get_template_directory_uri() . '/' . ltrim( $asset_rel, '/' );
		$path      = get_template_directory() . '/' . ltrim( $asset_rel, '/' );

		if ( file_exists( $path ) ) {
			wp_enqueue_style(
				$handle,
				$uri,
				$style_deps,
				codersly_shop_file_version( $asset_rel )
			);
			wp_style_add_data( $handle, 'rtl', 'replace' );
		}
	}

	// WooCommerce CSS (after main.css and after Woo core styles).
	if ( class_exists( 'WooCommerce' ) ) {
		$woo_rel       = 'assets/css/woocommerce.css';
		$woo_asset_rel = codersly_shop_asset_relative_path( $woo_rel );
		$woo_path      = get_template_directory() . '/' . ltrim( $woo_asset_rel, '/' );

		if ( file_exists( $woo_path ) ) {
			// main.css handle = codersly-shop-main
			$deps = array_unique( array_merge( $style_deps, array( 'codersly-shop-main' ) ) );
			wp_enqueue_style(
				'codersly-shop-woo',
				get_template_directory_uri() . '/' . ltrim( $woo_asset_rel, '/' ),
				$deps,
				codersly_shop_file_version( $woo_asset_rel )
			);
			wp_style_add_data( 'codersly-shop-woo', 'rtl', 'replace' );
		}
	}

	// Main product image quality and hover zoom belong to the theme (not the add-on).
	if ( class_exists( 'WooCommerce' ) && function_exists( 'is_product' ) && is_product() ) {
		$gallery_css = 'assets/css/product-image-zoom.css';
		$gallery_js  = 'assets/js/product-image-zoom.js';
		if ( file_exists( get_template_directory() . '/' . $gallery_css ) ) {
			wp_enqueue_style(
				'codersly-shop-product-image-zoom',
				get_template_directory_uri() . '/' . $gallery_css,
				array( 'codersly-shop-woo' ),
				codersly_shop_file_version( $gallery_css )
			);
		}
		if ( file_exists( get_template_directory() . '/' . $gallery_js ) ) {
			wp_enqueue_script(
				'codersly-shop-product-image-zoom',
				get_template_directory_uri() . '/' . $gallery_js,
				array(),
				codersly_shop_file_version( $gallery_js ),
				true
			);
		}
	}

	// Hero CSS (front page only, when NOT an Elementor page).
	$hero_rel  = 'assets/css/hero.css';
	$hero_asset_rel = codersly_shop_asset_relative_path( $hero_rel );
	$hero_path      = get_template_directory() . '/' . ltrim( $hero_asset_rel, '/' );
	if ( is_front_page() && ! codersly_shop_current_page_is_elementor() && file_exists( $hero_path ) ) {
		wp_enqueue_style(
			'codersly-shop-hero',
			get_template_directory_uri() . '/' . ltrim( $hero_asset_rel, '/' ),
			array( 'codersly-shop-main' ),
			codersly_shop_file_version( $hero_asset_rel )
		);
	}


// === Topbar CSS (Pro, server-only) ===
$variant = absint( get_theme_mod( 'codersly_shop_header_variant', 1 ) );
$topbar_enabled = (bool) get_theme_mod( 'codersly_shop_topbar_enable', true );
$is_pro = function_exists( 'codersly_is_premium_active' ) ? codersly_is_premium_active() : (bool) get_option( 'codersly_premium_active', false );

if ( $is_pro && $topbar_enabled && ( $variant >= 2 && $variant <= 5 ) ) {
	// Envato-safe: only load CSS (never PHP) from uploads demo storage.
	$upload = wp_upload_dir();
	$u_rel  = 'codersly-shop/demo/codersly-shop/headers/topbar.css';
	$u_path = trailingslashit( $upload['basedir'] ) . $u_rel;
	if ( file_exists( $u_path ) && filesize( $u_path ) > 0 ) {
		// Dashicons are used for the topbar icons.
		wp_enqueue_style( 'dashicons' );
		wp_enqueue_style(
			'codersly-shop-topbar',
			trailingslashit( $upload['baseurl'] ) . $u_rel,
			$style_deps,
			(string) filemtime( $u_path )
		);
	}
}

	// === JS ===
	$js_files = array(
		'assets/js/main.js',
		'assets/js/header.js',
		'assets/js/reviews-limit.js',
	);

	if ( codersly_shop_is_fb_inapp() ) {
		$js_files[] = 'assets/js/fb-inapp-guard.js';
	}
	if ( class_exists( 'WooCommerce' ) ) {
		$js_files[] = 'assets/js/woo-enhancements.js';
	}

	foreach ( $js_files as $rel ) {
		$slug   = sanitize_title( basename( $rel, '.js' ) ); // main, header, woo-enhancements
		$handle = 'codersly-shop-' . $slug;
		$asset_rel = codersly_shop_asset_relative_path( $rel );
		$uri       = get_template_directory_uri() . '/' . ltrim( $asset_rel, '/' );
		$path      = get_template_directory() . '/' . ltrim( $asset_rel, '/' );

		if ( file_exists( $path ) ) {
			wp_enqueue_script(
				$handle,
				$uri,
				array( 'jquery' ),
				codersly_shop_file_version( $asset_rel ),
				true
			);
		}
	}

	/**
	 * Hook for extensions to enqueue after theme assets.
	 */
	do_action( 'codersly_shop/after_enqueue_front' );
}
add_action( 'wp_enqueue_scripts', 'codersly_shop_enqueue_frontend_assets', 20 );

/**
 * Block editor styles.
 */
function codersly_shop_enqueue_editor_assets() {
	$rel  = 'assets/css/main.css';
	$path = get_template_directory() . '/' . ltrim( $rel, '/' );
	if ( file_exists( $path ) ) {
		wp_enqueue_style(
			'codersly-shop-editor-style',
			get_template_directory_uri() . '/' . ltrim( $rel, '/' ),
			array(),
			codersly_shop_file_version( $rel )
		);
	}
}
add_action( 'enqueue_block_editor_assets', 'codersly_shop_enqueue_editor_assets' );

/**
 * Customizer live preview script.
 */
function codersly_shop_enqueue_customizer_assets() {
	$rel  = codersly_shop_asset_relative_path( 'assets/js/customizer.js' );
	$path = get_template_directory() . '/' . ltrim( $rel, '/' );

	if ( file_exists( $path ) ) {
		wp_enqueue_script(
			'codersly-shop-customizer',
			get_template_directory_uri() . '/' . ltrim( $rel, '/' ),
			array( 'customize-preview', 'jquery' ),
			codersly_shop_file_version( $rel ),
			true
		);
	}
}
add_action( 'customize_preview_init', 'codersly_shop_enqueue_customizer_assets' );



/**
 * Add defer to theme frontend scripts for better performance (FB in-app friendly).
 */
function codersly_shop_add_defer_to_scripts( $tag, $handle, $src ) {
	$defer = array(
		'codersly-shop-main',
		'codersly-shop-header',
		'codersly-shop-woo-enhancements',
		'codersly-shop-reviews-limit',
	);
	if ( in_array( $handle, $defer, true ) ) {
		if ( false === strpos( $tag, ' defer' ) ) {
			$tag = str_replace( ' src=', ' defer src=', $tag );
		}
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'codersly_shop_add_defer_to_scripts', 10, 3 );
