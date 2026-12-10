<?php
/**
 * Contributors' newsletter, powered by MailPoet.
 *
 * - Creates the "Abahiriwe Contributors" MailPoet list once.
 * - Sign-up box (homepage, end of each story) adds people to that list.
 * - The sign-up form offers the newsletter with a tick box.
 * - Every WordPress user is also in MailPoet's own "WordPress Users" list,
 *   which MailPoet keeps in sync by itself.
 *
 * Everything here does nothing when MailPoet is not active.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/** MailPoet public API, or null when MailPoet is not active. */
function ab_mailpoet() {
	if ( ! class_exists( '\MailPoet\API\API' ) ) {
		return null;
	}
	try {
		return \MailPoet\API\API::MP( 'v1' );
	} catch ( \Exception $e ) {
		return null;
	}
}

/** ID of the "Abahiriwe Contributors" list, created on first use. */
function ab_newsletter_list_id() {
	$mp = ab_mailpoet();
	if ( ! $mp ) {
		return 0;
	}
	$id = (int) get_option( 'ab_newsletter_list_id' );
	try {
		foreach ( $mp->getLists() as $list ) {
			if ( (int) $list['id'] === $id || ( ! $id && 'Abahiriwe Contributors' === $list['name'] ) ) {
				update_option( 'ab_newsletter_list_id', (int) $list['id'] );
				return (int) $list['id'];
			}
		}
		$list = $mp->addList(
			array(
				'name'        => 'Abahiriwe Contributors',
				'description' => 'People who want to write hero stories and become Abahiriwe Creators.',
			)
		);
		update_option( 'ab_newsletter_list_id', (int) $list['id'] );
		return (int) $list['id'];
	} catch ( \Exception $e ) {
		return 0;
	}
}

/** Create the list as soon as MailPoet is active, so automations can target it. */
add_action(
	'admin_init',
	function () {
		if ( ab_mailpoet() && ! get_option( 'ab_newsletter_list_id' ) ) {
			ab_newsletter_list_id();
		}
	}
);

/**
 * Add an email address to the contributors' list.
 * MailPoet sends its confirmation email (double opt-in) when that setting is on.
 *
 * @return bool
 */
function ab_newsletter_subscribe( $email, $first_name = '' ) {
	$mp   = ab_mailpoet();
	$list = ab_newsletter_list_id();
	if ( ! $mp || ! $list || ! is_email( $email ) ) {
		return false;
	}
	try {
		$sub = null;
		try {
			$sub = $mp->getSubscriber( $email );
		} catch ( \Exception $e ) {
			$sub = null;
		}
		if ( $sub ) {
			$mp->subscribeToList( $sub['id'], $list );
		} else {
			$mp->addSubscriber(
				array(
					'email'      => $email,
					'first_name' => $first_name,
				),
				array( $list )
			);
		}
		return true;
	} catch ( \Exception $e ) {
		return false;
	}
}

/** Handle the sign-up box. */
function ab_newsletter_handle() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'ab_nl', $back );
	if ( ! isset( $_POST['ab_nl_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ab_nl_nonce'] ), 'ab_newsletter' ) ) {
		wp_safe_redirect( add_query_arg( 'ab_nl', 'err', $back ) . '#ab-newsletter' );
		exit;
	}
	// Bots fill the hidden field.
	if ( ! empty( $_POST['ab_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'ab_nl', 'ok', $back ) . '#ab-newsletter' );
		exit;
	}
	$email = isset( $_POST['ab_email'] ) ? sanitize_email( wp_unslash( $_POST['ab_email'] ) ) : '';
	$name  = isset( $_POST['ab_name'] ) ? sanitize_text_field( wp_unslash( $_POST['ab_name'] ) ) : '';
	$ok    = ab_newsletter_subscribe( $email, $name );
	wp_safe_redirect( add_query_arg( 'ab_nl', $ok ? 'ok' : 'err', $back ) . '#ab-newsletter' );
	exit;
}
add_action( 'admin_post_nopriv_ab_newsletter', 'ab_newsletter_handle' );
add_action( 'admin_post_ab_newsletter', 'ab_newsletter_handle' );

/** Newsletter tick box on the WordPress sign-up form. */
add_action(
	'register_form',
	function () {
		if ( ! ab_mailpoet() ) {
			return;
		}
		echo '<p style="margin:0 0 16px"><label><input type="checkbox" name="ab_newsletter" value="1" checked> '
			. esc_html( ab_t( 'nl_register' ) ) . '</label></p>';
	}
);

add_action(
	'user_register',
	function ( $user_id ) {
		update_user_meta( $user_id, 'ab_lang', ab_lang() );
		if ( empty( $_POST['ab_newsletter'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$user = get_userdata( $user_id );
		if ( $user ) {
			ab_newsletter_subscribe( $user->user_email, $user->first_name );
		}
	},
	20
);
