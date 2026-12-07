<?php
/**
 * Customizer: General -> Containers
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register container controls.
 */
add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp_customize ) {
		$section_id = 'codersly_section_containers';

		if ( ! $wp_customize->get_section( $section_id ) ) {
			$wp_customize->add_section(
				$section_id,
				array(
					'title'       => __( 'Containers', 'codersly-shop' ),
					'priority'    => 20,
					'panel'       => 'codersly_general_panel',
					'description' => __( 'Control the max-width of containers across the theme.', 'codersly-shop' ),
				)
			);
		}

		$items = array(
			'codersly_container_header'  => __( 'Header Container (px)', 'codersly-shop' ),
			'codersly_container_footer'  => __( 'Footer Container (px)', 'codersly-shop' ),
			'codersly_container_page'    => __( 'Page Container (px)', 'codersly-shop' ),
			'codersly_container_post'    => __( 'Post Container (px)', 'codersly-shop' ),
			'codersly_container_product' => __( 'Single Product Container (px)', 'codersly-shop' ),
		);

		foreach ( $items as $id => $label ) {
			$wp_customize->add_setting(
				$id,
				array(
					'default'           => 1200,
					'transport'         => 'refresh',
					'sanitize_callback' => function ( $value ) {
						$value = is_numeric( $value ) ? (int) $value : 1200;
						$value = max( 720, min( 1920, $value ) );
						return $value;
					},
				)
			);

			$description = '';
			if ( 'codersly_container_product' === $id ) {
				$description = __( 'Controls WooCommerce single product pages. If this option has never been saved, the Page Container width is used as fallback.', 'codersly-shop' );
			}

			$wp_customize->add_control(
				$id,
				array(
					'label'       => $label,
					'description' => $description,
					'section'     => $section_id,
					'type'        => 'number',
					'input_attrs' => array(
						'min'  => 720,
						'max'  => 1920,
						'step' => 10,
					),
				)
			);
		}
	},
	30
);

/**
 * Output container CSS variables and width overrides.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$header = (int) get_theme_mod( 'codersly_container_header', 1200 );
		$footer = (int) get_theme_mod( 'codersly_container_footer', 1200 );
		$page   = (int) get_theme_mod( 'codersly_container_page', 1200 );
		$post   = (int) get_theme_mod( 'codersly_container_post', 1200 );

		$product_raw = get_theme_mod( 'codersly_container_product', false );
		$product     = ( false === $product_raw || '' === $product_raw || null === $product_raw ) ? $page : (int) $product_raw;

		$header  = max( 720, min( 1920, $header ) );
		$footer  = max( 720, min( 1920, $footer ) );
		$page    = max( 720, min( 1920, $page ) );
		$post    = max( 720, min( 1920, $post ) );
		$product = max( 720, min( 1920, $product ) );

		$vars = ':root{'
			. '--codersly-container-header:' . $header . 'px;'
			. '--codersly-container-footer:' . $footer . 'px;'
			. '--codersly-container-page:' . $page . 'px;'
			. '--codersly-container-post:' . $post . 'px;'
			. '--codersly-container-product:' . $product . 'px;'
			. '}';

		$base_css  = $vars;
		$base_css .= '.bt-header-inner.container,.site-header .container{max-width:var(--codersly-container-header)!important;}';
		$base_css .= '.site-footer .container{max-width:var(--codersly-container-footer)!important;}';
		$base_css .= 'body.single-post .site-main>.container{max-width:var(--codersly-container-post)!important;}';
		$base_css .= 'body:not(.single-post):not(.single-product) .site-main>.container{max-width:var(--codersly-container-page)!important;}';
		$base_css .= 'body:not(.single-post):not(.single-product) .elementor-section.elementor-section-boxed>.elementor-container{max-width:var(--codersly-container-page)!important;}';
		$base_css .= 'body.single-post .elementor-section.elementor-section-boxed>.elementor-container{max-width:var(--codersly-container-post)!important;}';

		$product_css  = $vars;
		$product_css .= 'body.single-product .codersly-single-product-main{display:block!important;width:100%!important;max-width:none!important;}';
		$product_css .= 'body.single-product .site-main>.container,body.single-product .container.codersly-woo-container,body.single-product .container.codersly-single-product-container{width:100%!important;max-width:var(--codersly-container-product)!important;margin-left:auto!important;margin-right:auto!important;}';
		$product_css .= 'body.single-product div.product,body.single-product.woocommerce div.product,body.single-product .woocommerce div.product{width:100%!important;max-width:var(--codersly-container-product)!important;margin-left:auto!important;margin-right:auto!important;box-sizing:border-box!important;}';
		$product_css .= 'body.single-product .woocommerce-tabs,body.single-product .related.products,body.single-product .up-sells.upsells,body.single-product.woocommerce div.product>.woocommerce-tabs,body.single-product.woocommerce div.product>.related.products,body.single-product.woocommerce div.product>.up-sells.upsells,body.single-product.woocommerce div.product>section.related,body.single-product.woocommerce div.product>section.upsells{max-width:var(--codersly-container-product)!important;margin-left:auto!important;margin-right:auto!important;box-sizing:border-box!important;}';

		if ( wp_style_is( 'codersly-shop-main', 'enqueued' ) ) {
			wp_add_inline_style( 'codersly-shop-main', $base_css . $product_css );
		}

		// Load the product overrides after woocommerce.css too, so fixed 1200px rules cannot win.
		if ( wp_style_is( 'codersly-shop-woo', 'enqueued' ) ) {
			wp_add_inline_style( 'codersly-shop-woo', $product_css );
		}
	},
	99
);
