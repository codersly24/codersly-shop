<?php
/**
 * Header Component: Site Title + Tagline
 * File: template-parts/headers/components/site-title.php
 *
 * Title/tagline visibility defaults are set by the theme; licensed add-on may override them.
 * Full Customizer preview refreshes mean disabled text need not be rendered.
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title_on   = codersly_shop_should_show_site_title();
$tagline_on = codersly_shop_should_show_tagline();
$desc       = get_bloginfo( 'description', 'display' );

// No hidden duplicate branding text in the document or an empty wrapper.
if ( ! $title_on && ( ! $tagline_on || empty( $desc ) ) ) {
	return;
}

$home_url = esc_url( home_url( '/' ) );
$tag      = ( is_front_page() && is_home() ) ? 'h1' : 'p';
?>
<div class="bt-site-title" style="display:flex;flex-direction:column;gap:2px;">
	<?php if ( $title_on ) : ?>
		<<?php echo ( 'h1' === $tag ) ? 'h1' : 'p'; ?> class="site-title" style="margin:0;">
			<a class="bt-site-title__link" href="<?php echo $home_url; ?>" rel="home">
				<span class="bt-site-title__text" style="font-weight:600;font-size:1.1rem;line-height:1.2;"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
			</a>
		</<?php echo ( 'h1' === $tag ) ? 'h1' : 'p'; ?>>
	<?php endif; ?>

	<?php if ( $tagline_on && ! empty( $desc ) ) : ?>
		<p class="site-description" style="margin:0;font-size:.875rem;line-height:1.2;opacity:.85;">
			<?php echo esc_html( $desc ); ?>
		</p>
	<?php endif; ?>
</div>
