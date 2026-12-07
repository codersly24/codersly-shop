<?php
/**
 * Customizer Locked Control
 * Text Domain: codersly-shop
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( class_exists( 'WP_Customize_Control' ) ) {
    class Codersly_Woo_Locked_Control extends WP_Customize_Control {
        public $type = 'codersly_locked';

        public function render_content() {
            if ( empty( $this->label ) && empty( $this->description ) ) {
                return;
            }
            ?>
            <div class="codersly-locked-control">
                <?php if ( ! empty( $this->label ) ) : ?>
                    <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
                <?php endif; ?>
                <?php if ( ! empty( $this->description ) ) : ?>
                    <p><?php echo wp_kses_post( $this->description ); ?></p>
                <?php endif; ?>
            </div>
            <?php
        }
    }
}
