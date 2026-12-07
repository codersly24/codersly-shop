<?php
/**
 * Search form template.
 *
 * Keeps all theme search forms filterable through WordPress get_search_form()
 * while preserving the theme's existing header and WooCommerce search markup.
 *
 * @package Codersly_Shop
 *
 * @var array $args Arguments passed by get_search_form().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$codersly_args    = isset( $args ) && is_array( $args ) ? $args : array();
$codersly_mode    = isset( $codersly_args['codersly_mode'] ) ? sanitize_key( (string) $codersly_args['codersly_mode'] ) : 'all';
$codersly_context = isset( $codersly_args['codersly_context'] ) ? sanitize_key( (string) $codersly_args['codersly_context'] ) : 'default';
$codersly_input_id = isset( $codersly_args['codersly_input_id'] ) ? sanitize_html_class( (string) $codersly_args['codersly_input_id'] ) : 's';

if ( ! in_array( $codersly_mode, array( 'product', 'blog', 'all' ), true ) ) {
	$codersly_mode = 'all';
}

if ( 'shop' === $codersly_context ) :
	?>
	<form role="search" method="get" class="woocommerce-product-search bt-shop-product-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="screen-reader-text" for="<?php echo esc_attr( $codersly_input_id ); ?>"><?php esc_html_e( 'Search products', 'codersly-shop' ); ?></label>
		<input
			id="<?php echo esc_attr( $codersly_input_id ); ?>"
			type="search"
			class="search-field"
			placeholder="<?php echo esc_attr__( 'Search products…', 'codersly-shop' ); ?>"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			name="s"
			autocomplete="off"
		/>
		<button type="submit" value="<?php echo esc_attr_x( 'Search', 'submit button', 'codersly-shop' ); ?>" aria-label="<?php echo esc_attr__( 'Search products', 'codersly-shop' ); ?>">
			<span class="dashicons dashicons-search" aria-hidden="true"></span>
		</button>
		<input type="hidden" name="post_type" value="product" />
	</form>
	<?php
elseif ( 'header' === $codersly_context ) :
	$codersly_form_class  = 'codersly-search-form';
	$codersly_label       = __( 'Search all', 'codersly-shop' );
	$codersly_placeholder = __( 'Search all…', 'codersly-shop' );

	if ( 'product' === $codersly_mode ) {
		$codersly_form_class .= ' codersly-product-search-form';
		$codersly_label       = __( 'Search products', 'codersly-shop' );
		$codersly_placeholder = __( 'Search products…', 'codersly-shop' );
	} elseif ( 'blog' === $codersly_mode ) {
		$codersly_form_class .= ' codersly-blog-search-form';
		$codersly_label       = __( 'Search blog', 'codersly-shop' );
		$codersly_placeholder = __( 'Search blog…', 'codersly-shop' );
	} else {
		$codersly_form_class .= ' codersly-all-search-form';
	}
	?>
	<form role="search" method="get" class="<?php echo esc_attr( $codersly_form_class ); ?>" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="screen-reader-text" for="<?php echo esc_attr( $codersly_input_id ); ?>"><?php echo esc_html( $codersly_label ); ?></label>
		<?php if ( 'product' === $codersly_mode ) : ?>
			<input type="hidden" name="post_type" value="product" />
		<?php elseif ( 'blog' === $codersly_mode ) : ?>
			<input type="hidden" name="post_type" value="post" />
		<?php else : ?>
			<input type="hidden" name="search_scope" value="all" />
		<?php endif; ?>
		<input id="<?php echo esc_attr( $codersly_input_id ); ?>" type="search" class="codersly-search-input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( $codersly_placeholder ); ?>" />
		<button type="submit" class="codersly-search-btn" aria-label="<?php echo esc_attr__( 'Search', 'codersly-shop' ); ?>"><span class="dashicons dashicons-search" aria-hidden="true"></span></button>
	</form>
	<?php
else :
	$codersly_aria_label = '';
	if ( ! empty( $codersly_args['aria_label'] ) ) {
		$codersly_aria_label = ' aria-label="' . esc_attr( $codersly_args['aria_label'] ) . '"';
	}
	?>
	<form role="search"<?php echo $codersly_aria_label; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Attribute value escaped above. ?> method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label>
			<span class="screen-reader-text"><?php echo esc_html_x( 'Search for:', 'label', 'codersly-shop' ); ?></span>
			<input type="search" class="search-field" placeholder="<?php echo esc_attr_x( 'Search …', 'placeholder', 'codersly-shop' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" />
		</label>
		<input type="submit" class="search-submit" value="<?php echo esc_attr_x( 'Search', 'submit button', 'codersly-shop' ); ?>" />
	</form>
	<?php
endif;
