<?php
/**
 * Header Component: Tagline (Site Description)
 * File: template-parts/headers/components/tagline.php
 *
 * Shows the site description only when allowed.
 * Depends on:
 *  - Licensed add-on filter for premium visibility control
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$theme_on = codersly_shop_should_show_tagline();

// The tagline has its own independent visibility control.
if ( ! $theme_on ) {
	return;
}

$desc = get_bloginfo( 'description', 'display' );

if ( $desc ) :
	?>
	<p class="site-description" style="margin:0;opacity:.8;font-size:.9rem;">
		<?php echo esc_html( $desc ); ?>
	</p>
	<?php
endif;