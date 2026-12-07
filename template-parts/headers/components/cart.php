<?php
/**
 * Header Component: Cart
 * Path: template-parts/headers/components/cart.php
 *
 * Renders a cart icon with item count (WooCommerce).
 * Controlled by Customizer: codersly_header_show_cart
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Stop if WooCommerce isn't active.
if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

// Optional args from parent.
$args = (
	isset( $GLOBALS['codersly_component_args'] ) &&
	is_array( $GLOBALS['codersly_component_args'] )
) ? $GLOBALS['codersly_component_args'] : array();

$class = ! empty( $args['class'] ) ? sanitize_html_class( $args['class'] ) : 'bt-header-cart';

// Cart URL & count (guard if cart object missing on early AJAX).
$cart_url   = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
$cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
?>
<div class="<?php echo esc_attr( $class ); ?>">
	<a
		class="bt-cart-link"
		href="<?php echo esc_url( $cart_url ); ?>"
		aria-label="<?php esc_attr_e( 'View cart', 'codersly-shop' ); ?>"
	>
		<?php if ( function_exists( 'codersly_icon' ) ) : ?>
			<?php codersly_icon( 'cart', array( 'width' => 20, 'height' => 20, 'aria-hidden' => 'true' ) ); ?>
		<?php else : ?>
			<span class="dashicons dashicons-cart" aria-hidden="true"></span>
		<?php endif; ?>

		<?php
		// IMPORTANT:
		// Keep the count element in the DOM even when count is 0,
		// so WooCommerce cart fragments can replace/update it via AJAX.
		?>
		<span class="bt-cart-count" data-bt-cart-count data-count="<?php echo esc_attr( $cart_count ); ?>" aria-hidden="true"><?php echo ( $cart_count > 0 ) ? esc_html( number_format_i18n( $cart_count ) ) : ''; ?>
		</span>

		<?php if ( $cart_count > 0 ) : ?>
			<span class="screen-reader-text">
				<?php
				printf(
					/* translators: %s: number of items in the cart */
					esc_html(
						_n(
							'%s item in cart',
							'%s items in cart',
							$cart_count,
							'codersly-shop'
						)
					),
					esc_html( number_format_i18n( $cart_count ) )
				);
				?>
			</span>
		<?php endif; ?>
	</a>
</div>
