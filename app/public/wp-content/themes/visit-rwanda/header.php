<?php
/**
 * The header template.
 *
 * @package Visit_Rwanda
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
	<header id="masthead" class="site-header">
		<div class="site-header__inner">
			<div class="site-branding">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home">
					<span class="site-logo__icon">&#9776;</span>
					<span class="site-logo__text"><?php bloginfo( 'name' ); ?></span>
				</a>
			</div>

			<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle menu', 'visit-rwanda' ); ?>">
				<span class="menu-toggle__bar"></span>
				<span class="menu-toggle__bar"></span>
				<span class="menu-toggle__bar"></span>
			</button>

			<nav id="site-navigation" class="main-navigation">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'container'      => false,
					'fallback_cb'    => function() {
						echo '<ul id="primary-menu" class="menu">';
						echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">Home</a></li>';
						echo '<li><a href="' . esc_url( home_url( '/blog/' ) ) . '">Blog</a></li>';
						echo '</ul>';
					},
				) );
				?>
			</nav>

			<div class="header-auth">
				<?php if ( is_user_logged_in() ) : ?>
					<?php if ( current_user_can( 'edit_posts' ) ) : ?>
						<a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>" class="header-auth__link header-auth__link--write">Write a Post</a>
					<?php endif; ?>
					<a href="<?php echo esc_url( admin_url() ); ?>" class="header-auth__link header-auth__link--dashboard">Dashboard</a>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/login/' ) ); ?>" class="header-auth__link header-auth__link--login">Sign In</a>
					<a href="<?php echo esc_url( home_url( '/register/' ) ); ?>" class="header-auth__link header-auth__link--register">Register</a>
				<?php endif; ?>
			</div>
		</div>
	</header>

	<div id="content" class="site-content">
