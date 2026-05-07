<?php
/**
 * The author archive template.
 *
 * @package Visit_Rwanda
 */

get_header();

$author      = get_queried_object();
$author_name = $author->display_name;
$author_bio  = get_the_author_meta( 'description', $author->ID );
$post_count  = count_user_posts( $author->ID, 'post', true );
?>

<main id="primary" class="site-main">
	<!-- Author Header -->
	<div class="author-header">
		<div class="container">
			<div class="author-header__inner">
				<div class="author-header__avatar">
					<?php echo get_avatar( $author->ID, 120 ); ?>
				</div>
				<div class="author-header__info">
					<h1 class="author-header__name"><?php echo esc_html( $author_name ); ?></h1>
					<?php if ( $author_bio ) : ?>
						<p class="author-header__bio"><?php echo esc_html( $author_bio ); ?></p>
					<?php endif; ?>
					<p class="author-header__stats">
						<?php
						printf(
							esc_html( _n( '%s published post', '%s published posts', $post_count, 'visit-rwanda' ) ),
							number_format_i18n( $post_count )
						);
						?>
					</p>
				</div>
			</div>
		</div>
	</div>

	<!-- Author Posts -->
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<h2 class="section-title" style="text-align:left;margin-top:2rem;">Posts by <?php echo esc_html( $author_name ); ?></h2>

			<div class="posts-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" class="post-card__image">
								<?php the_post_thumbnail( 'visit-rwanda-card' ); ?>
							</a>
						<?php endif; ?>
						<div class="post-card__content">
							<h3 class="post-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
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
				<h2>No Posts Yet</h2>
				<p><?php echo esc_html( $author_name ); ?> hasn't published any posts yet.</p>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
