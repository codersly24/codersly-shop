<?php
/**
 * Mini Cart (Dropdown)
 * File: wp-content/themes/codersly-shop/woocommerce/cart/mini-cart.php
 *
 * Clean, compact dropdown cart.
 * - Keeps WooCommerce hooks for compatibility
 * - Shows thumb, title (linked), price × qty, remove
 * - Subtotal + actions (View Cart, Checkout)
 *
 * @package CoderslyShop
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_mini_cart' );
?>

<div class="bt-mini-cart" role="dialog" aria-label="<?php esc_attr_e( 'Shopping cart', 'codersly-shop' ); ?>">
	<?php if ( ! WC()->cart->is_empty() ) : ?>

		<ul class="bt-mini-cart-items" aria-live="polite">
			<?php
			do_action( 'woocommerce_before_mini_cart_contents' );

			foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
				$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
				$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

				if (
					! $_product
					|| ! $_product->exists()
					|| $cart_item['quantity'] <= 0
					|| ! apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key )
				) {
					continue;
				}

				$product_name      = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
				$thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'woocommerce_thumbnail' ), $cart_item, $cart_item_key );
				$product_price     = apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );
				$product_permalink = apply_filters(
					'woocommerce_cart_item_permalink',
					$_product->is_visible() ? $_product->get_permalink( $cart_item ) : '',
					$cart_item,
					$cart_item_key
				);
				?>
				<li class="bt-mini-cart-item <?php echo esc_attr( apply_filters( 'woocommerce_mini_cart_item_class', 'mini_cart_item', $cart_item, $cart_item_key ) ); ?>">

					<div class="bt-mini-cart-thumb">
						<?php
						if ( empty( $product_permalink ) ) {
							// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							echo $thumbnail;
						} else {
							// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $thumbnail );
						}
						?>
					</div>

					<div class="bt-mini-cart-content">
						<h4 class="bt-mini-cart-title">
							<?php
							if ( empty( $product_permalink ) ) {
								echo wp_kses_post( $product_name );
							} else {
								printf(
									'<a href="%s">%s</a>',
									esc_url( $product_permalink ),
									wp_kses_post( $product_name )
								);
							}
							?>
						</h4>

						<?php
						// Variation/meta (size/color etc.).
						// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						echo wc_get_formatted_cart_item_data( $cart_item );
						?>

						<div class="bt-mini-cart-meta">
							<span class="quantity">
								<?php
								// translators: 1: quantity 2: price.
								echo wp_kses_post(
									sprintf(
										_x( '%1$s × %2$s', 'qty × price', 'codersly-shop' ),
										esc_html( $cart_item['quantity'] ),
										$product_price
									)
								);
								?>
							</span>
						</div>

						<?php
						// Remove link.
						// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						echo apply_filters(
							'woocommerce_cart_item_remove_link',
							sprintf(
								'<a href="%s"
									class="remove remove_from_cart_button"
									aria-label="%s"
									data-product_id="%s"
									data-cart_item_key="%s"
									data-product_sku="%s">&times;</a>',
								esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
								esc_attr__( 'Remove this item', 'codersly-shop' ),
								esc_attr( $product_id ),
								esc_attr( $cart_item_key ),
								esc_attr( $_product->get_sku() )
							),
							$cart_item_key
						);
						?>
					</div>
				</li>
				<?php
			}

			do_action( 'woocommerce_mini_cart_contents' );
			?>
		</ul>

		<div class="bt-mini-cart-total">
			<strong><?php esc_html_e( 'Subtotal:', 'codersly-shop' ); ?></strong>
			<?php
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo WC()->cart->get_cart_subtotal();
			?>
		</div>

		<?php do_action( 'woocommerce_widget_shopping_cart_before_buttons' ); ?>

		<p class="bt-mini-cart-buttons">
			<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="bt-btn bt-btn--secondary wc-forward">
				<?php esc_html_e( 'View Cart', 'codersly-shop' ); ?>
			</a>
			<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="bt-btn bt-btn--primary checkout wc-forward">
				<?php esc_html_e( 'Checkout', 'codersly-shop' ); ?>
			</a>
		</p>

	<?php else : ?>

		<p class="bt-mini-cart-empty">
			<?php esc_html_e( 'No products in the cart.', 'codersly-shop' ); ?>
		</p>

	<?php endif; ?>
</div>

<?php do_action( 'woocommerce_after_mini_cart' ); ?>
