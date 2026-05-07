<?php
/**
 * Template Name: Login Page
 * Slug: login
 *
 * @package Visit_Rwanda
 */

get_header();

$error_key   = 'visit_rwanda_login_error_' . ip2long( $_SERVER['REMOTE_ADDR'] );
$login_error = get_transient( $error_key );
if ( $login_error ) {
	delete_transient( $error_key );
}
?>

<main id="primary" class="site-main">
	<div class="auth-page">
		<div class="auth-card">
			<div class="auth-card__header">
				<h1>Welcome Back</h1>
				<p>Sign in to your account to write and manage your blog posts.</p>
			</div>

			<?php if ( $login_error ) : ?>
				<div class="auth-message auth-message--error">
					<?php echo esc_html( $login_error ); ?>
				</div>
			<?php endif; ?>

			<form method="post" class="auth-form">
				<?php wp_nonce_field( 'visit_rwanda_login', 'visit_rwanda_login_nonce' ); ?>

				<div class="auth-form__field">
					<label for="log_username">Username or Email</label>
					<input type="text" id="log_username" name="log_username" required autocomplete="username">
				</div>

				<div class="auth-form__field">
					<label for="log_password">Password</label>
					<input type="password" id="log_password" name="log_password" required autocomplete="current-password">
				</div>

				<div class="auth-form__row">
					<label class="auth-form__checkbox">
						<input type="checkbox" name="log_remember" value="1">
						<span>Remember me</span>
					</label>
					<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="auth-form__link">Forgot password?</a>
				</div>

				<button type="submit" class="btn btn--primary auth-form__submit">Sign In</button>
			</form>

			<div class="auth-card__footer">
				<p>Don't have an account? <a href="<?php echo esc_url( home_url( '/register/' ) ); ?>">Create one here</a></p>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
