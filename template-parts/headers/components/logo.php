<?php
/**
 * Header Component: Logo
 * File: template-parts/headers/components/logo.php
 *
 * The logo and site title are separate components. Never print a textual
 * fallback here: doing so duplicates the site-title component without a logo.
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$show_logo = codersly_shop_branding_show_logo();
$has_logo  = $show_logo && codersly_shop_has_header_logo();
$show_icon = (bool) get_theme_mod( 'codersly_show_site_icon', false );
$has_icon  = $show_icon && function_exists( 'has_site_icon' ) && has_site_icon();

// Nothing to show: leave no empty anchor or spacing in the header.
if ( ! $has_logo && ! $has_icon ) {
	return;
}

$home_url   = esc_url( home_url( '/' ) );

$args = (
	isset( $GLOBALS['codersly_component_args'] ) &&
	is_array( $GLOBALS['codersly_component_args'] )
) ? $GLOBALS['codersly_component_args'] : array();

$classes = ! empty( $args['class'] ) ? sanitize_html_class( $args['class'] ) : 'bt-logo';
$classes = trim( $classes . ' site-branding' );
?>
<div class="<?php echo esc_attr( $classes ); ?>" style="display:flex;align-items:center;gap:.5rem;min-width:0;">
	<?php if ( $has_logo ) : ?>
		<a
			class="bt-logo__link"
			href="<?php echo $home_url; ?>"
			rel="home"
			aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
		>
			<?php
			echo codersly_shop_header_logo_images( 'bt-logo__img' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</a>
	<?php endif; ?>

	<?php if ( $has_icon ) : ?>
		<span class="bt-logo__site-icon" aria-hidden="true" style="display:inline-flex;">
			<?php
			$icon_url = get_site_icon_url( 32 );
			if ( $icon_url ) {
				echo '<img src="' . esc_url( $icon_url ) . '" alt="" width="20" height="20" style="border-radius:4px;" loading="lazy" decoding="async" />';
			}
			?>
		</span>
	<?php endif; ?>
</div>
