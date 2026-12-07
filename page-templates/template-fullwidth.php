<?php
/**
 * Template Name: Full Width
 * Description: Clean full-width page template with no sidebar. Ideal for landing pages and page builders.
 *
 * File: page-templates/template-fullwidth.php
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="site-main bt-fullwidth" role="main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'bt-page bt-page--fullwidth' ); ?>>
			<header class="entry-header screen-reader-text">
				<h1 class="entry-title"><?php the_title(); ?></h1>
			</header>

			<?php
			// Optional featured image.
			if ( has_post_thumbnail() ) :
				echo '<div class="bt-featured" style="margin-bottom:1.25rem;">';
				the_post_thumbnail(
					'full',
					array(
						'loading' => 'lazy',
						'style'   => 'width:100%;height:auto;border-radius:.5rem;',
					)
				);
				echo '</div>';
			endif;
			?>

			<div class="entry-content">
				<?php
				the_content();

				// Paginated content support.
				wp_link_pages(
					array(
						'before' => '<nav class="page-links">' . esc_html__( 'Pages:', 'codersly-shop' ),
						'after'  => '</nav>',
					)
				);
				?>
			</div>

			<footer class="entry-footer">
				<?php
				// Edit link for admins.
				edit_post_link(
					sprintf(
						/* translators: %s: post title */
						esc_html__( 'Edit “%s”', 'codersly-shop' ),
						esc_html( get_the_title() )
					),
					'<span class="edit-link">',
					'</span>'
				);
				?>
			</footer>
		</article>

		<?php
		// Optional comments for pages.
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</main>
<?php
get_footer();

/**
 * Suggested CSS (move to assets/css/main.css or similar):
 *
 * .bt-fullwidth .entry-content > * {
 *     max-width: var(--bt-content-wide, 1080px);
 *     margin-left: auto;
 *     margin-right: auto;
 * }
 *
 * .bt-page--fullwidth .alignwide,
 * .bt-page--fullwidth .alignfull {
 *     max-width: none;
 *     margin-left: 0;
 *     margin-right: 0;
 * }
 */
