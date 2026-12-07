<?php
/**
 * Pro Header Variant 3
 * Layout: Logo (Left) • Menu • Search • Cart • Account • Upload (Right)
 * - Desktop: header search visible
 * - Mobile: header search hidden (mobile search is shown below header)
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
// Fallback when header manager is missing (keeps file from fatally breaking).
if ( ! function_exists( 'codersly_shop_header_manager' ) ) {
	function codersly_shop_header_manager() {
		return new class() {
			public function render_zone() {}
			public function render_component() {}
		};
	}
}

$hm      = codersly_shop_header_manager();
$variant = '3';

$classes = array( 'bt-header', 'bt-header--v3', 'bt-header--pro' );

// Sticky header toggle via Customizer (new prefix).
if ( get_theme_mod( 'codersly_shop_header_sticky', false ) ) {
	$classes[] = 'bt-header--sticky';
}
// An independent class allows mobile sticky without enabling desktop sticky.
if ( get_theme_mod( 'codersly_shop_header_sticky_mobile', false ) ) {
	$classes[] = 'bt-header--sticky-mobile';
}
?>
<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" role="banner" aria-label="<?php esc_attr_e( 'Site header', 'codersly-shop' ); ?>">
	<div class="bt-header-inner container" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;">

		<!-- Left: Hamburger + Logo -->
		<div class="bt-header-left" style="display:flex;align-items:center;gap:.75rem;">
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
					echo '<a class="bt-site-title__link" href="' . esc_url( home_url( '/' ) ) . '" style="font-weight:600;font-size:1rem;text-decoration:none;color:inherit;">' . esc_html( get_bloginfo( 'name' ) ) . '</a>';
				}
			}
			?>
			<?php codersly_shop_header_slot( 'left_end', '3' ); ?>
		</div>

		<!-- Middle: Menu + desktop search -->
		<div class="bt-header-center" style="flex:1;display:flex;align-items:center;justify-content:center;gap:1.25rem;">
			<nav class="bt-primary-menu" aria-label="<?php esc_attr_e( 'Primary menu', 'codersly-shop' ); ?>" style="flex:0 1 auto;">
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
			<?php codersly_shop_header_slot( 'menu_after', '3' ); ?>

			<?php
			// Desktop-only header search.
			if ( function_exists( 'codersly_shop_header_component' )
				&& codersly_shop_should_render_header_search( 'desktop' )
				&& ! wp_is_mobile()
			) {
				echo '<div class="bt-header-search-inline" style="flex-shrink:0;">';
				codersly_shop_header_component( 'search' );
				echo '</div>';
			}
			?>
		</div>

		<!-- Right: Cart • Account • Upload -->
		<div class="bt-header-right" style="display:flex;align-items:center;gap:.75rem;">
			<?php codersly_shop_header_slot( 'right_start', '3' ); ?>
			<?php if ( function_exists( 'codersly_shop_header_component' ) ) : ?>

				<?php
				// Cart
				if ( get_theme_mod( 'codersly_shop_header_show_cart', true ) ) :
					?>
					<div style="display:inline-flex;align-items:center;">
						<?php codersly_shop_header_component( 'cart' ); ?>
					</div>
				<?php endif; ?>

				<?php
				// Account
				if ( get_theme_mod( 'codersly_shop_header_show_account', true ) ) :
					?>
					<div style="display:inline-flex;align-items:center;">
						<?php codersly_shop_header_component( 'account' ); ?>
					</div>
				<?php endif; ?>

				<?php
				// Upload button
				if ( get_theme_mod( 'codersly_shop_header_show_upload', true ) ) :
					codersly_shop_header_component(
						'upload',
						array(
							'label' => get_theme_mod( 'codersly_shop_header_upload_label', __( 'Upload', 'codersly-shop' ) ),
						)
					);
				endif;
				?>

			<?php endif; ?>
			<?php codersly_shop_header_slot( 'right_end', '3' ); ?>
		</div>
	</div>
</div>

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

		<?php codersly_shop_header_slot( 'drawer_menu', '3' ); ?>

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