<?php
/**
 * Class: Codersly_WooCommerce_Footer_Manager
 * File: inc/class-codersly-shop-footer-manager.php
 *
 * Responsibilities
 * - Render footer widget sidebars registered by inc/setup.php
 * - Respect Customizer settings:
 *     • codersly_shop_footer_widgets_enabled (on/off)
 *     • codersly_shop_footer_columns (1–6)
 *     • codersly_shop_footer_show_subscribe (handled in footer.php, exposed here too)
 * - Provide helpers to render widget columns and compute layout classes
 *
 * Usage in template (e.g. template-parts/footers/footer-main.php):
 * ------------------------------------------------------------------
 * $fm = codersly_shop_footer_manager();
 * if ( $fm->widgets_enabled() ) :
 *   echo '<div class="' . esc_attr( $fm->grid_class() ) . '">';
 *   $fm->render_widgets(); // echoes each active column
 *   echo '</div>';
 * endif;
 * ------------------------------------------------------------------
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Codersly_WooCommerce_Footer_Manager' ) ) :

class Codersly_WooCommerce_Footer_Manager {

	const MAX_COLUMNS = 6;
	const MIN_COLUMNS = 1;

	/** @var self|null */
	private static $instance = null;

	/**
	 * Singleton accessor.
	 *
	 * @return self
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		// Footer sidebars are registered centrally in inc/setup.php.
	}

	/**
	 * Register footer sidebars once (1..MAX_COLUMNS).
	 * We always register all; visibility is controlled at render time.
	 */
	public function register_sidebars() {
		// Kept for backward compatibility; registration lives in inc/setup.php.
	}

	/**
	 * Are footer widgets enabled?
	 *
	 * @return bool
	 */
	public function widgets_enabled() {
		return (bool) get_theme_mod( 'codersly_shop_footer_widgets_enabled', true );
	}

	/**
	 * Are we showing the subscribe bar?
	 *
	 * @return bool
	 */
	public function subscribe_enabled() {
		return (bool) get_theme_mod( 'codersly_shop_footer_show_subscribe', false );
	}

	/**
	 * How many columns should be shown (clamped 1..MAX_COLUMNS)?
	 *
	 * @return int
	 */
	public function columns() {
		$cols = absint( get_theme_mod( 'codersly_shop_footer_columns', 4 ) );
		$cols = max( self::MIN_COLUMNS, min( self::MAX_COLUMNS, $cols ) );
		return $cols;
	}

	/**
	 * CSS class for grid wrapper (simple responsive layout).
	 * You can replace with utility classes from your CSS framework if desired.
	 *
	 * @return string
	 */
	public function grid_class() {
		$cols = $this->columns();
		// A minimal CSS grid; theme CSS should style .bt-footer-grid accordingly.
		// Example style (in assets/css/main.css):
		// .bt-footer-grid { display:grid; gap:1rem; grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); }
		// You can further specialize based on $cols if needed.
		return 'bt-footer-grid cols-' . $cols;
	}

	/**
	 * Render N columns worth of widget areas.
	 * Shows placeholders in Customizer preview when a column is empty.
	 */
	public function render_widgets() {
		$cols = $this->columns();

		// Collect only active widget areas.
		$active_sidebars = array();
		for ( $i = 1; $i <= $cols; $i++ ) {
			if ( is_active_sidebar( 'footer-' . $i ) || is_customize_preview() ) {
				$active_sidebars[] = $i;
			}
		}

		// If none active, bail out (for cleaner layout).
		if ( empty( $active_sidebars ) ) {
			if ( is_customize_preview() ) {
				echo '<p class="text-muted">' . esc_html__( 'Add footer widgets in the Widgets panel.', 'codersly-shop' ) . '</p>';
			}
			return;
		}

		// Render only active ones.
		foreach ( $active_sidebars as $i ) {
			echo '<div class="bt-footer-col bt-footer-col-' . esc_attr( (string) $i ) . '">';
			dynamic_sidebar( 'footer-' . $i );
			echo '</div>';
		}
	}

}

/**
 * Convenience function.
 *
 * @return Codersly_WooCommerce_Footer_Manager
 */
function codersly_shop_footer_manager() {
	return Codersly_WooCommerce_Footer_Manager::instance();
}

endif;
