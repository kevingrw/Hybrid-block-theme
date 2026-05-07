<?php
/**
 * The front page template.
 *
 * @package Visit_Rwanda
 */

get_header();
?>

<main id="primary" class="site-main">

	<!-- Hero Section -->
	<section class="hero" style="background-image: url('https://images.unsplash.com/photo-1580060839134-75a5edca2e99?w=1600&q=80');">
		<div class="hero__overlay"></div>
		<div class="hero__content">
			<h1 class="hero__title">Discover Rwanda</h1>
			<p class="hero__subtitle">The Land of a Thousand Hills</p>
			<a href="#highlights" class="hero__cta btn btn--primary">Explore Now</a>
		</div>
	</section>

	<!-- Highlights Section -->
	<section id="highlights" class="highlights">
		<div class="container">
			<h2 class="section-title">Experience Rwanda</h2>
			<p class="section-subtitle">From misty mountains to vibrant culture, Rwanda offers unforgettable adventures.</p>

			<div class="highlights__grid">
				<div class="highlight-card">
					<div class="highlight-card__image">
						<img src="https://images.unsplash.com/photo-1581852017103-68ac65514cf7?w=600&q=80"
							 alt="Mountain gorilla in Volcanoes National Park, Rwanda"
							 loading="lazy">
					</div>
					<div class="highlight-card__content">
						<h3>Wildlife & Gorillas</h3>
						<p>Trek through Volcanoes National Park and come face-to-face with endangered mountain gorillas in their natural habitat.</p>
					</div>
				</div>

				<div class="highlight-card">
					<div class="highlight-card__image">
						<img src="https://images.unsplash.com/photo-1611348586804-61bf6c080437?w=600&q=80"
							 alt="Traditional Rwandan cultural performance"
							 loading="lazy">
					</div>
					<div class="highlight-card__content">
						<h3>Culture & Heritage</h3>
						<p>Immerse yourself in Rwanda's rich traditions, from Intore dance performances to vibrant local markets and artisan crafts.</p>
					</div>
				</div>

				<div class="highlight-card">
					<div class="highlight-card__image">
						<img src="https://images.unsplash.com/photo-1619451334792-150fd785ee74?w=600&q=80"
							 alt="Beautiful green hills landscape of Rwanda"
							 loading="lazy">
					</div>
					<div class="highlight-card__content">
						<h3>Landscapes & Nature</h3>
						<p>Explore rolling green hills, serene lakes, and lush rainforests that make Rwanda one of Africa's most beautiful countries.</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- CTA Section -->
	<section class="cta-section" style="background-image: url('https://images.unsplash.com/photo-1612878010854-1250dfc5000a?w=1600&q=80');">
		<div class="cta-section__overlay"></div>
		<div class="cta-section__content">
			<h2>Plan Your Journey</h2>
			<p>Whether you're seeking adventure, relaxation, or cultural discovery — Rwanda has it all.</p>
			<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'contact' ) ) ); ?>" class="btn btn--light">Get In Touch</a>
		</div>
	</section>

	<!-- Latest Blog Posts -->
	<?php
	$recent_posts = new WP_Query( array(
		'posts_per_page' => 3,
		'post_status'    => 'publish',
	) );

	if ( $recent_posts->have_posts() ) :
	?>
	<section class="latest-posts">
		<div class="container">
			<h2 class="section-title">Latest Stories</h2>
			<p class="section-subtitle">Read about travel tips, guides, and experiences from Rwanda.</p>

			<div class="posts-grid">
				<?php while ( $recent_posts->have_posts() ) : $recent_posts->the_post(); ?>
					<article class="post-card">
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

			<div class="section-cta">
				<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="btn btn--outline">View All Posts</a>
			</div>
		</div>
	</section>
	<?php
	wp_reset_postdata();
	endif;
	?>

</main>

<?php
get_footer();
