<?php
/**
 * Standard Page Template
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
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'bt-page card' ); ?> style="padding: var(--bt-space-8);">
				<header class="entry-header" style="margin-bottom: var(--bt-space-6);">
					<h1 class="entry-title m-0"><?php the_title(); ?></h1>

					<?php if ( has_post_thumbnail() ) : ?>
						<div class="entry-thumbnail" style="margin-top: var(--bt-space-6);">
							<?php
							the_post_thumbnail(
								'large',
								array(
									'class'   => 'bt-page-thumb',
									'loading' => 'lazy',
								)
							);
							?>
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
					edit_post_link(
						esc_html__( 'Edit Page', 'codersly-shop' ),
						'<span class="edit-link button button--secondary">',
						'</span>'
					);
					?>
				</footer>
			</article>

			<?php
			if ( comments_open() || get_comments_number() ) {
				echo '<div class="card" style="margin-top: var(--bt-space-6); padding: var(--bt-space-6);">';
				comments_template();
				echo '</div>';
			}
		endwhile;
		?>
	</div>
</main>

<?php
get_footer();
