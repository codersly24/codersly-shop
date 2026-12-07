<?php
/**
 * Codersly Shop (Core Theme)
 *
 * Keep this file lightweight and safe to load very early in WordPress.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// -----------------------------------------------------------------------------
// Theme constants
// -----------------------------------------------------------------------------

/*
 * Define the current theme version.  Using a constant helps ensure the
 * version number stays in sync across the theme and makes it easy to bump
 * when preparing a new release.
 */
if ( ! defined( 'CODERSLY_SHOP_VERSION' ) ) {
    define( 'CODERSLY_SHOP_VERSION', '1.3.2' );
}

if ( ! defined( 'CODERSLY_SHOP_DIR' ) ) {
	define( 'CODERSLY_SHOP_DIR', trailingslashit( get_template_directory() ) );
}

if ( ! defined( 'CODERSLY_SHOP_URI' ) ) {
	define( 'CODERSLY_SHOP_URI', trailingslashit( get_template_directory_uri() ) );
}

/* -------------------------------------------------------------------------
 * 6) Utility: version for static files
 * ------------------------------------------------------------------------- */

/**
 * Return a version string for static files based on filemtime.
 *
 * @param string $relative_path Relative path from the theme directory.
 * @return string
 */
if ( ! function_exists( 'codersly_shop_file_version' ) ) {
	function codersly_shop_file_version( $relative_path ) {
		$path = CODERSLY_SHOP_DIR . ltrim( $relative_path, '/' );
		return file_exists( $path ) ? (string) filemtime( $path ) : CODERSLY_SHOP_VERSION;
	}
}

/* -------------------------------------------------------------------------
 * 7) Full theme setup
 * ------------------------------------------------------------------------- */

/**
 * Theme setup: supports, image sizes, menus, etc.
 */
if ( ! function_exists( 'codersly_shop_setup' ) ) {
	function codersly_shop_setup() {
		load_theme_textdomain( 'codersly-shop', CODERSLY_SHOP_DIR . 'languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_image_size( 'codersly-thumb', 540, 360, true );
		add_image_size( 'codersly-card', 1600, 600, false );

		add_theme_support(
			'custom-logo',
			array(
				'height'      => 80,
				'width'       => 240,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'script',
				'style',
				'navigation-widgets',
			)
		);

		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/main.css' );

		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'woocommerce' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'custom-background' );
		add_theme_support( 'custom-header' );

		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'codersly-shop' ),
				'footer'  => __( 'Footer Menu', 'codersly-shop' ),
				'topbar'  => __( 'Top Bar Menu', 'codersly-shop' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'codersly_shop_setup' );

/**
 * Global content width.
 */
if ( ! isset( $content_width ) ) {
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	$content_width = 720;
}

/* -------------------------------------------------------------------------
 * 8) Widgets
 * ------------------------------------------------------------------------- */

/**
 * Register the non-footer widget areas.
 *
 * Footer widget areas are registered centrally in inc/setup.php so that
 * Site Info is always listed before Footer Column 1 in the Widgets/Customizer UI.
 */
function codersly_shop_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar', 'codersly-shop' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Add widgets here for posts and pages.', 'codersly-shop' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Shop Sidebar', 'codersly-shop' ),
			'id'            => 'shop-sidebar',
			'description'   => __( 'Widgets shown on WooCommerce shop and product archive pages.', 'codersly-shop' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'codersly_shop_widgets_init' );

/* -------------------------------------------------------------------------
 * 9) Body Classes
 * ------------------------------------------------------------------------- */

/**
 * Check whether the Pro Add-on plugin is active.
 *
 * This function is intentionally safe: if the add-on is not installed/active,
 * it returns false and the theme continues to work normally.
 *
 * @return bool
 */
if ( ! function_exists( 'codersly_shop_is_pro_active' ) ) {
	function codersly_shop_is_pro_active() {
		// The Pro add-on provides codersly_is_premium_active().
		if ( function_exists( 'codersly_is_premium_active' ) ) {
			return (bool) codersly_is_premium_active();
		}
		return false;
	}
}

/**
 * Add theme-specific classes to the <body> tag.
 *
 * @param string[] $classes Existing body classes.
 * @return string[]
 */
function codersly_shop_body_class( $classes ) {
	$classes[] = codersly_shop_is_pro_active() ? 'codersly-shop-pro-active' : 'codersly-shop-free';

	if ( class_exists( 'WooCommerce' ) ) {
		$classes[] = 'has-woocommerce';
	}

	return $classes;
}
add_filter( 'body_class', 'codersly_shop_body_class' );

/* -------------------------------------------------------------------------
 * 10) Includes
 * ------------------------------------------------------------------------- */

/**
 * Core includes for the theme.
 */
$includes = array(
	'inc/setup.php',
	'inc/assets.php',
	'inc/template-functions.php',
	'inc/hooks.php',
	'inc/security.php',
	'inc/admin-review.php',
	'inc/admin-theme-info.php',
		'inc/core/colors-css.php',
	'inc/customizer/colors.php',
	'inc/customizer/customizer.php',
	'inc/customizer/options-logo.php',
	'inc/customizer/sanitize.php',
	'inc/customizer/options-header.php',
	'inc/customizer/options-footer.php',
	'inc/customizer/options-containers.php',
	'inc/customizer/controls/class-sortable-control.php',
	'inc/class-codersly-shop-header-manager.php',
	'inc/class-codersly-shop-footer-manager.php',
	'inc/compatibility/elementor.php',

		// NOTE: WooCommerce compatibility is loaded later (init) to avoid
		// triggering WooCommerce textdomain/translation loads too early.

	// Standalone modules previously embedded in functions.php.
	'inc/image-origin-marker.php',
	'inc/preloader.php',
	'inc/mobile-bottom-nav.php',

);

foreach ( $includes as $rel ) {
	$path = CODERSLY_SHOP_DIR . ltrim( $rel, '/' );
	if ( file_exists( $path ) ) {
		require_once $path;
	}
}

/**
 * Load WooCommerce compatibility after WordPress is fully bootstrapped.
 * This prevents the "Translation loading for the woocommerce domain was triggered too early" notice.
 */
function codersly_shop_load_wc_compat() {
	// The WordPress.org pre-install preview may run without WooCommerce.
	// Keep all WooCommerce-only integrations out of that environment.
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	$path = CODERSLY_SHOP_DIR . 'inc/compatibility/woocommerce.php';
	if ( file_exists( $path ) ) {
		require_once $path;
	}
}
add_action( 'init', 'codersly_shop_load_wc_compat', 5 );

/* -------------------------------------------------------------------------
 * 11) Header Search API
 * ------------------------------------------------------------------------- */

/**
 * Get the search mode selected for a theme header search slot.
 *
 * The Codersly Shop Add-on can choose a page-specific search mode with the
 * `codersly_shop/header/search_mode` filter. The standalone theme falls back
 * to a normal site-wide search. Duplicate mobile search slots are prevented
 * separately by codersly_shop_should_render_header_search().
 *
 * Supported modes: none, product, blog, all.
 *
 * @param string $device desktop|mobile.
 * @return string
 */
function codersly_shop_header_search_mode( $device = 'desktop' ) {
	$device = 'mobile' === $device ? 'mobile' : 'desktop';
	$mode   = apply_filters( 'codersly_shop/header/search_mode', 'all', $device );
	$mode   = sanitize_key( (string) $mode );

	if ( ! in_array( $mode, array( 'none', 'product', 'blog', 'all' ), true ) ) {
		$mode = 'all';
	}

	return $mode;
}

/**
 * Whether a header search slot should be rendered.
 *
 * @param string $device desktop|mobile.
 * @return bool
 */
function codersly_shop_should_render_header_search( $device = 'desktop' ) {
	if ( ! get_theme_mod( 'codersly_shop_header_show_search', true ) ) {
		return false;
	}

	// The WooCommerce archive template already provides a mobile product search.
	// Keep that single form even without the add-on, or when its page/search-result
	// rules enable the header slot. Do not use wp_is_mobile(): cached HTML must
	// still contain the independent desktop search for wider viewports.
	if ( 'mobile' === $device && function_exists( 'is_shop' ) ) {
		$has_archive_search = is_shop()
			|| ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() );

		if ( ! $has_archive_search && is_search() ) {
			$post_type = get_query_var( 'post_type' );
			$has_archive_search = 'product' === $post_type
				|| ( is_array( $post_type ) && 1 === count( $post_type ) && in_array( 'product', $post_type, true ) );
		}

		if ( $has_archive_search ) {
			return false;
		}
	}

	return 'none' !== codersly_shop_header_search_mode( $device );
}

/**
 * Get every public post type WordPress allows in front-end search.
 *
 * @return string[]
 */
function codersly_shop_get_all_search_post_types() {
	$post_types = get_post_types(
		array(
			'public'              => true,
			'exclude_from_search' => false,
		),
		'names'
	);

	unset( $post_types['attachment'] );

	return array_values( $post_types );
}

/**
 * Build one header search form for the requested mode.
 *
 * The theme owns only the rendering/search mechanics. Which page gets which
 * mode is delegated to the Add-on through codersly_shop_header_search_mode().
 *
 * @param string $mode none|product|blog|all.
 * @return string
 */
function codersly_shop_build_search_form( $mode = 'all' ) {
	$mode = sanitize_key( (string) $mode );
	if ( ! in_array( $mode, array( 'product', 'blog', 'all' ), true ) ) {
		$mode = 'all';
	}

	static $form_index = 0;
	$form_index++;

	return get_search_form(
		array(
			'echo'             => false,
			'aria_label'       => '',
			'codersly_mode'    => $mode,
			'codersly_context' => 'header',
			'codersly_input_id' => 'codersly-header-search-' . $form_index,
		)
	);
}

/**
 * Echo or return the theme header search form for a device slot.
 *
 * @param string $device desktop|mobile.
 * @param bool   $echo   Whether to echo.
 * @return string|null
 */
function codersly_shop_render_header_search( $device = 'desktop', $echo = true ) {
	if ( ! codersly_shop_should_render_header_search( $device ) ) {
		return $echo ? null : '';
	}

	$form = codersly_shop_build_search_form( codersly_shop_header_search_mode( $device ) );
	if ( $echo ) {
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup is escaped while constructed.
		echo $form;
		return null;
	}

	return $form;
}

/**
 * Backward-compatible wrapper retained for child themes/custom code.
 *
 * @param bool $echo Whether to echo.
 * @return string|null
 */
function codersly_shop_get_search_form( $echo = true ) {
	return codersly_shop_render_header_search( 'desktop', $echo );
}

/**
 * Backward-compatible helper. It now reflects the Add-on-selected mode rather
 * than hard-coding page conditionals in the theme.
 *
 * @return bool
 */
function codersly_shop_is_product_search_context() {
	return 'product' === codersly_shop_header_search_mode( 'desktop' );
}

/**
 * Backward-compatible helper.
 *
 * @return bool
 */
function codersly_shop_is_blog_search_context() {
	return 'blog' === codersly_shop_header_search_mode( 'desktop' );
}

/**
 * Backward-compatible helper.
 *
 * @return bool
 */
function codersly_shop_hide_mobile_header_search() {
	return ! codersly_shop_should_render_header_search( 'mobile' );
}

/* -------------------------------------------------------------------------
 * 12) Simple Ajax placeholder
 * ------------------------------------------------------------------------- */

/**
 * Simple AJAX endpoint for basic connectivity tests.
 */
function codersly_shop_ajax_placeholder() {
	wp_send_json_success(
		array(
			'message' => __( 'OK', 'codersly-shop' ),
		)
	);
}
add_action( 'wp_ajax_codersly_ping', 'codersly_shop_ajax_placeholder' );
add_action( 'wp_ajax_nopriv_codersly_ping', 'codersly_shop_ajax_placeholder' );

/* -------------------------------------------------------------------------
 * 13) WooCommerce tweaks
 * ------------------------------------------------------------------------- */

/**
 * Products per row in the shop loop.
 */
add_filter(
	'loop_shop_columns',
	function () {
		return 4;
	}
);

/**
 * Products per page in the shop loop.
 */
add_filter(
	'loop_shop_per_page',
	function ( $cols ) { // phpcs:ignore VariableAnalysis.CodeAnalysis.VariableAnalysis.UnusedVariable
		return 16;
	},
	20
);

/**
 * Default catalog order: latest products first.
 */
add_filter(
	'woocommerce_default_catalog_orderby',
	function () {
		return 'date';
	}
);

/**
 * Scope searches according to the header form that submitted them.
 * Product search remains product-only; All Search includes every public,
 * searchable post type (posts, pages, products and compatible public CPTs).
 */
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
			return;
		}

		$post_type = $query->get( 'post_type' );

		if ( empty( $post_type ) && isset( $_GET['post_type'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$post_type = sanitize_key( wp_unslash( $_GET['post_type'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}

		if ( 'product' === $post_type ) {
			$query->set( 'post_type', 'product' );
			return;
		}

		$search_scope = isset( $_GET['search_scope'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			? sanitize_key( wp_unslash( $_GET['search_scope'] ) ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			: '';

		if ( 'all' === $search_scope ) {
			$query->set( 'post_type', codersly_shop_get_all_search_post_types() );
		}
	}
);

/**
 * Mark free products (price 0) as always purchasable.
 */
add_filter(
	'woocommerce_is_purchasable',
	function ( $purchasable, $product ) {
		if ( (float) $product->get_price() === 0.0 ) {
			return true;
		}

		return $purchasable;
	},
	999,
	2
);

/**
 * Replace "Read more" button with "Free Download" for free products in loops.
 */
add_filter(
	'woocommerce_loop_add_to_cart_link',
	function ( $button, $product ) {
		if ( (float) $product->get_price() === 0.0 ) {
			$url    = get_permalink( $product->get_id() );
			$button = '<a href="' . esc_url( $url ) . '" class="button bt-free-download-loop">' .
				esc_html__( 'Free Download', 'codersly-shop' ) .
				'</a>';
		}
		return $button;
	},
	999,
	2
);

/* -------------------------------------------------------------------------
 * 14) Theme admin resources
 * ------------------------------------------------------------------------- */

/*
 * Theme Info is registered in inc/admin-theme-info.php. Keeping the
 * informational page in its own module prevents its styles from leaking into
 * other WordPress admin screens.
 */

/* -------------------------------------------------------------------------
 * 15) Comments helpers
 * ------------------------------------------------------------------------- */

/**
 * Enqueue comment reply script when needed.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

/**
 * Simple comments callback.
 */
if ( ! function_exists( 'codersly_shop_list_comments' ) ) {
	function codersly_shop_list_comments( $comment, $args, $depth ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found
		$GLOBALS['comment'] = $comment; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		?>
		<li <?php comment_class(); ?> id="li-comment-<?php comment_ID(); ?>">
			<div id="comment-<?php comment_ID(); ?>">
				<?php echo get_avatar( $comment, 48 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="comment-content">
					<strong><?php comment_author_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
					<?php comment_text(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			</div>
		</li>
		<?php
	}
}


/* -------------------------------------------------------------------------
 * Product Reviews: require manual approval
 * - Prevent frontend WooCommerce product reviews from auto-approving.
 * ------------------------------------------------------------------------- */
add_filter(
	'pre_comment_approved',
	function ( $approved, $commentdata ) {
		$post_id = isset( $commentdata['comment_post_ID'] ) ? absint( $commentdata['comment_post_ID'] ) : 0;

		if ( ! $post_id || 'product' !== get_post_type( $post_id ) ) {
			return $approved;
		}

		if ( is_user_logged_in() && current_user_can( 'moderate_comments' ) ) {
			return $approved;
		}

		return 0;
	},
	20,
	2
);

/* -------------------------------------------------------------------------
 * Product Reviews: newest first (display order)
 * ------------------------------------------------------------------------- */
add_filter(
	'woocommerce_product_review_list_args',
	function ( $args ) {
		// Show newest reviews first in the list output.
		$args['reverse_top_level'] = true;
		$args['reverse_children']  = true;
		return $args;
	}
);

/* -------------------------------------------------------------------------
 * 18) Assets: small helpers/styles
 * ------------------------------------------------------------------------- */

/**
 * Minimal CSS required by Theme Check: .sticky, .bypostauthor, .gallery-caption.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$css_handle = 'codersly-shop-compat';
		$css        = '.sticky{position:relative}.bypostauthor{outline:0}.gallery-caption{font-size:.875rem;color:#6b7280}';
		wp_register_style( $css_handle, false, array(), CODERSLY_SHOP_VERSION );
		wp_enqueue_style( $css_handle );
		wp_add_inline_style( $css_handle, $css );
	}
);

/**
 * Cart CSS.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$cart = codersly_shop_asset_relative_path( 'assets/css/cart.css' );
		wp_enqueue_style(
			'codersly-shop-cart',
			CODERSLY_SHOP_URI . $cart,
			array(),
			codersly_shop_file_version( $cart )
		);
	}
);

/**
 * Main + footer CSS, layered.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$main   = codersly_shop_asset_relative_path( 'assets/css/main.css' );
		$footer = codersly_shop_asset_relative_path( 'assets/css/footer.css' );

		wp_enqueue_style(
			'codersly-shop-main',
			CODERSLY_SHOP_URI . $main,
			array(),
			codersly_shop_file_version( $main )
		);

		wp_enqueue_style(
			'codersly-shop-footer',
			CODERSLY_SHOP_URI . $footer,
			array( 'codersly-shop-main' ),
			codersly_shop_file_version( $footer )
		);
	}
);



/**
 * Remove website field from frontend post comments and product reviews.
 *
 * @param array $fields Default comment fields.
 * @return array
 */
function codersly_shop_remove_website_field( $fields ) {
	if ( isset( $fields['url'] ) ) {
		unset( $fields['url'] );
	}

	return $fields;
}
add_filter( 'comment_form_default_fields', 'codersly_shop_remove_website_field', 20 );

/**
 * Update cookies consent label after removing website field.
 *
 * @param array $fields Default comment fields.
 * @return array
 */
function codersly_shop_update_comment_cookies_label( $fields ) {
	if ( isset( $fields['cookies'] ) ) {
		$cookie_field = (string) $fields['cookies'];

		$cookie_field = str_replace(
			array(
				'name, email, and website in this browser for the next time I comment.',
				'name, email and website in this browser for the next time I comment.',
				'name, email, and website',
				'name, email and website',
			),
			array(
				'name and email in this browser for the next time I comment.',
				'name and email in this browser for the next time I comment.',
				'name and email',
				'name and email',
			),
			$cookie_field
		);

		$cookie_field = preg_replace( '/,?\s*and\s+website\b/i', '', $cookie_field );
		$cookie_field = preg_replace( '/name\s*,\s*email\b/i', 'name and email', $cookie_field );
		$cookie_field = preg_replace( '/name\s+and\s+email\s+in\s+this\s+browser\s+for\s+the\s+next\s+time\s+I\s+comment\./i', 'name and email in this browser for the next time I comment.', $cookie_field );

		$fields['cookies'] = $cookie_field;
	}

	return $fields;
}
add_filter( 'comment_form_default_fields', 'codersly_shop_update_comment_cookies_label', 25 );


/* -------------------------------------------------------------------------
 * Product Reviews UI tweaks
 * - Yellow stars
 * - Show latest 5, hide the rest behind "See more"
 * - Add left/right breathing space without clipping
 * ------------------------------------------------------------------------- */

add_action(
	'wp_enqueue_scripts',
	function () {
		$is_product_context = ( function_exists( 'is_product' ) && is_product() )
			|| ( function_exists( 'is_shop' ) && is_shop() )
			|| ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() );
		$is_single_post     = is_singular( 'post' ) && comments_open();

		if ( ! $is_product_context && ! $is_single_post ) {
			return;
		}

		// Keep the original non-AJAX submit flow for stability.
		if ( function_exists( 'is_product' ) && is_product() ) {
			$js = codersly_shop_asset_relative_path( 'assets/js/reviews-limit.js' );
			wp_enqueue_script(
				'codersly-shop-reviews-limit',
				CODERSLY_SHOP_URI . $js,
				array(),
				codersly_shop_file_version( $js ),
				true
			);
		}

		// CSS: apply to the main handle so it actually loads.
		$css = "
"
			. ".woocommerce .star-rating::before{color:#d1d5db !important;}\n"
			. ".woocommerce .star-rating span::before{color:#facc15 !important;}\n"
			. ".woocommerce .widget_rating_filter .star-rating::before{color:#d1d5db !important;}\n"
			. ".woocommerce .widget_rating_filter .star-rating span::before{color:#facc15 !important;}\n"
			. ".woocommerce .wc-layered-nav-rating .star-rating::before{color:#d1d5db !important;}\n"
			. ".woocommerce .wc-layered-nav-rating .star-rating span::before{color:#facc15 !important;}\n"
			. ".woocommerce #review_form_wrapper p.stars a,.woocommerce #review_form_wrapper p.stars a::before{color:#facc15 !important;}\n"
			. ".woocommerce #review_form_wrapper p.stars a:hover ~ a::before{color:#d1d5db !important;}\n"
			. ".woocommerce #reviews{padding-inline:clamp(12px,3vw,36px); box-sizing:border-box;}\n"
			. ".woocommerce div.product .woocommerce-Tabs-panel--reviews,.woocommerce #reviews #comments{overflow:visible !important;}\n"
			. "#reviews #comments ol.commentlist{margin:0; padding:0;}\n"
			. "#reviews #comments ol.commentlist li.bt-hidden{display:none !important;}\n"
			. ".bt-reviews-toggle{margin-top:14px; padding:10px 14px; border-radius:10px; border:1px solid rgba(0,0,0,.15); background:transparent; cursor:pointer;}\n"
			. ".bt-reviews-toggle:hover{border-color:rgba(0,0,0,.3);}\n"
			. ".woocommerce #review_form_wrapper #respond{margin-top:1rem;}\n"
			. ".woocommerce #review_form_wrapper #reply-title{margin:0 0 1rem; font-size:1.15rem; font-weight:800;}\n"
			. ".woocommerce #review_form_wrapper .comment-notes{margin:0 0 1rem; font-size:.95rem; opacity:.85;}\n"
			. ".woocommerce #review_form_wrapper .comment-form-rating{margin:0 0 .9rem;}\n"
			. ".woocommerce #review_form_wrapper .comment-form-comment,.woocommerce #review_form_wrapper .comment-form-author,.woocommerce #review_form_wrapper .comment-form-email{margin:0 0 .9rem; width:100%; float:none;}\n"
			. ".woocommerce #review_form_wrapper label{display:block; margin:0 0 .35rem; font-weight:700;}\n"
			. ".woocommerce #review_form_wrapper input[type=text],.woocommerce #review_form_wrapper input[type=email],.woocommerce #review_form_wrapper textarea{display:block; width:100% !important; max-width:100%; box-sizing:border-box; padding:.7rem .9rem; border-radius:10px; border:1px solid rgba(17,24,39,.18); outline:none; background:#fff;}\n"
			. ".woocommerce #review_form_wrapper input[type=text]:focus,.woocommerce #review_form_wrapper input[type=email]:focus,.woocommerce #review_form_wrapper textarea:focus{border-color:rgba(37,99,235,.55); box-shadow:0 0 0 4px rgba(37,99,235,.12);}\n"
			. ".woocommerce #review_form_wrapper .form-submit{margin:.25rem 0 0;}\n"
			. ".woocommerce #review_form_wrapper .submit{border:0; cursor:pointer; border-radius:10px; padding:.8rem 1.1rem;}\n"
			. ".single-post .comments-area{max-width:760px; width:100%; margin-right:auto; padding:0 !important; background:transparent !important; box-shadow:none !important; border:none !important;}\n"
			. ".single-post .comments-area .comment-list,.single-post .comments-area .children{margin:0; padding:0; list-style:none;}\n"
			. ".single-post .comments-area .comment-body{padding:.85rem .95rem .8rem; border-radius:14px; background:transparent;}\n"
			. ".single-post .comments-area .comment-content p{margin:0 0 .55rem;}\n"
			. ".single-post .comments-area .comment-metadata,.single-post .comments-area .comment-awaiting-moderation{font-size:.92rem;}\n"
			. ".single-post .comments-area .comment-respond{margin-top:1.1rem;}\n"
			. ".single-post .comments-area .comment-notes{margin:0 0 .7rem;}\n.single-post .comments-area #respond,.single-post .comments-area .comment-respond{background:transparent !important; box-shadow:none !important; border:none !important; padding:0 !important;}\n.single-post .comments-area input[type=text],.single-post .comments-area input[type=email],.single-post .comments-area textarea{background:#fff; box-sizing:border-box;}\n"
			. ".single-post .comments-area .comment-form-comment,.single-post .comments-area .comment-form-author,.single-post .comments-area .comment-form-email{margin:0 0 .7rem; width:100%; float:none;}\n"
			. ".single-post .comments-area textarea#comment{min-height:88px; height:88px;}\n"
			. "@media (min-width:768px){.woocommerce #review_form_wrapper #respond{max-width:860px; width:100%; margin-right:auto;} .woocommerce #review_form_wrapper form.comment-form{display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); column-gap:16px; row-gap:0;} .woocommerce #review_form_wrapper .comment-notes,.woocommerce #review_form_wrapper .comment-form-rating,.woocommerce #review_form_wrapper .comment-form-comment,.woocommerce #review_form_wrapper .form-submit,.woocommerce #review_form_wrapper .comment-form-cookies-consent{grid-column:1 / -1;} .woocommerce #review_form_wrapper .comment-form-author,.woocommerce #review_form_wrapper .comment-form-email{width:100%;} .woocommerce #review_form_wrapper .comment-form-author input[type=text],.woocommerce #review_form_wrapper .comment-form-email input[type=email]{width:100% !important;} .single-post .comments-area{max-width:860px;} .single-post .comments-area .bt-comment-form{display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); column-gap:16px; row-gap:0;} .single-post .comments-area .comment-notes,.single-post .comments-area .comment-form-comment,.single-post .comments-area .form-submit,.single-post .comments-area .comment-form-cookies-consent{grid-column:1 / -1;} .single-post .comments-area .comment-form-author,.single-post .comments-area .comment-form-email{width:100%;}}\n";
		wp_add_inline_style( 'codersly-shop-main', $css );
	},
	30
);

/* ==============================================================
 * Vendor / marketplace capability rules
 *
 * All Dokan / seller / vendor-related logic has been removed.
 * This theme is focused on a single-store WooCommerce setup.
 * ============================================================== */

// Block style: Rounded button for core/button.
add_action( 'init', 'codersly_shop_register_button_style' );

function codersly_shop_register_button_style() {
	// Do nothing if Gutenberg/block editor is not available (extra safety).
	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}

	register_block_style(
		'core/button',
		array(
			'name'  => 'codersly-shop-buttons-rounded',
			'label' => __( 'Rounded', 'codersly-shop' ),
		)
	);
}

/* Premium cart/checkout presentation is provided by the optional Codersly Shop Add-on. */


/* Theme note: newsletter/subscriber functionality has been intentionally removed from the free theme. Use a dedicated plugin for email subscriptions. */

/*==================================*/

/*=========================================================================*/
// Featured Image Size Hint in WordPress Admin
/*=========================================================================*/
if ( ! function_exists( 'codersly_shop_featured_image_size_hint' ) ) {
	/**
	 * Show the recommended featured image size under the Featured Image box.
	 *
	 * This helps users upload banner images with the correct 8:3 ratio so blog
	 * and single post thumbnails display cleanly on desktop and mobile.
	 *
	 * @param string $content      Current featured image box HTML.
	 * @param int    $post_id      Current post ID.
	 * @param int    $thumbnail_id Featured image attachment ID.
	 * @return string
	 */
	function codersly_shop_featured_image_size_hint( $content, $post_id, $thumbnail_id ) {
		$post_type = get_post_type( $post_id );

		if ( ! in_array( $post_type, array( 'post', 'page' ), true ) ) {
			return $content;
		}

		$hint  = '<div class="codersly-featured-image-size-hint" style="margin-top:10px;padding:10px 12px;border-left:4px solid #2271b1;background:#f0f6fc;color:#1d2327;font-size:13px;line-height:1.5;">';
		$hint .= '<strong>' . esc_html__( 'Recommended featured image size:', 'codersly-shop' ) . '</strong> ';
		$hint .= esc_html__( '1600×600 px', 'codersly-shop' );
		$hint .= '<br>';
		$hint .= esc_html__( 'Best ratio: 8:3. You may also use 2000×750 or 2400×900. Avoid square or 16:9 images because they may be cropped.', 'codersly-shop' );
		$hint .= '</div>';

		return $content . $hint;
	}
}
add_filter( 'admin_post_thumbnail_html', 'codersly_shop_featured_image_size_hint', 10, 3 );
