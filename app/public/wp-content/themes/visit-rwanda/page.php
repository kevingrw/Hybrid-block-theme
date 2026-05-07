<?php
/**
 * The page template.
 *
 * @package Visit_Rwanda
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php while ( have_posts() ) : the_post(); ?>

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-page' ); ?>>
			<div class="page-header page-header--simple">
				<div class="container">
					<h1 class="page-header__title"><?php the_title(); ?></h1>
				</div>
			</div>

			<div class="container container--narrow">
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</div>
		</article>

	<?php endwhile; ?>
</main>

<?php
get_footer();
