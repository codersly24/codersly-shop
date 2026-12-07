<?php
/**
 * Theme Hooks (Actions/Filters)
 * File: inc/hooks.php
 *
 * Central place to attach Codersly Shop–specific actions/filters
 * and provide safe defaults. Keep every callback dependency-safe.
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * -------------------------------------------------------------------------
 * 1) Document / Excerpt / Menu micro-tweaks
 * -------------------------------------------------------------------------
 */

/** Change the document title separator to an en dash. */
function codersly_shop_title_separator( $sep ) {
	return '–';
}
add_filter( 'document_title_separator', 'codersly_shop_title_separator' );

/** Tidy excerpt length on archives/search (frontend only). */
function codersly_shop_excerpt_length( $length ) {
	if ( is_admin() ) {
		return $length;
	}
	return 24;
}
add_filter( 'excerpt_length', 'codersly_shop_excerpt_length' );

/** Add aria-current to current menu item links for accessibility. */
function codersly_shop_menu_link_aria_current( $atts, $item, $args, $depth ) {
	if ( ! empty( $item->current ) ) {
		$atts['aria-current'] = 'page';
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'codersly_shop_menu_link_aria_current', 10, 4 );

/** Ensure wp_nav_menu gets a sensible fallback menu class. */
function codersly_shop_nav_menu_args( $args ) {
	if ( empty( $args['menu_class'] ) ) {
		$args['menu_class'] = 'menu';
	}
	return $args;
}
add_filter( 'wp_nav_menu_args', 'codersly_shop_nav_menu_args' );

/**
 * -------------------------------------------------------------------------
 * 2) Header / Footer hook points (no-op defaults to keep hook map visible)
 * -------------------------------------------------------------------------
 */

/**
 * All custom hooks now follow the `codersly_shop/...` namespace.
 */

function codersly_shop_before_header() { /* reserved for child/pro overrides */ }
add_action( 'codersly_shop/before_header', 'codersly_shop_before_header' );

function codersly_shop_after_header() { /* reserved for child/pro overrides */ }
add_action( 'codersly_shop/after_header', 'codersly_shop_after_header' );

function codersly_shop_before_footer() { /* reserved for child/pro overrides */ }
add_action( 'codersly_shop/before_footer', 'codersly_shop_before_footer' );

function codersly_shop_after_footer() { /* reserved for child/pro overrides */ }
add_action( 'codersly_shop/after_footer', 'codersly_shop_after_footer' );

/** Front-page hook slots. */
function codersly_shop_front_before() { /* reserved */ }
add_action( 'codersly_shop/front_before', 'codersly_shop_front_before' );

function codersly_shop_front_after() { /* reserved */ }
add_action( 'codersly_shop/front_after', 'codersly_shop_front_after' );

function codersly_shop_front_before_hero() { /* reserved */ }
add_action( 'codersly_shop/front_before_hero', 'codersly_shop_front_before_hero' );

function codersly_shop_front_after_hero() { /* reserved */ }
add_action( 'codersly_shop/front_after_hero', 'codersly_shop_front_after_hero' );

/**
 * Pro subscribe injector slot (theme renders a basic bar;
 * Pro plugin may hook here to output popup/advanced layout).
 */
function codersly_shop_pro_footer_subscribe_slot() { /* noop in free */ }
add_action( 'codersly_shop/pro/footer_subscribe', 'codersly_shop_pro_footer_subscribe_slot' );

/**
 * -------------------------------------------------------------------------
 * 3) Header variants: expose choices via filters (Pro can extend)
 * -------------------------------------------------------------------------
 */

/**
 * Available header variants (IDs).
 *
 * Pro plugin may extend:
 * add_filter(
 *   'codersly_shop/header/allowed_variants',
 *   fn( $v ) => array( 1, 2, 3, 4, 5 )
 * );
 */
function codersly_shop_header_variants() {
	$variants = apply_filters( 'codersly_shop/header/allowed_variants', array( 1 ) );
	return array_values( array_unique( array_map( 'intval', (array) $variants ) ) );
}

/** Human-friendly labels for Customizer. */
function codersly_shop_header_variant_choices( $choices = array() ) {
	$choices = wp_parse_args(
		(array) $choices,
		array(
			'1' => __( 'Header 1 (Logo • Menu • Actions)', 'codersly-shop' ),
		)
	);

	/**
	 * Pro plugin can inject additional variant labels here.
	 */
	$choices = apply_filters( 'codersly_shop/header/variant_choices', $choices );

	return $choices;
}

/** Body class for header variant (e.g., bt-hv-1). */
function codersly_shop_header_variant_body_class( $classes ) {
	// Later you may update this with a new Customizer setting.
	$variant   = (int) get_theme_mod( 'codersly_header_variant', 1 );
	$classes[] = 'bt-hv-' . max( 1, $variant );
	return $classes;
}
add_filter( 'body_class', 'codersly_shop_header_variant_body_class' );

/**
 * Body class for the header menu alignment (Customizer: General > Headers > Menu Alignment).
 * "default" adds nothing, so every layout keeps its own native menu position.
 */
function codersly_shop_header_menu_align_body_class( $classes ) {
	$align = sanitize_key( (string) get_theme_mod( 'codersly_shop_header_menu_align', 'default' ) );
	if ( in_array( $align, array( 'left', 'center', 'right' ), true ) ) {
		$classes[] = 'bt-menu-align-' . $align;
	}
	return $classes;
}
add_filter( 'body_class', 'codersly_shop_header_menu_align_body_class' );

/**
 * -------------------------------------------------------------------------
 * 4) Footer: columns / max columns (Pro may raise to 6)
 * -------------------------------------------------------------------------
 */

/** Max columns default: 4 (free version). Pro may raise via filter. */
function codersly_shop_footer_max_columns() {
	$max = 4;
	$max = (int) apply_filters( 'codersly_shop/footer/max_columns', $max );
	return max( 1, min( 6, $max ) );
}

/** Current column count, clamped to valid range. */
function codersly_shop_footer_current_columns() {
	$want = absint( get_theme_mod( 'codersly_footer_columns', 4 ) );
	$max  = codersly_shop_footer_max_columns();

	$cols = max( 1, min( $want, $max ) );

	/** Allow Pro to adjust/clamp. */
	$cols = (int) apply_filters( 'codersly_shop/footer/columns', $cols );

	return max( 1, min( $cols, $max ) );
}

/**
 * -------------------------------------------------------------------------
 * 5) Front sections (safe defaults)
 *  - If WooCommerce active: show a featured products grid.
 *  - Otherwise: show latest posts.
 * Can be removed by unhooking from a child theme.
 * -------------------------------------------------------------------------
 */
function codersly_shop_front_sections_default() {
	if ( is_front_page() && is_main_query() ) {

		// WooCommerce: Featured products block.
		if ( class_exists( 'WooCommerce' ) ) {
			$products = new WP_Query(
				array(
					'post_type'      => 'product',
					'posts_per_page' => 8,
					'meta_key'       => '_featured',
					'meta_value'     => 'yes',
					'no_found_rows'  => true,
				)
			);

			if ( $products->have_posts() ) {
				echo '<section class="section" aria-label="' . esc_attr__( 'Featured products', 'codersly-shop' ) . '"><div class="container">';
				echo '<h2 class="m-0" style="margin-bottom:var(--bt-space-4);">' . esc_html__( 'Featured Products', 'codersly-shop' ) . '</h2>';
				echo '<ul class="products" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1rem;list-style:none;margin:0;padding:0;">';

				while ( $products->have_posts() ) {
					$products->the_post();
					echo '<li class="product card" style="padding:var(--bt-space-4);">';
					echo '<a href="' . esc_url( get_permalink() ) . '" class="woocommerce-LoopProduct-link woocommerce-loop-product__link" style="display:block;">';
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'medium', array( 'loading' => 'lazy', 'style' => 'border-radius:.5rem;margin-bottom:.5rem;' ) );
					}
					echo '<h3 class="woocommerce-loop-product__title" style="margin:0 0 .25rem;">' . esc_html( get_the_title() ) . '</h3>';
					if ( function_exists( 'woocommerce_template_loop_price' ) ) {
						woocommerce_template_loop_price();
					}
					echo '</a>';
					if ( function_exists( 'woocommerce_template_loop_add_to_cart' ) ) {
						woocommerce_template_loop_add_to_cart();
					}
					echo '</li>';
				}
				echo '</ul></div></section>';
				wp_reset_postdata();
				return;
			}
			wp_reset_postdata();
		}

		// Fallback: Latest posts grid.
		$posts = new WP_Query(
			array(
				'posts_per_page'      => 6,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);

		if ( $posts->have_posts() ) {
			echo '<section class="section" aria-label="' . esc_attr__( 'Latest posts', 'codersly-shop' ) . '"><div class="container">';
			echo '<h2 class="m-0" style="margin-bottom:var(--bt-space-4);">' . esc_html__( 'Latest Posts', 'codersly-shop' ) . '</h2>';
			echo '<div class="bt-latest-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1rem;">';

			while ( $posts->have_posts() ) {
				$posts->the_post();
				echo '<article class="card" style="padding:var(--bt-space-4);">';
				if ( has_post_thumbnail() ) {
					echo '<a href="' . esc_url( get_permalink() ) . '" aria-hidden="true" tabindex="-1" style="display:block;margin-bottom:.5rem;">';
					the_post_thumbnail( 'medium', array( 'loading' => 'lazy', 'style' => 'border-radius:.5rem;' ) );
					echo '</a>';
				}
				echo '<h3 style="margin:.25rem 0 .5rem;"><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h3>';
				echo '<p class="text-muted" style="font-size:.925rem;margin:0 0 .5rem;">' . esc_html( get_the_date() ) . '</p>';
				echo '<p class="m-0">' . esc_html( wp_trim_words( get_the_excerpt(), 22, '…' ) ) . '</p>';
				echo '</article>';
			}

			echo '</div></div></section>';
			wp_reset_postdata();
		}
	}
}
add_action( 'codersly_shop/front_sections', 'codersly_shop_front_sections_default' );

/**
 * -------------------------------------------------------------------------
 * 6) WooCommerce cart fragments (update cart count in header via AJAX)
 * -------------------------------------------------------------------------
 */
function codersly_shop_cart_count_fragment( $fragments ) {
	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'WC' ) ) {
		return $fragments;
	}

	$count = ( WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;

	ob_start();
	?>
	<span class="bt-cart-count" data-bt-cart-count><?php echo esc_html( $count ); ?></span>
	<?php
	$fragments['span.bt-cart-count'] = ob_get_clean();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'codersly_shop_cart_count_fragment' );

/**
 * -------------------------------------------------------------------------
 * 7) Safe SVG/logo height inline style filter
 * -------------------------------------------------------------------------
 */
function codersly_shop_custom_logo_attr( $html ) {
	$max = codersly_shop_logo_max_height();
	if ( $max > 0 ) {
		// Insert/replace max-height styling for the WP custom-logo image.
		$html = preg_replace(
			'/(<img[^>]+style=")([^"]*)(")/i',
			'$1$2 max-height:' . $max . 'px; height:auto; width:auto;$3',
			$html,
			1
		);
	}
	return $html;
}
add_filter( 'get_custom_logo', 'codersly_shop_custom_logo_attr', 20 );

/**
 * Output lightweight identity CSS for all header variants.
 * Free defaults are overridden only when the licensed add-on is active.
 */
function codersly_shop_site_identity_css() {
	$show_title   = codersly_shop_should_show_site_title();
	$show_tagline = codersly_shop_should_show_tagline();
	$logo_h       = codersly_shop_logo_max_height();
	$logo_mobile_h = codersly_shop_mobile_logo_max_height();

	$css = ':root{--bt-logo-h:' . esc_attr( $logo_h ) . 'px;--bt-logo-h-mobile:' . esc_attr( $logo_mobile_h ) . 'px;}';
	if ( ! $show_title ) {
		$css .= '.site-title,.bt-text-logo{display:none!important;}';
	}
	if ( ! $show_tagline ) {
		$css .= '.site-description,.bt-text-tagline,.bt-site-tagline{display:none!important;}';
	}

	if ( wp_style_is( 'codersly-shop-main', 'registered' ) || wp_style_is( 'codersly-shop-main', 'enqueued' ) ) {
		wp_add_inline_style( 'codersly-shop-main', $css );
		return;
	}

	wp_register_style( 'codersly-site-identity-inline', false, array(), CODERSLY_SHOP_VERSION );
	wp_enqueue_style( 'codersly-site-identity-inline' );
	wp_add_inline_style( 'codersly-site-identity-inline', $css );
}
add_action( 'wp_enqueue_scripts', 'codersly_shop_site_identity_css', 35 );

/**
 * -------------------------------------------------------------------------
 * 8) Login redirect helper
 * - If user logs in with ?codersly_shop_redirect=..., redirect there after login.
 * -------------------------------------------------------------------------
 */
function codersly_shop_login_redirect( $redirect_to, $request, $user ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! empty( $_REQUEST['codersly_shop_redirect'] ) ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$target = esc_url_raw( wp_unslash( $_REQUEST['codersly_shop_redirect'] ) );
		if ( $target ) {
			return $target;
		}
	}
	return $redirect_to;
}
add_filter( 'login_redirect', 'codersly_shop_login_redirect', 10, 3 );
