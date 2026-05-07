<?php
/**
 * The footer template.
 *
 * @package Visit_Rwanda
 */
?>
	</div><!-- #content -->

	<footer id="colophon" class="site-footer">
		<div class="site-footer__inner">
			<div class="site-footer__top">
				<div class="footer-brand">
					<h3 class="footer-brand__title"><?php bloginfo( 'name' ); ?></h3>
					<p class="footer-brand__tagline"><?php bloginfo( 'description' ); ?></p>
				</div>

				<div class="footer-nav">
					<?php
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'menu_id'        => 'footer-menu',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => false,
					) );
					?>
				</div>
			</div>

			<div class="site-footer__bottom">
				<p>&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</p>
				<p class="unsplash-credit">Photos by <a href="https://unsplash.com" target="_blank" rel="noopener noreferrer">Unsplash</a> contributors.</p>
			</div>
		</div>
	</footer>
</div><!-- #page -->

<script>
(function() {
	const toggle = document.querySelector('.menu-toggle');
	const nav = document.querySelector('.main-navigation');
	if (toggle && nav) {
		toggle.addEventListener('click', function() {
			const expanded = this.getAttribute('aria-expanded') === 'true';
			this.setAttribute('aria-expanded', !expanded);
			nav.classList.toggle('is-open');
		});
	}
})();
</script>

<?php wp_footer(); ?>
</body>
</html>
