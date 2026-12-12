<?php
/**
 * "Share a hero story" (/write/): the simple step-by-step story form.
 * People who are not signed in first see "Create account / Sign in" (inc/accounts.php).
 * Story logic lives in inc/submit.php.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

$state  = isset( $GLOBALS['ab_form_state'] ) ? $GLOBALS['ab_form_state'] : null;
$sent   = isset( $_GET['sent'] ) || ( $state && ! empty( $state['ok'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
$values = ( $state && isset( $state['values'] ) ) ? $state['values'] : array();
$error  = ( $state && ! empty( $state['error'] ) ) ? $state['error'] : '';

$tab = ( $state && isset( $state['tab'] ) ) ? $state['tab'] : ( isset( $_GET['tab'] ) && 'in' === $_GET['tab'] ? 'in' : 'new' ); // phpcs:ignore WordPress.Security.NonceVerification

// Signed-in writers: fill in their name and WhatsApp number (or email) from the account.
if ( is_user_logged_in() && ( ! $values || isset( $state['tab'] ) ) ) {
	$me     = wp_get_current_user();
	$phone  = (string) get_user_meta( $me->ID, 'ab_phone', true );
	$values = array(
		'your_name' => $me->display_name,
		'contact'   => $phone ? $phone : $me->user_email,
	);
}

/** Value of a field, for refilling the form after an error. */
$val = function ( $key ) use ( $values ) {
	return isset( $values[ $key ] ) && ! is_bool( $values[ $key ] ) ? $values[ $key ] : '';
};

/**
 * Print one question.
 *
 * @param string $key  Field key.
 * @param string $type text|textarea|url.
 * @param array  $o    Options: req, help, ph, rows, auto.
 */
$q = function ( $key, $type, $o = array() ) use ( $val ) {
	$o     = wp_parse_args( $o, array( 'req' => false, 'help' => '', 'ph' => '', 'rows' => 3, 'auto' => '', 'max' => ab_form_fields()[ $key ][0] ) );
	$id    = 'ab-f-' . $key;
	$label = ab_ft( 'story_title' === $key ? 'story_title' : $key );
	echo '<div class="ab-q">';
	printf(
		'<label class="ab-q__label" for="%s">%s%s</label>',
		esc_attr( $id ),
		esc_html( $label ),
		$o['req'] ? ' <span class="ab-q__req" aria-hidden="true">*</span>' : ' <span class="ab-q__opt">(' . esc_html( ab_ft( 'optional' ) ) . ')</span>'
	);
	if ( $o['help'] ) {
		printf( '<p class="ab-q__help" id="%s-help">%s</p>', esc_attr( $id ), esc_html( ab_ft( $o['help'] ) ) );
	}
	$common = sprintf(
		'id="%1$s" name="ab_%2$s" maxlength="%3$d"%4$s%5$s%6$s%7$s',
		esc_attr( $id ),
		esc_attr( $key ),
		(int) $o['max'],
		$o['req'] ? ' required' : '',
		$o['ph'] ? ' placeholder="' . esc_attr( ab_ft( $o['ph'] ) ) . '"' : '',
		$o['help'] ? ' aria-describedby="' . esc_attr( $id ) . '-help"' : '',
		$o['auto'] ? ' autocomplete="' . esc_attr( $o['auto'] ) . '"' : ''
	);
	if ( 'textarea' === $type ) {
		printf( '<textarea %s rows="%d">%s</textarea>', $common, (int) $o['rows'], esc_textarea( $val( $key ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	} else {
		printf( '<input type="%s" %s value="%s"%s>', esc_attr( $type ), $common, esc_attr( $val( $key ) ), 'url' === $type ? ' inputmode="url"' : '' ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</div>';
};

$step_head = function ( $n, $title, $help = '' ) {
	printf( '<div class="ab-step__head"><span class="ab-step__count">%s %d %s 4</span><h2>%s</h2>', esc_html( ab_ft( 'step' ) ), (int) $n, esc_html( ab_ft( 'of' ) ), esc_html( ab_ft( $title ) ) );
	if ( $help ) {
		printf( '<p>%s</p>', esc_html( ab_ft( $help ) ) );
	}
	echo '</div>';
};

$nav = function ( $back, $next, $skip = false ) {
	echo '<div class="ab-step__nav">';
	if ( $back ) {
		printf( '<button type="button" class="ab-btn ab-btn--line" data-go="back">%s</button>', esc_html( ab_ft( 'back' ) ) );
	}
	if ( $skip ) {
		printf( '<button type="button" class="ab-form__skip" data-go="skip">%s</button>', esc_html( ab_ft( 'skip' ) ) );
	}
	if ( 'send' === $next ) {
		printf( '<button type="submit" class="ab-btn ab-btn--amber ab-form__send">%s</button>', esc_html( ab_ft( 'send' ) ) );
	} else {
		printf( '<button type="button" class="ab-btn ab-btn--purple" data-go="next">%s</button>', esc_html( ab_ft( 'next' ) ) );
	}
	echo '</div>';
};

get_header();
?>
<main id="main" class="ab-formpage">
	<div class="ab-form">
		<header class="ab-form__intro">
			<h1><?php ab_fe( 'title' ); ?></h1>
			<?php if ( ! is_user_logged_in() ) : ?>
				<p><?php ab_ae( 'gate_lead' ); ?></p>
			<?php elseif ( ! $sent ) : ?>
				<p><?php ab_fe( 'lead' ); ?></p>
				<p class="ab-form__meta"><?php echo ab_icon( 'clock', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php ab_fe( 'time' ); ?> · <span class="ab-q__req">*</span> <?php ab_fe( 'required' ); ?></p>
			<?php endif; ?>
		</header>

		<?php if ( ! is_user_logged_in() ) : ?>
			<?php get_template_part( 'template-parts/account-gate', null, array( 'state' => $state, 'tab' => $tab ) ); ?>
		<?php elseif ( $sent ) : ?>
			<section class="ab-card ab-form__thanks" role="status">
				<div class="ab-form__tick" aria-hidden="true">✓</div>
				<h2><?php ab_fe( 'thanks_title' ); ?></h2>
				<p><?php ab_fe( 'thanks_text' ); ?></p>
				<p class="ab-form__thanks-cta">
					<a class="ab-btn ab-btn--purple" href="<?php echo esc_url( get_permalink() ); ?>"><?php ab_fe( 'another' ); ?></a>
					<a class="ab-btn ab-btn--line" href="<?php echo esc_url( get_permalink( (int) get_option( 'page_for_posts' ) ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' ) ); ?>"><?php ab_fe( 'read_stories' ); ?></a>
				</p>
			</section>
		<?php else : ?>

			<p class="ab-form__who">
				<?php if ( isset( $_GET['welcome'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
					<strong class="ab-form__welcome"><?php ab_ae( 'welcome' ); ?></strong><br>
				<?php endif; ?>
				<?php ab_ae( 'signed_in_as' ); ?> <strong><?php echo esc_html( wp_get_current_user()->display_name ); ?></strong> · <a href="<?php echo esc_url( wp_logout_url( get_permalink() ) ); ?>"><?php ab_ae( 'sign_out' ); ?></a>
			</p>

			<?php if ( $error ) : ?>
				<div class="ab-form__error" role="alert">
					<?php ab_fe( $error ); ?>
					<?php if ( $values ) : ?>
						<br><?php ab_fe( 'e_repick' ); ?>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="ab-form__progress" aria-hidden="true"><span></span></div>

			<form class="ab-form__form" method="post" enctype="multipart/form-data" action="<?php echo esc_url( get_permalink() ); ?>" novalidate>
				<input type="hidden" name="ab_token" value="<?php echo esc_attr( ab_form_token() ); ?>">
				<div class="ab-hp" aria-hidden="true">
					<label for="ab-website">Leave this empty</label>
					<input type="text" id="ab-website" name="ab_hpf" tabindex="-1" autocomplete="off">
				</div>

				<fieldset class="ab-card ab-step" data-step="1">
					<legend class="screen-reader-text"><?php ab_fe( 's1' ); ?></legend>
					<?php
					$step_head( 1, 's1' );
					$q( 'hero_name', 'text', array( 'req' => true, 'ph' => 'hero_name_ph' ) );
					$q( 'role', 'text', array( 'req' => true, 'ph' => 'role_ph' ) );
					$q( 'place', 'text', array( 'req' => true, 'ph' => 'place_ph' ) );
					?>
					<div class="ab-q" role="radiogroup" aria-labelledby="ab-sector-label">
						<span class="ab-q__label" id="ab-sector-label"><?php ab_fe( 'sector' ); ?> <span class="ab-q__req" aria-hidden="true">*</span></span>
						<div class="ab-chips">
							<?php foreach ( ab_topics() as $slug => $t ) : ?>
								<label class="ab-chip">
									<input type="radio" name="ab_sector" value="<?php echo esc_attr( $slug ); ?>" required <?php checked( $val( 'sector' ), $slug ); ?>>
									<span><?php echo ab_icon( $t[2], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( 'rw' === ab_lang() ? $t[1] : $t[0] ); ?></span>
								</label>
							<?php endforeach; ?>
						</div>
					</div>
					<div class="ab-q">
						<span class="ab-q__label"><?php ab_fe( 'photo' ); ?> <span class="ab-q__req" aria-hidden="true">*</span></span>
						<p class="ab-q__help" id="ab-photo-help"><?php ab_fe( 'photo_help' ); ?></p>
						<label class="ab-drop" for="ab-f-photo">
							<input type="file" id="ab-f-photo" name="ab_photo" accept="image/jpeg,image/png,image/webp" required aria-describedby="ab-photo-help">
							<span class="ab-drop__empty"><?php echo ab_icon( 'camera', 32 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><b><?php ab_fe( 'photo_tap' ); ?></b></span>
							<img class="ab-drop__img" alt="" hidden>
							<span class="ab-drop__change" hidden><?php ab_fe( 'photo_change' ); ?></span>
						</label>
					</div>
					<?php $nav( false, 'next' ); ?>
				</fieldset>

				<fieldset class="ab-card ab-step" data-step="2">
					<legend class="screen-reader-text"><?php ab_fe( 's2' ); ?></legend>
					<?php
					$step_head( 2, 's2', 's2_help' );
					$q( 'against', 'textarea', array( 'req' => true, 'help' => 'against_help', 'rows' => 4 ) );
					$q( 'most', 'textarea', array( 'req' => true, 'ph' => 'most_ph', 'rows' => 2 ) );
					$q( 'does', 'textarea', array( 'req' => true, 'ph' => 'does_ph', 'rows' => 4 ) );
					$nav( true, 'next' );
					?>
				</fieldset>

				<fieldset class="ab-card ab-step" data-step="3">
					<legend class="screen-reader-text"><?php ab_fe( 's3' ); ?></legend>
					<?php
					$step_head( 3, 's3', 's3_help' );
					$q( 'film', 'url', array( 'help' => 'film_help', 'ph' => '', 'max' => 300 ) );
					?>
					<div class="ab-q">
						<label class="ab-q__label" for="ab-f-more"><?php ab_fe( 'more_photos' ); ?> <span class="ab-q__opt">(<?php ab_fe( 'optional' ); ?>)</span></label>
						<p class="ab-q__help"><?php ab_fe( 'more_help' ); ?></p>
						<input class="ab-more" type="file" id="ab-f-more" name="ab_more[]" accept="image/jpeg,image/png,image/webp" multiple>
						<div class="ab-more__thumbs"></div>
					</div>
					<?php
					$q( 'calling', 'textarea', array( 'ph' => 'calling_ph' ) );
					$q( 'struggle', 'textarea', array( 'ph' => 'struggle_ph' ) );
					$q( 'how', 'textarea', array( 'help' => 'how_help', 'rows' => 4 ) );
					$q( 'witness', 'textarea', array( 'ph' => 'witness_ph', 'rows' => 2 ) );
					$q( 'witness_by', 'text', array( 'ph' => 'witness_by_ph' ) );
					$q( 'lesson', 'textarea', array( 'rows' => 2 ) );
					$nav( true, 'next', true );
					?>
				</fieldset>

				<fieldset class="ab-card ab-step" data-step="4">
					<legend class="screen-reader-text"><?php ab_fe( 's4' ); ?></legend>
					<?php
					$step_head( 4, 's4', 's4_help' );
					$q( 'your_name', 'text', array( 'req' => true, 'help' => 'your_name_help', 'auto' => 'name' ) );
					$q( 'contact', 'text', array( 'req' => true, 'ph' => 'contact_ph', 'auto' => 'email' ) );
					$q( 'story_title', 'text', array( 'ph' => 'story_title_ph' ) );
					?>
					<div class="ab-q ab-checks">
						<?php foreach ( array( 'consent', 'no_names', 'true' ) as $box ) : ?>
							<label class="ab-check"><input type="checkbox" name="ab_<?php echo esc_attr( $box ); ?>" value="1" required <?php checked( ! empty( $values[ $box ] ) ); ?>><span><?php ab_fe( $box ); ?></span></label>
						<?php endforeach; ?>
					</div>
					<p class="ab-form__note"><?php ab_fe( 'review_note' ); ?></p>
					<?php $nav( true, 'send' ); ?>
				</fieldset>
			</form>

			<?php if ( ab_is_staff() ) : ?>
				<p class="ab-form__alt"><a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>"><?php ab_fe( 'editor_link' ); ?></a></p>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
