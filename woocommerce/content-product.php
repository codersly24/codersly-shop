<?php
/**
 * Product card (Loop)
 * File: wp-content/themes/codersly-shop/woocommerce/content-product.php
 *
 * Clean, compact markup for the grid. Matches Codersly Shop CSS classes.
 * - Proper badge (onsale), quick-view icon (top-right)
 * - Title/price sized for cards (title clamped via CSS)
 * - Add to Cart (AJAX) + Buy Now (simple & purchasable only)
 * - Falls back to a single “Read more” link for non-purchasable/variable products
 *
 * @package CoderslyShop
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

$product_id     = $product->get_id();
$permalink      = get_permalink( $product_id );
$is_simple      = $product->is_type( 'simple' );
$is_purchasable = $product->is_purchasable();
$is_free_product = ( (float) $product->get_price() === 0.0 );
$show_shop_buy_now = (bool) get_theme_mod( 'codersly_shop_show_buy_now_shop', true );

// Build Buy Now target: add to cart + go to checkout.
$buy_now_url = add_query_arg(
	array(
		'add-to-cart' => $product_id,
		'buy-now'     => 1, // Checkout redirect hook can look for this.
	),
	wc_get_checkout_url()
);
?>
<li <?php wc_product_class( 'bt-product-card', $product ); ?>>

	<div class="bt-product-thumb">
		<a class="bt-thumb-link" href="<?php echo esc_url( $permalink ); ?>">
			<?php
			// Capture sale badge to add theme classes for consistent styling with quickview.
			ob_start();
			woocommerce_show_product_loop_sale_flash(); // echoes <span class="onsale">Sale!</span>
			$sale_html = trim( ob_get_clean() );

			if ( $sale_html ) {
				// Add extra class so CSS can style it like quick-view icon and center it properly.
				$sale_html = str_replace( 'class="onsale"', 'class="onsale bt-badge bt-badge-sale"', $sale_html );
				// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo '<div class="bt-badges">' . $sale_html . '</div>';
			}

			// Thumbnail.
			woocommerce_template_loop_product_thumbnail();
			?>
		</a>

		<!-- Quick View -->
		<div class="bt-product-quickview">
			<a href="#"
			   class="bt-quickview-btn bt-badge bt-badge-quickview"
			   aria-label="<?php esc_attr_e( 'Quick view', 'codersly-shop' ); ?>">
				<span class="dashicons dashicons-visibility" aria-hidden="true"></span>
			</a>
		</div>
	</div>

	<div class="bt-product-info">
		<h3 class="bt-product-title bt-title-clamp">
			<a href="<?php echo esc_url( $permalink ); ?>"><?php the_title(); ?></a>
		</h3>

		<div class="bt-product-price">
			<?php woocommerce_template_loop_price(); ?>
		</div>

		<div class="bt-product-actions">
			<?php
			/**
			 * Show ONE of the following:
			 * 1) Add to Cart (AJAX) + Buy Now (only when simple & purchasable)
			 * 2) A single “Read more” link for others (variable / grouped / external / not purchasable)
			 */

			if ( $is_free_product ) {

				printf(
					'<a class="button button-sm bt-free-download-loop" href="%s" aria-label="%s">%s</a>',
					esc_url( $permalink ),
					esc_attr__( 'Free download', 'codersly-shop' ),
					esc_html__( 'Free Download', 'codersly-shop' )
				);

			} elseif ( $is_simple && $is_purchasable ) {

				// Default Woo add-to-cart (keeps AJAX on archive) — inject compact size class.
				ob_start();
				woocommerce_template_loop_add_to_cart();
				$add_html = ob_get_clean();

				if ( $add_html ) {
					// Add "button-sm" once into the first class="" attribute.
					$add_html = preg_replace( '/class="([^"]*)"/', 'class="$1 button-sm"', $add_html, 1 );
					// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					echo $add_html;
				}

				if ( $show_shop_buy_now ) {
					printf(
						'<a class="button button-sm buy-now bt-buy-now" href="%s" aria-label="%s">%s</a>',
						esc_url( $buy_now_url ),
						esc_attr__( 'Buy now', 'codersly-shop' ),
						esc_html__( 'Buy Now', 'codersly-shop' )
					);
				}

			} else {
				// Only ONE read more/details link.
				printf(
					'<a class="button button-sm bt-readmore" href="%s" aria-label="%s">%s</a>',
					esc_url( $permalink ),
					esc_attr__( 'View details', 'codersly-shop' ),
					esc_html__( 'Read more', 'codersly-shop' )
				);
			}
			?>
		</div>
	</div>

</li>
