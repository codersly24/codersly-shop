<?php
/**
 * Title: Footer – 4 Columns
 * Slug: codersly/footer-columns-4
 * Categories: codersly, footer
 * Block Types: core/template-part/footer
 *
 * @package CoderslyShop
 */
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"2rem","bottom":"2rem"}},"border":{"top":{"width":"1px"}}},"borderColor":"border"} -->
<div class="wp-block-group alignfull has-border-color has-border-border-color" style="border-top-width:1px;padding-top:2rem;padding-bottom:2rem">
	<div class="wp-block-group__inner-container">
		<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":"2rem"}}} -->
		<div class="wp-block-columns alignwide">
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}}} -->
				<div class="wp-block-group">
					<!-- wp:image {"sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"8px"},"spacing":{"margin":{"bottom":"0.5rem"}}},"className":"codersly-footer-logo"} -->
					<figure class="wp-block-image size-full has-custom-border codersly-footer-logo" style="border-radius:8px;margin-bottom:0.5rem">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/placeholders/logo-footer.svg' ); ?>" alt="<?php esc_attr_e( 'Site logo', 'codersly-shop' ); ?>" />
					</figure>
					<!-- /wp:image -->

					<!-- wp:paragraph {"textColor":"muted"} -->
					<p class="has-muted-color has-text-color">
						<?php esc_html_e( 'A modern WooCommerce store theme for clean, fast and conversion-focused shops.', 'codersly-shop' ); ?>
					</p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph -->
					<p>
						<strong><?php esc_html_e( 'Contact', 'codersly-shop' ); ?>:</strong><br />
						<?php
						$admin_email = get_option( 'admin_email' );
						if ( $admin_email ) {
							echo esc_html( $admin_email );
							echo '<br />';
						}
						esc_html_e( 'Add your store address here.', 'codersly-shop' );
						?>
					</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":4} -->
				<h4><?php esc_html_e( 'Shop', 'codersly-shop' ); ?></h4>
				<!-- /wp:heading -->

				<!-- wp:list -->
				<ul>
					<li><a href="#"><?php esc_html_e( 'New arrivals', 'codersly-shop' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'Best sellers', 'codersly-shop' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'On sale', 'codersly-shop' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'All products', 'codersly-shop' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'Gift cards', 'codersly-shop' ); ?></a></li>
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":4} -->
				<h4><?php esc_html_e( 'Customer Care', 'codersly-shop' ); ?></h4>
				<!-- /wp:heading -->

				<!-- wp:list -->
				<ul>
					<li><a href="#"><?php esc_html_e( 'How to order', 'codersly-shop' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'Shipping & returns', 'codersly-shop' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'Payment methods', 'codersly-shop' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'Support center', 'codersly-shop' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'FAQs', 'codersly-shop' ); ?></a></li>
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":4} -->
				<h4><?php esc_html_e( 'Company', 'codersly-shop' ); ?></h4>
				<!-- /wp:heading -->

				<!-- wp:list -->
				<ul>
					<li><a href="#"><?php esc_html_e( 'About us', 'codersly-shop' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'Careers', 'codersly-shop' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'Terms & conditions', 'codersly-shop' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'Privacy policy', 'codersly-shop' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'Contact', 'codersly-shop' ); ?></a></li>
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->

		<!-- wp:separator {"align":"wide","className":"is-style-wide"} -->
		<hr class="wp-block-separator alignwide is-style-wide" />
		<!-- /wp:separator -->

		<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
		<p class="has-text-align-center has-muted-color has-text-color">
			&copy;
			<?php
			echo esc_html( gmdate( 'Y' ) ) . ' ';
			echo esc_html( get_bloginfo( 'name' ) );
			echo '. ';
			esc_html_e( 'All rights reserved.', 'codersly-shop' );
			?>
		</p>
		<!-- /wp:paragraph -->
	</div>
</div>
<!-- /wp:group -->
