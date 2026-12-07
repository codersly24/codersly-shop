<?php
/**
 * Codersly Shop – Topbar Partial (Preset-controlled colors)
 * Renders the topbar for premium headers (2–5).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Disable topbar if turned off from Customizer.
if ( ! get_theme_mod( 'codersly_shop_topbar_enable', true ) ) {
	return;
}

// Topbar is a Pro feature. Also require the server-downloaded CSS.
$is_pro = function_exists( 'codersly_is_premium_active' )
	? codersly_is_premium_active()
	: (bool) get_option( 'codersly_premium_active', false );

if ( ! $is_pro ) {
	return;
}

if ( function_exists( 'codersly_shop_has_imported_topbar_css' ) && ! codersly_shop_has_imported_topbar_css() ) {
	return;
}

// Contact info.
$phone      = trim( (string) get_theme_mod( 'codersly_shop_topbar_phone', '' ) );
$email      = trim( (string) get_theme_mod( 'codersly_shop_topbar_email', '' ) );
$show_login = (bool) get_theme_mod( 'codersly_shop_topbar_show_login', true );

// Social links (ordered: Facebook, Instagram, YouTube, LinkedIn, X(Twitter), Pinterest).
$socials = array(
	'facebook'  => trim( (string) get_theme_mod( 'codersly_shop_topbar_social_facebook', '' ) ),
	'instagram' => trim( (string) get_theme_mod( 'codersly_shop_topbar_social_instagram', '' ) ),
	'youtube'   => trim( (string) get_theme_mod( 'codersly_shop_topbar_social_youtube', '' ) ),
	'linkedin'  => trim( (string) get_theme_mod( 'codersly_shop_topbar_social_linkedin', '' ) ),
	'twitter'   => trim( (string) get_theme_mod( 'codersly_shop_topbar_social_twitter', '' ) ),
	'pinterest' => trim( (string) get_theme_mod( 'codersly_shop_topbar_social_pinterest', '' ) ),
);
?>

<div class="bt-topbar">
	<div class="bt-topbar-inner container">

		<!-- LEFT: contact + menu -->
		<div class="bt-topbar-left">

			<?php if ( $phone || $email ) : ?>
				<div class="bt-topbar-contact">

					<?php if ( $phone ) : ?>
						<span class="bt-topbar-item">
							<span class="dashicons dashicons-phone" aria-hidden="true"></span>

							<?php if ( function_exists( 'codersly_shop_is_fb_inapp' ) && codersly_shop_is_fb_inapp() ) : ?>
								<span data-bt-phone="<?php echo esc_attr( preg_replace( '/\D+/', '', $phone ) ); ?>">
									<?php echo esc_html( $phone ); ?>
								</span>
							<?php else : ?>
								<a href="tel:<?php echo esc_attr( preg_replace( '/\D+/', '', $phone ) ); ?>">
									<?php echo esc_html( $phone ); ?>
								</a>
							<?php endif; ?>
						</span>
					<?php endif; ?>

					<?php if ( $email ) : ?>
						<span class="bt-topbar-item">
							<span class="dashicons dashicons-email" aria-hidden="true"></span>
							<a href="mailto:<?php echo esc_attr( $email ); ?>">
								<?php echo esc_html( $email ); ?>
							</a>
						</span>
					<?php endif; ?>

				</div>
			<?php endif; ?>

			<?php if ( function_exists( 'has_nav_menu' ) && has_nav_menu( 'topbar' ) ) : ?>
				<nav class="bt-topbar-menu" aria-label="<?php echo esc_attr__( 'Topbar menu', 'codersly-shop' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'topbar',
							'container'      => false,
							'menu_class'     => 'bt-topbar-menu-ul',
							'depth'          => 1,
							'fallback_cb'    => '__return_empty_string',
						)
					);
					?>
				</nav>
			<?php endif; ?>

		</div>

		<!-- RIGHT: social + auth -->
		<div class="bt-topbar-right">

			<?php if ( array_filter( $socials ) ) : ?>
				<ul class="bt-topbar-social-list">

					<?php if ( ! empty( $socials['facebook'] ) ) : ?>
						<li>
							<a class="bt-topbar-social-link bt-topbar-social-link--facebook" href="<?php echo esc_url( $socials['facebook'] ); ?>" target="_blank" rel="noopener">
								<span class="dashicons dashicons-facebook-alt" aria-hidden="true"></span>
								<span class="screen-reader-text"><?php esc_html_e( 'Facebook', 'codersly-shop' ); ?></span>
							</a>
						</li>
					<?php endif; ?>

					<?php if ( ! empty( $socials['instagram'] ) ) : ?>
						<li>
							<a class="bt-topbar-social-link bt-topbar-social-link--instagram" href="<?php echo esc_url( $socials['instagram'] ); ?>" target="_blank" rel="noopener">
								<span class="dashicons dashicons-instagram" aria-hidden="true"></span>
								<span class="screen-reader-text"><?php esc_html_e( 'Instagram', 'codersly-shop' ); ?></span>
							</a>
						</li>
					<?php endif; ?>

					<?php if ( ! empty( $socials['youtube'] ) ) : ?>
						<li>
							<a class="bt-topbar-social-link bt-topbar-social-link--youtube" href="<?php echo esc_url( $socials['youtube'] ); ?>" target="_blank" rel="noopener">
								<span class="dashicons dashicons-video-alt3" aria-hidden="true"></span>
								<span class="screen-reader-text"><?php esc_html_e( 'YouTube', 'codersly-shop' ); ?></span>
							</a>
						</li>
					<?php endif; ?>

					<?php if ( ! empty( $socials['linkedin'] ) ) : ?>
						<li>
							<a class="bt-topbar-social-link bt-topbar-social-link--linkedin" href="<?php echo esc_url( $socials['linkedin'] ); ?>" target="_blank" rel="noopener">
								<span class="dashicons dashicons-linkedin" aria-hidden="true"></span>
								<span class="screen-reader-text"><?php esc_html_e( 'LinkedIn', 'codersly-shop' ); ?></span>
							</a>
						</li>
					<?php endif; ?>

					<?php if ( ! empty( $socials['twitter'] ) ) : ?>
						<li>
							<a class="bt-topbar-social-link bt-topbar-social-link--twitter" href="<?php echo esc_url( $socials['twitter'] ); ?>" target="_blank" rel="noopener">
								<span class="bt-x-icon" aria-hidden="true">X</span>
								<span class="screen-reader-text"><?php esc_html_e( 'X (Twitter)', 'codersly-shop' ); ?></span>
							</a>
						</li>
					<?php endif; ?>

					<?php if ( ! empty( $socials['pinterest'] ) ) : ?>
						<li>
							<a class="bt-topbar-social-link bt-topbar-social-link--pinterest" href="<?php echo esc_url( $socials['pinterest'] ); ?>" target="_blank" rel="noopener">
								<span class="dashicons dashicons-pinterest" aria-hidden="true"></span>
								<span class="screen-reader-text"><?php esc_html_e( 'Pinterest', 'codersly-shop' ); ?></span>
							</a>
						</li>
					<?php endif; ?>

				</ul>
			<?php endif; ?>

			<?php if ( $show_login ) : ?>
				<div class="bt-topbar-auth">
					<?php if ( function_exists( 'is_user_logged_in' ) && is_user_logged_in() ) : ?>
						<a href="<?php echo esc_url( get_edit_profile_url( get_current_user_id() ) ); ?>">
							<?php esc_html_e( 'My Account', 'codersly-shop' ); ?>
						</a>
						<span class="sep">|</span>
						<a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>">
							<?php esc_html_e( 'Logout', 'codersly-shop' ); ?>
						</a>
					<?php else : ?>
						<a href="<?php echo esc_url( wp_login_url() ); ?>">
							<?php esc_html_e( 'Login', 'codersly-shop' ); ?>
						</a>
						<span class="sep">|</span>
						<a href="<?php echo esc_url( wp_registration_url() ); ?>">
							<?php esc_html_e( 'Register', 'codersly-shop' ); ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>

		</div>

	</div>
</div>