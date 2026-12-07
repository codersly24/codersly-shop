<?php
/**
 * Pro Header Variant 4
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Topbar include
if ( file_exists( __DIR__ . '/topbar.php' ) ) {
	include_once __DIR__ . '/topbar.php';
}
/* ---------- Fallback Helper ---------- */
if ( ! function_exists( 'codersly_shop_header_manager' ) ) {
	function codersly_shop_header_manager() {
		return new class() {
			public function render_zone() {}
			public function render_component() {}
		};
	}
}

$classes = array( 'bt-header', 'bt-header--v4', 'bt-header--pro' );

// Desktop sticky header; mobile has its own independent toggle.
if ( get_theme_mod( 'codersly_shop_header_sticky', false ) ) {
	$classes[] = 'bt-header--sticky';
}
// An independent class allows mobile sticky without enabling desktop sticky.
if ( get_theme_mod( 'codersly_shop_header_sticky_mobile', false ) ) {
	$classes[] = 'bt-header--sticky-mobile';
}
?>

<!-- ==========================
     MAIN HEADER
========================== -->
<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" role="banner" aria-label="<?php esc_attr_e( 'Site header', 'codersly-shop' ); ?>">
	<div class="bt-header-inner container" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;padding:.7rem 0;flex-wrap:nowrap;">

		<!-- Left: Hamburger + Logo -->
		<div class="bt-header-left" style="display:flex;align-items:center;gap:.6rem;">
			<button class="bt-menu-toggle" type="button"
				aria-label="<?php esc_attr_e( 'Open menu', 'codersly-shop' ); ?>"
				aria-expanded="false">
				<span class="dashicons dashicons-menu" aria-hidden="true"></span>
			</button>

			<?php
			if ( function_exists( 'codersly_shop_site_branding' ) ) {
				codersly_shop_site_branding();
			} else {
				if ( codersly_shop_branding_show_logo() ) {
					the_custom_logo();
				}
				if ( codersly_shop_should_show_site_title() ) {
					echo '<a class="bt-site-title__link" href="' . esc_url( home_url( '/' ) ) . '" style="font-weight:600;font-size:1rem;text-decoration:none;color:#111827;">' . esc_html( get_bloginfo( 'name' ) ) . '</a>';
				}
			}
			?>
			<?php codersly_shop_header_slot( 'left_end', '4' ); ?>
		</div>

		<!-- Center: Search (desktop only visual; mobile uses dedicated block below) -->
		<div class="bt-header-center" style="flex:1;display:flex;justify-content:center;">
			<?php if ( codersly_shop_should_render_header_search( 'desktop' ) ) : ?>
				<?php codersly_shop_render_header_search( 'desktop' ); ?>
			<?php endif; ?>
			<?php codersly_shop_header_slot( 'menu_after', '4' ); ?>
		</div>

		<!-- Right: Actions -->
		<div class="bt-header-right" style="display:flex;align-items:center;gap:.7rem;">
			<?php codersly_shop_header_slot( 'right_start', '4' ); ?>
			<?php
			if ( function_exists( 'codersly_shop_header_component' ) ) {

				// Upload button.
				if ( get_theme_mod( 'codersly_shop_header_show_upload', true ) ) {
					codersly_shop_header_component(
						'upload',
						array(
							'label' => get_theme_mod( 'codersly_shop_header_upload_label', __( 'Upload', 'codersly-shop' ) ),
						)
					);
				}

				// Cart.
				if ( get_theme_mod( 'codersly_shop_header_show_cart', true ) ) {
					codersly_shop_header_component( 'cart' );
				}

				// Account.
				if ( get_theme_mod( 'codersly_shop_header_show_account', true ) ) {
					codersly_shop_header_component( 'account' );
				}
			}
			?>
			<?php codersly_shop_header_slot( 'right_end', '4' ); ?>
		</div>
	</div>

	<!-- Desktop Menu -->
	<nav class="bt-primary-menu" aria-label="<?php esc_attr_e( 'Primary menu', 'codersly-shop' ); ?>" style="border-top:1px solid #e5e7eb;">
		<div class="container">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'bt-menu-list',
					'fallback_cb'    => '__return_empty_string',
					'depth'          => 3,
				)
			);
			?>
		</div>
	</nav>
</div>

<!-- ==========================
     MOBILE SEARCH
     Page rules are supplied by the Codersly Shop Add-on.
========================== -->
<?php if ( codersly_shop_should_render_header_search( 'mobile' ) ) : ?>
<div class="bt-header-search--mobile">
	<?php codersly_shop_render_header_search( 'mobile' ); ?>
</div>
<?php endif; ?>

<!-- ==========================
     MOBILE DRAWER
========================== -->
<div class="bt-drawer" aria-hidden="true" role="dialog" aria-modal="true">
	<button class="bt-drawer-close" aria-label="<?php esc_attr_e( 'Close menu', 'codersly-shop' ); ?>">×</button>

	<div class="bt-drawer-inner">
		<div class="bt-drawer-scroll">
		<h3 class="bt-drawer-title"><?php esc_html_e( 'Menu', 'codersly-shop' ); ?></h3>

		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'bt-drawer-menu',
				'fallback_cb'    => '__return_empty_string',
				'depth'          => 0,
			)
		);
		?>

		<?php if ( get_theme_mod( 'codersly_shop_drawer_show_account', true ) ) : ?>
		<ul class="bt-drawer-menu">
			<li class="menu-item account-mobile-only">
				<a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' )
					? wc_get_page_permalink( 'myaccount' )
					: ( is_user_logged_in() ? admin_url( 'profile.php' ) : wp_login_url() ) ); ?>">
					<?php
					echo is_user_logged_in()
						? esc_html__( 'My Account', 'codersly-shop' )
						: esc_html__( 'Login / Register', 'codersly-shop' );
					?>
				</a>
			</li>
		</ul>
		<?php endif; ?>

		<?php codersly_shop_header_slot( 'drawer_menu', '4' ); ?>

		<div class="bt-drawer-footer">
			<p><strong><?php esc_html_e( 'Site Info', 'codersly-shop' ); ?></strong></p>
			<?php
			if ( is_active_sidebar( 'footer-info' ) ) {
				dynamic_sidebar( 'footer-info' );
			} else {
				$admin_email = get_option( 'admin_email' );
				echo '<p>' . esc_html__( 'Add site info via Appearance → Widgets → Site Info.', 'codersly-shop' ) . '</p>';
				if ( $admin_email ) {
					printf( '<p>%s: %s</p>', esc_html__( 'Email', 'codersly-shop' ), esc_html( $admin_email ) );
				}
			}
			?>
		</div>
		</div><!-- .bt-drawer-scroll -->
	</div>
</div>

