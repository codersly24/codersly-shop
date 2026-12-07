<?php
/**
 * Admin review request for Codersly Shop.
 *
 * Existing installations upgraded to this release wait two days before the
 * first prompt; fresh activations wait seven days. Choosing "No thanks" snoozes the prompt for seven days. The standard
 * close button permanently dismisses the notice, while "Share your review"
 * permanently stops the prompt and opens the WordPress.org review form.
 * No telemetry or external tracking requests are made by the theme.
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mark a fresh theme activation for the review prompt.
 *
 * @return void
 */
function codersly_shop_mark_review_new_activation() {
	if ( false === get_option( 'codersly_shop_review_install_type', false ) ) {
		add_option( 'codersly_shop_review_install_type', 'new_install', '', false );
	}
}
add_action( 'after_switch_theme', 'codersly_shop_mark_review_new_activation' );

/**
 * Get the delay before first showing the review request.
 *
 * @return int Delay in seconds.
 */
function codersly_shop_review_notice_delay() {
	$install_type = get_option( 'codersly_shop_review_install_type', false );

	if ( false === $install_type ) {
		$install_type = 'existing_update';
		add_option( 'codersly_shop_review_install_type', $install_type, '', false );
	}

	if ( 'new_install' === $install_type ) {
		return 7 * DAY_IN_SECONDS;
	}

	return 2 * DAY_IN_SECONDS;
}

/**
 * WordPress.org review URL for the theme.
 *
 * @return string
 */
function codersly_shop_review_url() {
	return 'https://wordpress.org/support/theme/codersly-shop/reviews/#new-post';
}

/**
 * Local action URL that records the review prompt as completed before
 * redirecting the administrator to WordPress.org.
 *
 * @return string
 */
function codersly_shop_review_action_url() {
	return wp_nonce_url(
		add_query_arg(
			'codersly_shop_share_review',
			'1',
			admin_url( 'admin.php' )
		),
		'codersly_shop_share_review'
	);
}

/**
 * Snooze the review request for seven days for the current user.
 *
 * @return void
 */
function codersly_shop_snooze_review_notice() {
	$user_id = get_current_user_id();

	if ( ! $user_id ) {
		return;
	}

	update_user_meta( $user_id, 'codersly_shop_review_notice_snoozed_until', time() + ( 7 * DAY_IN_SECONDS ) );
}

/**
 * Determine whether the review request should be displayed to this user.
 *
 * @return bool
 */
function codersly_shop_should_show_review_notice() {
	if ( ! is_admin() || is_network_admin() || ! current_user_can( 'edit_theme_options' ) ) {
		return false;
	}

	$user_id = get_current_user_id();
	if ( ! $user_id ) {
		return false;
	}

	if ( get_user_meta( $user_id, 'codersly_shop_review_notice_completed', true ) ) {
		return false;
	}

	if ( get_user_meta( $user_id, 'codersly_shop_review_notice_dismissed_permanently', true ) ) {
		return false;
	}

	/*
	 * Migrate dismissal data from the earlier 1.2.3 build. Those dismissals
	 * now follow the requested seven-day snooze behavior instead of remaining
	 * permanent.
	 */
	if ( get_user_meta( $user_id, 'codersly_shop_review_notice_dismissed', true ) ) {
		delete_user_meta( $user_id, 'codersly_shop_review_notice_dismissed' );
		codersly_shop_snooze_review_notice();
		return false;
	}

	$snoozed_until = (int) get_user_meta( $user_id, 'codersly_shop_review_notice_snoozed_until', true );
	if ( $snoozed_until > time() ) {
		return false;
	}

	$first_seen = (int) get_user_meta( $user_id, 'codersly_shop_review_notice_first_seen', true );

	if ( ! $first_seen ) {
		update_user_meta( $user_id, 'codersly_shop_review_notice_first_seen', time() );
		return false;
	}

	$delay = codersly_shop_review_notice_delay();
	return time() >= ( $first_seen + $delay );
}

/**
 * Render the review request.
 *
 * @return void
 */
function codersly_shop_review_notice() {
	if ( ! codersly_shop_should_show_review_notice() ) {
		return;
	}

	$snooze_url = wp_nonce_url(
		add_query_arg( 'codersly_shop_snooze_review_notice', '1' ),
		'codersly_shop_snooze_review_notice'
	);

	$review_action_url = codersly_shop_review_action_url();
	?>
	<div class="notice notice-info is-dismissible codersly-shop-review-notice">
		<div class="codersly-shop-review-notice__icon" aria-hidden="true">
			<span class="dashicons dashicons-star-filled"></span>
		</div>
		<div class="codersly-shop-review-notice__content">
			<p class="codersly-shop-review-notice__eyebrow"><?php esc_html_e( 'Codersly Shop', 'codersly-shop' ); ?></p>
			<h2><?php esc_html_e( 'How is Codersly Shop working for your store?', 'codersly-shop' ); ?></h2>
			<p class="codersly-shop-review-notice__message"><?php esc_html_e( 'If Codersly Shop has been useful, sharing your honest experience on WordPress.org would mean a lot. Your feedback helps us improve the theme and helps other store owners make a better choice.', 'codersly-shop' ); ?></p>
			<p class="codersly-shop-review-notice__actions">
				<a class="button button-primary codersly-shop-review-notice__review-link" href="<?php echo esc_url( $review_action_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Share your review', 'codersly-shop' ); ?></a>
				<a class="button button-secondary codersly-shop-review-notice__snooze-link" href="<?php echo esc_url( $snooze_url ); ?>"><?php esc_html_e( 'No thanks', 'codersly-shop' ); ?></a>
			</p>
			<p class="codersly-shop-review-notice__note"><?php esc_html_e( 'Any rating or feedback is welcome — please share your genuine experience.', 'codersly-shop' ); ?></p>
		</div>
	</div>
	<?php
}
add_action( 'admin_notices', 'codersly_shop_review_notice' );

/**
 * Handle the explicit "No thanks" action by snoozing for seven days.
 *
 * @return void
 */
function codersly_shop_handle_review_notice_snooze() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( empty( $_GET['codersly_shop_snooze_review_notice'] ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'codersly_shop_snooze_review_notice' ) ) {
		return;
	}

	codersly_shop_snooze_review_notice();

	$redirect = remove_query_arg(
		array(
			'codersly_shop_snooze_review_notice',
			'_wpnonce',
		)
	);

	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_init', 'codersly_shop_handle_review_notice_snooze' );

/**
 * Permanently stop the prompt when the user chooses to share a review, then
 * send them to the WordPress.org review form.
 *
 * @return void
 */
function codersly_shop_handle_review_share() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( empty( $_GET['codersly_shop_share_review'] ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'codersly_shop_share_review' ) ) {
		return;
	}

	$user_id = get_current_user_id();
	update_user_meta( $user_id, 'codersly_shop_review_notice_completed', 1 );
	delete_user_meta( $user_id, 'codersly_shop_review_notice_snoozed_until' );
	delete_user_meta( $user_id, 'codersly_shop_review_notice_dismissed' );

	// This is a fixed, trusted WordPress.org destination controlled by the theme.
	wp_redirect( codersly_shop_review_url(), 302, 'Codersly Shop' ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect
	exit;
}
add_action( 'admin_init', 'codersly_shop_handle_review_share' );

/**
 * Enqueue review-notice assets only when the notice is eligible to appear.
 *
 * @return void
 */
function codersly_shop_review_notice_assets() {
	if ( ! codersly_shop_should_show_review_notice() ) {
		return;
	}

	$css_rel = 'assets/css/admin-review-notice.css';
	wp_enqueue_style(
		'codersly-shop-admin-review-notice',
		CODERSLY_SHOP_URI . $css_rel,
		array( 'dashicons' ),
		codersly_shop_file_version( $css_rel )
	);

	$js_rel = 'assets/js/admin-review-notice.js';
	wp_enqueue_script(
		'codersly-shop-admin-review-notice',
		CODERSLY_SHOP_URI . $js_rel,
		array( 'jquery' ),
		codersly_shop_file_version( $js_rel ),
		true
	);

	wp_localize_script(
		'codersly-shop-admin-review-notice',
		'CoderslyShopReviewNotice',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'codersly_shop_dismiss_review_notice_ajax' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'codersly_shop_review_notice_assets' );

/**
 * Permanently dismiss the review notice when the standard close button is used.
 *
 * @return void
 */
function codersly_shop_ajax_dismiss_review_notice() {
	check_ajax_referer( 'codersly_shop_dismiss_review_notice_ajax', 'nonce' );

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'You are not allowed to dismiss this notice.', 'codersly-shop' ) ), 403 );
	}

	$user_id = get_current_user_id();
	update_user_meta( $user_id, 'codersly_shop_review_notice_dismissed_permanently', 1 );
	delete_user_meta( $user_id, 'codersly_shop_review_notice_snoozed_until' );

	wp_send_json_success();
}
add_action( 'wp_ajax_codersly_shop_dismiss_review_notice', 'codersly_shop_ajax_dismiss_review_notice' );
