<?php
/**
 * 404 Page Template
 * Shown when no content matches the request.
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
		<section class="error-404 not-found card" style="padding: var(--bt-space-8); text-align:center;">
			<header class="page-header">
				<h1 class="page-title" style="font-size:2rem; margin-bottom:var(--bt-space-4);">
					<?php esc_html_e( 'Oops! That page can’t be found.', 'codersly-shop' ); ?>
				</h1>
			</header>

			<div class="page-content">
				<p class="text-muted" style="margin-bottom:var(--bt-space-6);">
					<?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search or check out some recent content below.', 'codersly-shop' ); ?>
				</p>

				<div style="max-width:480px; margin:0 auto var(--bt-space-6);">
					<?php get_search_form(); ?>
				</div>

				<?php
				// Show recent posts to guide users.
				$recent = new WP_Query(
					array(
						'posts_per_page'      => 4,
						'ignore_sticky_posts' => true,
					)
				);

				if ( $recent->have_posts() ) :
					echo '<div class="recent-posts">';
					echo '<h2 style="font-size:1.25rem; margin-bottom:var(--bt-space-4);">' . esc_html__( 'Recent Posts', 'codersly-shop' ) . '</h2>';
					echo '<ul class="bt-recent-list" style="list-style:none; padding:0; margin:0;">';
					while ( $recent->have_posts() ) :
						$recent->the_post();
						echo '<li style="margin-bottom:.5rem;">';
						echo '<a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a>';
						echo '</li>';
					endwhile;
					echo '</ul>';
					echo '</div>';
					wp_reset_postdata();
				endif;
				?>
			</div>
		</section>
	</div>
</main>

<?php
get_footer();
