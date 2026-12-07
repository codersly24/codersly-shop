<?php
/**
 * Template Name: Elementor Canvas
 * Description: Ultra-minimal blank canvas for Elementor (no header/footer/sidebar). Renders only the page content.
 *
 * File: page-templates/template-elementor-canvas.php
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Allow Elementor (and others) to hook before output.
 * Matches Elementor's own canvas hooks for compatibility.
 */
do_action( 'elementor/page_templates/canvas/before_content' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bt-elementor-canvas' ); ?>>

<?php
// Needed for plugins that rely on this hook (analytics, accessibility tools, etc.).
if ( function_exists( 'wp_body_open' ) ) {
	wp_body_open();
}
?>

<main id="primary" class="site-main" role="main">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();

			// Support password-protected pages.
			if ( post_password_required() ) {
				// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo get_the_password_form();
			} else {
				the_content();
			}

			/**
			 * Elementor after-content hook for extensions.
			 */
			do_action( 'elementor/page_templates/canvas/after_content' );

		endwhile;
	endif;
	?>
</main>

<?php
// Keep footer hook for enqueued scripts; no visual footer markup.
wp_footer();
?>
</body>
</html>
