<?php
/**
 * Header Component: Account
 * Path: template-parts/headers/components/account.php
 *
 * Renders an account/login link or icon.
 * Controlled by Customizer: codersly_header_show_account
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Optional args (from parent template via $GLOBALS to avoid signature coupling).
$args = (
	isset( $GLOBALS['codersly_component_args'] ) &&
	is_array( $GLOBALS['codersly_component_args'] )
) ? $GLOBALS['codersly_component_args'] : array();

$class = ! empty( $args['class'] ) ? sanitize_html_class( $args['class'] ) : 'bt-header-account';

// Determine target URL (Woo > WP login).
$account_url = '';
if ( function_exists( 'codersly_get_account_url' ) ) {
	$account_url = codersly_get_account_url();
} elseif ( function_exists( 'wc_get_page_permalink' ) ) {
	$account_url = wc_get_page_permalink( 'myaccount' );
} else {
	$account_url = wp_login_url();
}

// User state (for screen reader text only).
$is_logged_in = is_user_logged_in();
?>
<div class="<?php echo esc_attr( $class ); ?>">
	<a class="bt-account-link" href="<?php echo esc_url( $account_url ); ?>">
		<?php if ( function_exists( 'codersly_icon' ) ) : ?>
			<?php codersly_icon( 'account', array( 'width' => 20, 'height' => 20, 'aria-hidden' => 'true' ) ); ?>
		<?php else : ?>
			<span class="dashicons dashicons-admin-users" aria-hidden="true"></span>
		<?php endif; ?>
		<span class="screen-reader-text">
			<?php
			echo $is_logged_in
				? esc_html__( 'My Account', 'codersly-shop' )
				: esc_html__( 'Login / Register', 'codersly-shop' );
			?>
		</span>
	</a>
</div>
