<?php
/**
 * Customizer Control: Sortable (Drag–Drop with Show/Hide)
 * File: inc/customizer/controls/class-sortable-control.php
 *
 * Usage (in a Customizer section):
 * ---------------------------------------------------------
 * $wp_customize->add_setting(
 *   'codersly_shop_header_components',
 *   array(
 *     'default'           => wp_json_encode( array(
 *       'enabled'  => array( 'logo', 'primary-menu', 'search', 'account', 'cart', 'upload' ),
 *       'disabled' => array(),
 *     ) ),
 *     // JSON string; sanitize as text (we re-sanitize inside control as well).
 *     'sanitize_callback' => 'codersly_shop_customize_sanitize_text',
 *     'transport'         => 'postMessage',
 *   )
 * );
 *
 * $wp_customize->add_control(
 *   new Codersly_WooCommerce_Sortable_Control(
 *     $wp_customize,
 *     'codersly_shop_header_components',
 *     array(
 *       'label'       => __( 'Header Components', 'codersly-shop' ),
 *       'description' => __( 'Drag items between Enabled and Disabled, and reorder within Enabled.', 'codersly-shop' ),
 *       'section'     => 'codersly_shop_section_header',
 *       'choices'     => array(
 *         'logo'         => __( 'Logo', 'codersly-shop' ),
 *         'site-title'   => __( 'Site Title', 'codersly-shop' ),
 *         'primary-menu' => __( 'Primary Menu', 'codersly-shop' ),
 *         'search'       => __( 'Search', 'codersly-shop' ),
 *         'account'      => __( 'Account', 'codersly-shop' ),
 *         'cart'         => __( 'Cart', 'codersly-shop' ),
 *         'upload'       => __( 'Upload CTA', 'codersly-shop' ),
 *       ),
 *     )
 *   )
 * );
 * ---------------------------------------------------------
 *
 * Stored value is a JSON string:
 * {"enabled":["logo","primary-menu","search","account","cart","upload"],"disabled":[]}
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Codersly_WooCommerce_Sortable_Control' ) ) :

class Codersly_WooCommerce_Sortable_Control extends WP_Customize_Control {

	/**
	 * Control type.
	 *
	 * @var string
	 */
	public $type = 'codersly-shop-sortable';

	/**
	 * Available choices (slug => label).
	 *
	 * @var array
	 */
	public $choices = array();

	/**
	 * Enqueue required scripts/styles.
	 */
	public function enqueue() {
		wp_enqueue_script( 'jquery-ui-sortable' );

		// Tiny inline CSS (scoped).
		$css = '
		.customize-control-codersly-shop-sortable .bt-sortable-wrap{display:flex;gap:12px;flex-wrap:wrap}
		.customize-control-codersly-shop-sortable .bt-sortable-col{flex:1 1 220px;background:#fff;border:1px solid #ccd0d4;border-radius:6px;overflow:hidden}
		.customize-control-codersly-shop-sortable .bt-sortable-col h4{margin:0;padding:8px 10px;background:#f6f7f7;border-bottom:1px solid #e2e4e7;font-size:12px;text-transform:uppercase;letter-spacing:.02em;color:#4b5563}
		.customize-control-codersly-shop-sortable ul.bt-sortable-list{list-style:none;margin:0;padding:6px;min-height:42px}
		.customize-control-codersly-shop-sortable .bt-item{display:flex;align-items:center;justify-content:space-between;gap:8px;margin:6px 0;padding:8px 10px;background:#fff;border:1px solid #e2e4e7;border-radius:6px;cursor:move}
		.customize-control-codersly-shop-sortable .bt-item .bt-handle{opacity:.7}
		.customize-control-codersly-shop-sortable .bt-placeholder{height:34px;margin:6px 0;border:1px dashed #94a3b8;border-radius:6px}
		.customize-control-codersly-shop-sortable .bt-help{font-size:12px;color:#64748b;margin-top:6px}
		';
		wp_add_inline_style( 'customize-controls', $css );

		// Inline JS to serialize state.
		$js = "
		jQuery(function($){
			function serializeLists($control){
				var enabled = [], disabled = [];
				$control.find('ul.bt-enabled .bt-item').each(function(){ enabled.push($(this).data('key')); });
				$control.find('ul.bt-disabled .bt-item').each(function(){ disabled.push($(this).data('key')); });
				var json = JSON.stringify({enabled: enabled, disabled: disabled});
				$control.find('input.bt-sortable-input').val(json).trigger('change');
			}
			$('.customize-control-codersly-shop-sortable').each(function(){
				var \$c = $(this);
				var opts = {
					connectWith: \$c.find('ul.bt-sortable-list'),
					placeholder: 'bt-placeholder',
					forcePlaceholderSize: true,
					update: function(){ serializeLists(\$c); }
				};
				\$c.find('ul.bt-sortable-list').sortable(opts).disableSelection();
				// Initialize to ensure value reflects DOM (esp. after refresh).
				serializeLists(\$c);
			});
		});
		";
		wp_add_inline_script( 'jquery-ui-sortable', $js );
	}

	/**
	 * Render control content.
	 */
	public function render_content() {
		// Parse current value.
		$value = array(
			'enabled'  => array(),
			'disabled' => array(),
		);

		$raw = (string) $this->value();
		if ( ! empty( $raw ) ) {
			$decoded = json_decode( $raw, true );
			if ( is_array( $decoded ) ) {
				$value = wp_parse_args(
					array(
						'enabled'  => array(),
						'disabled' => array(),
					),
					$decoded
				);
				$value['enabled']  = array_values( array_unique( array_map( 'sanitize_key', (array) $value['enabled'] ) ) );
				$value['disabled'] = array_values( array_unique( array_map( 'sanitize_key', (array) $value['disabled'] ) ) );
			}
		}

		// Fallback: if enabled empty, fill with all choices initially.
		if ( empty( $value['enabled'] ) && ! empty( $this->choices ) ) {
			$value['enabled']  = array_keys( (array) $this->choices );
			$value['disabled'] = array();
		}

		// Ensure every choice appears in one of the lists.
		$all = array_keys( (array) $this->choices );
		foreach ( $all as $slug ) {
			if ( ! in_array( $slug, $value['enabled'], true ) && ! in_array( $slug, $value['disabled'], true ) ) {
				$value['disabled'][] = $slug;
			}
		}

		// Title/desc.
		if ( ! empty( $this->label ) ) {
			echo '<span class="customize-control-title">' . esc_html( $this->label ) . '</span>';
		}
		if ( ! empty( $this->description ) ) {
			echo '<span class="description customize-control-description">' . esc_html( $this->description ) . '</span>';
		}

		// Hidden input to store JSON.
		?>
		<input type="hidden" class="bt-sortable-input" <?php $this->link(); ?> value="<?php echo esc_attr( wp_json_encode( $value ) ); ?>" />

		<div class="bt-sortable-wrap">
			<div class="bt-sortable-col">
				<h4><?php esc_html_e( 'Enabled', 'codersly-shop' ); ?></h4>
				<ul class="bt-sortable-list bt-enabled">
					<?php foreach ( (array) $value['enabled'] as $key ) :
						if ( ! isset( $this->choices[ $key ] ) ) { continue; } ?>
						<li class="bt-item" data-key="<?php echo esc_attr( $key ); ?>">
							<span class="bt-label"><?php echo esc_html( $this->choices[ $key ] ); ?></span>
							<span class="bt-handle dashicons dashicons-move"></span>
						</li>
					<?php endforeach; ?>
				</ul>
				<p class="bt-help"><?php esc_html_e( 'Drag to reorder. Top appears first.', 'codersly-shop' ); ?></p>
			</div>

			<div class="bt-sortable-col">
				<h4><?php esc_html_e( 'Disabled', 'codersly-shop' ); ?></h4>
				<ul class="bt-sortable-list bt-disabled">
					<?php foreach ( (array) $value['disabled'] as $key ) :
						if ( ! isset( $this->choices[ $key ] ) ) { continue; } ?>
						<li class="bt-item" data-key="<?php echo esc_attr( $key ); ?>">
							<span class="bt-label"><?php echo esc_html( $this->choices[ $key ] ); ?></span>
							<span class="bt-handle dashicons dashicons-move"></span>
						</li>
					<?php endforeach; ?>
				</ul>
				<p class="bt-help"><?php esc_html_e( 'Drag items here to hide them.', 'codersly-shop' ); ?></p>
			</div>
		</div>
		<?php
	}
}

endif;
