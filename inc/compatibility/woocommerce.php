<?php
/**
 * Compatibility: WooCommerce
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keep the Description tab, but avoid repeating its label as an H2 heading.
 * WooCommerce itself renders the tab title, so the additional default heading
 * does not add useful information on single-product pages.
 * The actual product description and any headings inside it remain unchanged.
 */
add_filter( 'woocommerce_product_description_heading', '__return_empty_string' );

/* ----------------------------------------------------
 * Helpers
 * ---------------------------------------------------- */

/** Woo active? */
if ( ! function_exists( 'codersly_is_woo_active' ) ) {
	function codersly_is_woo_active() {
		return class_exists( 'WooCommerce' );
	}
}

/**
 * Pro active? (no conflict with functions.php)
 *
 * Uses:
 * - CODERSLY_SHOP_PRO_ACTIVE (preferred)
 * - or legacy CODERSLY_PRO_ACTIVE (for older premiums)
 * - Filter: codersly_shop/is_pro_active
 */
if ( ! function_exists( 'codersly_pro_is_active' ) ) {
	function codersly_pro_is_active() {
		$base = false;

		if ( defined( 'CODERSLY_SHOP_PRO_ACTIVE' ) && CODERSLY_SHOP_PRO_ACTIVE ) {
			$base = true;
		} elseif ( defined( 'CODERSLY_PRO_ACTIVE' ) && CODERSLY_PRO_ACTIVE ) {
			$base = true;
		}

		return (bool) apply_filters( 'codersly_shop/is_pro_active', $base );
	}
}

/** Allowed download extensions */
if ( ! function_exists( 'codersly_allowed_download_extensions' ) ) {
	function codersly_allowed_download_extensions() {
		return array(
			'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg',
			'pdf', 'zip', 'rar', '7z',
			'mp4', 'mp3', 'mov', 'ogg',
			'ai', 'eps', 'psd',
			'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx',
			'txt', 'csv', 'json', 'xml',
		);
	}
}

/** Small util: does a filename have a real allowed extension? */
if ( ! function_exists( 'codersly_has_extension' ) ) {
	function codersly_has_extension( $filename ) {
		$filename = sanitize_file_name( (string) $filename );
		$ext      = strtolower( (string) pathinfo( $filename, PATHINFO_EXTENSION ) );

		if ( '' === $ext ) {
			return false;
		}

		return in_array( $ext, codersly_allowed_download_extensions(), true );
	}
}

/**
 * Convert a local file path into a public URL when possible.
 *
 * @param string $path Absolute file path.
 * @return string
 */
if ( ! function_exists( 'codersly_shop_local_file_url' ) ) {
	function codersly_shop_local_file_url( $path ) {
		$path = wp_normalize_path( (string) $path );

		if ( '' === $path || ! file_exists( $path ) ) {
			return '';
		}

		$uploads = wp_get_upload_dir();
		if ( ! empty( $uploads['basedir'] ) && ! empty( $uploads['baseurl'] ) ) {
			$basedir = wp_normalize_path( $uploads['basedir'] );
			if ( 0 === strpos( $path, $basedir ) ) {
				$rel = ltrim( substr( $path, strlen( $basedir ) ), '/' );
				return trailingslashit( $uploads['baseurl'] ) . str_replace( '\\', '/', $rel );
			}
		}

		$content_dir = wp_normalize_path( WP_CONTENT_DIR );
		if ( 0 === strpos( $path, $content_dir ) ) {
			$rel = ltrim( substr( $path, strlen( $content_dir ) ), '/' );
			return content_url( $rel );
		}

		return '';
	}
}

/** Small util: map MIME → extension */
if ( ! function_exists( 'codersly_mime_to_ext' ) ) {
	function codersly_mime_to_ext( $mime ) {
		$map = array(
			'application/pdf' => 'pdf',
			'application/zip' => 'zip',
			'application/x-zip-compressed' => 'zip',
			'application/x-rar-compressed' => 'rar',
			'application/vnd.rar' => 'rar',
			'application/x-7z-compressed' => '7z',
			'application/json' => 'json',
			'application/xml' => 'xml',
			'application/msword' => 'doc',
			'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
			'application/vnd.ms-excel' => 'xls',
			'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
			'application/vnd.ms-powerpoint' => 'ppt',
			'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
			'text/plain' => 'txt',
			'text/csv' => 'csv',
			'text/html' => 'html',
			'image/jpeg' => 'jpg',
			'image/jpg' => 'jpg',
			'image/png' => 'png',
			'image/gif' => 'gif',
			'image/webp' => 'webp',
			'image/svg+xml' => 'svg',
			'application/postscript' => 'eps',
			'image/vnd.adobe.photoshop' => 'psd',
			'application/illustrator' => 'ai',
			'audio/mpeg' => 'mp3',
			'audio/mp3' => 'mp3',
			'audio/ogg' => 'ogg',
			'video/mp4' => 'mp4',
			'video/quicktime' => 'mov',
		);

		$mime = strtolower( trim( (string) $mime ) );

		return isset( $map[ $mime ] ) ? $map[ $mime ] : '';
	}
}

/** Small util: get extension from path/url */
if ( ! function_exists( 'codersly_extension_from_path' ) ) {
	function codersly_extension_from_path( $path ) {
		$path = (string) $path;
		$ext  = strtolower( (string) pathinfo( $path, PATHINFO_EXTENSION ) );

		if ( ! $ext ) {
			return '';
		}

		return in_array( $ext, codersly_allowed_download_extensions(), true ) ? $ext : '';
	}
}

/** Normalize filename and ensure correct extension from file path / mime */
if ( ! function_exists( 'codersly_ensure_filename_extension' ) ) {
	function codersly_ensure_filename_extension( $filename, $file_path = '', $mime = '' ) {
		$filename  = sanitize_file_name( (string) $filename );
		$file_path = (string) $file_path;
		$mime      = strtolower( trim( (string) $mime ) );

		if ( '' === $filename ) {
			$filename = 'download';
		}

		$current_ext = strtolower( (string) pathinfo( $filename, PATHINFO_EXTENSION ) );
		$real_ext    = '';

		// Prefer real file path/url extension.
		if ( $file_path ) {
			$real_ext = codersly_extension_from_path( $file_path );
		}

		// Fallback to MIME.
		if ( ! $real_ext && $mime ) {
			$real_ext = codersly_mime_to_ext( $mime );
		}

		if ( ! $real_ext ) {
			return $filename;
		}

		if ( $current_ext && $current_ext === $real_ext ) {
			return $filename;
		}

		$base = $filename;

		// Remove current suffix if any.
		if ( $current_ext ) {
			$base = preg_replace( '/\.' . preg_quote( $current_ext, '/' ) . '$/i', '', $base );
		}

		$base = rtrim( (string) $base, '.-_' );

		if ( '' === $base ) {
			$base = 'download';
		}

		return $base . '.' . $real_ext;
	}
}

/** Small util: check if an IP is publicly routable (not private/reserved). */
if ( ! function_exists( 'codersly_is_public_ip' ) ) {
	function codersly_is_public_ip( $ip ) {
		if ( ! is_string( $ip ) || '' === $ip ) {
			return false;
		}

		return (bool) filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE );
	}
}

/**
 * Small util: validate a remote URL to reduce SSRF risk.
 *
 * - only http/https
 * - blocks credentials in URL
 * - blocks localhost/private/reserved IPs (best-effort)
 */
if ( ! function_exists( 'codersly_is_safe_remote_url' ) ) {
	function codersly_is_safe_remote_url( $url ) {
		if ( ! is_string( $url ) || '' === $url ) {
			return false;
		}

		if ( function_exists( 'wp_http_validate_url' ) && ! wp_http_validate_url( $url ) ) {
			return false;
		}

		$p = wp_parse_url( $url );
		if ( empty( $p['scheme'] ) || empty( $p['host'] ) ) {
			return false;
		}

		$scheme = strtolower( $p['scheme'] );
		if ( 'http' !== $scheme && 'https' !== $scheme ) {
			return false;
		}

		if ( ! empty( $p['user'] ) || ! empty( $p['pass'] ) ) {
			return false;
		}

		$host = strtolower( $p['host'] );

		if ( 'localhost' === $host || '.local' === substr( $host, -6 ) || '.internal' === substr( $host, -9 ) ) {
			return false;
		}

		if ( filter_var( $host, FILTER_VALIDATE_IP ) ) {
			return codersly_is_public_ip( $host );
		}

		$resolved = gethostbyname( $host );
		if ( is_string( $resolved ) && $resolved !== $host ) {
			if ( ! codersly_is_public_ip( $resolved ) ) {
				return false;
			}
		}

		return true;
	}
}

/** Parse filename from Content-Disposition: attachment; filename="file.ext" */
if ( ! function_exists( 'codersly_filename_from_cd' ) ) {
	function codersly_filename_from_cd( $cd ) {
		if ( ! is_string( $cd ) || '' === $cd ) {
			return '';
		}

		if ( preg_match( '/filename\*\s*=\s*(?:UTF-8\'\')?([^;\r\n]+)/i', $cd, $m ) ) {
			$name = trim( $m[1], " \t\"'" );
			$name = rawurldecode( $name );
			return sanitize_file_name( $name );
		}

		if ( preg_match( '/filename\s*=\s*("?)([^";\r\n]+)\1/i', $cd, $m ) ) {
			return sanitize_file_name( $m[2] );
		}

		return '';
	}
}

/* ----------------------------------------------------
 * 1) Woo supports, sizes, grid
 * ---------------------------------------------------- */
if ( ! function_exists( 'codersly_shop_setup' ) ) {
	function codersly_shop_setup() {
		if ( ! codersly_is_woo_active() ) {
			return;
		}

		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );

		add_theme_support(
			'woocommerce',
			array(
				'thumbnail_image_width' => 540,
				'single_image_width'    => 720,
				'product_grid'          => array(
					'default_rows'    => 3,
					'min_rows'        => 1,
					'max_rows'        => 6,
					'default_columns' => 3,
					'min_columns'     => 2,
					'max_columns'     => 5,
				),
			)
		);
	}
	add_action( 'after_setup_theme', 'codersly_shop_setup' );
}

/* ----------------------------------------------------
 * Single-product image quality and hover zoom (theme-owned).
 * WooCommerce's gallery thumbnails are handled separately by the add-on.
 * ---------------------------------------------------- */
if ( ! function_exists( 'codersly_shop_full_product_gallery_image' ) ) {
	/** Request the uploaded original for the main single-product gallery image. */
	function codersly_shop_full_product_gallery_image( $size ) {
		return function_exists( 'is_product' ) && is_product() ? 'full' : $size;
	}
	add_filter( 'woocommerce_gallery_image_size', 'codersly_shop_full_product_gallery_image', 25 );
}

if ( ! function_exists( 'codersly_shop_use_theme_hover_zoom' ) ) {
	/** Avoid duplicate zoom overlays: the theme provides its own hover effect. */
	function codersly_shop_use_theme_hover_zoom() {
		if ( function_exists( 'is_product' ) && is_product() ) {
			remove_theme_support( 'wc-product-gallery-zoom' );
		}
	}
	add_action( 'wp', 'codersly_shop_use_theme_hover_zoom', 30 );
}

/* ----------------------------------------------------
 * 2) Replace wrappers + remove default sidebar
 * ---------------------------------------------------- */
if ( ! function_exists( 'codersly_wc_remove_default_wrappers' ) ) {
	function codersly_wc_remove_default_wrappers() {
		if ( ! codersly_is_woo_active() ) {
			return;
		}

		remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
		remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
		remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	}

	// This compatibility file is loaded on init, so after_setup_theme has already fired.
	// Remove WooCommerce default wrappers immediately and again on wp for plugin/theme safety.
	codersly_wc_remove_default_wrappers();
	add_action( 'wp', 'codersly_wc_remove_default_wrappers', 1 );

	function codersly_wc_wrapper_start() {
		$container_classes = array( 'container', 'codersly-woo-container' );
		$main_classes      = array( 'site-main', 'section', 'codersly-woo-main' );

		if ( function_exists( 'is_product' ) && is_product() ) {
			$container_classes[] = 'codersly-single-product-container';
			$main_classes[]      = 'codersly-single-product-main';
		}

		echo '<main id="primary" class="' . esc_attr( implode( ' ', $main_classes ) ) . '"><div class="' . esc_attr( implode( ' ', $container_classes ) ) . '">';
	}

	function codersly_wc_wrapper_end() {
		echo '</div></main>';
	}

	add_action( 'woocommerce_before_main_content', 'codersly_wc_wrapper_start', 10 );
	add_action( 'woocommerce_after_main_content', 'codersly_wc_wrapper_end', 10 );
}


/* ----------------------------------------------------
 * 2b) Force no sidebar on single product
 * ---------------------------------------------------- */
if ( ! function_exists( 'codersly_single_product_no_sidebar' ) ) {
	function codersly_single_product_no_sidebar() {
		if ( ! codersly_is_woo_active() || ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}

		remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	}
	add_action( 'wp', 'codersly_single_product_no_sidebar', 20 );
}

/* ----------------------------------------------------
 * 3) Shop grid: minimal inline CSS
 * ---------------------------------------------------- */
if ( ! function_exists( 'codersly_shop_shop_inline_css' ) ) {
	function codersly_shop_shop_inline_css() {
		if ( ! codersly_is_woo_active() ) {
			return;
		}

		$css = <<<CSS
.woocommerce ul.products,
.woocommerce-page ul.products {
	display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
	gap:24px; margin-top:16px; padding:0; list-style:none;
}
.woocommerce ul.products li.product {
	display:flex; flex-direction:column; border:1px solid #eef2f7; border-radius:10px; padding:12px; background:#fff;
}
.woocommerce ul.products li.product .woocommerce-LoopProduct-link { position:relative; display:block; border-radius:8px; overflow:hidden; background:#f8fafc; }
.woocommerce ul.products li.product .woocommerce-LoopProduct-link img { width:100%; height:200px; object-fit:cover; display:block; }
.woocommerce ul.products li.product .button { margin-top:auto; width:100%; border-radius:8px; text-align:center; }
.woocommerce span.onsale { top:10px; left:10px; right:auto; transform:none; border-radius:999px; padding:6px 10px; line-height:1; }
.woocommerce .woocommerce-ordering select { max-width:260px; height:40px; }
@media (max-width:768px){
	.woocommerce ul.products, .woocommerce-page ul.products { gap:16px; }
	.woocommerce .woocommerce-ordering select { max-width:100%; }
}
CSS;

		wp_register_style( 'codersly-shop-inline', false, array(), null );
		wp_enqueue_style( 'codersly-shop-inline' );
		wp_add_inline_style( 'codersly-shop-inline', $css );
	}
	add_action( 'wp_enqueue_scripts', 'codersly_shop_shop_inline_css', 21 );
}

/* ----------------------------------------------------
 * 4) Mini-cart count fragment
 * ---------------------------------------------------- */
if ( ! function_exists( 'codersly_shop_cart_count_fragment' ) ) {
	function codersly_shop_cart_count_fragment( $fragments ) {
		if ( ! codersly_is_woo_active() ) {
			return $fragments;
		}

		$count = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;

		ob_start();

		echo '<span class="bt-cart-count" data-bt-cart-count data-count="' . esc_attr( $count ) . '" aria-hidden="true">'
			. ( $count > 0 ? esc_html( number_format_i18n( $count ) ) : '' )
			. '</span>';

		$fragments['span.bt-cart-count[data-bt-cart-count]'] = ob_get_clean();

		return $fragments;
	}
	add_filter( 'woocommerce_add_to_cart_fragments', 'codersly_shop_cart_count_fragment' );
}

/* ----------------------------------------------------
 * 5) Loop grid config
 * ---------------------------------------------------- */
add_filter(
	'loop_shop_columns',
	function () {
		return 4;
	}
);

add_filter(
	'loop_shop_per_page',
	function ( $cols ) {
		return 16;
	},
	20
);

/* ----------------------------------------------------
 * 6) BUY NOW → checkout redirect
 * ---------------------------------------------------- */
if ( ! function_exists( 'codersly_buy_now_redirect_to_checkout' ) ) {
	function codersly_buy_now_redirect_to_checkout() {
		if ( ! codersly_is_woo_active() || is_admin() ) {
			return;
		}

		if ( isset( $_GET['buy-now'] ) && '1' === $_GET['buy-now'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$checkout = function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/' );
			wp_safe_redirect( $checkout );
			exit;
		}
	}
	add_action( 'template_redirect', 'codersly_buy_now_redirect_to_checkout', 9 );
}

/* ----------------------------------------------------
 * 7) Single product: Buy Now beside Add to Cart (non-free)
 * ---------------------------------------------------- */
if ( ! function_exists( 'codersly_print_buy_now_button' ) ) {
	function codersly_print_buy_now_button() {
		if ( ! codersly_is_woo_active() || ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}

		if ( ! (bool) get_theme_mod( 'codersly_shop_show_buy_now_single', true ) ) {
			return;
		}

		$product = wc_get_product( get_queried_object_id() );
		if ( ! $product || ! $product->is_purchasable() ) {
			return;
		}

		$price = (float) $product->get_price();
		if ( $price <= 0 ) {
			return;
		}

		printf(
			'<button type="button" class="button bt-buy-now-single" data-bt-buy-now="1">%s</button>',
			esc_html__( 'Buy Now', 'codersly-shop' )
		);
	}
	add_action( 'woocommerce_after_add_to_cart_button', 'codersly_print_buy_now_button', 10 );
}

if ( ! function_exists( 'codersly_buy_now_post_redirect' ) ) {
	function codersly_buy_now_post_redirect( $url ) {
		if ( isset( $_REQUEST['codersly_buy_now'] ) && '1' === (string) wp_unslash( $_REQUEST['codersly_buy_now'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return wc_get_checkout_url();
		}

		return $url;
	}
	add_filter( 'woocommerce_add_to_cart_redirect', 'codersly_buy_now_post_redirect', 999 );
}

add_action(
	'wp_footer',
	function () {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}
		?>
		<script>
		(function () {
			'use strict';

			document.addEventListener('click', function (event) {
				const buyButton = event.target.closest('.bt-buy-now-single');
				if (!buyButton) {
					return;
				}

				const form = buyButton.closest('form.cart');
				if (!form) {
					return;
				}

				const variationField = form.querySelector('input[name="variation_id"]');
				if (variationField && parseInt(variationField.value, 10) <= 0) {
					event.preventDefault();
					const addButton = form.querySelector('.single_add_to_cart_button');
					if (addButton) {
						addButton.click();
					}
					return;
				}

				event.preventDefault();

				let intent = form.querySelector('input[name="codersly_buy_now"]');
				if (!intent) {
					intent = document.createElement('input');
					intent.type = 'hidden';
					intent.name = 'codersly_buy_now';
					form.appendChild(intent);
				}
				intent.value = '1';

				const addButton = form.querySelector('.single_add_to_cart_button');
				if (addButton && typeof form.requestSubmit === 'function') {
					form.requestSubmit(addButton);
				} else if (addButton) {
					addButton.click();
				} else {
					form.submit();
				}
			}, false);
		}());
		</script>
		<?php
	},
	98
);



/* ----------------------------------------------------
 * 7A) Prevent duplicate cart lines for the same product/variation
 * ---------------------------------------------------- */
if ( ! function_exists( 'cs_product_is_already_in_cart' ) ) {
	function cs_product_is_already_in_cart( $product_id, $variation_id = 0 ) {
		if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
			return false;
		}

		$product_id   = absint( $product_id );
		$variation_id = absint( $variation_id );
		$product      = wc_get_product( $product_id );

		if ( $product && $product->is_type( 'variation' ) ) {
			$variation_id = $product_id;
			$product_id   = $product->get_parent_id();
		}

		foreach ( WC()->cart->get_cart() as $cart_item ) {
			$cart_product_id   = isset( $cart_item['product_id'] ) ? absint( $cart_item['product_id'] ) : 0;
			$cart_variation_id = isset( $cart_item['variation_id'] ) ? absint( $cart_item['variation_id'] ) : 0;

			if ( $variation_id > 0 ) {
				if ( $cart_product_id === $product_id && $cart_variation_id === $variation_id ) {
					return true;
				}
				continue;
			}

			if ( $cart_product_id === $product_id && 0 === $cart_variation_id ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'cs_duplicate_product_go_to_checkout' ) ) {
	function cs_duplicate_product_go_to_checkout( $passed, $product_id, $quantity, $variation_id = 0, $variations = array(), $cart_item_data = array() ) {
		if ( ! $passed ) {
			return false;
		}

		if ( ! cs_product_is_already_in_cart( $product_id, $variation_id ) ) {
			return $passed;
		}

		$GLOBALS['cs_duplicate_product_checkout'] = true;

		$is_ajax = wp_doing_ajax() || ( defined( 'WC_DOING_AJAX' ) && WC_DOING_AJAX );
		$is_rest = defined( 'REST_REQUEST' ) && REST_REQUEST;

		if ( ! $is_ajax && ! $is_rest && ! headers_sent() ) {
			wp_safe_redirect( wc_get_checkout_url() );
			exit;
		}

		return false;
	}
}
add_filter( 'woocommerce_add_to_cart_validation', 'cs_duplicate_product_go_to_checkout', 999, 6 );

add_filter(
	'woocommerce_cart_redirect_after_error',
	function ( $url, $product_id ) {
		if ( ! empty( $GLOBALS['cs_duplicate_product_checkout'] ) ) {
			return wc_get_checkout_url();
		}
		return $url;
	},
	999,
	2
);

add_action(
	'wp_footer',
	function () {
		if ( is_admin() || ! function_exists( 'WC' ) || ! WC()->cart ) {
			return;
		}

		$cart_products = array();

		foreach ( WC()->cart->get_cart() as $cart_item ) {
			$product_id   = isset( $cart_item['product_id'] ) ? absint( $cart_item['product_id'] ) : 0;
			$variation_id = isset( $cart_item['variation_id'] ) ? absint( $cart_item['variation_id'] ) : 0;

			if ( $variation_id > 0 ) {
				$cart_products[ 'v:' . $variation_id ] = true;
				$cart_products[ 'p:' . $variation_id ] = true;
			} elseif ( $product_id > 0 ) {
				$cart_products[ 'p:' . $product_id ] = true;
			}
		}
		?>
		<script>
		(function () {
			'use strict';

			const checkoutUrl = <?php echo wp_json_encode( wc_get_checkout_url() ); ?>;
			const cartProducts = new Set(Object.keys(<?php echo wp_json_encode( $cart_products ); ?>));
			let pendingIdentity = '';

			const buttonSelector = [
				'a.add_to_cart_button',
				'button.single_add_to_cart_button',
				'button[name="add-to-cart"]',
				'a[href*="add-to-cart="]',
				'.buy_now_button',
				'.buy-now-button',
				'.wc-buy-now-btn',
				'.buy-now',
				'.bt-buy-now',
				'.bt-buy-now-single',
				'[name="buy-now"]',
				'[name="buy_now"]'
			].join(',');

			function positiveInteger(value) {
				const number = parseInt(value, 10);
				return (Number.isInteger(number) && number > 0) ? number : 0;
			}

			function getIdentity(button) {
				const form = button.closest('form.cart, form');

				if (form) {
					const variationField = form.querySelector('input[name="variation_id"]');
					const variationId = variationField ? positiveInteger(variationField.value) : 0;

					if (variationId) {
						return 'v:' + variationId;
					}

					const productField = form.querySelector('[name="add-to-cart"]');
					const formProductId = productField ? positiveInteger(productField.value) : 0;

					if (formProductId) {
						return 'p:' + formProductId;
					}
				}

				const dataProductId = positiveInteger(button.getAttribute('data-product_id'));
				if (dataProductId) {
					return 'p:' + dataProductId;
				}

				const href = button.getAttribute('href');
				if (href) {
					try {
						const url = new URL(href, window.location.href);
						const variationId = positiveInteger(url.searchParams.get('variation_id'));
						const productId = positiveInteger(url.searchParams.get('add-to-cart'));

						if (variationId) {
							return 'v:' + variationId;
						}
						if (productId) {
							return 'p:' + productId;
						}
					} catch (error) {
						return '';
					}
				}

				return '';
			}

			document.addEventListener(
				'click',
				function (event) {
					const button = event.target.closest(buttonSelector);
					if (!button) {
						return;
					}

					const identity = getIdentity(button);
					if (!identity) {
						return;
					}

					if (!cartProducts.has(identity)) {
						pendingIdentity = identity;
						return;
					}

					event.preventDefault();
					event.stopPropagation();
					event.stopImmediatePropagation();
					if (window.CoderslyBtnLoading) {
						window.CoderslyBtnLoading.start(button, 30000);
					}
					window.location.href = checkoutUrl;
				},
				true
			);

			function markPendingProductAsAdded() {
				if (pendingIdentity) {
					cartProducts.add(pendingIdentity);
					pendingIdentity = '';
				}
			}

			document.body.addEventListener('wc-blocks_added_to_cart', markPendingProductAsAdded);

			if (window.jQuery) {
				window.jQuery(document.body).on('added_to_cart', function (event, fragments, cartHash, button) {
					if (button && button.length) {
						const identity = getIdentity(button.get(0));
						if (identity) {
							cartProducts.add(identity);
						}
					}
					markPendingProductAsAdded();
				});
			}
		}());
		</script>
		<?php
	},
	99
);

/** Tiny critical style */
if ( ! function_exists( 'codersly_single_btns_critical_css' ) ) {
	function codersly_single_btns_critical_css() {
		if ( ! codersly_is_woo_active() || ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}

		$css = <<<CSS
.single-product form.cart .single_add_to_cart_button.button,
.single-product form.cart .single_add_to_cart_button.button.alt{
	background: var(--bt-color-add-to-cart, #006a4e);
	border-color: var(--bt-color-add-to-cart, #006a4e);
	color:#fff; border:none; height:42px; line-height:42px;
	padding:0 16px; border-radius:8px; font-weight:600; font-size:15px;
}
.single-product .bt-buy-now-single{
	background: var(--bt-color-buy-now, var(--bt-color-accent, #006a4e));
	border-color: var(--bt-color-buy-now, var(--bt-color-accent, #006a4e));
	color:#fff; border:none; height:42px; line-height:42px;
	padding:0 16px; border-radius:8px; font-weight:600; font-size:15px;
}
.single-product .bt-buy-now-single{ margin-left:10px; }
.single-product form.cart .single_add_to_cart_button.button:hover,
.single-product .bt-buy-now-single:hover{ filter: brightness(.92); }
@media (max-width:640px){
	.single-product form.cart .single_add_to_cart_button.button,
	.single-product .bt-buy-now-single { height:40px; font-size:14px; }
}
CSS;

		wp_register_style( 'codersly-wc-critical-single', false, array( 'woocommerce-general' ), null );
		wp_enqueue_style( 'codersly-wc-critical-single' );
		wp_add_inline_style( 'codersly-wc-critical-single', $css );
	}
	add_action( 'wp_enqueue_scripts', 'codersly_single_btns_critical_css', 6 );
}

/* ----------------------------------------------------
 * 8) SINGLE FREE PRODUCT (Pro only)
 * ---------------------------------------------------- */

/** Setup free-mode on single product */
if ( ! function_exists( 'codersly_single_free_mode_setup' ) ) {
	function codersly_single_free_mode_setup() {
		if ( ! codersly_is_woo_active() || ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}

		$product = wc_get_product( get_queried_object_id() );
		if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
			return;
		}

		$price = (float) $product->get_price();

		$is_free_price = ( $price <= 0 );
		$is_free_cat   = has_term( array( 'free-download', 'free-downloads', 'free' ), 'product_cat', $product->get_id() )
			|| has_term( array( 'Free Download', 'Free Downloads' ), 'product_cat', $product->get_id() );

		$is_free = ( $is_free_price || $is_free_cat );

		if ( ! $is_free ) {
			return;
		}

		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
		remove_action( 'woocommerce_after_add_to_cart_button', 'codersly_print_buy_now_button', 10 );

		add_action( 'woocommerce_single_product_summary', 'codersly_render_free_download_buttons', 31 );
	}
	add_action( 'wp', 'codersly_single_free_mode_setup', 9 );
}

/** Render Download Now + Related Products */
if ( ! function_exists( 'codersly_render_free_download_buttons' ) ) {
	function codersly_render_free_download_buttons() {
		$product = wc_get_product( get_queried_object_id() );
		if ( ! $product ) {
			return;
		}

		$dl_url = add_query_arg(
			array(
				'bt-free-download' => $product->get_id(),
				'_bt'              => wp_create_nonce( 'bt_free_dl_' . $product->get_id() ),
			),
			home_url( '/' )
		);

		$related_url = '#bt-related-products';
		$terms       = get_the_terms( $product->get_id(), 'product_cat' );

		if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
			usort(
				$terms,
				static function ( $a, $b ) {
					return (int) $a->parent <=> (int) $b->parent;
				}
			);

			$primary_term = $terms[0];
			$term_link    = get_term_link( $primary_term, 'product_cat' );

			if ( ! is_wp_error( $term_link ) && ! empty( $term_link ) ) {
				$related_url = $term_link;
			}
		}

		echo '<div class="bt-free-buttons-wrap" style="display:flex;gap:10px;flex-wrap:wrap;margin-top:12px;">';

		printf(
			'<a class="button bt-free-download-single" href="%1$s" rel="nofollow">%2$s</a>',
			esc_url( $dl_url ),
			esc_html__( 'Download Now', 'codersly-shop' )
		);

		printf(
			'<a class="button bt-related-products" href="%1$s">%2$s</a>',
			esc_url( $related_url ),
			esc_html__( 'Related Products', 'codersly-shop' )
		);

		echo '</div>';
	}
}

/** Anchor for "Related Products" button scroll */
if ( ! function_exists( 'codersly_related_products_anchor' ) ) {
	function codersly_related_products_anchor() {
		if ( function_exists( 'is_product' ) && is_product() ) {
			echo '<div id="bt-related-products"></div>';
		}
	}
	add_action( 'woocommerce_after_single_product_summary', 'codersly_related_products_anchor', 19 );
}

/** Shop page filter ?bt-cat=slug */
if ( ! function_exists( 'codersly_shop_filter_by_bt_cat' ) ) {
	function codersly_shop_filter_by_bt_cat( $q ) {
		if ( is_admin() || ! $q->is_main_query() ) {
			return;
		}

		if ( function_exists( 'is_shop' ) && is_shop() && ! empty( $_GET['bt-cat'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$q->set( 'product_cat', sanitize_title( wp_unslash( $_GET['bt-cat'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}
	}
	add_action( 'pre_get_posts', 'codersly_shop_filter_by_bt_cat' );
}

/* ---------------- Force download core (with correct extension) ------------- */

/**
 * Force download a URL, preserving filename + extension when possible.
 *
 * @param string $url            Download URL.
 * @param string $suggested_name Preferred filename from product setting.
 * @return void
 */
if ( ! function_exists( 'codersly_force_download_url' ) ) {
	function codersly_force_download_url( $url, $suggested_name = '' ) {
		if ( headers_sent() ) {
			wp_safe_redirect( $url );
			exit;
		}

		$url      = (string) $url;
		$parsed   = wp_parse_url( $url );
		$home_url = home_url( '/' );
		$home     = wp_parse_url( $home_url );

		$filename = $suggested_name ?: ( isset( $parsed['path'] ) ? basename( $parsed['path'] ) : '' );
		$filename = sanitize_file_name( $filename );

		$is_local = ( isset( $parsed['host'], $home['host'] ) && $parsed['host'] === $home['host'] );

		// ---------- LOCAL FILE ----------
		if ( $is_local ) {
			$base = trailingslashit( $home_url );
			$rel  = ltrim( str_replace( $base, '', $url ), '/' );
			$path = wp_normalize_path( ABSPATH . $rel );
			$real = realpath( $path );

			$uploads = function_exists( 'wp_upload_dir' ) ? wp_upload_dir() : array( 'basedir' => '' );
			$roots   = array_filter(
				array(
					$uploads && ! empty( $uploads['basedir'] ) ? realpath( (string) $uploads['basedir'] ) : false,
					defined( 'WP_CONTENT_DIR' ) ? realpath( WP_CONTENT_DIR ) : false,
				)
			);

			$roots = apply_filters( 'codersly_shop_allowed_download_roots', $roots, $url );

			$is_allowed = false;
			if ( $real ) {
				foreach ( (array) $roots as $rroot ) {
					$rroot = $rroot ? wp_normalize_path( (string) $rroot ) : '';
					if ( $rroot && 0 === strpos( wp_normalize_path( $real ), trailingslashit( $rroot ) ) ) {
						$is_allowed = true;
						break;
					}
				}
			}

			if ( $real && $is_allowed && file_exists( $real ) && is_file( $real ) && is_readable( $real ) ) {
				if ( ! $filename ) {
					$filename = basename( $real );
				}

				$ctype = '';
				if ( function_exists( 'finfo_open' ) ) {
					$finfo = finfo_open( FILEINFO_MIME_TYPE );
					if ( $finfo ) {
						$ctype = finfo_file( $finfo, $real );
						finfo_close( $finfo );
					}
				}

				if ( ! $ctype ) {
					$ft = wp_check_filetype( $real );
					if ( ! empty( $ft['type'] ) ) {
						$ctype = $ft['type'];
					}
				}

				if ( ! $ctype ) {
					$ctype = 'application/octet-stream';
				}

				$filename = codersly_ensure_filename_extension( $filename, $real, $ctype );

				if ( ob_get_length() ) {
					@ob_end_clean();
				}

				$file_size = (int) filesize( $real );
				$file_data = file_get_contents( $real ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

				if ( false === $file_data ) {
					wp_die( esc_html__( 'Unable to download file.', 'codersly-shop' ) );
				}

				if ( ! headers_sent() ) {
					nocache_headers();
					header( 'Content-Description: File Transfer' );
					header( 'Content-Type: ' . $ctype );
					header( 'Content-Disposition: attachment; filename="' . basename( $filename ) . '"' );
					header( 'Content-Transfer-Encoding: binary' );
					header( 'Content-Length: ' . $file_size );
					header( 'Expires: 0' );
					header( 'Cache-Control: must-revalidate, post-check=0, pre-check=0' );
					header( 'Pragma: public' );
				}

				echo $file_data;
				exit;
			}
		}

		// ---------- REMOTE FILE ----------
		if ( ! codersly_is_safe_remote_url( $url ) ) {
			wp_die( esc_html__( 'Invalid download URL.', 'codersly-shop' ) );
		}

		$max_bytes = (int) apply_filters( 'codersly_shop_max_download_bytes', 50 * 1024 * 1024, $url );

		$remote_filename = '';
		$remote_ctype    = '';

		$head = wp_remote_head(
			$url,
			array(
				'timeout'            => 15,
				'redirection'        => 3,
				'reject_unsafe_urls' => true,
				'sslverify'          => true,
			)
		);

		if ( ! is_wp_error( $head ) ) {
			$headers = wp_remote_retrieve_headers( $head );

			if ( $headers ) {
				$cl = isset( $headers['content-length'] ) ? (int) $headers['content-length'] : 0;
				if ( $cl > 0 && $max_bytes > 0 && $cl > $max_bytes ) {
					wp_die( esc_html__( 'File is too large to download.', 'codersly-shop' ) );
				}

				$cd = isset( $headers['content-disposition'] ) ? $headers['content-disposition'] : '';
				if ( is_array( $cd ) ) {
					$cd = implode( '; ', $cd );
				}

				$remote_filename = codersly_filename_from_cd( $cd );
				$remote_ctype    = isset( $headers['content-type'] )
					? ( is_array( $headers['content-type'] ) ? reset( $headers['content-type'] ) : $headers['content-type'] )
					: '';
			}
		}

		if ( $remote_filename ) {
			$filename = $remote_filename;
		} elseif ( ! $filename ) {
			$filename = 'download';
		}

		$remote_path = isset( $parsed['path'] ) ? $parsed['path'] : '';
		$filename    = codersly_ensure_filename_extension( $filename, $remote_path, $remote_ctype );

		// Remote files are redirected. Their server controls final download headers.
		wp_safe_redirect( $url );
		exit;
	}
}

/** Handle Download Now: ?bt-free-download=ID&_bt=nonce */
if ( ! function_exists( 'codersly_handle_free_download' ) ) {
	function codersly_handle_free_download() {
		if ( empty( $_GET['bt-free-download'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		$product_id = absint( $_GET['bt-free-download'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$nonce      = isset( $_GET['_bt'] ) ? sanitize_text_field( wp_unslash( $_GET['_bt'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( ! wp_verify_nonce( $nonce, 'bt_free_dl_' . $product_id ) ) {
			wp_die( esc_html__( 'Invalid download link.', 'codersly-shop' ) );
		}

		if ( ! function_exists( 'wc_get_product' ) ) {
			wp_safe_redirect( home_url( '/' ) );
			exit;
		}

		$product = wc_get_product( $product_id );
		if ( ! $product ) {
			wp_safe_redirect( home_url( '/' ) );
			exit;
		}

		$price = (float) $product->get_price();
		if ( $price > 0 ) {
			wp_safe_redirect( get_permalink( $product_id ) );
			exit;
		}

		$download_url = '';
		$filename     = sanitize_title( get_the_title( $product_id ) );

		if ( $product->is_downloadable() ) {
			$files = $product->get_downloads();
			if ( ! empty( $files ) ) {
				$first = reset( $files );

				if ( is_object( $first ) && method_exists( $first, 'get_file' ) ) {
					$download_url = $first->get_file();
				} elseif ( is_array( $first ) && ! empty( $first['file'] ) ) {
					$download_url = $first['file'];
				}

				if ( is_object( $first ) && method_exists( $first, 'get_name' ) && $first->get_name() ) {
					$filename = sanitize_file_name( $first->get_name() );
				}
			}
		}

		$download_url = apply_filters( 'codersly/free_download_url', $download_url, $product );

		if ( $download_url ) {
			$url_path = wp_parse_url( $download_url, PHP_URL_PATH );
			$filename = codersly_ensure_filename_extension( $filename, (string) $url_path, '' );
			codersly_force_download_url( $download_url, $filename );
		}

		wp_safe_redirect( get_permalink( $product_id ) );
		exit;
	}
	add_action( 'template_redirect', 'codersly_handle_free_download', 5 );
}

// === Free buttons: size & spacing (single product) ===
if ( ! function_exists( 'codersly_free_buttons_css' ) ) {
	function codersly_free_buttons_css() {
		if ( ! codersly_is_woo_active() || ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}

		$css = <<<CSS
.bt-free-buttons-wrap{
	display:flex; align-items:center; justify-content:flex-start;
	gap:12px; flex-wrap:wrap; margin-top:14px;
}
.bt-free-buttons-wrap .button{
	min-width: 180px;
	height: 44px;
	padding: 0 18px;
	border-radius: 8px;
	font-weight: 600;
	font-size: 15px;
	line-height: 44px;
}
@media (max-width:640px){
	.bt-free-buttons-wrap .button{
		min-width: 150px;
		height: 40px; line-height: 40px; font-size: 14px;
	}
}
CSS;

		wp_register_style( 'codersly-wc-freebtns', false, array(), null );
		wp_enqueue_style( 'codersly-wc-freebtns' );
		wp_add_inline_style( 'codersly-wc-freebtns', $css );
	}
	add_action( 'wp_enqueue_scripts', 'codersly_free_buttons_css', 11 );
}

/** Related products: latest 6 from the current product category only. */
add_filter( 'woocommerce_product_related_posts_relate_by_category', '__return_true' );
add_filter( 'woocommerce_product_related_posts_relate_by_tag', '__return_false' );

if ( ! function_exists( 'codersly_related_products_query' ) ) {
	function codersly_related_products_query( $related_posts, $product_id, $args ) {
		$terms = get_the_terms( $product_id, 'product_cat' );

		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return $related_posts;
		}

		usort(
			$terms,
			static function ( $a, $b ) {
				if ( (int) $a->parent === (int) $b->parent ) {
					return (int) $a->term_id <=> (int) $b->term_id;
				}

				return (int) $a->parent <=> (int) $b->parent;
			}
		);

		$term_ids = array( absint( $terms[0]->term_id ) );

		$limit = isset( $args['posts_per_page'] ) ? absint( $args['posts_per_page'] ) : 6;
		if ( $limit < 1 ) {
			$limit = 6;
		}

		$query = new WP_Query(
			array(
				'post_type'              => 'product',
				'post_status'            => 'publish',
				'posts_per_page'         => $limit,
				'post__not_in'           => array( absint( $product_id ) ),
				'orderby'                => 'date',
				'order'                  => 'DESC',
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'ignore_sticky_posts'    => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
				'tax_query'              => array(
					array(
						'taxonomy'         => 'product_cat',
						'field'            => 'term_id',
						'terms'            => array_map( 'absint', $term_ids ),
						'operator'         => 'IN',
						'include_children' => true,
					),
				),
			)
		);

		if ( empty( $query->posts ) ) {
			return array();
		}

		return array_values( array_unique( array_map( 'absint', $query->posts ) ) );
	}
	add_filter( 'woocommerce_related_products', 'codersly_related_products_query', 20, 3 );
}

if ( ! function_exists( 'codersly_related_products_args' ) ) {
	function codersly_related_products_args( $args ) {
		$args['posts_per_page'] = 6;
		$args['columns']        = 6;
		return $args;
	}
	add_filter( 'woocommerce_output_related_products_args', 'codersly_related_products_args' );
}