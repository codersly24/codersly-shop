<?php
/**
 * WooCommerce: Product archive with left sidebar + custom toolbar & pagination
 * Path: wp-content/themes/codersly-shop/woocommerce/archive-product.php
 *
 * - Left sidebar with widgets (or sensible fallbacks)
 * - Shop title + archive description
 * - Mobile product search under the header
 * - Result count + sorting toolbar
 * - Custom pagination wrapper
 *
 * @package CoderslyShop
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
?>

<div class="bt-shop-wrap container">

	<aside id="product-categories" class="bt-shop-sidebar">
		<?php
		/*
		 * Keep the useful built-in Shop filters visible even when the merchant has
		 * added only one or two widgets to Shop Sidebar. Previously, any configured
		 * widget disabled the entire fallback set.
		 */
		$sidebars        = wp_get_sidebars_widgets();
		$shop_widget_ids = isset( $sidebars['shop-sidebar'] ) && is_array( $sidebars['shop-sidebar'] )
			? array_values( $sidebars['shop-sidebar'] )
			: array();

		$has_widget_base = static function ( $base ) use ( $shop_widget_ids ) {
			foreach ( $shop_widget_ids as $widget_id ) {
				if ( 0 === strpos( (string) $widget_id, $base . '-' ) ) {
					return true;
				}
			}
			return false;
		};

		$has_onsale_products = false;
		foreach ( $shop_widget_ids as $widget_id ) {
			if ( 0 !== strpos( (string) $widget_id, 'woocommerce_products-' ) ) {
				continue;
			}

			$widget_number = absint( substr( (string) $widget_id, strlen( 'woocommerce_products-' ) ) );
			$settings      = get_option( 'widget_woocommerce_products', array() );
			if ( $widget_number && isset( $settings[ $widget_number ]['show'] ) && 'onsale' === $settings[ $widget_number ]['show'] ) {
				$has_onsale_products = true;
				break;
			}
		}

		// Categories should lead the sidebar when the merchant has not added one.
		if ( ! $has_widget_base( 'woocommerce_product_categories' ) ) {
			echo '<section class="widget"><h3 class="widget-title">' . esc_html__( 'Categories', 'codersly-shop' ) . '</h3>';
			the_widget(
				'WC_Widget_Product_Categories',
				array(
					'dropdown'     => 1,
					'show_count'   => 1,
					'hide_empty'   => 1,
					'hierarchical' => 1,
				)
			);
			echo '</section>';
		}

		// Render every widget configured in Appearance > Widgets.
		dynamic_sidebar( 'shop-sidebar' );

		// Add only the missing standard filters; never duplicate configured widgets.
		if ( ! $has_widget_base( 'woocommerce_price_filter' ) ) {
			echo '<section class="widget"><h3 class="widget-title">' . esc_html__( 'Filter by Price', 'codersly-shop' ) . '</h3>';
			the_widget( 'WC_Widget_Price_Filter' );
			echo '</section>';
		}

		if ( ! $has_widget_base( 'woocommerce_rating_filter' ) ) {
			echo '<section class="widget"><h3 class="widget-title">' . esc_html__( 'Customer Rating', 'codersly-shop' ) . '</h3>';
			the_widget( 'WC_Widget_Rating_Filter' );
			echo '</section>';
		}

		$has_file_type_filter = false;
		foreach ( $shop_widget_ids as $widget_id ) {
			if ( 0 !== strpos( (string) $widget_id, 'woocommerce_layered_nav-' ) ) {
				continue;
			}

			$widget_number = absint( substr( (string) $widget_id, strlen( 'woocommerce_layered_nav-' ) ) );
			$settings      = get_option( 'widget_woocommerce_layered_nav', array() );
			if ( $widget_number && isset( $settings[ $widget_number ]['attribute'] ) && 'pa_file_type' === $settings[ $widget_number ]['attribute'] ) {
				$has_file_type_filter = true;
				break;
			}
		}

		// File Type is available only when that WooCommerce attribute exists.
		if ( taxonomy_exists( 'pa_file_type' ) && ! $has_file_type_filter ) {
			echo '<section class="widget"><h3 class="widget-title">' . esc_html__( 'File Type', 'codersly-shop' ) . '</h3>';
			the_widget(
				'WC_Widget_Layered_Nav',
				array(
					'attribute'    => 'pa_file_type',
					'display_type' => 'list',
					'query_type'   => 'and',
				)
			);
			echo '</section>';
		}

		if ( ! $has_onsale_products ) {
			echo '<section class="widget"><h3 class="widget-title">' . esc_html__( 'On Sale', 'codersly-shop' ) . '</h3>';
			the_widget(
				'WC_Widget_Products',
				array(
					'number'  => 5,
					'show'    => 'onsale',
					'orderby' => 'date',
					'order'   => 'DESC',
				)
			);
			echo '</section>';
		}
		?>
	</aside>

	<main class="bt-shop-main">
		<?php
		// Opening wrapper/breadcrumbs/etc.
		do_action( 'woocommerce_before_main_content' );

		// Shop title.
		if ( apply_filters( 'woocommerce_show_page_title', true ) ) :
			$shop_id = wc_get_page_id( 'shop' );
			$title   = $shop_id > 0 ? get_the_title( $shop_id ) : get_the_archive_title();
			echo '<h1 class="bt-shop-title">' . esc_html( $title ) . '</h1>';
		endif;

		// Shop/term description.
		do_action( 'woocommerce_archive_description' );
		?>

		<!-- Mobile-only Product Search (Shop page content) -->
		<div class="shop-mobile-search" aria-label="<?php echo esc_attr__( 'Product search', 'codersly-shop' ); ?>">
			<?php
			get_search_form(
				array(
					'codersly_mode'     => 'product',
					'codersly_context'  => 'shop',
					'codersly_input_id' => 'bt-shop-product-search-field',
				)
			);
			?>
		</div>

		<?php
		if ( woocommerce_product_loop() ) :
			?>

			<!-- Toolbar: result count (left) + sorting (right) -->
			<div class="bt-shop-toolbar" style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin:10px 0 16px;">
				<div class="bt-shop-toolbar__left">
					<?php woocommerce_result_count(); ?>
				</div>
				<div class="bt-shop-toolbar__right">
					<?php woocommerce_catalog_ordering(); ?>
				</div>
			</div>

			<?php
			woocommerce_product_loop_start();

			if ( wc_get_loop_prop( 'total' ) ) {
				while ( have_posts() ) {
					the_post();
					do_action( 'woocommerce_shop_loop' );
					wc_get_template_part( 'content', 'product' );
				}
			}

			woocommerce_product_loop_end();
			?>

			<!-- Pagination (avoid after_shop_loop to prevent duplicates) -->
			<div class="bt-shop-pagination" style="margin-top:20px;">
				<?php woocommerce_pagination(); ?>
			</div>

			<?php
		else :
			do_action( 'woocommerce_no_products_found' );
		endif;

		// Closing wrapper.
		do_action( 'woocommerce_after_main_content' );
		?>
	</main>
</div>

<?php get_footer( 'shop' ); ?>
