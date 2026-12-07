<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Codersly Shop – Colors (Free/Core)
 *
 * Requirements (per rebrand split):
 * - Keep ONLY 3 minimal color controls in Theme (FREE):
 *     - Site Title, Site Background, Footer Color
 * - Advanced/preset colors are added by the Codersly Shop Add-on plugin after
 *   demo import (from preset JSON).
 * - Keep everything inside ONE section: Customizing → General → Colors
 */

add_action( 'customize_register', function( $wp_customize ) {

    $section_id = 'codersly_wc_colors';

    if ( ! $wp_customize->get_section( $section_id ) ) {
        $wp_customize->add_section( $section_id, [
            'title'    => __( 'Colors', 'codersly-shop' ),
            'priority' => 60,
            'panel'    => 'codersly_general_panel',
        ] );
    }

    $add_color = function( string $id, string $label, string $default = '' ) use ( $wp_customize, $section_id ) {
        if ( $wp_customize->get_setting( $id ) ) {
            return;
        }

        $wp_customize->add_setting( $id, [
            'default'           => $default,
            'type'              => 'theme_mod',
            'transport'         => 'refresh',
            'sanitize_callback' => 'sanitize_hex_color',
        ] );

        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, [
            'label'    => $label,
            'section'  => $section_id,
            'settings' => $id,
        ] ) );
    };

    // Minimal defaults (always shown in free theme).
    $add_color( 'codersly_color_site_title', __( 'Site Title', 'codersly-shop' ),       '#111111' );
    $add_color( 'codersly_color_site_bg',    __( 'Site Background', 'codersly-shop' ),  '#ffffff' );
    // Keep key name as footer_bg (used by presets), but label it as “Footer Color”.
    $add_color( 'codersly_color_footer_bg',  __( 'Footer Color', 'codersly-shop' ),     '#111111' );

}, 30 );

/**
 * Ensure ONLY the 3 free/core color controls are visible in Customizer,
 * UNLESS the add-on plugin is active & premium is enabled.
 */
add_action( 'customize_register', function( $wp_customize ) {
    // If the add-on plugin is active & premium is enabled, allow it to expose
    // additional color controls (from demo preset JSON) in this same section.
    if ( function_exists( 'codersly_is_premium_active' ) && codersly_is_premium_active() ) {
        return;
    }

    $allow = [
        'codersly_color_site_title',
        'codersly_color_site_bg',
        'codersly_color_footer_bg',
    ];

    foreach ( $wp_customize->settings() as $setting ) {
        $id = (string) $setting->id;
        if ( 0 === strpos( $id, 'codersly_color_' ) && ! in_array( $id, $allow, true ) ) {
            // Remove any control bound to this setting.
            foreach ( $wp_customize->controls() as $control ) {
                if ( isset( $control->settings ) && $control->settings === $id ) {
                    $wp_customize->remove_control( $control->id );
                }
            }
            // Keep the theme_mod itself (so presets can still apply), just hide the setting UI.
            // NOTE: Do NOT remove_setting() here.
        }
    }
}, 1000 );

/**
 * Remove other color sections to avoid duplicates.
 */
add_action( 'customize_register', function( $wp_customize ) {
    $remove = [
        'colors', // Core WP color section (avoid confusion)
        'woocommerce_colors',
    ];

    foreach ( $remove as $id ) {
        if ( $wp_customize->get_section( $id ) ) {
            $wp_customize->remove_section( $id );
        }
    }
}, 999 );
