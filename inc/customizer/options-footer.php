<?php
/**
 * Customizer: Footer Options
 * File: inc/customizer/options-footer.php
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Footer controls.
 *
 * @param WP_Customize_Manager $wp_customize
 * @return void
 */
function codersly_shop_customize_register_footer( $wp_customize ) {

	$wp_customize->add_section(
		'codersly_shop_section_footer',
		array(
			'title'       => __( 'Footers', 'codersly-shop' ),
			'priority'    => 70,
			'panel'       => 'codersly_general_panel',
			'description' => sprintf(
				/* translators: %s: theme name */
				__( 'Footer layout and copyright settings for %s.', 'codersly-shop' ),
				esc_html( wp_get_theme()->get( 'Name' ) )
			),
		)
	);

	$wp_customize->add_setting(
		'codersly_shop_footer_widgets_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'codersly_shop_customize_sanitize_checkbox',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'codersly_shop_footer_widgets_enabled',
		array(
			'label'       => __( 'Enable Footer Widgets', 'codersly-shop' ),
			'description' => __( 'Allow widget areas in footer columns.', 'codersly-shop' ),
			'section'     => 'codersly_shop_section_footer',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'codersly_shop_mobile_bottom_nav_enable',
		array(
			'default'           => true,
			'sanitize_callback' => 'codersly_shop_customize_sanitize_checkbox',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'codersly_shop_mobile_bottom_nav_enable',
		array(
			'label'       => __( 'Enable Mobile Bottom Navigation', 'codersly-shop' ),
			'description' => __( 'Shows a mobile bottom bar: Home, Shop, Cart, Account.', 'codersly-shop' ),
			'section'     => 'codersly_shop_section_footer',
			'type'        => 'checkbox',
		)
	);


	$wp_customize->add_setting(
		'codersly_shop_footer_columns',
		array(
			'default'           => 4,
			'sanitize_callback' => function ( $v ) {
				return codersly_shop_sanitize_int_range( $v, 1, 6, 4 );
			},
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'codersly_shop_footer_columns',
		array(
			'label'       => __( 'Footer Columns', 'codersly-shop' ),
			'description' => __( 'Number of widget columns in the footer.', 'codersly-shop' ),
			'section'     => 'codersly_shop_section_footer',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 1,
				'max'  => 6,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'codersly_shop_footer_copyright_text',
		array(
			'default'           => "Copyright [copyright] [current_year] [site_title] | Powered by [theme_author]",
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		'codersly_shop_footer_copyright_text',
		array(
			'label'       => __( 'Copyright', 'codersly-shop' ),
			'description' => __( 'Available tags: [copyright], [current_year], [site_title], [theme_author]. You can edit or remove the theme credit any time.', 'codersly-shop' ),
			'section'     => 'codersly_shop_section_footer',
			'type'        => 'textarea',
		)
	);

	if ( isset( $wp_customize->selective_refresh ) ) {


		$wp_customize->selective_refresh->add_partial(
			'codersly_shop_footer_copyright_partial',
			array(
				'selector'        => '.bt-footer-copyright',
				'settings'        => array( 'codersly_shop_footer_copyright_text' ),
				'render_callback' => function () {
					get_template_part( 'template-parts/footers/components/copyright' );
				},
			)
		);
	}
}
add_action( 'customize_register', 'codersly_shop_customize_register_footer', 40 );

