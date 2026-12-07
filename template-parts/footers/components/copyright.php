<?php
/**
 * Footer Component: Copyright
 * File: template-parts/footers/components/copyright.php
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'codersly_shop_get_theme_author_markup' ) ) {
	function codersly_shop_get_theme_author_markup() {
		$theme      = wp_get_theme();
		$theme_name = $theme->get( 'Name' );
		$theme_uri  = $theme->get( 'ThemeURI' );
		$author_uri = $theme->get( 'AuthorURI' );
		$url        = $theme_uri ? $theme_uri : $author_uri;

		if ( $url ) {
			return sprintf(
				'<a href="%1$s" rel="nofollow noopener" target="_blank">%2$s</a>',
				esc_url( $url ),
				esc_html( $theme_name )
			);
		}

		return esc_html( $theme_name );
	}
}

$theme   = wp_get_theme();
$content = get_theme_mod(
	'codersly_shop_footer_copyright_text',
	"Copyright [copyright] [current_year] [site_title] | Powered by [theme_author]"
);

$replacements = array(
	'[copyright]'    => '&copy;',
	'[current_year]' => esc_html( date_i18n( 'Y' ) ),
	'[site_title]'   => esc_html( get_bloginfo( 'name' ) ),
	'[theme_author]' => codersly_shop_get_theme_author_markup(),
	'[theme_name]'   => esc_html( $theme->get( 'Name' ) ),
);

$content = str_replace( array_keys( $replacements ), array_values( $replacements ), (string) $content );
$content = preg_replace( '/[\r\n]+/', ' ', $content );
$content = preg_replace( '/\s{2,}/', ' ', (string) $content );
$content = trim( (string) $content );
?>
<div class="bt-footer-copyright">
	<div class="bt-footer-copyright-inner">
		<p><?php echo wp_kses_post( $content ); ?></p>
	</div>
</div>
