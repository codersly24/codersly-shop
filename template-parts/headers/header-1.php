<?php
/**
 * Header Variant 1 (CLEAN)
 * Desktop: Logo • Menu • Actions (Search, Cart, Account, CTA)
 * Mobile : Hamburger + Logo • Drawer menu (Account moved here)
 *          Mobile search under header (product-only in shop contexts; All Search elsewhere)
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'codersly_shop_header_manager' ) ) {
	require_once CODERSLY_SHOP_DIR . 'inc/class-codersly-shop-header-manager.php';
}

$hm      = codersly_shop_header_manager();
$variant = '1';

$classes = array( 'bt-header', 'bt-header--v1' );
if ( get_theme_mod( 'codersly_shop_header_sticky', false ) ) {
    $classes[] = 'bt-header--sticky';
}
// An independent class allows mobile sticky without enabling desktop sticky.
if ( get_theme_mod( 'codersly_shop_header_sticky_mobile', false ) ) {
	$classes[] = 'bt-header--sticky-mobile';
}
?>
<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" role="banner" aria-label="<?php esc_attr_e( 'Site header', 'codersly-shop' ); ?>">
	<div class="bt-header-inner container">

		<!-- Left: hamburger (mobile only) + Branding -->
		<div class="bt-header-left">
			<button
				class="bt-menu-toggle"
				type="button"
				aria-label="<?php esc_attr_e( 'Open menu', 'codersly-shop' ); ?>"
				aria-expanded="false"
			>
				<span class="dashicons dashicons-menu" aria-hidden="true"></span>
			</button>

			<?php
			// Branding zone (logo / site-title).
			$hm->render_zone( 'left', $variant );
			codersly_shop_header_slot( 'left_end', '1' );
			?>
		</div>

		<!-- Center: Primary menu (desktop only) -->
		<nav class="bt-primary-menu" aria-label="<?php esc_attr_e( 'Primary menu', 'codersly-shop' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'bt-menu-list',
					'fallback_cb'    => '__return_empty_string',
					'depth'          => 2,
				)
			);
			?>
		</nav>
		<?php codersly_shop_header_slot( 'menu_after', '1' ); ?>

		<!-- Right: Actions -->
		<div class="bt-header-right">
			<?php codersly_shop_header_slot( 'right_start', '1' ); ?>
			<?php
			// Zone layout.
			$zones       = (array) $hm->get_zone_layout( $variant );
			$right_items = isset( $zones['right'] ) ? (array) $zones['right'] : array();

			// Build right-side HTML, treating search as desktop-only.
			$right_html = '';
			foreach ( $right_items as $slug ) {
				if ( 'account' === $slug ) {
					continue; // handled separately below (desktop only).
				}

				ob_start();

				if ( 'search' === $slug ) {
					if ( codersly_shop_should_render_header_search( 'desktop' ) ) {
						echo '<div class="bt-desktop-only">';
						$hm->render_component( $slug );
						echo '</div>';
					}
				} else {
					$hm->render_component( $slug );
				}

				$right_html .= ob_get_clean();
			}

			// Print built actions.
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo $right_html;

			// Seller-like check (inline, Dokan-free).
			$is_seller_like = false;
			if ( is_user_logged_in() ) {
				$user_id = get_current_user_id();

				// Prefer Codersly WC / theme helpers.
				if ( function_exists( 'codersly_shop_is_vendor_user' ) ) {
					$is_seller_like = (bool) codersly_shop_is_vendor_user();
				} elseif ( function_exists( 'codersly_shop_is_user_seller' ) ) {
					$is_seller_like = (bool) codersly_shop_is_user_seller( $user_id );
				} else {
					$user = get_user_by( 'id', $user_id );
					if ( $user instanceof WP_User ) {
						if (
							user_can( $user, 'manage_options' ) ||
							user_can( $user, 'manage_woocommerce' ) ||
							user_can( $user, 'edit_products' ) ||
							user_can( $user, 'publish_products' )
						) {
							$is_seller_like = true;
						}
					}
				}
			}

			// Guest/customer fallback CTA if not present already.
			if (
				! $is_seller_like
				&& false === strpos( $right_html, 'bt-header-cta' )
				&& false === strpos( $right_html, 'bt-cta-btn' )
			) {
				get_template_part( 'template-parts/headers/components/cta-button' );
			}

			// Desktop-only Account icon.
			echo '<div class="bt-account-link bt-hide-on-mobile">';
			$hm->render_component( 'account' );
			echo '</div>';
			codersly_shop_header_slot( 'right_end', '1' );
			?>
		</div>
	</div>
</div>

<!-- Mobile header search: page rules are supplied by the Codersly Shop Add-on. -->
<?php if ( codersly_shop_should_render_header_search( 'mobile' ) ) : ?>
<div class="bt-header-search--mobile">
	<?php codersly_shop_render_header_search( 'mobile' ); ?>
</div>
<?php endif; ?>

<!-- Mobile Drawer -->
<div class="bt-drawer" aria-hidden="true" role="dialog" aria-modal="true">
	<button class="bt-drawer-close" aria-label="<?php esc_attr_e( 'Close menu', 'codersly-shop' ); ?>">&times;</button>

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

		<!-- Mobile-only My Account / Login -->
		<?php if ( get_theme_mod( 'codersly_shop_drawer_show_account', true ) ) : ?>
		<ul class="bt-drawer-menu">
			<li class="menu-item account-mobile-only">
				<a href="<?php
					echo esc_url(
						function_exists( 'wc_get_page_permalink' )
							? wc_get_page_permalink( 'myaccount' )
							: ( is_user_logged_in() ? admin_url( 'profile.php' ) : wp_login_url() )
					);
				?>">
					<?php
					echo is_user_logged_in()
						? esc_html__( 'My Account', 'codersly-shop' )
						: esc_html__( 'Login / Register', 'codersly-shop' );
					?>
				</a>
			</li>
		</ul>
		<?php endif; ?>

		<?php codersly_shop_header_slot( 'drawer_menu', '1' ); ?>

		<div class="bt-drawer-footer">
			<p><strong><?php esc_html_e( 'Site Info', 'codersly-shop' ); ?></strong></p>
			<?php
			if ( is_active_sidebar( 'footer-info' ) ) {
				dynamic_sidebar( 'footer-info' );
			} else {
				$admin_email = get_option( 'admin_email' );
				echo '<p>' . esc_html__( 'Add site info via Appearance › Widgets › Site Info.', 'codersly-shop' ) . '</p>';
				if ( $admin_email ) {
					printf(
						'<p>%s: %s</p>',
						esc_html__( 'Email', 'codersly-shop' ),
						esc_html( $admin_email )
					);
				}
			}
			?>
		</div>
		</div><!-- .bt-drawer-scroll -->
	</div>
</div>
