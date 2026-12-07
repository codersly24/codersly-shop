<?php
/**
 * Customizer: General → Home Page
 *
 * Allows selecting any published page as the site front page.
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get all published pages for front page selection.
 *
 * @return array<int,string>
 */
function codersly_shop_get_homepage_page_choices() {
	$choices = array( 0 => __( '— Select —', 'codersly-shop' ) );

	$pages = get_pages(
		array(
			'sort_column' => 'menu_order,post_title',
			'post_status' => array( 'publish' ),
		)
	);

	if ( empty( $pages ) ) {
		return $choices;
	}

	foreach ( $pages as $page ) {
		$page_id = isset( $page->ID ) ? absint( $page->ID ) : 0;
		if ( $page_id > 0 ) {
			$choices[ $page_id ] = get_the_title( $page_id );
		}
	}

	return $choices;
}

add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp_customize ) {
		$section_id = 'codersly_section_homepage';

		if ( ! $wp_customize->get_section( $section_id ) ) {
			$wp_customize->add_section(
				$section_id,
				array(
					'title'       => __( 'Home Page', 'codersly-shop' ),
					'priority'    => 10,
					'panel'       => 'codersly_general_panel',
					'description' => __( 'Select any page and set it as the site home page.', 'codersly-shop' ),
				)
			);
		}

		$choices = codersly_shop_get_homepage_page_choices();

		$wp_customize->add_setting(
			'codersly_selected_homepage_id',
			array(
				'default'           => (int) get_option( 'page_on_front', 0 ),
				'transport'         => 'refresh',
				'sanitize_callback' => function ( $value ) use ( $choices ) {
					$value = absint( $value );
					return array_key_exists( $value, $choices ) ? $value : 0;
				},
			)
		);

		$wp_customize->add_control(
			'codersly_selected_homepage_id',
			array(
				'label'       => __( 'Select Home Page', 'codersly-shop' ),
				'section'     => $section_id,
				'type'        => 'select',
				'choices'     => $choices,
				'description' => empty( $choices ) || 1 === count( $choices )
					? __( 'No published pages found. Create a page first, then select it here.', 'codersly-shop' )
					: __( 'The selected page will be used as the front page of your site.', 'codersly-shop' ),
			)
		);
	},
	40
);

add_action(
	'customize_save_after',
	function () {
		$page_id = absint( get_theme_mod( 'codersly_selected_homepage_id', 0 ) );

		if ( $page_id > 0 && 'page' === get_post_type( $page_id ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $page_id );
		} elseif ( 0 === $page_id ) {
			update_option( 'show_on_front', 'posts' );
			update_option( 'page_on_front', 0 );
		}
	}
);
