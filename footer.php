<?php
/**
 * Footer Loader
 * Clean and balanced structure with optional subscribe section.
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'codersly_shop/before_footer' );
?>
<footer id="colophon" class="site-footer" role="contentinfo">

	<?php
	// Subscribe/newsletter section removed (user uses plugin instead).
	?>

	<!-- Footer Widgets -->
	<section class="footer-widgets" aria-label="<?php echo esc_attr_x( 'Footer widgets', 'footer section label', 'codersly-shop' ); ?>">
		<div class="container">
			<?php
			do_action( 'codersly_shop/before_footer_main' );
			get_template_part( 'template-parts/footers/footer', 'main' );
			do_action( 'codersly_shop/after_footer_main' );
			?>
		</div>
	</section>

	<!-- Credits -->
	<section class="footer-credits" aria-label="<?php echo esc_attr_x( 'Credits', 'footer section label', 'codersly-shop' ); ?>">
		<div class="container">
			<?php
			/**
			 * Prints copyright/credits.
			 * template-parts/footers/components/copyright.php
			 */
			get_template_part( 'template-parts/footers/components/copyright' );
			?>
		</div>
	</section>

</footer>

<?php
do_action( 'codersly_shop/after_footer' );
wp_footer();
?>
</body>
</html>
