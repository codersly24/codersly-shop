<?php
/**
 * WooCommerce Template Override: Global Quantity Input
 * File: woocommerce/global/quantity-input.php
 *
 * Accessible quantity input with + / – controls.
 *
 * @package CoderslyShop
 */

defined( 'ABSPATH' ) || exit;

/* ---- Safe defaults (prevent undefined notices) ---- */
$input_id     = isset( $input_id ) ? $input_id : uniqid( 'qty_' );
$input_name   = isset( $input_name ) ? $input_name : 'quantity';
$input_value  = isset( $input_value ) ? $input_value : 1;
$min_value    = isset( $min_value ) ? $min_value : 1;
$max_value    = isset( $max_value ) ? $max_value : 0;
$step         = isset( $step ) ? $step : 1;
$type         = isset( $type ) ? $type : 'number';
$placeholder  = isset( $placeholder ) ? $placeholder : '';
$inputmode    = isset( $inputmode ) ? $inputmode : 'numeric';
$autocomplete = isset( $autocomplete ) ? $autocomplete : 'on';

/* Label fallback */
if ( empty( $label ) ) {
	$product_name = isset( $args['product_name'] ) ? wp_strip_all_tags( $args['product_name'] ) : '';
	$label        = $product_name
		? sprintf( _x( '%s quantity', 'product quantity label', 'codersly-shop' ), $product_name )
		: _x( 'Quantity', 'product quantity label', 'codersly-shop' );
}

if ( $max_value && $min_value === $max_value ) : ?>
	<div class="quantity hidden">
		<input
			type="hidden"
			id="<?php echo esc_attr( $input_id ); ?>"
			class="qty"
			name="<?php echo esc_attr( $input_name ); ?>"
			value="<?php echo esc_attr( $min_value ); ?>"
		/>
	</div>
<?php else : ?>
	<div class="quantity bt-qty" data-qty>
		<?php do_action( 'woocommerce_before_quantity_input_field' ); ?>

		<label class="screen-reader-text" for="<?php echo esc_attr( $input_id ); ?>">
			<?php echo esc_html( $label ); ?>
		</label>

		<button
			type="button"
			class="bt-qty__btn bt-qty__minus"
			aria-label="<?php esc_attr_e( 'Decrease quantity', 'codersly-shop' ); ?>"
			data-qty-minus
		>-</button>

		<input
			type="<?php echo esc_attr( $type ); ?>"
			<?php echo ( isset( $readonly ) && true === $readonly ) ? 'readonly="readonly"' : ''; ?>
			id="<?php echo esc_attr( $input_id ); ?>"
			class="input-text qty text bt-qty__input"
			step="<?php echo esc_attr( $step ); ?>"
			min="<?php echo esc_attr( $min_value ); ?>"
			<?php if ( 0 < $max_value ) : ?>
				max="<?php echo esc_attr( $max_value ); ?>"
			<?php endif; ?>
			name="<?php echo esc_attr( $input_name ); ?>"
			value="<?php echo esc_attr( $input_value ); ?>"
			title="<?php echo esc_attr_x( 'Qty', 'Product quantity input tooltip', 'codersly-shop' ); ?>"
			size="4"
			placeholder="<?php echo esc_attr( $placeholder ); ?>"
			inputmode="<?php echo esc_attr( $inputmode ); ?>"
			autocomplete="<?php echo esc_attr( $autocomplete ); ?>"
			aria-live="polite"
			aria-label="<?php echo esc_attr( $label ); ?>"
		/>

		<button
			type="button"
			class="bt-qty__btn bt-qty__plus"
			aria-label="<?php esc_attr_e( 'Increase quantity', 'codersly-shop' ); ?>"
			data-qty-plus
		>+</button>

		<?php do_action( 'woocommerce_after_quantity_input_field' ); ?>
	</div>
<?php endif; ?>
