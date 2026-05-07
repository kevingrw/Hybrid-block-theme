<?php
/**
 * The main template file (fallback).
 *
 * @package Visit_Rwanda
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="container">
		<?php if ( have_posts() ) : ?>

			<div class="posts-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" class="post-card__image">
								<?php the_post_thumbnail( 'visit-rwanda-card' ); ?>
							</a>
						<?php endif; ?>
						<div class="post-card__content">
							<h2 class="post-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<?php visit_rwanda_posted_on(); ?>
							<div class="post-card__excerpt">
								<?php the_excerpt(); ?>
							</div>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<div class="pagination">
				<?php
				the_posts_pagination( array(
					'mid_size'  => 2,
					'prev_text' => '&larr; Previous',
					'next_text' => 'Next &rarr;',
				) );
				?>
			</div>

		<?php else : ?>
			<div class="no-results">
				<h1><?php esc_html_e( 'Nothing Found', 'visit-rwanda' ); ?></h1>
				<p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for.', 'visit-rwanda' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
