<?php
/**
 * Theme Setup (extended)
 * - Registers block pattern category, block styles, minor helpers
 * - Registers Site Info + Footer Column sidebars
 * - Adds small helpers (excerpt, media sizes, pro detection)
 *
 * File: inc/setup.php
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1) Editor/Customizer aux supports (run a bit later to avoid double-defines).
 */
if ( ! function_exists( 'codersly_shop_setup_extras' ) ) {
	function codersly_shop_setup_extras() {
		// Widget selective refresh (Customizer).
		add_theme_support( 'customize-selective-refresh-widgets' );

		// Keep the editor clean (disable core block patterns).
		add_theme_support( 'disable-core-block-patterns' );
	}
}
add_action( 'after_setup_theme', 'codersly_shop_setup_extras', 11 );

/**
 * 2) Register Block Pattern Category: “Codersly”.
 */
function codersly_shop_register_pattern_category() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'codersly',
			array(
				'label' => __( 'Codersly', 'codersly-shop' ),
			)
		);
	}
}
add_action( 'init', 'codersly_shop_register_pattern_category' );

/**
 * 3) Register Block Styles (Buttons — Rounded)
 *    Loads a small CSS file only when used.
 */
function codersly_shop_register_block_styles() {
	$handle = 'codersly-shop-block-styles';
	$rel    = 'block-styles/buttons-rounded.css';

	// Theme-based paths only; no plugin constants.
	$base_dir = trailingslashit( get_template_directory() );
	$base_uri = trailingslashit( get_template_directory_uri() );

	$path = $base_dir . $rel;
	$uri  = $base_uri . $rel;

	if ( file_exists( $path ) ) {
		$theme = wp_get_theme();
		$ver   = $theme->get( 'Version' ) ? $theme->get( 'Version' ) : '1.3.2';

		wp_register_style( $handle, $uri, array(), $ver );

		if ( function_exists( 'register_block_style' ) ) {
			register_block_style(
				'core/button',
				array(
					'name'         => 'codersly-buttons-rounded',
					'label'        => __( 'Rounded (Codersly)', 'codersly-shop' ),
					'style_handle' => $handle,
				)
			);
		}
	}
}
add_action( 'init', 'codersly_shop_register_block_styles' );

/**
 * 4) Image sizes — show in media size dropdown.
 */
function codersly_shop_image_size_names( $sizes ) {
	$sizes['codersly-thumb'] = __( 'Codersly Thumb (540×360 crop)', 'codersly-shop' );
	$sizes['codersly-card']  = __( 'Codersly Card Banner (1600×600 no crop)', 'codersly-shop' );
	return $sizes;
}
add_filter( 'image_size_names_choose', 'codersly_shop_image_size_names' );

/**
 * 5) Tidy excerpt “more” string.
 */
function codersly_shop_excerpt_more( $more ) {
	if ( is_admin() ) {
		return $more;
	}
	return '…';
}
add_filter( 'excerpt_more', 'codersly_shop_excerpt_more' );

/**
 * 6) Register Footer Sidebars (Site Info + Columns)
 *    - Site Info: left area under logo
 *    - Footer Column 1..6: right grid columns
 */
function codersly_shop_register_sidebars() {
	// Left: Site Info area under logo and site name.
	register_sidebar(
		array(
			/* translators: Site Info widget area name */
			'name'          => __( 'Site Info', 'codersly-shop' ),
			'id'            => 'footer-info',
			'description'   => __( 'Left footer area below the logo and site name. Add a Text/HTML widget for a short site description or contact details.', 'codersly-shop' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	// Right: up to 6 columns (theme renders as many as selected in Customizer).
	for ( $i = 1; $i <= 6; $i++ ) {
		register_sidebar(
			array(
				/* translators: Footer Column widget area name. %d: column number */
				'name'          => sprintf( __( 'Footer Column %d', 'codersly-shop' ), $i ),
				'id'            => 'footer-' . $i,
				'description'   => __( 'Footer widget column area.', 'codersly-shop' ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h3 class="widget-title">',
				'after_title'   => '</h3>',
			)
		);
	}
}
add_action( 'widgets_init', 'codersly_shop_register_sidebars' );

/**
 * Migrate the legacy footer-contact sidebar to footer-info.
 *
 * Existing sites keep their widgets after upgrading while new installs only
 * see the new footer-info ID.
 */
function codersly_shop_migrate_footer_info_sidebar() {
	$sidebars = wp_get_sidebars_widgets();
	if ( ! is_array( $sidebars ) ) {
		return;
	}

	$legacy = isset( $sidebars['footer-contact'] ) && is_array( $sidebars['footer-contact'] )
		? array_values( array_filter( $sidebars['footer-contact'] ) )
		: array();

	if ( empty( $legacy ) ) {
		return;
	}

	$current = isset( $sidebars['footer-info'] ) && is_array( $sidebars['footer-info'] )
		? array_values( array_filter( $sidebars['footer-info'] ) )
		: array();

	$sidebars['footer-info'] = array_values( array_unique( array_merge( $current, $legacy ) ) );
	unset( $sidebars['footer-contact'] );
	wp_set_sidebars_widgets( $sidebars );
}
add_action( 'widgets_init', 'codersly_shop_migrate_footer_info_sidebar', 90 );


/**
 * Avoid printing the site name twice in the Site Info area.
 *
 * Older Footer Contact setups sometimes used the site name as the widget title.
 * The footer now prints the site name directly below the logo, so suppress only
 * a widget title that exactly matches the current site name. All other widget
 * titles and content remain untouched.
 *
 * @param array|false $instance Widget instance settings.
 * @param WP_Widget   $widget   Widget object.
 * @param array       $args     Sidebar arguments.
 * @return array|false
 */
function codersly_shop_footer_info_remove_duplicate_site_title( $instance, $widget, $args ) {
	if ( false === $instance || empty( $args['id'] ) || 'footer-info' !== $args['id'] || ! is_array( $instance ) ) {
		return $instance;
	}

	if ( empty( $instance['title'] ) ) {
		return $instance;
	}

	$widget_title = trim( wp_strip_all_tags( html_entity_decode( (string) $instance['title'], ENT_QUOTES, get_bloginfo( 'charset' ) ) ) );
	$site_title   = trim( wp_strip_all_tags( html_entity_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES, get_bloginfo( 'charset' ) ) ) );

	if ( '' !== $site_title && 0 === strcasecmp( $widget_title, $site_title ) ) {
		$instance['title'] = '';
	}

	return $instance;
}
add_filter( 'widget_display_callback', 'codersly_shop_footer_info_remove_duplicate_site_title', 10, 3 );

/**
 * Resolve a useful page URL, with a predictable fallback slug.
 *
 * @param string[] $slugs Candidate page slugs.
 * @param string   $fallback_slug Fallback slug when no matching page exists.
 * @return string
 */
function codersly_shop_footer_page_url( $slugs, $fallback_slug ) {
	foreach ( (array) $slugs as $slug ) {
		$page = get_page_by_path( sanitize_title( $slug ) );
		if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
			return get_permalink( $page );
		}
	}
	return home_url( '/' . trim( $fallback_slug, '/' ) . '/' );
}

/**
 * Add one Custom HTML widget instance and return its widget ID.
 *
 * @param string $title Widget title.
 * @param string $content Widget HTML.
 * @return string
 */
function codersly_shop_add_default_footer_widget( $title, $content ) {
	$option = get_option( 'widget_custom_html', array() );
	if ( ! is_array( $option ) ) {
		$option = array();
	}

	$number = 2;
	while ( isset( $option[ $number ] ) ) {
		$number++;
	}

	$option[ $number ] = array(
		'title'   => wp_strip_all_tags( $title ),
		'content' => wp_kses_post( $content ),
	);
	$option['_multiwidget'] = 1;
	update_option( 'widget_custom_html', $option );

	return 'custom_html-' . $number;
}

/**
 * Seed a ready-made footer only when the site has no footer widgets at all.
 *
 * This runs once. It never overwrites a user's existing footer setup.
 */
function codersly_shop_maybe_seed_default_footer_widgets() {
	if ( get_option( 'codersly_shop_footer_defaults_seeded', false ) ) {
		return;
	}

	$sidebars = wp_get_sidebars_widgets();
	if ( ! is_array( $sidebars ) ) {
		$sidebars = array();
	}

	$footer_ids = array( 'footer-info', 'footer-1', 'footer-2', 'footer-3', 'footer-4', 'footer-5', 'footer-6' );
	foreach ( $footer_ids as $sidebar_id ) {
		if ( ! empty( $sidebars[ $sidebar_id ] ) ) {
			update_option( 'codersly_shop_footer_defaults_seeded', 1, false );
			return;
		}
	}

	$site_name = get_bloginfo( 'name' );
	$tagline   = trim( (string) get_bloginfo( 'description' ) );
	if ( '' === $tagline ) {
		$tagline = sprintf(
			/* translators: %s: site name */
			__( 'Welcome to %s. Discover our products, updates and helpful resources.', 'codersly-shop' ),
			$site_name
		);
	}

	$about_url   = codersly_shop_footer_page_url( array( 'about-us', 'about' ), 'about-us' );
	$contact_url = codersly_shop_footer_page_url( array( 'contact-us', 'contact' ), 'contact-us' );
	$faq_url     = codersly_shop_footer_page_url( array( 'faq', 'faqs' ), 'faq' );
	$terms_url   = function_exists( 'wc_terms_and_conditions_page_id' ) && wc_terms_and_conditions_page_id()
		? get_permalink( wc_terms_and_conditions_page_id() )
		: codersly_shop_footer_page_url( array( 'terms-and-conditions', 'terms' ), 'terms-and-conditions' );
	$privacy_url = function_exists( 'get_privacy_policy_url' ) && get_privacy_policy_url()
		? get_privacy_policy_url()
		: codersly_shop_footer_page_url( array( 'privacy-policy', 'privacy' ), 'privacy-policy' );
	$refund_url  = codersly_shop_footer_page_url( array( 'refund-policy', 'returns-refunds', 'returns' ), 'refund-policy' );
	$blog_url    = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/blog/' );
	$shop_url    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	$cart_url    = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
	$account_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' );

	$link = static function ( $label, $url ) {
		return '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	};
	$list = static function ( $items ) {
		return '<ul class="codersly-default-footer-links">' . implode( '', $items ) . '</ul>';
	};

	$sidebars['footer-info'] = array(
		codersly_shop_add_default_footer_widget( '', '<p>' . esc_html( $tagline ) . '</p>' ),
	);
	$sidebars['footer-1'] = array(
		codersly_shop_add_default_footer_widget(
			sprintf( __( 'About %s', 'codersly-shop' ), $site_name ),
			$list( array(
				$link( __( 'About Us', 'codersly-shop' ), $about_url ),
				$link( __( 'Blog', 'codersly-shop' ), $blog_url ),
				$link( __( 'Contact Us', 'codersly-shop' ), $contact_url ),
			) )
		),
	);
	$sidebars['footer-2'] = array(
		codersly_shop_add_default_footer_widget(
			__( 'Our Products', 'codersly-shop' ),
			$list( array(
				$link( __( 'Shop', 'codersly-shop' ), $shop_url ),
				$link( __( 'Cart', 'codersly-shop' ), $cart_url ),
				$link( __( 'My Account', 'codersly-shop' ), $account_url ),
			) )
		),
	);
	$sidebars['footer-3'] = array(
		codersly_shop_add_default_footer_widget(
			__( 'Legal', 'codersly-shop' ),
			$list( array(
				$link( __( 'Terms & Conditions', 'codersly-shop' ), $terms_url ),
				$link( __( 'Refund Policy', 'codersly-shop' ), $refund_url ),
				$link( __( 'Privacy Policy', 'codersly-shop' ), $privacy_url ),
			) )
		),
	);
	$sidebars['footer-4'] = array(
		codersly_shop_add_default_footer_widget(
			__( 'Support', 'codersly-shop' ),
			$list( array(
				$link( __( 'FAQ', 'codersly-shop' ), $faq_url ),
				$link( __( 'Contact Us', 'codersly-shop' ), $contact_url ),
				$link( __( 'My Account', 'codersly-shop' ), $account_url ),
			) )
		),
	);

	wp_set_sidebars_widgets( $sidebars );
	update_option( 'codersly_shop_footer_defaults_seeded', 1, false );
}
add_action( 'widgets_init', 'codersly_shop_maybe_seed_default_footer_widgets', 100 );


/**
 * 7) Pro status helper (back-compat wrapper)
 *
 * Old code may still call codersly_is_pro_active().
 * Internally this just proxies to codersly_shop_is_pro_active().
 */
if ( ! function_exists( 'codersly_is_pro_active' ) ) {
	function codersly_is_pro_active() {
		if ( function_exists( 'codersly_shop_is_pro_active' ) ) {
			return codersly_shop_is_pro_active();
		}
		return false;
	}
}
