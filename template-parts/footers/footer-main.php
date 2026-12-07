<?php
/**
 * Footer Main Layout
 * File: template-parts/footers/footer-main.php
 *
 * Left:  Logo + site name + Site Info
 * Right: Dynamic footer widget columns (1–6)
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Ensure footer manager exists.
if ( ! function_exists( 'codersly_shop_footer_manager' ) ) {
	require_once CODERSLY_SHOP_DIR . 'inc/class-codersly-shop-footer-manager.php';
}

$fm = codersly_shop_footer_manager();


// Columns & visibility.
$cols            = (int) max( 1, min( 6, $fm->columns() ) );
$cols            = (int) apply_filters( 'codersly/footer_columns', $cols );
$widgets_enabled = (bool) $fm->widgets_enabled();

// Subscribe section is now handled in footer.php via the loader template.
do_action( 'codersly/before_footer_main_grid', $cols, $widgets_enabled );
?>

<div class="bt-footer-inner" style="--bt-footer-cols: <?php echo esc_attr( $cols ); ?>;" data-cols="<?php echo esc_attr( $cols ); ?>">

	<!-- Left: Branding + Site Info -->
	<div class="bt-footer-left">

		<!-- Logo + site name -->
		<div class="bt-footer-branding">
			<?php if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php endif; ?>
			<div class="bt-footer-site-name">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
			</div>
		</div>

		<!-- Site Info (widget area optional) -->
		<div class="bt-footer-info">
			<?php
			if ( is_active_sidebar( 'footer-info' ) ) {
				dynamic_sidebar( 'footer-info' );
			} elseif ( is_customize_preview() ) {
				echo '<p class="text-muted" style="margin:0;">' . esc_html__( 'Add site information here (Appearance → Widgets → Site Info).', 'codersly-shop' ) . '</p>';
			}
			?>
		</div>

	</div>

	<!-- Right: Widgets -->
	<div class="bt-footer-right">
		<?php if ( $widgets_enabled ) : ?>
			<div class="bt-footer-widgets">
				<?php $fm->render_widgets(); ?>
			</div>
		<?php else : ?>
			<?php do_action( 'codersly/footer_widgets_disabled' ); ?>
		<?php endif; ?>
	</div>

</div>

<?php do_action( 'codersly/after_footer_main_grid', $cols, $widgets_enabled ); ?>
