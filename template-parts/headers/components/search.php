<?php
/**
 * Header Component: Search
 * File: template-parts/headers/components/search.php
 *
 * The page-specific mode is selected by the Codersly Shop Add-on. This
 * component renders the desktop header slot only.
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = (
	isset( $GLOBALS['codersly_component_args'] ) &&
	is_array( $GLOBALS['codersly_component_args'] )
) ? $GLOBALS['codersly_component_args'] : array();

$classes = ! empty( $args['class'] ) ? sanitize_html_class( $args['class'] ) : 'bt-header-search';
?>
<?php if ( function_exists( 'codersly_shop_should_render_header_search' ) && codersly_shop_should_render_header_search( 'desktop' ) ) : ?>
<div class="<?php echo esc_attr( $classes ); ?>">
	<?php codersly_shop_render_header_search( 'desktop' ); ?>
</div>
<?php endif; ?>
