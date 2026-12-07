<?php
/**
 * Codersly Shop Theme
 * File: inc/preloader.php
 *
 * Centralised front-end preloader (HTML + CSS + JS).
 *
 * Layout:
 * - Fullscreen overlay (#bt-preloader)
 * - Rotating outer ring (.bt-loader-ring)
 * - Inner circle with logo (.bt-loader-logo)
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'codersly_shop_is_preloader_enabled' ) ) {
	/**
	 * Check whether the frontend preloader is enabled.
	 *
	 * @return bool
	 */
	function codersly_shop_is_preloader_enabled() {
		return (bool) get_theme_mod( 'codersly_shop_enable_preloader', true );
	}
}

/**
 * Enqueue preloader CSS with wp_add_inline_style().
 */
if ( ! function_exists( 'codersly_shop_preloader_styles' ) ) {
	function codersly_shop_preloader_styles() {
		if ( ! codersly_shop_is_preloader_enabled() ) {
			return;
		}

		$css = '
#bt-preloader{position:fixed!important;left:0!important;top:0!important;width:100vw!important;height:100vh!important;background:#f3f4fb;display:flex;align-items:center;justify-content:center;z-index:999999!important;overflow:hidden;transition:opacity .3s ease,visibility .3s ease;}
#bt-preloader.bt-preloader-hide{opacity:0;visibility:hidden;pointer-events:none;}
.bt-loader-wrap{position:relative;width:170px;height:170px;}
.bt-loader-ring{position:absolute;inset:0;border-radius:50%;border:3px solid rgba(120,107,255,.25);border-top-color:#006a4e;border-right-color:#006a4e;animation:bt-ring-spin 1s linear infinite;}
@keyframes bt-ring-spin{0%{transform:rotate(0deg);}100%{transform:rotate(360deg);}}
.bt-loader-logo{position:absolute;inset:26px;border-radius:50%;background:#f3f4fb;display:flex;align-items:center;justify-content:center;overflow:hidden;}
.bt-loader-logo .custom-logo-link{display:flex;align-items:center;justify-content:center;width:100%;height:100%;}
.bt-loader-logo img{max-width:70%;height:auto;display:block;}
.bt-loader-logo span{font-size:32px;font-weight:700;color:#006a4e;font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;}
';

		if ( wp_style_is( 'codersly-shop-main', 'registered' ) || wp_style_is( 'codersly-shop-main', 'enqueued' ) ) {
			wp_add_inline_style( 'codersly-shop-main', $css );
			return;
		}

		wp_register_style( 'codersly-shop-preloader-inline', false, array(), CODERSLY_SHOP_VERSION );
		wp_enqueue_style( 'codersly-shop-preloader-inline' );
		wp_add_inline_style( 'codersly-shop-preloader-inline', $css );
	}
}

/**
 * Output preloader HTML near the start of <body>.
 */
if ( ! function_exists( 'codersly_shop_preloader_markup' ) ) {
	function codersly_shop_preloader_markup() {
		if ( ! codersly_shop_is_preloader_enabled() ) {
			return;
		}
		?>
		<div id="bt-preloader">
			<div class="bt-loader-wrap">
				<div class="bt-loader-ring"></div>
				<div class="bt-loader-logo">
					<?php
					// Show custom logo if available, otherwise first character of site title.
					if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) {
						the_custom_logo();
					} else {
						$blog_name  = get_bloginfo( 'name' );
						$first_char = mb_substr( $blog_name, 0, 1 );
						echo '<span>' . esc_html( $first_char ) . '</span>';
					}
					?>
				</div>
			</div>
		</div>
		<?php
	}
}

/**
 * Add JS to hide and remove the preloader on window load.
 */
if ( ! function_exists( 'codersly_shop_preloader_script' ) ) {
	function codersly_shop_preloader_script() {
		if ( ! codersly_shop_is_preloader_enabled() ) {
			return;
		}

		$script = 'window.addEventListener("load",function(){var preloader=document.getElementById("bt-preloader");if(!preloader){return;}preloader.classList.add("bt-preloader-hide");setTimeout(function(){if(preloader&&preloader.parentNode){preloader.parentNode.removeChild(preloader);}},500);});';

		if ( wp_script_is( 'codersly-shop-main', 'registered' ) || wp_script_is( 'codersly-shop-main', 'enqueued' ) ) {
			wp_add_inline_script( 'codersly-shop-main', $script, 'after' );
			return;
		}

		wp_register_script( 'codersly-shop-preloader-inline', false, array(), CODERSLY_SHOP_VERSION, true );
		wp_enqueue_script( 'codersly-shop-preloader-inline' );
		wp_add_inline_script( 'codersly-shop-preloader-inline', $script, 'after' );
	}
}

/**
 * Hooks.
 */
add_action( 'wp_enqueue_scripts', 'codersly_shop_preloader_styles', 35 );

if ( function_exists( 'wp_body_open' ) ) {
	add_action( 'wp_body_open', 'codersly_shop_preloader_markup' );
} else {
	add_action( 'wp_footer', 'codersly_shop_preloader_markup', 5 );
}

add_action( 'wp_enqueue_scripts', 'codersly_shop_preloader_script', 36 );
