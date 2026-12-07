<?php
/**
 * Compatibility: Elementor
 * File: inc/compatibility/elementor.php
 *
 * - Declares support hints and template locations
 * - Provides a minimal "Elementor Canvas" page template loader (theme template too)
 * - Safe: no fatals if Elementor isn’t installed/active
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1) Elementor loaded helper (cheap check)
 */
function codersly_elementor_is_active() {
	return did_action( 'elementor/loaded' );
}

/**
 * 2) Register a theme location alias for Elementor Theme Builder (front-page)
 *    If Elementor Pro is active, users can design "front-page" and it will
 *    replace our front-page.php rendering (handled in front-page.php).
 *
 * @param \ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $elementor_theme_manager
 */
function codersly_elementor_register_locations( $elementor_theme_manager ) {
	// Safety: only run when Elementor Theme Builder exists.
	if ( ! codersly_elementor_is_active() || ! method_exists( $elementor_theme_manager, 'register_location' ) ) {
		return;
	}

	// Map a known location key "front-page".
	$elementor_theme_manager->register_location(
		'front-page',
		array(
			'label'           => __( 'Front Page', 'codersly-shop' ),
			'group'           => 'single',
			'edit_in_content' => true,
			'multiple'        => false,
			'public'          => true,
		)
	);
}
add_action( 'elementor/theme/register_locations', 'codersly_elementor_register_locations' );

/**
 * 3) Add body class when Elementor controls the current template location.
 *    Purely cosmetic hint so you can adjust small CSS differences if needed.
 *
 * @param string[] $classes
 * @return string[]
 */
function codersly_elementor_body_class( $classes ) {
	if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'front-page' ) ) {
		$classes[] = 'elementor-controls-front-page';
	}
	return $classes;
}
add_filter( 'body_class', 'codersly_elementor_body_class' );

/**
 * 4) Provide a programmatic "Elementor Canvas" template for pages if users
 *    pick the bundled page template file (page-templates/template-elementor-canvas.php).
 *    The physical template file will be provided separately in page-templates/.
 *
 *    This keeps the editor tidy if Elementor is present; otherwise
 *    the template simply acts as a blank full-width wrapper.
 *
 * @param array $post_templates
 * @return array
 */
function codersly_register_page_templates( $post_templates ) {
	$post_templates['page-templates/template-elementor-canvas.php'] = __( 'Elementor Canvas (Codersly Shop)', 'codersly-shop' );
	return $post_templates;
}
add_filter( 'theme_page_templates', 'codersly_register_page_templates' );

/**
 * Load our custom Elementor Canvas template file if selected.
 *
 * @param string $template
 * @return string
 */
function codersly_load_custom_page_template( $template ) {
	if ( is_singular( 'page' ) ) {
		$chosen = get_page_template_slug( get_queried_object_id() );
		if ( 'page-templates/template-elementor-canvas.php' === $chosen ) {
			$path = trailingslashit( get_template_directory() ) . 'page-templates/template-elementor-canvas.php';
			if ( file_exists( $path ) ) {
				return $path;
			}
		}
	}
	return $template;
}
add_filter( 'template_include', 'codersly_load_custom_page_template' );

/**
 * 5) Optional tweak: if Elementor fully handles styles, you may disable
 *    the default block styles on the front-end. Keep enabled by default
 *    for hybrid block usage. Uncomment in a child theme if desired.
 */
/*
add_action(
	'wp_enqueue_scripts',
	function() {
		if ( codersly_elementor_is_active() ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'wp-block-library-theme' );
		}
	},
	100
);
*/
