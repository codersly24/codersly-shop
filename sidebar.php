<?php
/**
 * Sidebar template.
 *
 * @package Codersly_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	return;
}

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside id="secondary" class="widget-area">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
