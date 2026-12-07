<?php
/**
 * Customizer: Header Options
 * File: inc/customizer/options-header.php
 *
 * - Header variant select (1–5) — Free unlocks only 1; Pro unlocks 2–5
 * - Independent desktop and mobile sticky header toggles
 * - Component toggles (Search, Account, Cart)
 * - Live-preview for common toggles
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Ensure sanitize helpers exist. */
if ( ! function_exists( 'codersly_shop_customize_sanitize_checkbox' ) ) {
	$sanitize_path = trailingslashit( get_template_directory() ) . 'inc/customizer/sanitize.php';

	if ( file_exists( $sanitize_path ) ) {
		require_once $sanitize_path;
	} else {
		// Fallback to security helpers if sanitize.php isn't available.
		require_once trailingslashit( get_template_directory() ) . 'inc/security.php';

		if ( ! function_exists( 'codersly_shop_customize_sanitize_checkbox' ) && function_exists( 'codersly_shop_sanitize_checkbox' ) ) {
			function codersly_shop_customize_sanitize_checkbox( $val ) {
				return codersly_shop_sanitize_checkbox( $val );
			}
		}

		if ( ! function_exists( 'codersly_shop_customize_sanitize_text' ) && function_exists( 'codersly_shop_sanitize_text' ) ) {
			function codersly_shop_customize_sanitize_text( $val ) {
				return codersly_shop_sanitize_text( $val );
			}
		}
	}
}

/**
 * Register Header settings & controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function codersly_shop_customize_register_header( $wp_customize ) {

	/**
	 * Panel: Header. WordPress cannot nest a panel inside another panel, so the
	 * header gets its own panel next to General. It holds three sections:
	 * Header Layout (this file), Search Rules and Buttons & Links (add-on).
	 */
	$wp_customize->add_panel(
		'codersly_header_panel',
		array(
			'title'       => __( 'Header', 'codersly-shop' ),
			'description' => __( 'Header layout, search rules, and custom buttons & links.', 'codersly-shop' ),
			'priority'    => 31,
		)
	);

	/**
	 * Section: Header Layout
	 */
	$wp_customize->add_section(
		'codersly_shop_section_header',
		array(
			'title'    => __( 'Header Layout', 'codersly-shop' ),
			'priority' => 10,
			'panel'    => 'codersly_header_panel',
		)
	);

	/**
	 * Header Variant
	 */
	$is_pro = function_exists( 'codersly_shop_is_pro_active' )
		? codersly_shop_is_pro_active()
		: (bool) apply_filters( 'codersly_shop/is_pro_active', false );

	// Define all header layouts (including Basic Header 1).
	$choices = array(
		'1' => __( 'Header 1 (Basic)', 'codersly-shop' ),
		'2' => __( 'Header 2 (Logo • Menu • Actions)', 'codersly-shop' ),
		'3' => __( 'Header 3 (Center Menu + Search)', 'codersly-shop' ),
		'4' => __( 'Header 4 (Topbar + Dual Row)', 'codersly-shop' ),
		'5' => __( 'Header 5 (Centered Menu)', 'codersly-shop' ),
	);

	// Add "(Pro)" label if Pro inactive.
	if ( ! $is_pro ) {
		foreach ( $choices as $key => $label ) {
			if ( '1' !== $key ) {
				$choices[ $key ] = sprintf( '%s %s', $label, __( '(Pro)', 'codersly-shop' ) );
			}
		}
	}

	// Allow Pro plugin or child theme to alter/extend choices.
	if ( has_filter( 'codersly_shop/header/variant_choices' ) ) {
		$choices = apply_filters( 'codersly_shop/header/variant_choices', $choices );
	}

	// Setting: variant.
	$wp_customize->add_setting(
		'codersly_shop_header_variant',
		array(
			'default'           => '1',
			'sanitize_callback' => function ( $v ) use ( $choices, $is_pro ) {
				$v = (string) $v;
				if ( ! $is_pro && '1' !== $v ) {
					return '1';
				}
				return array_key_exists( $v, $choices ) ? $v : '1';
			},
			'transport'         => 'refresh',
		)
	);

	// Control: variant.
	$wp_customize->add_control(
		'codersly_shop_header_variant',
		array(
			'label'       => __( 'Header Layout', 'codersly-shop' ),
			'description' => $is_pro
				? __( 'Choose your header layout.', 'codersly-shop' )
				: __( 'Upgrade to Codersly Shop Pro to unlock Header 2–5.', 'codersly-shop' ),
			'section'     => 'codersly_shop_section_header',
			'type'        => 'select',
			'choices'     => $choices,
		)
	);

	/**
	 * Menu alignment: move the primary menu left, centre or right.
	 */
	$wp_customize->add_setting(
		'codersly_shop_header_menu_align',
		array(
			'default'           => 'default',
			'sanitize_callback' => function ( $v ) {
				$v = sanitize_key( (string) $v );
				return in_array( $v, array( 'default', 'left', 'center', 'right' ), true ) ? $v : 'default';
			},
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'codersly_shop_header_menu_align',
		array(
			'label'       => __( 'Menu Alignment (Desktop)', 'codersly-shop' ),
			'description' => __( 'Move the header menu: Left (next to the logo), Center, or Right (next to the icons). "Layout default" keeps the layout\'s own position.', 'codersly-shop' ),
			'section'     => 'codersly_shop_section_header',
			'type'        => 'select',
			'choices'     => array(
				'default' => __( 'Layout default', 'codersly-shop' ),
				'left'    => __( 'Left', 'codersly-shop' ),
				'center'  => __( 'Center', 'codersly-shop' ),
				'right'   => __( 'Right', 'codersly-shop' ),
			),
		)
	);

	/**
	 * Independent Sticky Header controls
	 */
	$wp_customize->add_setting(
		'codersly_shop_header_sticky',
		array(
			'default'           => false,
			'sanitize_callback' => 'codersly_shop_customize_sanitize_checkbox',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		'codersly_shop_header_sticky',
		array(
			'label'       => __( 'Enable Sticky Header (Desktop)', 'codersly-shop' ),
			'description' => __( 'Keep the desktop header visible while scrolling. Does not affect mobile.', 'codersly-shop' ),
			'section'     => 'codersly_shop_section_header',
			'type'        => 'checkbox',
		)
	);

	/**
	 * Mobile sticky: separate from the existing desktop setting.
	 * Off by default so upgrading does not silently change mobile behavior.
	 */
	$wp_customize->add_setting(
		'codersly_shop_header_sticky_mobile',
		array(
			'default'           => false,
			'sanitize_callback' => 'codersly_shop_customize_sanitize_checkbox',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		'codersly_shop_header_sticky_mobile',
		array(
			'label'       => __( 'Enable Sticky Header (Mobile)', 'codersly-shop' ),
			'description' => __( 'Keep the mobile header visible while scrolling. Desktop setting is independent.', 'codersly-shop' ),
			'section'     => 'codersly_shop_section_header',
			'type'        => 'checkbox',
		)
	);

	/**
	 * Component toggles (Search, Account, Cart)
	 */
	$components = array(
		'search'  => __( 'Show Search', 'codersly-shop' ),
		'account' => __( 'Show Account Icon', 'codersly-shop' ),
		'cart'    => __( 'Show Cart Icon', 'codersly-shop' ),
	);

	foreach ( $components as $key => $label ) {
		$setting_id = "codersly_shop_header_show_{$key}";

		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => true,
				'sanitize_callback' => 'codersly_shop_customize_sanitize_checkbox',
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $label,
				'section' => 'codersly_shop_section_header',
				'type'    => 'checkbox',
			)
		);
	}

	/**
	 * Mobile sidebar (drawer): Login / Register item toggle.
	 * The "Show Account Icon" option only affects the header icon (desktop),
	 * so the mobile drawer item needs its own switch.
	 */
	$wp_customize->add_setting(
		'codersly_shop_drawer_show_account',
		array(
			'default'           => true,
			'sanitize_callback' => 'codersly_shop_customize_sanitize_checkbox',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		'codersly_shop_drawer_show_account',
		array(
			'label'       => __( 'Show Login / Register in mobile sidebar', 'codersly-shop' ),
			'description' => __( 'Show or hide the Login / Register (My Account) link inside the mobile menu sidebar.', 'codersly-shop' ),
			'section'     => 'codersly_shop_section_header',
			'type'        => 'checkbox',
		)
	);

	/**
	 * Selective refresh / live preview
	 */
	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'codersly_shop_header_partial',
			array(
				'selector'        => '#masthead',
				'render_callback' => function () {
					get_template_part(
						'template-parts/headers/header',
						(string) get_theme_mod( 'codersly_shop_header_variant', '1' )
					);
				},
				'settings'        => array(
					'codersly_shop_header_show_search',
					'codersly_shop_header_show_account',
					'codersly_shop_drawer_show_account',
					'codersly_shop_header_show_cart',
					'codersly_shop_header_sticky',
					'codersly_shop_header_sticky_mobile',
					'codersly_shop_header_variant',
				),
			)
		);
	}
}
add_action( 'customize_register', 'codersly_shop_customize_register_header', 30 );
