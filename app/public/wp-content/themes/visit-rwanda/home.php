<?php
/**
 * The blog archive template.
 *
 * @package Visit_Rwanda
 */

get_header();
?>

<main id="primary" class="site-main">
	<!-- Blog Header -->
	<div class="page-header" style="background-image: url('https://images.unsplash.com/photo-1619451334792-150fd785ee74?w=1600&q=80');">
		<div class="page-header__overlay"></div>
		<div class="page-header__content">
			<h1 class="page-header__title">Blog</h1>
			<p class="page-header__subtitle">Stories, guides, and travel tips from Rwanda</p>
		</div>
	</div>

	<div class="container">
		<?php if ( have_posts() ) : ?>

			<div class="posts-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" class="post-card__image">
								<?php the_post_thumbnail( 'visit-rwanda-card' ); ?>
							</a>
						<?php else : ?>
							<a href="<?php the_permalink(); ?>" class="post-card__image post-card__image--placeholder">
								<span>Visit Rwanda</span>
							</a>
						<?php endif; ?>
						<div class="post-card__content">
							<div class="post-card__categories">
								<?php
								$categories = get_the_category();
								if ( $categories ) {
									foreach ( $categories as $cat ) {
										echo '<span class="post-card__category">' . esc_html( $cat->name ) . '</span>';
									}
								}
								?>
							</div>
							<h2 class="post-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<?php visit_rwanda_posted_on(); ?>
							<div class="post-card__excerpt">
								<?php the_excerpt(); ?>
							</div>
							<a href="<?php the_permalink(); ?>" class="post-card__read-more">Read More &rarr;</a>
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
				<h1><?php esc_html_e( 'No Posts Yet', 'visit-rwanda' ); ?></h1>
				<p><?php esc_html_e( 'Check back soon for stories and travel tips about Rwanda.', 'visit-rwanda' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
