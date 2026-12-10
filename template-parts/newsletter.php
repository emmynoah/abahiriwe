<?php
/**
 * Contributors' newsletter sign-up box.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

if ( ! ab_mailpoet() ) {
	return;
}
$state = isset( $_GET['ab_nl'] ) ? sanitize_key( $_GET['ab_nl'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
?>
<section class="ab-newsletter" id="ab-newsletter">
	<div class="ab-newsletter__text">
		<span class="ab-pill"><?php ab_e( 'nl_kicker' ); ?></span>
		<h2><?php ab_e( 'nl_title' ); ?></h2>
		<p><?php ab_e( 'nl_text' ); ?></p>
	</div>
	<?php if ( 'ok' === $state ) : ?>
		<p class="ab-newsletter__msg"><?php ab_e( 'nl_ok' ); ?></p>
	<?php else : ?>
		<form class="ab-newsletter__form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="ab_newsletter">
			<?php wp_nonce_field( 'ab_newsletter', 'ab_nl_nonce' ); ?>
			<label class="screen-reader-text" for="ab-nl-name"><?php ab_e( 'nl_name' ); ?></label>
			<input id="ab-nl-name" type="text" name="ab_name" placeholder="<?php echo esc_attr( ab_t( 'nl_name' ) ); ?>" autocomplete="given-name">
			<label class="screen-reader-text" for="ab-nl-email"><?php ab_e( 'nl_email' ); ?></label>
			<input id="ab-nl-email" type="email" name="ab_email" required placeholder="<?php echo esc_attr( ab_t( 'nl_email' ) ); ?>" autocomplete="email">
			<input type="text" name="ab_website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px">
			<button class="ab-btn ab-btn--amber" type="submit"><?php ab_e( 'nl_button' ); ?></button>
			<?php if ( 'err' === $state ) : ?>
				<p class="ab-newsletter__msg ab-newsletter__msg--err"><?php ab_e( 'nl_err' ); ?></p>
			<?php endif; ?>
			<small><?php ab_e( 'nl_small' ); ?></small>
		</form>
	<?php endif; ?>
</section>
