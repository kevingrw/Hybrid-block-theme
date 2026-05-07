<?php
/**
 * The 404 template.
 *
 * @package Visit_Rwanda
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="container container--narrow">
		<section class="error-404">
			<h1 class="error-404__title">404</h1>
			<h2>Page Not Found</h2>
			<p>The page you're looking for seems to have wandered off the trail. Let's get you back on track.</p>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">Back to Home</a>
		</section>
	</div>
</main>

<?php
get_footer();
