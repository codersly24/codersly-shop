<?php
/**
 * Theme Header Loader
 * File: wp-content/themes/codersly-shop/header.php
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>


	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<?php
// WP 5.2+ body_open hook.
if ( function_exists( 'wp_body_open' ) ) {
	wp_body_open();
}
?>

<a class="skip-link screen-reader-text" href="#primary">
	<?php esc_html_e( 'Skip to content', 'codersly-shop' ); ?>
</a>

<?php
/**
 * -----------------------------------------------
 * HEADER VARIANT DETECTION
 * -----------------------------------------------
 */
$variant = absint( get_theme_mod( 'codersly_shop_header_variant', 1 ) );

// Allowed header variants (free + premium).
$allowed = apply_filters( 'codersly_shop/header/allowed_variants', array( 1 ) );
// If Premium is active, Pro header variants (2–5) are allowed ONLY if they exist inside the theme package (Envato-safe).
if ( function_exists( 'codersly_is_premium_active' ) && codersly_is_premium_active() ) {
	$allowed = array_unique( array_merge( (array) $allowed, array( 1, 2, 3, 4, 5 ) ) );
}
if ( empty( $allowed ) || ! in_array( $variant, $allowed, true ) ) {
	$variant = 1;
}


/**
 * Pro header safety (Envato-safe):
 * - We never include PHP from uploads.
 * - If a Pro variant is selected but missing inside the theme package, fall back to Header 1.
 */
if ( $variant > 1 ) {
    $variant_file = get_theme_file_path( 'template-parts/headers/header-' . (string) $variant . '.php' );
    if ( ! file_exists( $variant_file ) ) {
        $variant = 1;
    }
}

get_template_part( 'template-parts/headers/header', (string) $variant );
?>
</header>

<?php
do_action( 'codersly_shop/after_header', $variant );

/**
 * Content continues in template files.
 * Footer markup is handled in footer.php.
 */