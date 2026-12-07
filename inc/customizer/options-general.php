<?php
/**
 * Customizer: General panel -> Preloader section
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'customize_register',
	function( WP_Customize_Manager $wp_customize ) {
		$section_id = 'codersly_shop_section_preloader';

		if ( ! $wp_customize->get_section( $section_id ) ) {
			$wp_customize->add_section(
				$section_id,
				array(
					'title'       => __( 'Preloader', 'codersly-shop' ),
					'description' => __( 'Control the page loading animation overlay.', 'codersly-shop' ),
					'panel'       => 'codersly_general_panel',
					'priority'    => 50,
				)
			);
		}

		$wp_customize->add_setting(
			'codersly_shop_enable_preloader',
			array(
				'default'           => true,
				'transport'         => 'refresh',
				'sanitize_callback' => 'codersly_shop_sanitize_checkbox',
			)
		);

		$wp_customize->add_control(
			'codersly_shop_enable_preloader',
			array(
				'type'        => 'checkbox',
				'section'     => $section_id,
				'label'       => __( 'Enable Preloader', 'codersly-shop' ),
				'description' => __( 'Show the loading animation overlay before the page becomes visible.', 'codersly-shop' ),
				'priority'    => 10,
			)
		);
	}
);
