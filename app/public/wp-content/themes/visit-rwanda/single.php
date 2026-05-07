<?php
/**
 * The single post template.
 *
 * @package Visit_Rwanda
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php while ( have_posts() ) : the_post(); ?>

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="single-post__hero">
					<?php the_post_thumbnail( 'full' ); ?>
				</div>
			<?php endif; ?>

			<div class="container container--narrow">
				<header class="single-post__header">
					<div class="single-post__categories">
						<?php
						$categories = get_the_category();
						if ( $categories ) {
							foreach ( $categories as $cat ) {
								echo '<a href="' . esc_url( get_category_link( $cat->term_id ) ) . '" class="post-card__category">' . esc_html( $cat->name ) . '</a>';
							}
						}
						?>
					</div>
					<h1 class="single-post__title"><?php the_title(); ?></h1>
					<div class="single-post__meta">
						<?php visit_rwanda_posted_on(); ?>
						<?php visit_rwanda_posted_by(); ?>
					</div>
				</header>

				<div class="single-post__content entry-content">
					<?php the_content(); ?>
				</div>

				<footer class="single-post__footer">
					<?php
					$tags = get_the_tags();
					if ( $tags ) :
					?>
						<div class="single-post__tags">
							<?php foreach ( $tags as $tag ) : ?>
								<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="tag">#<?php echo esc_html( $tag->name ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</footer>

				<!-- Post Navigation -->
				<nav class="post-navigation">
					<?php
					$prev = get_previous_post();
					$next = get_next_post();
					?>
					<?php if ( $prev ) : ?>
						<a href="<?php echo esc_url( get_permalink( $prev ) ); ?>" class="post-navigation__link post-navigation__link--prev">
							<span class="post-navigation__label">&larr; Previous</span>
							<span class="post-navigation__title"><?php echo esc_html( $prev->post_title ); ?></span>
						</a>
					<?php endif; ?>
					<?php if ( $next ) : ?>
						<a href="<?php echo esc_url( get_permalink( $next ) ); ?>" class="post-navigation__link post-navigation__link--next">
							<span class="post-navigation__label">Next &rarr;</span>
							<span class="post-navigation__title"><?php echo esc_html( $next->post_title ); ?></span>
						</a>
					<?php endif; ?>
				</nav>

				<!-- Comments -->
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</article>

	<?php endwhile; ?>
</main>

<?php
get_footer();
