<?php
/**
 * Front Page Template.
 *
 * The homepage must remain usable immediately after activation, so demo
 * - If demo import NOT completed → show Welcome UI (center).
 * import is always optional. If the current front page is an Elementor-built
 *    - If the page is built with Elementor → render Elementor content only (hide theme hero)
 *    - Otherwise → show Theme Hero first, then page content.
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( is_home() && ! is_page() ) :
	?>
	<main id="primary" class="site-main section">
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<header class="archive-header m-0">
					<h1 class="page-title"><?php esc_html_e( 'Latest Posts', 'codersly-shop' ); ?></h1>
				</header>

				<div class="bt-post-loop" role="list">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'card bt-post-item' ); ?> role="listitem" style="margin-bottom: var(--bt-space-6); padding: var(--bt-space-6);">
							<header class="entry-header">
								<h2 class="entry-title" style="margin: 0 0 .5rem;">
									<a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
								</h2>

								<p class="entry-meta text-muted" style="margin: 0 0 var(--bt-space-4); font-size: .925rem;">
									<?php
									printf(
										/* translators: 1: post date, 2: author name */
										esc_html__( 'Posted %1$s by %2$s', 'codersly-shop' ),
										'<time datetime="' . esc_attr( get_the_date( DATE_W3C ) ) . '">' . esc_html( get_the_date() ) . '</time>',
										'<span class="author vcard">' . esc_html( get_the_author() ) . '</span>'
									);
									?>
								</p>
							</header>

							<div class="entry-content">
								<?php the_excerpt(); ?>
							</div>

							<footer class="entry-footer" style="margin-top: var(--bt-space-4);">
								<a href="<?php the_permalink(); ?>" class="button button--secondary"><?php esc_html_e( 'Read More', 'codersly-shop' ); ?></a>
							</footer>
						</article>
						<?php
					endwhile;
					?>
				</div>

				<nav class="navigation posts-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Posts', 'codersly-shop' ); ?>">
					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 2,
							'prev_text' => esc_html__( '← Newer', 'codersly-shop' ),
							'next_text' => esc_html__( 'Older →', 'codersly-shop' ),
						)
					);
					?>
				</nav>
			<?php else : ?>
				<section class="no-results not-found card" style="padding: var(--bt-space-8);">
					<header class="page-header">
						<h1 class="page-title"><?php esc_html_e( 'Nothing Found', 'codersly-shop' ); ?></h1>
					</header>
					<div class="page-content">
						<p class="text-muted"><?php esc_html_e( 'It seems we can’t find what you’re looking for. Perhaps searching can help.', 'codersly-shop' ); ?></p>
						<?php get_search_form(); ?>
					</div>
				</section>
			<?php endif; ?>
		</div>
	</main>
	<?php
	get_footer();
	return;
endif;

/**
 * Check whether a page is built with Elementor (local closure to avoid global function).
 */
$is_elementor_built = function( $post_id = 0 ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	if ( ! $post_id ) {
		return false;
	}

	// Use the global Elementor availability check from theme helpers if present.
	if ( function_exists( 'codersly_shop_is_elementor' ) && ! codersly_shop_is_elementor() ) {
		return false;
	}

	if ( defined( 'ELEMENTOR_VERSION' ) && class_exists( '\Elementor\Plugin' ) ) {
		try {
			$doc = \Elementor\Plugin::$instance->documents->get( $post_id );
			if ( $doc && method_exists( $doc, 'is_built_with_elementor' ) ) {
				return (bool) $doc->is_built_with_elementor();
			}
		} catch ( \Throwable $e ) {
			// Fail silently; treat as not built with Elementor.
		}
	}

	// Fallback: if Elementor meta exists, treat it as built.
	$raw = (string) get_post_meta( $post_id, '_elementor_data', true );
	if ( '' !== trim( $raw ) ) {
		return true;
	}

	return false;
};

?>

<main id="primary" class="site-main section">
	<?php
	$wrap_container = true;
	if ( is_page() && $is_elementor_built( get_the_ID() ) ) {
		$wrap_container = false;
	}

	if ( $wrap_container ) {
		echo '<div class="container">';
	}

	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
	endif;

	if ( $wrap_container ) {
		echo '</div>';
	}
	?>
</main>

<?php
get_footer();
