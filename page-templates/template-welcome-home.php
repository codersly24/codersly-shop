<?php
/**
 * Template Name: Welcome Home Page
 * Description: Shows a welcome screen before demo import.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

get_header();

// If the page is built with Elementor, always render content (Elementor requires the_content()).
$is_elementor_built = false;
if ( defined( 'ELEMENTOR_VERSION' ) && class_exists( '\\Elementor\\Plugin' ) ) {
    try {
        $doc = \Elementor\Plugin::$instance->documents->get( get_the_ID() );
        if ( $doc && method_exists( $doc, 'is_built_with_elementor' ) ) {
            $is_elementor_built = (bool) $doc->is_built_with_elementor();
        }
    } catch ( \Throwable $e ) {
        $is_elementor_built = false;
    }
}
if ( ! $is_elementor_built ) {
    $raw = (string) get_post_meta( get_the_ID(), '_elementor_data', true );
    $is_elementor_built = ( '' !== trim( $raw ) );
}

// Keep Elementor pages full-width; otherwise use the theme container so content isn't flush-left.
$wrap_container = ! $is_elementor_built;

echo '<main id="primary" class="site-main section" role="main">';
if ( $wrap_container ) {
	echo '<div class="container">';
}

while ( have_posts() ) :
	the_post();
	the_content();
endwhile;

if ( $wrap_container ) {
	echo '</div>';
}
echo '</main>';

get_footer();
