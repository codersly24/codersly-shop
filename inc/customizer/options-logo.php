<?php
/**
 * Shared site logo with separate mobile-height control. Desktop sizing
 * remains managed by the existing Logo Max Height add-on setting.
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize the logo height to a safe, sensible pixel range.
 *
 * @param mixed $value The requested height.
 * @return int
 */
function codersly_shop_sanitize_header_logo_height( $value ) {
	return max( 16, min( 200, absint( $value ) ) );
}

/**
 * One shared logo for desktop and mobile. The licensed add-on retains its
 * existing "Logo Max Height (px)" desktop control. This theme adds only an
 * independent mobile height, avoiding duplicate desktop size controls.
 *
 * @param WP_Customize_Manager $wp_customize The Customizer manager.
 */
function codersly_shop_customize_register_device_logos( $wp_customize ) {
	// Keep the WordPress core logo setting and the current uploaded logo intact.
	$logo_control = $wp_customize->get_control( 'custom_logo' );
	if ( $logo_control ) {
		$logo_control->label       = __( 'Site Logo', 'codersly-shop' );
		$logo_control->description = __( 'The same logo is displayed on desktop and mobile.', 'codersly-shop' );
		$logo_control->priority    = 8;
	}

	// Desktop is already controlled by the existing "Logo Max Height (px)"
	// add-on setting. Do not register another desktop logo-size control.
	$wp_customize->add_setting(
		'codersly_shop_logo_height_mobile',
		array(
			'default'           => 30,
			'sanitize_callback' => 'codersly_shop_sanitize_header_logo_height',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'codersly_shop_logo_height_mobile',
		array(
			'label'       => __( 'Mobile Logo Max Height (px)', 'codersly-shop' ),
			'description' => __( 'Maximum height of the shared logo on mobile (16–200 px).', 'codersly-shop' ),
			'section'     => 'title_tagline',
			'priority'    => 11,
			'type'        => 'number',
			'input_attrs' => array( 'min' => 16, 'max' => 200, 'step' => 1 ),
		)
	);
}
add_action( 'customize_register', 'codersly_shop_customize_register_device_logos', 35 );

/**
 * Rename the existing licensed add-on desktop logo-height control for clarity.
 * Do not create a new control or setting: retain the add-on's saved value,
 * sanitization, limits, and frontend rendering unchanged.
 * Run after the add-on has registered its Customizer controls.
 *
 * @param WP_Customize_Manager $wp_customize The Customizer manager.
 */
function codersly_shop_relabel_desktop_logo_size_control( $wp_customize ) {
    foreach ( $wp_customize->controls() as $control ) {
        if ( 'Logo Max Height (px)' === trim( wp_strip_all_tags( (string) $control->label ) ) ) {
            $control->label = __( 'Desktop Logo Size (px)', 'codersly-shop' );
        }
    }
}
add_action( 'customize_register', 'codersly_shop_relabel_desktop_logo_size_control', 99999 );
