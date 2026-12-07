<?php
/**
 * Search Results Template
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

		<header class="search-header card" style="padding: var(--bt-space-8); margin-bottom: var(--bt-space-6);">
			<?php
			/* translators: %s: search query. */
			printf(
				'<h1 class="page-title m-0">%s</h1>',
				sprintf(
					esc_html__( 'Search results for “%s”', 'codersly-shop' ),
					esc_html( get_search_query() )
				)
			);
			?>

		</header>

		<?php if ( have_posts() ) : ?>
			<div class="bt-search-loop" role="list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'card bt-search-item' ); ?> role="listitem" style="margin-bottom: var(--bt-space-6); padding: var(--bt-space-6);">
						<header class="entry-header">
							<h2 class="entry-title" style="margin: 0 0 .5rem;">
								<a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
							</h2>
							<p class="entry-meta text-muted" style="font-size:.925rem; margin:0 0 var(--bt-space-4);">
								<?php
								$post_type_obj = get_post_type_object( get_post_type() );
								printf(
									/* translators: 1: post type label, 2: date, 3: author */
									esc_html__( '%1$s • %2$s • by %3$s', 'codersly-shop' ),
									esc_html( $post_type_obj ? $post_type_obj->labels->singular_name : __( 'Post', 'codersly-shop' ) ),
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

						<div class="entry-summary">
							<?php the_excerpt(); ?>
						</div>

						<footer class="entry-footer" style="margin-top: var(--bt-space-4); display:flex; gap:.5rem; align-items:center; flex-wrap:wrap;">
							<a class="button button--secondary" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View', 'codersly-shop' ); ?></a>
							<?php
							// Show categories/tags lightly to aid discovery.
							$cats = get_the_category_list( ', ' );
							if ( $cats ) :
								?>
								<span class="text-muted" style="margin-left:.5rem; font-size:.9rem;">
									<?php echo esc_html__( 'In: ', 'codersly-shop' ) . wp_kses_post( $cats ); ?>
								</span>
								<?php
							endif;
							?>
						</footer>
					</article>
					<?php
				endwhile;
				?>
			</div>

			<nav class="navigation posts-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Results', 'codersly-shop' ); ?>">
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 2,
						'prev_text' => esc_html__( 'Newer', 'codersly-shop' ),
						'next_text' => esc_html__( 'Older', 'codersly-shop' ),
					)
				);
				?>
			</nav>

		<?php else : ?>

			<section class="no-results not-found card" style="padding: var(--bt-space-8);">
				<header class="page-header">
					<h2 class="page-title"><?php esc_html_e( 'No results found', 'codersly-shop' ); ?></h2>
				</header>
				<div class="page-content">
					<p class="text-muted">
						<?php esc_html_e( 'Try different keywords or check the spelling. You can also browse recent content below.', 'codersly-shop' ); ?>
					</p>

					<?php
					// Suggest recent posts/products to help the user discover content.
					$recent = new WP_Query(
						array(
							'posts_per_page'      => 6,
							'ignore_sticky_posts' => true,
						)
					);

					if ( $recent->have_posts() ) :
						echo '<hr />';
						echo '<h3 class="m-0" style="margin-bottom: var(--bt-space-4);">' . esc_html__( 'Recent content', 'codersly-shop' ) . '</h3>';
						echo '<ul class="bt-recent-list" style="list-style: none; padding:0; margin:0;">';
						while ( $recent->have_posts() ) :
							$recent->the_post();
							echo '<li style="margin-bottom:.5rem;"><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></li>';
						endwhile;
						echo '</ul>';
						wp_reset_postdata();
					endif;
					?>
				</div>
			</section>

		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
