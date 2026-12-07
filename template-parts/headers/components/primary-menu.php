<?php
/**
 * Header Component: Primary Menu
 * File: template-parts/headers/components/primary-menu.php
 *
 * Renders the site's primary navigation menu with an accessible nav landmark.
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Optional component args from parent.
$args = (
	isset( $GLOBALS['codersly_component_args'] ) &&
	is_array( $GLOBALS['codersly_component_args'] )
) ? $GLOBALS['codersly_component_args'] : array();

$classes = ! empty( $args['class'] ) ? sanitize_html_class( $args['class'] ) : 'bt-primary-menu';

?>
<nav
	class="<?php echo esc_attr( $classes ); ?>"
	role="navigation"
	aria-label="<?php esc_attr_e( 'Primary menu', 'codersly-shop' ); ?>"
>
	<?php
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'bt-menu-list',
				'depth'          => 3,
				'fallback_cb'    => false,
			)
		);
	} else {
		// Fallback: show top-level Pages if no menu is assigned.
		echo '<ul class="bt-menu-fallback">';
		wp_list_pages(
			array(
				'title_li' => '',
				'depth'    => 1,
			)
		);
		echo '</ul>';
	}
	?>
</nav>
