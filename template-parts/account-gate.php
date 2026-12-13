<?php
/**
 * "Create account / Sign in" for people who are not signed in (Community page).
 * Args: state (form state after a failed try), tab ('new' or 'in').
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

$state  = isset( $args['state'] ) ? $args['state'] : null;
$tab    = isset( $args['tab'] ) && 'in' === $args['tab'] ? 'in' : 'new';
$values = ( $state && isset( $state['values'] ) ) ? $state['values'] : array();
$error  = ( $state && ! empty( $state['error'] ) ) ? $state['error'] : '';
$v      = function ( $k ) use ( $values ) {
	return isset( $values[ $k ] ) && ! is_bool( $values[ $k ] ) ? $values[ $k ] : '';
};
$page    = get_permalink( get_queried_object_id() );
$edition = $v( 'edition' ) ? $v( 'edition' ) : ab_lang();

/** One labelled input. */
$field = function ( $key, $type, $req, $o = array() ) use ( $v ) {
	$id = 'ab-a-' . $key;
	echo '<div class="ab-q">';
	printf(
		'<label class="ab-q__label" for="%s">%s%s</label>',
		esc_attr( $id ),
		esc_html( ab_at( isset( $o['label'] ) ? $o['label'] : $key ) ),
		$req ? ' <span class="ab-q__req" aria-hidden="true">*</span>' : ' <span class="ab-q__opt">(' . esc_html( ab_ft( 'optional' ) ) . ')</span>'
	);
	if ( ! empty( $o['help'] ) ) {
		printf( '<p class="ab-q__help">%s</p>', esc_html( ab_at( $o['help'] ) ) );
	}
	printf(
		'<input type="%s" id="%s" name="ab_%s" value="%s"%s%s%s%s>',
		esc_attr( $type ),
		esc_attr( $id ),
		esc_attr( isset( $o['name'] ) ? $o['name'] : $key ),
		'password' === $type ? '' : esc_attr( $v( isset( $o['name'] ) ? $o['name'] : $key ) ),
		$req ? ' required' : '',
		! empty( $o['ph'] ) ? ' placeholder="' . esc_attr( ab_at( $o['ph'] ) ) . '"' : '',
		! empty( $o['auto'] ) ? ' autocomplete="' . esc_attr( $o['auto'] ) . '"' : '',
		! empty( $o['extra'] ) ? ' ' . $o['extra'] : '' // phpcs:ignore WordPress.Security.EscapeOutput
	);
	echo '</div>';
};
?>
<section class="ab-gate" id="join">
	<p class="ab-gate__lead"><?php ab_ae( 'gate_lead' ); ?></p>
	<nav class="ab-gate__tabs" aria-label="Account">
		<a href="<?php echo esc_url( add_query_arg( 'tab', 'new', $page ) . '#join' ); ?>" class="<?php echo 'new' === $tab ? 'is-on' : ''; ?>"<?php echo 'new' === $tab ? ' aria-current="page"' : ''; ?>><?php ab_ae( 'tab_new' ); ?></a>
		<a href="<?php echo esc_url( add_query_arg( 'tab', 'in', $page ) . '#join' ); ?>" class="<?php echo 'in' === $tab ? 'is-on' : ''; ?>"<?php echo 'in' === $tab ? ' aria-current="page"' : ''; ?>><?php ab_ae( 'tab_in' ); ?></a>
	</nav>

	<?php if ( $error ) : ?>
		<div class="ab-form__error" role="alert"><?php ab_ae( $error ); ?></div>
	<?php endif; ?>

	<?php if ( 'new' === $tab ) : ?>
		<form class="ab-gate__form" method="post" action="<?php echo esc_url( add_query_arg( 'tab', $tab, $page ) ); ?>">
			<h2><?php ab_ae( 'new_title' ); ?></h2>
			<input type="hidden" name="ab_action" value="signup">
			<input type="hidden" name="ab_token" value="<?php echo esc_attr( ab_form_token() ); ?>">
			<div class="ab-hp" aria-hidden="true"><label for="ab-a-hpf">Leave this empty</label><input type="text" id="ab-a-hpf" name="ab_hpf" tabindex="-1" autocomplete="off"></div>
			<?php
			$field( 'full_name', 'text', true, array( 'auto' => 'name', 'extra' => 'maxlength="80"' ) );
			$field( 'email', 'email', true, array( 'auto' => 'email', 'extra' => 'inputmode="email"' ) );
			$field( 'phone', 'tel', true, array( 'ph' => 'phone_ph', 'auto' => 'tel', 'extra' => 'inputmode="tel"' ) );
			$field( 'district', 'text', true, array( 'ph' => 'district_ph', 'extra' => 'maxlength="60"' ) );
			$field( 'job', 'text', false, array( 'ph' => 'job_ph', 'extra' => 'maxlength="80"' ) );
			$field( 'password', 'password', true, array( 'help' => 'password_help', 'auto' => 'new-password', 'extra' => 'minlength="8"' ) );
			?>
			<div class="ab-q" role="radiogroup" aria-labelledby="ab-ed-label">
				<span class="ab-q__label" id="ab-ed-label"><?php ab_ae( 'edition' ); ?> <span class="ab-q__req" aria-hidden="true">*</span></span>
				<p class="ab-q__help"><?php ab_ae( 'edition_help' ); ?></p>
				<div class="ab-editions">
					<?php foreach ( ab_nl_editions() as $k => $name ) : ?>
						<label class="ab-edition">
							<input type="radio" name="ab_edition" value="<?php echo esc_attr( $k ); ?>" <?php checked( $edition, $k ); ?>>
							<span><b><?php echo esc_html( $name ); ?></b><small><?php ab_ae( 'edition_' . $k ); ?></small></span>
						</label>
					<?php endforeach; ?>
				</div>
			</div>
			<label class="ab-check"><input type="checkbox" name="ab_agree" value="1" required <?php checked( ! empty( $values['agree'] ) ); ?>><span><?php ab_ae( 'agree' ); ?><small class="ab-check__links"><a href="<?php echo esc_url( ab_page_url( 'editorial-standards' ) ); ?>" target="_blank"><?php ab_e( 'editorial' ); ?></a> · <a href="<?php echo esc_url( ab_page_url( 'privacy' ) ); ?>" target="_blank"><?php ab_e( 'privacy' ); ?></a></small></span></label>
			<button type="submit" class="ab-btn ab-btn--amber ab-gate__submit"><?php ab_ae( 'create' ); ?></button>
			<p class="ab-gate__switch"><?php ab_ae( 'have_account' ); ?> <a href="<?php echo esc_url( add_query_arg( 'tab', 'in', $page ) . '#join' ); ?>"><?php ab_ae( 'signin' ); ?></a></p>
		</form>
	<?php else : ?>
		<form class="ab-gate__form" method="post" action="<?php echo esc_url( add_query_arg( 'tab', $tab, $page ) ); ?>">
			<h2><?php ab_ae( 'in_title' ); ?></h2>
			<input type="hidden" name="ab_action" value="signin">
			<?php
			$field( 'login', 'text', true, array( 'label' => 'login_id', 'auto' => 'username', 'extra' => 'inputmode="email"' ) );
			$field( 'password', 'password', true, array( 'auto' => 'current-password' ) );
			?>
			<button type="submit" class="ab-btn ab-btn--purple ab-gate__submit"><?php ab_ae( 'signin' ); ?></button>
			<p class="ab-gate__switch"><a href="<?php echo esc_url( wp_lostpassword_url( $page ) ); ?>"><?php ab_ae( 'lost' ); ?></a></p>
			<p class="ab-gate__switch"><?php ab_ae( 'no_account' ); ?> <a href="<?php echo esc_url( add_query_arg( 'tab', 'new', $page ) . '#join' ); ?>"><?php ab_ae( 'tab_new' ); ?></a></p>
		</form>
	<?php endif; ?>
</section>
