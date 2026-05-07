<?php
/**
 * Template Name: Register Page
 * Slug: register
 *
 * @package Visit_Rwanda
 */

get_header();

$error_key   = 'visit_rwanda_reg_errors_' . ip2long( $_SERVER['REMOTE_ADDR'] );
$success_key = 'visit_rwanda_reg_success_' . ip2long( $_SERVER['REMOTE_ADDR'] );
$errors      = get_transient( $error_key );
$success     = get_transient( $success_key );

if ( $errors ) {
	delete_transient( $error_key );
}
if ( $success ) {
	delete_transient( $success_key );
}
?>

<main id="primary" class="site-main">
	<div class="auth-page">
		<div class="auth-card">
			<div class="auth-card__header">
				<h1>Join Visit Rwanda</h1>
				<p>Create an account to share your Rwanda travel stories and blog posts.</p>
			</div>

			<?php if ( $success ) : ?>
				<div class="auth-message auth-message--success">
					Your account has been created! Your posts will be reviewed by an admin before publishing.
					<a href="<?php echo esc_url( home_url( '/login/' ) ); ?>">Sign in now &rarr;</a>
				</div>
			<?php else : ?>

				<?php if ( ! empty( $errors ) ) : ?>
					<div class="auth-message auth-message--error">
						<ul>
							<?php foreach ( $errors as $error ) : ?>
								<li><?php echo esc_html( $error ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<form method="post" class="auth-form">
					<?php wp_nonce_field( 'visit_rwanda_register', 'visit_rwanda_register_nonce' ); ?>

					<div class="auth-form__field">
						<label for="reg_username">Username <span class="required">*</span></label>
						<input type="text" id="reg_username" name="reg_username" required autocomplete="username"
							   value="<?php echo esc_attr( $_POST['reg_username'] ?? '' ); ?>">
					</div>

					<div class="auth-form__field">
						<label for="reg_display_name">Display Name</label>
						<input type="text" id="reg_display_name" name="reg_display_name"
							   value="<?php echo esc_attr( $_POST['reg_display_name'] ?? '' ); ?>">
						<span class="auth-form__hint">This is how your name will appear on your blog posts.</span>
					</div>

					<div class="auth-form__field">
						<label for="reg_email">Email Address <span class="required">*</span></label>
						<input type="email" id="reg_email" name="reg_email" required autocomplete="email"
							   value="<?php echo esc_attr( $_POST['reg_email'] ?? '' ); ?>">
					</div>

					<div class="auth-form__field">
						<label for="reg_password">Password <span class="required">*</span></label>
						<input type="password" id="reg_password" name="reg_password" required autocomplete="new-password"
							   minlength="8">
						<span class="auth-form__hint">Must be at least 8 characters long.</span>
					</div>

					<div class="auth-form__note">
						<p>As a contributor, your blog posts will be reviewed by an admin before being published on the site.</p>
					</div>

					<button type="submit" class="btn btn--primary auth-form__submit">Create Account</button>
				</form>

			<?php endif; ?>

			<div class="auth-card__footer">
				<p>Already have an account? <a href="<?php echo esc_url( home_url( '/login/' ) ); ?>">Sign in here</a></p>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
