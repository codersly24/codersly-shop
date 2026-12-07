<?php
/**
 * Index (Fallback) Template
 * Used when a more specific template is not available.
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

?>

<main id="primary" class="site-main section">
	<div class="container">
		<?php if ( have_posts() ) : ?>

			<header class="archive-header m-0">
				<?php
				// For blog home or archives, show a contextual heading.
				if ( is_home() && ! is_front_page() ) :
					echo '<h1 class="page-title">' . esc_html( single_post_title( '', false ) ) . '</h1>';
				elseif ( is_archive() ) :
					the_archive_title( '<h1 class="page-title">', '</h1>' );
					the_archive_description( '<p class="text-muted">', '</p>' );
				elseif ( is_search() ) :
					printf(
						/* translators: %s: search query. */
						'<h1 class="page-title">%s</h1>',
						sprintf(
							esc_html__( 'Search results for “%s”', 'codersly-shop' ),
							esc_html( get_search_query() )
						)
					);
				endif;
				?>
			</header>

			<div class="bt-post-loop" role="list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'card bt-post-item' ); ?> role="listitem" style="margin-bottom: var(--bt-space-6); padding: var(--bt-space-6);">
						<header class="entry-header">
							<?php if ( is_singular() ) : ?>
								<h1 class="entry-title"><?php the_title(); ?></h1>
							<?php else : ?>
								<h2 class="entry-title" style="margin: 0 0 .5rem;">
									<a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
								</h2>
							<?php endif; ?>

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


						<?php if ( has_post_thumbnail() ) : ?>
							<a class="bt-thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1" style="display:block; margin-bottom: var(--bt-space-4);">
								<?php the_post_thumbnail( 'full', array( 'class' => 'bt-card-thumb', 'loading' => 'lazy' ) ); ?>
							</a>
						<?php endif; ?>
						<div class="entry-content">
							<?php
							if ( is_singular() ) {
								the_content();

								wp_link_pages(
									array(
										'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'codersly-shop' ),
										'after'  => '</div>',
									)
								);
							} else {
								the_excerpt();
							}
							?>
						</div>

						<footer class="entry-footer" style="margin-top: var(--bt-space-4);">
							<?php
							$cats = get_the_category_list( ', ' );
							$tags = get_the_tag_list( '', ', ' );

							if ( $cats ) {
								echo '<span class="cat-links text-muted">' . esc_html__( 'Categories: ', 'codersly-shop' ) . wp_kses_post( $cats ) . '</span>';
							}
							if ( $tags ) {
								echo ' <span class="tags-links text-muted">| ' . esc_html__( 'Tags: ', 'codersly-shop' ) . wp_kses_post( $tags ) . '</span>';
							}
							?>
						</footer>
					</article>
					<?php
					// If singular, load comments.
					if ( is_singular() && ( comments_open() || get_comments_number() ) ) {
						comments_template();
					}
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
					<p class="text-muted">
						<?php esc_html_e( 'It seems we can’t find what you’re looking for. Perhaps searching can help.', 'codersly-shop' ); ?>
					</p>
					<?php
					// The posts/blog page already has the add-on controlled header search.
					// Avoid rendering a second search box when the blog contains no posts.
					if ( ! is_home() ) {
						get_search_form();
					}
					?>
				</div>
			</section>

		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
