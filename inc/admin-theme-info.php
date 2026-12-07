<?php
/**
 * Theme Info admin page for Codersly Shop.
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Appearance > Theme Info.
 *
 * @return void
 */
function codersly_shop_register_theme_info_page() {
	add_theme_page(
		__( 'Codersly Shop Theme Info', 'codersly-shop' ),
		__( 'Theme Info', 'codersly-shop' ),
		'edit_theme_options',
		'codersly-shop-theme-info',
		'codersly_shop_render_theme_info_page'
	);
}
add_action( 'admin_menu', 'codersly_shop_register_theme_info_page' );

/**
 * Load Theme Info styles only on this screen.
 *
 * @param string $hook_suffix Current admin page hook suffix.
 * @return void
 */
function codersly_shop_theme_info_assets( $hook_suffix ) {
	if ( 'appearance_page_codersly-shop-theme-info' !== $hook_suffix ) {
		return;
	}

	$css_rel = 'assets/css/admin-theme-info.css';
	wp_enqueue_style(
		'codersly-shop-admin-theme-info',
		CODERSLY_SHOP_URI . $css_rel,
		array( 'dashicons' ),
		codersly_shop_file_version( $css_rel )
	);
}
add_action( 'admin_enqueue_scripts', 'codersly_shop_theme_info_assets' );

/**
 * Determine whether the companion Codersly Shop Add-on is active.
 *
 * This check is intentionally local and performs no remote requests.
 *
 * @return bool
 */
function codersly_shop_is_addon_active_for_info() {
	return function_exists( 'codersly_is_premium_active' )
		|| function_exists( 'codersly_shop_render_import_wizard_page' );
}

/**
 * Render Appearance > Theme Info.
 *
 * @return void
 */
function codersly_shop_render_theme_info_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to access this page.', 'codersly-shop' ) );
	}

	$support_url       = 'https://codersly.com/support/';
	$addon_docs_url    = 'https://codersly.com/codersly-shop-add-on-documentation/';
	$review_url        = function_exists( 'codersly_shop_review_action_url' ) ? codersly_shop_review_action_url() : codersly_shop_review_url();
	$customize_url     = admin_url( 'customize.php' );
	$site_url          = home_url( '/' );
	$theme             = wp_get_theme();
	$theme_version     = $theme->get( 'Version' );
	$addon_active      = codersly_shop_is_addon_active_for_info();
	$screenshot_path   = get_template_directory() . '/screenshot.png';
	$screenshot_url    = get_template_directory_uri() . '/screenshot.png';
	?>
	<div class="wrap codersly-shop-theme-info">
		<div class="codersly-shop-theme-info__hero">
			<div class="codersly-shop-theme-info__hero-copy">
				<p class="codersly-shop-theme-info__eyebrow"><?php esc_html_e( 'Codersly Shop', 'codersly-shop' ); ?></p>
				<h1><?php esc_html_e( 'Theme Info', 'codersly-shop' ); ?></h1>
				<p class="codersly-shop-theme-info__lead"><?php esc_html_e( 'Helpful links and quick actions for setting up, supporting, and reviewing Codersly Shop.', 'codersly-shop' ); ?></p>
				<div class="codersly-shop-theme-info__meta">
					<span class="codersly-shop-theme-info__badge">
						<?php
						printf(
							/* translators: %s: Theme version number. */
							esc_html__( 'Version %s', 'codersly-shop' ),
							esc_html( $theme_version )
						);
						?>
					</span>
				</div>
				<p class="codersly-shop-theme-info__hero-actions">
					<a class="button button-primary" href="<?php echo esc_url( $customize_url ); ?>"><?php esc_html_e( 'Customize Theme', 'codersly-shop' ); ?></a>
					<a class="button" href="<?php echo esc_url( $site_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View Site', 'codersly-shop' ); ?></a>
				</p>
			</div>
			<?php if ( file_exists( $screenshot_path ) ) : ?>
				<div class="codersly-shop-theme-info__preview" aria-hidden="true">
					<img src="<?php echo esc_url( $screenshot_url ); ?>" alt="" />
				</div>
			<?php endif; ?>
		</div>

		<h2 class="codersly-shop-theme-info__section-title"><?php esc_html_e( 'Resources', 'codersly-shop' ); ?></h2>
		<div class="codersly-shop-theme-info__grid">
			<div class="codersly-shop-theme-info__card">
				<span class="dashicons dashicons-sos codersly-shop-theme-info__card-icon" aria-hidden="true"></span>
				<h2><?php esc_html_e( 'Need help?', 'codersly-shop' ); ?></h2>
				<p><?php esc_html_e( 'Visit Codersly Support for help with setup, troubleshooting, and theme-related questions.', 'codersly-shop' ); ?></p>
				<p class="codersly-shop-theme-info__card-action">
					<a class="button button-secondary" href="<?php echo esc_url( $support_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Get Support', 'codersly-shop' ); ?></a>
				</p>
			</div>

			<?php if ( $addon_active ) : ?>
				<div class="codersly-shop-theme-info__card">
					<span class="dashicons dashicons-media-document codersly-shop-theme-info__card-icon" aria-hidden="true"></span>
					<h2><?php esc_html_e( 'Using Codersly Shop Add-on?', 'codersly-shop' ); ?></h2>
					<p><?php esc_html_e( 'Open the companion add-on documentation for activation, premium features, and add-on setup guidance.', 'codersly-shop' ); ?></p>
					<p class="codersly-shop-theme-info__card-action">
						<a class="button button-secondary" href="<?php echo esc_url( $addon_docs_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View Add-on Documentation', 'codersly-shop' ); ?></a>
					</p>
				</div>
			<?php endif; ?>

			<div class="codersly-shop-theme-info__card">
				<span class="dashicons dashicons-star-filled codersly-shop-theme-info__card-icon" aria-hidden="true"></span>
				<h2><?php esc_html_e( 'Enjoying Codersly Shop?', 'codersly-shop' ); ?></h2>
				<p><?php esc_html_e( 'Share your honest experience on WordPress.org. Your feedback helps improve the theme and helps other store owners.', 'codersly-shop' ); ?></p>
				<p class="codersly-shop-theme-info__card-action">
					<a class="button button-primary" href="<?php echo esc_url( $review_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Leave a Review', 'codersly-shop' ); ?></a>
				</p>
			</div>
		</div>

		<div class="codersly-shop-theme-info__privacy notice notice-info inline">
			<p><?php esc_html_e( 'These resource buttons only open their destination when you click them. This Theme Info page does not fetch remote data or send usage information to Codersly.', 'codersly-shop' ); ?></p>
		</div>
	</div>
	<?php
}
