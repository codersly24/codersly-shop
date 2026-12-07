<?php
/**
 * Pro Header Variant 2
 * Layout: Logo + Menu • Actions (Search, Upload, Cart, Account)
 * Mobile: Drawer + single search below header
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
// Fallback header manager so file does not break if theme functions are missing.
if ( ! function_exists( 'codersly_shop_header_manager' ) ) {
	function codersly_shop_header_manager() {
		return new class() {
			public function render_zone() {}
			public function render_component() {}
		};
	}
}

$classes = array( 'bt-header', 'bt-header--v2', 'bt-header--pro' );

// Desktop sticky (separate mobile toggle below).
if ( get_theme_mod( 'codersly_shop_header_sticky', false ) ) {
    $classes[] = 'bt-header--sticky';
}
// An independent class allows mobile sticky without enabling desktop sticky.
if ( get_theme_mod( 'codersly_shop_header_sticky_mobile', false ) ) {
	$classes[] = 'bt-header--sticky-mobile';
}
?>

<header class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" role="banner" aria-label="<?php esc_attr_e( 'Site header', 'codersly-shop' ); ?>">
	<div class="bt-header-inner container" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;padding:.6rem 0;">

		<!-- Left: Hamburger + Logo + Primary Menu -->
		<div class="bt-header-left" style="display:flex;align-items:center;gap:1rem;flex:1;">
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

			<?php codersly_shop_header_slot( 'left_end', '2' ); ?>

			<nav class="bt-primary-menu" aria-label="<?php esc_attr_e( 'Primary menu', 'codersly-shop' ); ?>" style="flex:1;">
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
			</nav>
			<?php codersly_shop_header_slot( 'menu_after', '2' ); ?>
		</div>

		<!-- Right: Actions (Search, Upload, Cart, Account) -->
		<div class="bt-header-right" style="display:flex;align-items:center;gap:.6rem;">
			<?php codersly_shop_header_slot( 'right_start', '2' ); ?>
			<?php
			if ( function_exists( 'codersly_shop_header_component' ) ) {

				// Search (desktop only).
				if ( codersly_shop_should_render_header_search( 'desktop' ) && ! wp_is_mobile() ) {
					echo '<div style="display:inline-flex;align-items:center;">';
					codersly_shop_header_component( 'search' );
					echo '</div>';
				}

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
					echo '<div style="display:inline-flex;align-items:center;">';
					codersly_shop_header_component( 'cart' );
					echo '</div>';
				}

				// Account.
				if ( get_theme_mod( 'codersly_shop_header_show_account', true ) ) {
					echo '<div style="display:inline-flex;align-items:center;">';
					codersly_shop_header_component( 'account' );
					echo '</div>';
				}
			}
			?>
			<?php codersly_shop_header_slot( 'right_end', '2' ); ?>
		</div>
	</div>
</header>


<!-- Mobile header search: page rules are supplied by the Codersly Shop Add-on. -->
<?php if ( codersly_shop_should_render_header_search( 'mobile' ) ) : ?>
<div class="bt-header-search--mobile">
	<?php codersly_shop_render_header_search( 'mobile' ); ?>
</div>
<?php endif; ?>

<!-- Mobile drawer -->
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

		<?php codersly_shop_header_slot( 'drawer_menu', '2' ); ?>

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