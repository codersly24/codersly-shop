<?php
/**
 * Single Post / Custom Post Template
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
		<?php
		while ( have_posts() ) :
			the_post();
			?>

			<article id="post-<?php the_ID(); ?>" <?php post_class( 'bt-single card' ); ?> style="padding: var(--bt-space-8); margin-bottom: var(--bt-space-8);">
				<header class="entry-header">
					<h1 class="entry-title"><?php the_title(); ?></h1>
					<p class="entry-meta text-muted" style="font-size:.925rem; margin:0 0 var(--bt-space-4);">
						<?php
						printf(
							/* translators: 1: post date, 2: author name */
							esc_html__( 'Published %1$s by %2$s', 'codersly-shop' ),
							'<time datetime="' . esc_attr( get_the_date( DATE_W3C ) ) . '">' . esc_html( get_the_date() ) . '</time>',
							'<span class="author vcard">' . esc_html( get_the_author() ) . '</span>'
						);
						?>
					</p>
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="entry-thumbnail" style="margin-bottom: var(--bt-space-8);">
							<?php the_post_thumbnail( 'full', array( 'class' => 'bt-post-thumb', 'loading' => 'lazy' ) ); ?>
						</div>
					<?php endif; ?>
				</header>

				<div class="entry-content">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'codersly-shop' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>

				<footer class="entry-footer" style="margin-top: var(--bt-space-6);">
					<?php
					$cats = get_the_category_list( ', ' );
					$tags = get_the_tag_list( '', ', ' );

					if ( $cats ) {
						echo '<span class="cat-links">' . esc_html__( 'Categories: ', 'codersly-shop' ) . wp_kses_post( $cats ) . '</span>';
					}
					if ( $tags ) {
						echo ' <span class="tags-links">| ' . esc_html__( 'Tags: ', 'codersly-shop' ) . wp_kses_post( $tags ) . '</span>';
					}

					edit_post_link(
						esc_html__( 'Edit', 'codersly-shop' ),
						' <span class="edit-link button button--secondary">',
						'</span>'
					);
					?>
				</footer>
			</article>

			<?php
			// Comments template (if open or exist).
			if ( comments_open() || get_comments_number() ) {
				echo '<div class="card" style="padding: var(--bt-space-6); margin-bottom: var(--bt-space-8);">';
				comments_template();
				echo '</div>';
			}

			// Post navigation.
			the_post_navigation(
				array(
					'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous', 'codersly-shop' ) . '</span> <span class="nav-title">%title</span>',
					'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next', 'codersly-shop' ) . '</span> <span class="nav-title">%title</span>',
				)
			);

		endwhile; // End of the loop.
		?>
	</div>
</main>

<?php
get_footer();
