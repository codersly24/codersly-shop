<?php
/**
 * Title: Hero Default
 * Slug: codersly-shop/hero-default
 * Categories: codersly-shop, featured, hero
 * Block Types: core/post-content
 *
 * @package CoderslyShop
 */
?>

<!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() . '/assets/images/placeholders/hero.jpg' ); ?>","dimRatio":50,"minHeight":100,"minHeightUnit":"vh","align":"full","contentPosition":"center center"} -->
<div class="wp-block-cover alignfull" style="min-height:100vh">
	<span aria-hidden="true" class="wp-block-cover__background has-background-dim"></span>
	<img
		class="wp-block-cover__image-background"
		alt="<?php esc_attr_e( 'Hero background', 'codersly-shop' ); ?>"
		src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/placeholders/hero.jpg' ); ?>"
		data-object-fit="cover"
	/>

	<div class="wp-block-cover__inner-container" style="display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;height:100%">
		<!-- wp:heading {"textAlign":"center","level":1,"style":{"typography":{"fontSize":"2.8rem","fontWeight":"700"}},"textColor":"background"} -->
		<h1 class="has-text-align-center has-background-color has-text-color" style="font-size:2.8rem;font-weight:700">
			<?php
			printf(
				esc_html__( 'Welcome to %s', 'codersly-shop' ),
				esc_html( get_bloginfo( 'name' ) )
			);
			?>
		</h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","textColor":"background","style":{"typography":{"fontSize":"1.25rem"}}} -->
		<p class="has-text-align-center has-background-color has-text-color" style="font-size:1.25rem">
			<?php esc_html_e( 'A clean, modern WooCommerce store for your products.', 'codersly-shop' ); ?>
		</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
		<div class="wp-block-buttons" style="margin-top:1.5rem">
			<!-- wp:button {"backgroundColor":"primary","textColor":"background","style":{"border":{"radius":"8px"}}} -->
			<div class="wp-block-button">
				<a
					class="wp-block-button__link has-background-color has-primary-background-color has-text-color"
					href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"
					style="border-radius:8px"
				>
					<?php esc_html_e( 'Shop now', 'codersly-shop' ); ?>
				</a>
			</div>
			<!-- /wp:button -->

			<!-- wp:button {"backgroundColor":"secondary","textColor":"background","style":{"border":{"radius":"8px"}}} -->
			<div class="wp-block-button">
				<a
					class="wp-block-button__link has-background-color has-secondary-background-color has-text-color"
					href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' ) ); ?>"
					style="border-radius:8px"
				>
					<?php esc_html_e( 'My account', 'codersly-shop' ); ?>
				</a>
			</div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
</div>
<!-- /wp:cover -->
