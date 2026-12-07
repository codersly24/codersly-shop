<?php
/**
 * Archive Template
 * Handles category, tag, date, author and custom post type/taxonomy archives.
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
		<header class="archive-header card" style="padding: var(--bt-space-8); margin-bottom: var(--bt-space-6);">
			<?php
			the_archive_title( '<h1 class="page-title m-0">', '</h1>' );
			$desc = get_the_archive_description();
			if ( $desc ) {
				echo '<div class="archive-description text-muted" style="margin-top: .5rem;">' . wp_kses_post( $desc ) . '</div>';
			}
			?>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="bt-archive-loop" role="list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'card bt-archive-item' ); ?> role="listitem" style="margin-bottom: var(--bt-space-6); padding: var(--bt-space-6);">
						<header class="entry-header">
							<h2 class="entry-title" style="margin: 0 0 .5rem;">
								<a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
							</h2>
							<p class="entry-meta text-muted" style="font-size:.925rem; margin:0 0 var(--bt-space-4);">
								<?php
								$post_type_obj = get_post_type_object( get_post_type() );
								printf(
									/* translators: 1: Post type label, 2: Date, 3: Author. */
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

						<footer class="entry-footer" style="margin-top: var(--bt-space-4);">
							<a class="button button--secondary" href="<?php the_permalink(); ?>">
								<?php esc_html_e( 'Read more', 'codersly-shop' ); ?>
							</a>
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
						'prev_text' => esc_html__( '‹ Newer', 'codersly-shop' ),
						'next_text' => esc_html__( 'Older ›', 'codersly-shop' ),
					)
				);
				?>
			</nav>
		<?php else : ?>
			<section class="no-results not-found card" style="padding: var(--bt-space-8);">
				<header class="page-header">
					<h2 class="page-title"><?php esc_html_e( 'No content found', 'codersly-shop' ); ?></h2>
				</header>
				<div class="page-content">
					<p class="text-muted"><?php esc_html_e( 'Try adjusting your filters or use the search below.', 'codersly-shop' ); ?></p>
					<?php get_search_form(); ?>
				</div>
			</section>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
