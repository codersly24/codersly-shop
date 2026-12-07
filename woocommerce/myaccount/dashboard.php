<?php
/**
 * WooCommerce Template Override: My Account Dashboard
 * File: woocommerce/myaccount/dashboard.php
 *
 * Custom dashboard layout for WooCommerce "My Account".
 * Focused on single-store WooCommerce (no marketplace/vendor logic).
 *
 * @package CoderslyShop
 */

defined( 'ABSPATH' ) || exit;

$current_user = wp_get_current_user();

// Keep WooCommerce core hooks for compatibility with other plugins.
do_action( 'woocommerce_account_dashboard' );
?>
<div class="bt-myaccount-dashboard">
	<h2 class="bt-dashboard-title">
		<?php
		printf(
			/* translators: %s: customer display name */
			esc_html__( 'Hello %s', 'codersly-shop' ),
			'<strong>' . esc_html( $current_user->display_name ) . '</strong>'
		);
		?>
	</h2>

	<p class="bt-dashboard-intro">
		<?php
		printf(
			wp_kses(
				/* translators: 1: Orders URL 2: Account details URL 3: Logout URL */
				__( 'From your account dashboard you can view your <a href="%1$s">recent orders</a>, manage your <a href="%2$s">account details</a>, and <a href="%3$s">logout</a>.', 'codersly-shop' ),
				array( 'a' => array( 'href' => array() ) )
			),
			esc_url( wc_get_endpoint_url( 'orders' ) ),
			esc_url( wc_get_endpoint_url( 'edit-account' ) ),
			esc_url( wc_get_endpoint_url( 'customer-logout' ) )
		);
		?>
	</p>

	<hr />

	<div class="bt-dashboard-grid" style="display:grid;gap:1rem;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));margin-top:1.5rem;">
		<a class="bt-dashboard-card" href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>">
			<span class="dashicons dashicons-list-view" aria-hidden="true"></span>
			<strong><?php esc_html_e( 'Orders', 'codersly-shop' ); ?></strong>
		</a>

		<a class="bt-dashboard-card" href="<?php echo esc_url( wc_get_endpoint_url( 'edit-account' ) ); ?>">
			<span class="dashicons dashicons-admin-users" aria-hidden="true"></span>
			<strong><?php esc_html_e( 'Account Details', 'codersly-shop' ); ?></strong>
		</a>

		<a class="bt-dashboard-card" href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address' ) ); ?>">
			<span class="dashicons dashicons-admin-home" aria-hidden="true"></span>
			<strong><?php esc_html_e( 'Addresses', 'codersly-shop' ); ?></strong>
		</a>

		<?php if ( wc_get_endpoint_url( 'downloads' ) ) : ?>
			<a class="bt-dashboard-card" href="<?php echo esc_url( wc_get_endpoint_url( 'downloads' ) ); ?>">
				<span class="dashicons dashicons-download" aria-hidden="true"></span>
				<strong><?php esc_html_e( 'Downloads', 'codersly-shop' ); ?></strong>
			</a>
		<?php endif; ?>

		<a class="bt-dashboard-card" href="<?php echo esc_url( wc_get_endpoint_url( 'customer-logout' ) ); ?>">
			<span class="dashicons dashicons-migrate" aria-hidden="true"></span>
			<strong><?php esc_html_e( 'Logout', 'codersly-shop' ); ?></strong>
		</a>
	</div>
</div>

<?php
/**
 * Notes:
 * - Uses standard WooCommerce hooks so other plugins remain compatible.
 * - Focused on single-store WooCommerce; no vendor or marketplace logic.
 */
