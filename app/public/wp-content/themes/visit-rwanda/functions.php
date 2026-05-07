<?php
/**
 * Visit Rwanda theme functions and definitions.
 *
 * @package Visit_Rwanda
 */

if ( ! defined( 'VISIT_RWANDA_VERSION' ) ) {
	define( 'VISIT_RWANDA_VERSION', '1.0.0' );
}

/**
 * Theme setup.
 */
function visit_rwanda_setup() {
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'block-template-parts' );

	set_post_thumbnail_size( 1200, 675, true );
	add_image_size( 'visit-rwanda-card', 600, 400, true );

	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Menu', 'visit-rwanda' ),
		'footer'  => esc_html__( 'Footer Menu', 'visit-rwanda' ),
	) );
}
add_action( 'after_setup_theme', 'visit_rwanda_setup' );

/**
 * Enqueue styles and scripts.
 */
function visit_rwanda_scripts() {
	// Google Fonts: Playfair Display
	wp_enqueue_style(
		'visit-rwanda-google-fonts',
		'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600&display=swap',
		array(),
		null
	);

	// Main theme stylesheet
	wp_enqueue_style(
		'visit-rwanda-style',
		get_stylesheet_uri(),
		array(),
		VISIT_RWANDA_VERSION
	);

	// Custom theme CSS
	wp_enqueue_style(
		'visit-rwanda-theme',
		get_template_directory_uri() . '/assets/css/theme.css',
		array( 'visit-rwanda-style' ),
		VISIT_RWANDA_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'visit_rwanda_scripts' );

/**
 * Register block patterns.
 */
function visit_rwanda_register_block_patterns() {
	register_block_pattern_category( 'visit-rwanda', array(
		'label' => esc_html__( 'Visit Rwanda', 'visit-rwanda' ),
	) );
}
add_action( 'init', 'visit_rwanda_register_block_patterns' );

/**
 * Custom excerpt length.
 */
function visit_rwanda_excerpt_length( $length ) {
	return 25;
}
add_filter( 'excerpt_length', 'visit_rwanda_excerpt_length' );

/**
 * Custom excerpt more text.
 */
function visit_rwanda_excerpt_more( $more ) {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'visit_rwanda_excerpt_more' );

/**
 * Enable user registration and set default role to Contributor.
 */
function visit_rwanda_enable_registration() {
	if ( get_option( 'users_can_register' ) != 1 ) {
		update_option( 'users_can_register', 1 );
	}
	if ( get_option( 'default_role' ) !== 'contributor' ) {
		update_option( 'default_role', 'contributor' );
	}
}
add_action( 'after_setup_theme', 'visit_rwanda_enable_registration' );

/**
 * Handle frontend registration form submission.
 */
function visit_rwanda_handle_registration() {
	if ( ! isset( $_POST['visit_rwanda_register_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( $_POST['visit_rwanda_register_nonce'], 'visit_rwanda_register' ) ) {
		wp_die( 'Security check failed.' );
	}

	$username = sanitize_user( $_POST['reg_username'] ?? '' );
	$email    = sanitize_email( $_POST['reg_email'] ?? '' );
	$password = $_POST['reg_password'] ?? '';
	$display  = sanitize_text_field( $_POST['reg_display_name'] ?? '' );

	$errors = array();

	if ( empty( $username ) ) {
		$errors[] = 'Please enter a username.';
	}
	if ( empty( $email ) || ! is_email( $email ) ) {
		$errors[] = 'Please enter a valid email address.';
	}
	if ( strlen( $password ) < 8 ) {
		$errors[] = 'Password must be at least 8 characters.';
	}
	if ( username_exists( $username ) ) {
		$errors[] = 'This username is already taken.';
	}
	if ( email_exists( $email ) ) {
		$errors[] = 'This email is already registered.';
	}

	if ( ! empty( $errors ) ) {
		set_transient( 'visit_rwanda_reg_errors_' . ip2long( $_SERVER['REMOTE_ADDR'] ), $errors, 60 );
		return;
	}

	$user_id = wp_create_user( $username, $password, $email );

	if ( is_wp_error( $user_id ) ) {
		$errors[] = $user_id->get_error_message();
		set_transient( 'visit_rwanda_reg_errors_' . ip2long( $_SERVER['REMOTE_ADDR'] ), $errors, 60 );
		return;
	}

	if ( ! empty( $display ) ) {
		wp_update_user( array(
			'ID'           => $user_id,
			'display_name' => $display,
		) );
	}

	// Send notification to admin.
	wp_new_user_notification( $user_id, null, 'admin' );

	// Set success message.
	set_transient( 'visit_rwanda_reg_success_' . ip2long( $_SERVER['REMOTE_ADDR'] ), true, 60 );
}
add_action( 'template_redirect', 'visit_rwanda_handle_registration' );

/**
 * Handle frontend login form submission.
 */
function visit_rwanda_handle_login() {
	if ( ! isset( $_POST['visit_rwanda_login_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( $_POST['visit_rwanda_login_nonce'], 'visit_rwanda_login' ) ) {
		wp_die( 'Security check failed.' );
	}

	$username = sanitize_user( $_POST['log_username'] ?? '' );
	$password = $_POST['log_password'] ?? '';
	$remember = ! empty( $_POST['log_remember'] );

	$user = wp_signon( array(
		'user_login'    => $username,
		'user_password' => $password,
		'remember'      => $remember,
	), is_ssl() );

	if ( is_wp_error( $user ) ) {
		set_transient( 'visit_rwanda_login_error_' . ip2long( $_SERVER['REMOTE_ADDR'] ), 'Invalid username or password.', 60 );
		return;
	}

	wp_safe_redirect( admin_url() );
	exit;
}
add_action( 'template_redirect', 'visit_rwanda_handle_login' );

/**
 * Redirect logged-in users away from login/register pages.
 */
function visit_rwanda_redirect_logged_in_users() {
	if ( ! is_user_logged_in() ) {
		return;
	}

	if ( is_page( 'login' ) || is_page( 'register' ) ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}
}
add_action( 'template_redirect', 'visit_rwanda_redirect_logged_in_users' );

/**
 * Add a "Write a Post" link to the admin bar for contributors.
 */
function visit_rwanda_contributor_admin_bar( $wp_admin_bar ) {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	$wp_admin_bar->add_node( array(
		'id'    => 'visit-rwanda-new-post',
		'title' => 'Write a Post',
		'href'  => admin_url( 'post-new.php' ),
	) );
}
add_action( 'admin_bar_menu', 'visit_rwanda_contributor_admin_bar', 99 );

/**
 * Custom wp-login.php styling to match Visit Rwanda theme.
 */
function visit_rwanda_login_enqueue_styles() {
	wp_enqueue_style(
		'visit-rwanda-google-fonts',
		'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600&display=swap',
		array(),
		null
	);
}
add_action( 'login_enqueue_scripts', 'visit_rwanda_login_enqueue_styles' );

function visit_rwanda_login_styles() {
	$bg_image = 'https://images.unsplash.com/photo-1619451334792-150fd785ee74?w=1600&q=80';
	?>
	<style>
		/* Background */
		body.login {
			background: url('<?php echo esc_url( $bg_image ); ?>') no-repeat center center fixed;
			background-size: cover;
			font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
		}

		body.login::before {
			content: '';
			position: fixed;
			inset: 0;
			background: rgba(45, 80, 22, 0.7);
			z-index: 0;
		}

		/* Center the form */
		#login {
			position: relative;
			z-index: 1;
			padding-top: 6%;
		}

		/* Logo area */
		.login h1 a {
			background-image: none !important;
			font-family: 'Playfair Display', Georgia, serif;
			font-size: 2.2rem;
			font-weight: 700;
			color: #FFFFFF;
			text-indent: 0;
			width: auto;
			height: auto;
			text-align: center;
			display: block;
			margin-bottom: 0.25rem;
			outline: none;
		}

		.login h1 a:focus {
			box-shadow: none;
		}

		/* Tagline below logo */
		.login h1::after {
			content: 'The Land of a Thousand Hills';
			display: block;
			font-family: 'Inter', sans-serif;
			font-size: 0.95rem;
			font-weight: 400;
			color: rgba(255, 255, 255, 0.8);
			text-align: center;
			margin-bottom: 1.5rem;
		}

		/* Login form card */
		.login form {
			background: #FFFFFF;
			border: none;
			border-radius: 10px;
			box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18);
			padding: 2rem 2rem 1.5rem;
			margin-top: 0;
		}

		/* Labels */
		.login form .forgetmenot label,
		.login label {
			font-family: 'Inter', sans-serif;
			font-size: 0.85rem;
			font-weight: 600;
			color: #333;
		}

		/* Inputs */
		.login form input[type="text"],
		.login form input[type="password"] {
			font-family: 'Inter', sans-serif;
			font-size: 0.95rem;
			padding: 0.65rem 0.85rem;
			border: 1px solid #d4cfc6;
			border-radius: 5px;
			background-color: #FAFAFA;
			box-shadow: none;
			transition: border-color 0.2s ease, box-shadow 0.2s ease;
		}

		.login form input[type="text"]:focus,
		.login form input[type="password"]:focus {
			border-color: #2D5016;
			box-shadow: 0 0 0 3px rgba(45, 80, 22, 0.12);
			outline: none;
		}

		/* Submit button */
		.login form .submit input[type="submit"],
		.wp-core-ui .button-primary {
			background-color: #2D5016 !important;
			border-color: #2D5016 !important;
			font-family: 'Inter', sans-serif;
			font-weight: 600;
			font-size: 0.95rem;
			padding: 0.55rem 1.5rem;
			border-radius: 5px;
			text-shadow: none;
			box-shadow: none;
			transition: background-color 0.3s ease;
			width: 100%;
			height: auto;
			margin-top: 0.5rem;
		}

		.login form .submit input[type="submit"]:hover,
		.wp-core-ui .button-primary:hover {
			background-color: #5C3D2E !important;
			border-color: #5C3D2E !important;
		}

		.login form .submit input[type="submit"]:focus,
		.wp-core-ui .button-primary:focus {
			background-color: #2D5016 !important;
			border-color: #2D5016 !important;
			box-shadow: 0 0 0 3px rgba(45, 80, 22, 0.25) !important;
		}

		/* "Remember me" checkbox */
		.login form .forgetmenot {
			margin-bottom: 0.5rem;
		}

		/* Error / Info messages */
		#login_error,
		.login .message,
		.login .success {
			border-left: 4px solid #8B6914;
			border-radius: 5px;
			font-family: 'Inter', sans-serif;
			font-size: 0.85rem;
			background: #FFFFFF;
			box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
			padding: 0.75rem 1rem;
		}

		#login_error {
			border-left-color: #c0392b;
		}

		.login .success {
			border-left-color: #2D5016;
		}

		/* Nav links below form */
		.login #nav,
		.login #backtoblog {
			text-align: center;
			padding: 0;
		}

		.login #nav a,
		.login #backtoblog a {
			color: rgba(255, 255, 255, 0.85);
			font-family: 'Inter', sans-serif;
			font-size: 0.85rem;
			text-decoration: none;
			transition: color 0.2s ease;
		}

		.login #nav a:hover,
		.login #backtoblog a:hover {
			color: #FFFFFF;
			text-decoration: underline;
		}

		/* Language switcher */
		.language-switcher {
			text-align: center;
		}

		.language-switcher .button {
			background: rgba(255, 255, 255, 0.15) !important;
			border-color: rgba(255, 255, 255, 0.3) !important;
			color: #FFFFFF !important;
			font-family: 'Inter', sans-serif;
			border-radius: 4px;
		}

		.language-switcher .button:hover {
			background: rgba(255, 255, 255, 0.25) !important;
		}

		/* Privacy policy link */
		.login .privacy-policy-page-link {
			text-align: center;
		}

		.login .privacy-policy-page-link a {
			color: rgba(255, 255, 255, 0.7);
			font-family: 'Inter', sans-serif;
			font-size: 0.8rem;
		}

		/* Password strength meter */
		.login .pw-weak label {
			font-family: 'Inter', sans-serif;
		}

		/* Hide default WP logo background */
		.login h1 a {
			background: none !important;
		}
	</style>
	<?php
}
add_action( 'login_enqueue_scripts', 'visit_rwanda_login_styles' );

/**
 * Change the login logo URL to the site homepage.
 */
function visit_rwanda_login_logo_url() {
	return home_url( '/' );
}
add_filter( 'login_headerurl', 'visit_rwanda_login_logo_url' );

/**
 * Change the login logo text to the site name.
 */
function visit_rwanda_login_logo_text() {
	return get_bloginfo( 'name' );
}
add_filter( 'login_headertext', 'visit_rwanda_login_logo_text' );

// Template tags.
require get_template_directory() . '/inc/template-tags.php';
