<?php
/**
 * Mobile Bottom Navigation (Theme Module)
 * Shows mobile-only bottom bar: Home, Categories, Shop, Blog, Account
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/** Helper: enabled? */
function codersly_shop_mobile_bottom_nav_enabled() {
	return (bool) get_theme_mod( 'codersly_shop_mobile_bottom_nav_enable', true );
}

/** Enqueue CSS (inline) only when enabled */
add_action( 'wp_enqueue_scripts', function () {
	if ( is_admin() || ! codersly_shop_mobile_bottom_nav_enabled() ) return;

	// main.css handle = codersly-shop-main (theme's assets.php creates this)
	wp_enqueue_style( 'dashicons' );

	$css = "
	/* Mobile Bottom Nav */
	.bt-mbnv{
	  position: fixed; left: 0; right: 0; bottom: 0;
	  z-index: 950;
	  display: none;
	  background: #ffffff;
	  border-top: 1px solid rgba(0,0,0,.08);
	  box-shadow: 0 -6px 18px rgba(0,0,0,.08);
	  padding: 8px 10px calc(8px + env(safe-area-inset-bottom));
	}
	.bt-mbnv__wrap{
	  max-width: 520px;
	  margin: 0 auto;
	  display: grid;
	  grid-template-columns: repeat(5, minmax(0, 1fr));
	  gap: 4px;
	}
	.bt-mbnv__item{
	  text-decoration: none !important;
	  color: #222;
	  display: flex;
	  flex-direction: column;
	  align-items: center;
	  justify-content: center;
	  gap: 2px;
	  padding: 6px 2px;
	  border-radius: 12px;
	  font-size: 11.5px;
	  line-height: 1.1;
	  position: relative;
	}
	.bt-mbnv__item:hover{ background: rgba(0,0,0,.04); }
	.bt-mbnv__item.is-active{ background: rgba(0,0,0,.06); }
	.bt-mbnv__ico{ font-size: 20px; line-height: 1; }

	/* Mobile only */
	@media (max-width: 768px){
	  .bt-mbnv{ display: block; }
	  body{ padding-bottom: 72px; } /* bottom bar space */
	}
	";

	// Add inline CSS after main theme style (fallback safe)
	if ( wp_style_is( 'codersly-shop-main', 'enqueued' ) ) {
		wp_add_inline_style( 'codersly-shop-main', $css );
	} else {
		wp_register_style( 'bt-mbnv-inline', false );
		wp_enqueue_style( 'bt-mbnv-inline' );
		wp_add_inline_style( 'bt-mbnv-inline', $css );
	}
}, 30 );

/** Render HTML in footer */
add_action( 'wp_footer', function () {
	if ( is_admin() || ! codersly_shop_mobile_bottom_nav_enabled() ) return;

	$home = home_url( '/');
	$shop = home_url( '/shop/' );
	$blog = home_url( '/blog/' );
	$acc  = home_url( '/my-account/' );

	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$shop_link = wc_get_page_permalink( 'shop' );
		$acc_link  = wc_get_page_permalink( 'myaccount' );
		if ( $shop_link ) { $shop = $shop_link; }
		if ( $acc_link )  { $acc  = $acc_link; }
	}

	$posts_page_id = (int) get_option( 'page_for_posts' );
	if ( $posts_page_id ) {
		$posts_page_url = get_permalink( $posts_page_id );
		if ( $posts_page_url ) { $blog = $posts_page_url; }
	}

	// Categories intentionally opens the Shop sidebar/filter area. This avoids
	// depending on a hard-coded product-category root URL, which WooCommerce
	// does not provide as a standalone archive page.
	$categories = trailingslashit( $shop ) . '#product-categories';

	// Active states. Keep Shop and Categories distinct where possible.
	$is_product_taxonomy = function_exists( 'is_product_taxonomy' ) && is_product_taxonomy();
	$is_single_product   = function_exists( 'is_product' ) && is_product();
	$is_shop             = ( function_exists( 'is_shop' ) && is_shop() ) || $is_single_product;
	$is_categories       = $is_product_taxonomy;
	$is_blog             = is_home() || is_singular( 'post' ) || is_category() || is_tag() || is_date() || is_author();
	$is_acc              = function_exists( 'is_account_page' ) && is_account_page();
	$is_home             = is_front_page();
	?>
	<nav class="bt-mbnv" aria-label="Mobile bottom navigation">
	  <div class="bt-mbnv__wrap">
		<a class="bt-mbnv__item <?php echo $is_home ? 'is-active' : ''; ?>" href="<?php echo esc_url( $home ); ?>">
		  <span class="dashicons dashicons-admin-home bt-mbnv__ico" aria-hidden="true"></span>
		  <span>Home</span>
		</a>

		<a class="bt-mbnv__item <?php echo $is_categories ? 'is-active' : ''; ?>" href="<?php echo esc_url( $categories ); ?>">
		  <span class="dashicons dashicons-category bt-mbnv__ico" aria-hidden="true"></span>
		  <span>Categories</span>
		</a>

		<a class="bt-mbnv__item <?php echo $is_shop ? 'is-active' : ''; ?>" href="<?php echo esc_url( $shop ); ?>">
		  <span class="dashicons dashicons-store bt-mbnv__ico" aria-hidden="true"></span>
		  <span>Shop</span>
		</a>

		<a class="bt-mbnv__item <?php echo $is_blog ? 'is-active' : ''; ?>" href="<?php echo esc_url( $blog ); ?>">
		  <span class="dashicons dashicons-admin-post bt-mbnv__ico" aria-hidden="true"></span>
		  <span>Blog</span>
		</a>

		<a class="bt-mbnv__item <?php echo $is_acc ? 'is-active' : ''; ?>" href="<?php echo esc_url( $acc ); ?>">
		  <span class="dashicons dashicons-admin-users bt-mbnv__ico" aria-hidden="true"></span>
		  <span>Account</span>
		</a>
	  </div>
	</nav>
	<?php
}, 20 );
