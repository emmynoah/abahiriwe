<?php
/**
 * Abahiriwe accounts on the front end, and the newsletter.
 *
 * - People create their account on an Abahiriwe page (the Community page),
 *   never on a WordPress screen: name, email, WhatsApp number, district, what
 *   they do, password and newsletter edition. They are signed in at once.
 * - New accounts are Members (WordPress role "subscriber"). Editors make a
 *   member a Contributor under Users when they start writing stories.
 * - Every new account joins one edition of the newsletter in MailPoet:
 *   English "Higher Self Room" or Kinyarwanda "Amakuru y'Abahiriwe" (two
 *   separately written newsletters, so two MailPoet lists). People only pick
 *   a language; they get a thank-you email in that language at once.
 * - Members and Contributors never see wp-admin or the WordPress toolbar.
 * - Admins see the account details as columns under Users.
 *
 * Ported from PR 18 (account gate on /write/), made reusable on any page.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/** Newsletter editions: language => list name. */
function ab_nl_editions() {
	return array(
		'en' => 'Higher Self Room',
		'rw' => 'Amakuru y\'Abahiriwe',
	);
}

/** Account strings: key => [English, Kinyarwanda (draft, to be checked by a native speaker)]. */
function ab_at( $key ) {
	static $s = null;
	if ( null === $s ) {
		$s = array(
			'gate_lead'     => array( 'Create your free account once to join the Abahiriwe Community: talk with people who serve, ask questions and share what works.', 'Fungura konti yawe ku buntu rimwe gusa winjire mu Muryango w\'Abahiriwe: ganira n\'abatanga serivisi, baza ibibazo kandi usangize ibikora.' ),
			'tab_new'       => array( 'Create account', 'Fungura konti' ),
			'tab_in'        => array( 'Sign in', 'Injira' ),
			'new_title'     => array( 'Join the Abahiriwe Community', 'Injira mu Muryango w\'Abahiriwe' ),
			'in_title'      => array( 'Welcome back', 'Murakaza neza' ),
			'full_name'     => array( 'Full name', 'Amazina yombi' ),
			'email'         => array( 'Email', 'Imeyili' ),
			'phone'         => array( 'WhatsApp number', 'Nimero ya WhatsApp' ),
			'phone_ph'      => array( 'e.g. 078…', 'urugero: 078…' ),
			'district'      => array( 'District', 'Akarere' ),
			'district_ph'   => array( 'e.g. Huye', 'urugero: Huye' ),
			'job'           => array( 'What do you do?', 'Ukora iki?' ),
			'job_ph'        => array( 'e.g. Student, nurse, journalist', 'urugero: Umunyeshuri, umuforomo, umunyamakuru' ),
			'password'      => array( 'Password', 'Ijambo ry\'ibanga' ),
			'password_help' => array( 'At least 8 characters.', 'Nibura inyuguti 8.' ),
			'edition'       => array( 'Newsletter language', 'Ururimi rw\'ikinyamakuru' ),
			'edition_help'  => array( 'We will email you our newsletter in this language.', 'Tuzakoherereza ikinyamakuru cyacu muri uru rurimi.' ),
			'edition_en'    => array( 'English', 'English' ),
			'edition_rw'    => array( 'Kinyarwanda', 'Kinyarwanda' ),
			'agree'         => array( 'I agree to the editorial standards and the privacy policy, and to receive the newsletter. I can unsubscribe at any time.', 'Nemeye amahame y\'ubwanditsi n\'amabwiriza y\'ibanga, kandi nemeye guhabwa ikinyamakuru. Nshobora kucyivanamo igihe cyose.' ),
			'create'        => array( 'Create my account', 'Fungura konti yanjye' ),
			'login_id'      => array( 'Email', 'Imeyili' ),
			'signin'        => array( 'Sign in', 'Injira' ),
			'lost'          => array( 'Forgot your password?', 'Wibagiwe ijambo ry\'ibanga?' ),
			'have_account'  => array( 'Already have an account?', 'Usanzwe ufite konti?' ),
			'no_account'    => array( 'New here?', 'Uri mushya?' ),
			'signed_in_as'  => array( 'Signed in as', 'Winjiye nka' ),
			'sign_out'      => array( 'Sign out', 'Sohoka' ),
			'welcome'       => array( 'Your account is ready. Welcome to Abahiriwe!', 'Konti yawe iteguye. Murakaza neza muri Abahiriwe!' ),
			'e_fields'      => array( 'Please fill in every answer marked *.', 'Uzuza ibisubizo byose biriho *.' ),
			'e_email'       => array( 'Please enter a valid email.', 'Andika imeyili nyayo.' ),
			'e_email_taken' => array( 'An account with this email already exists. Please sign in.', 'Iyi meyili isanzwe ifite konti. Injira.' ),
			'e_phone'       => array( 'Please enter a valid WhatsApp number.', 'Andika nimero ya WhatsApp nyayo.' ),
			'e_pass'        => array( 'The password needs at least 8 characters.', 'Ijambo ry\'ibanga rigomba kugira nibura inyuguti 8.' ),
			'e_agree'       => array( 'Please tick the agreement to continue.', 'Emeza amasezerano kugira ngo ukomeze.' ),
			'e_signin'      => array( 'Email or password is not correct.', 'Imeyili cyangwa ijambo ry\'ibanga si byo.' ),
			'e_limit'       => array( 'Too many attempts. Please try again in an hour.', 'Wagerageje kenshi. Ongera ugerageze nyuma y\'isaha.' ),
			'e_login'       => array( 'Please sign in or create your account first.', 'Banza winjire cyangwa ufungure konti yawe.' ),
			'e_generic'     => array( 'Something went wrong. Please try again.', 'Habaye ikibazo. Ongera ugerageze.' ),
		);
	}
	if ( ! isset( $s[ $key ] ) ) {
		return $key;
	}
	return 'rw' === ab_lang() ? $s[ $key ][1] : $s[ $key ][0];
}

/** Echo an escaped account string. */
function ab_ae( $key ) {
	echo esc_html( ab_at( $key ) );
}

/** True for people who run the site (editors and admins). */
function ab_is_staff( $user = null ) {
	return $user ? user_can( $user, 'edit_others_posts' ) : current_user_can( 'edit_others_posts' );
}

/* ---------- Newsletter (MailPoet) ---------- */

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

/** MailPoet list id of a newsletter edition, created on first use. */
function ab_nl_list_id( $edition ) {
	$editions = ab_nl_editions();
	$mp       = ab_mailpoet();
	if ( ! $mp || ! isset( $editions[ $edition ] ) ) {
		return 0;
	}
	$opt  = 'ab_nl_list_' . $edition;
	$id   = (int) get_option( $opt );
	$name = $editions[ $edition ];
	try {
		foreach ( $mp->getLists() as $list ) {
			if ( ( $id && (int) $list['id'] === $id ) || ( ! $id && $name === $list['name'] ) ) {
				update_option( $opt, (int) $list['id'] );
				// The list was renamed in the theme (e.g. "Ubwami bw'Abahiriwe" -> "Amakuru y'Abahiriwe"): rename it in MailPoet too.
				if ( $name !== $list['name'] && method_exists( $mp, 'updateList' ) ) {
					$mp->updateList( array( 'id' => (int) $list['id'], 'name' => $name ) );
				}
				return (int) $list['id'];
			}
		}
		$list = $mp->addList(
			array(
				'name'        => $name,
				'description' => 'en' === $edition ? 'Abahiriwe contributors newsletter, English edition.' : 'Ikinyamakuru cy\'abanditsi b\'Abahiriwe, mu Kinyarwanda.',
			)
		);
		update_option( $opt, (int) $list['id'] );
		return (int) $list['id'];
	} catch ( \Exception $e ) {
		return 0;
	}
}

/** Create both lists as soon as an admin opens the dashboard, so newsletters can target them. */
add_action(
	'admin_init',
	function () {
		if ( ab_mailpoet() && current_user_can( 'manage_options' ) ) {
			foreach ( array_keys( ab_nl_editions() ) as $edition ) {
				if ( ! get_option( 'ab_nl_list_' . $edition ) || ab_nl_editions()[ $edition ] !== get_option( 'ab_nl_name_' . $edition ) ) {
					ab_nl_list_id( $edition );
					update_option( 'ab_nl_name_' . $edition, ab_nl_editions()[ $edition ], false );
				}
			}
		}
	}
);

/**
 * Add a contributor to one newsletter edition.
 * If MailPoet's "sign-up confirmation" setting is on, MailPoet first emails a
 * confirmation link; turn it off to subscribe people at once.
 */
function ab_nl_subscribe( $email, $first, $last, $edition ) {
	$mp   = ab_mailpoet();
	$list = ab_nl_list_id( $edition );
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
					'first_name' => $first,
					'last_name'  => $last,
				),
				array( $list )
			);
		}
		return true;
	} catch ( \Exception $e ) {
		return false;
	}
}

/* ---------- Sign-up and sign-in on an Abahiriwe page ---------- */

/** Rate limit helper: true when this connection has done $what more than $max times this hour. */
function ab_limit_hit( $what, $max, $count = false ) {
	$key = 'ab_lim_' . $what . '_' . substr( md5( ( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' ) . wp_salt( 'nonce' ) ), 0, 16 );
	$n   = (int) get_transient( $key );
	if ( $count ) {
		set_transient( $key, $n + 1, HOUR_IN_SECONDS );
	}
	return $n >= $max;
}

/**
 * Create an account from the sign-up form.
 *
 * @return array{ok:bool, error?:string, values?:array, tab:string}
 */
function ab_account_signup() {
	$f = function ( $k, $max = 120 ) {
		return isset( $_POST[ 'ab_' . $k ] ) ? mb_substr( trim( sanitize_text_field( wp_unslash( $_POST[ 'ab_' . $k ] ) ) ), 0, $max ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	};
	$v = array(
		'full_name' => $f( 'full_name', 80 ),
		'email'     => sanitize_email( $f( 'email' ) ),
		'phone'     => $f( 'phone', 30 ),
		'district'  => $f( 'district', 60 ),
		'job'       => $f( 'job', 80 ),
		'edition'   => 'rw' === $f( 'edition' ) ? 'rw' : 'en',
		'agree'     => ! empty( $_POST['ab_agree'] ), // phpcs:ignore WordPress.Security.NonceVerification
	);
	$pass = isset( $_POST['ab_password'] ) ? (string) wp_unslash( $_POST['ab_password'] ) : ''; // phpcs:ignore WordPress.Security
	$fail = function ( $code ) use ( $v ) {
		return array( 'ok' => false, 'error' => $code, 'values' => $v, 'tab' => 'new' );
	};

	if ( ! empty( $_POST['ab_hpf'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return $fail( 'e_generic' );
	}
	$age = ab_form_token_age( isset( $_POST['ab_token'] ) ? sanitize_text_field( wp_unslash( $_POST['ab_token'] ) ) : '' ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( $age < 3 || $age > 2 * DAY_IN_SECONDS ) {
		return $fail( 'e_generic' );
	}
	if ( ab_limit_hit( 'signup', 5 ) ) {
		return $fail( 'e_limit' );
	}
	if ( '' === $v['full_name'] || '' === $v['email'] || '' === $v['phone'] || '' === $v['district'] || '' === $pass ) {
		return $fail( 'e_fields' );
	}
	if ( ! is_email( $v['email'] ) ) {
		return $fail( 'e_email' );
	}
	if ( email_exists( $v['email'] ) ) {
		return $fail( 'e_email_taken' );
	}
	if ( strlen( preg_replace( '/\D/', '', $v['phone'] ) ) < 9 ) {
		return $fail( 'e_phone' );
	}
	if ( strlen( $pass ) < 8 ) {
		return $fail( 'e_pass' );
	}
	if ( ! $v['agree'] ) {
		return $fail( 'e_agree' );
	}
	ab_limit_hit( 'signup', 5, true );

	// A login name people never need to see: from the email, made unique.
	$base  = sanitize_user( strtolower( strstr( $v['email'], '@', true ) ), true );
	$base  = $base ? $base : 'member';
	$login = $base;
	for ( $i = 2; username_exists( $login ); $i++ ) {
		$login = $base . $i;
	}
	$parts = preg_split( '/\s+/', $v['full_name'], 2 );
	$first = $parts[0];
	$last  = isset( $parts[1] ) ? $parts[1] : '';

	$user_id = wp_insert_user(
		array(
			'user_login'   => $login,
			'user_pass'    => $pass,
			'user_email'   => $v['email'],
			'first_name'   => $first,
			'last_name'    => $last,
			'display_name' => $v['full_name'],
			'nickname'     => $v['full_name'],
			'role'         => 'subscriber',
			'meta_input'   => array(
				'ab_phone'          => $v['phone'],
				'ab_district'       => $v['district'],
				'ab_job'            => $v['job'],
				'ab_lang'           => ab_lang(),
				'ab_nl_edition'     => $v['edition'],
				'ab_signup_source'  => ab_account_source(),
				'ab_agreed_at'      => gmdate( 'c' ),
			),
		)
	);
	if ( is_wp_error( $user_id ) ) {
		return $fail( 'e_generic' );
	}
	ab_nl_subscribe( $v['email'], $first, $last, $v['edition'] );
	ab_send_welcome( $user_id, $v['edition'] );

	// Tell the admin someone joined (WordPress's own notice), without the password email to the user.
	wp_new_user_notification( $user_id, null, 'admin' );

	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id, true, is_ssl() );
	wp_safe_redirect( add_query_arg( 'welcome', '1', ab_account_back() ) );
	exit;
}

/** Sign in from an Abahiriwe page. */
function ab_account_signin() {
	$login = isset( $_POST['ab_login'] ) ? sanitize_text_field( wp_unslash( $_POST['ab_login'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$pass  = isset( $_POST['ab_password'] ) ? (string) wp_unslash( $_POST['ab_password'] ) : ''; // phpcs:ignore WordPress.Security
	$fail  = function ( $code ) use ( $login ) {
		return array( 'ok' => false, 'error' => $code, 'values' => array( 'login' => $login ), 'tab' => 'in' );
	};
	if ( ab_limit_hit( 'signin', 10 ) ) {
		return $fail( 'e_limit' );
	}
	$user = wp_signon(
		array(
			'user_login'    => $login,
			'user_password' => $pass,
			'remember'      => true,
		),
		is_ssl()
	);
	if ( is_wp_error( $user ) ) {
		ab_limit_hit( 'signin', 10, true );
		return $fail( 'e_signin' );
	}
	wp_safe_redirect( ab_account_back() );
	exit;
}

/** Where a sign-up or sign-in form sends people back to: the page it is on. */
function ab_account_back() {
	$id = get_queried_object_id();
	return $id ? get_permalink( $id ) : ab_page_url( 'community' );
}

/** Which page an account was made on, saved with the account. */
function ab_account_source() {
	$id = get_queried_object_id();
	return $id ? get_post_field( 'post_name', $id ) : 'site';
}

/** Where people sign in or create an account. */
function ab_account_url( $tab = 'in' ) {
	return add_query_arg( 'tab', 'new' === $tab ? 'new' : 'in', ab_page_url( 'community' ) );
}

/**
 * Handle a sign-up or sign-in sent from a page that shows the account gate.
 * Returns the form state (error and values) when it fails; redirects when it works.
 *
 * @return array|null
 */
function ab_account_handle_post() {
	if ( is_user_logged_in() || 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		return null;
	}
	$action = isset( $_POST['ab_action'] ) ? sanitize_key( $_POST['ab_action'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( 'signup' === $action ) {
		return ab_account_signup();
	}
	if ( 'signin' === $action ) {
		return ab_account_signin();
	}
	return null;
}

/* ---------- Keep members out of WordPress screens ---------- */

/** People who cannot write in WordPress (members) never see wp-admin: they go to the Community. */
add_action(
	'admin_init',
	function () {
		if ( wp_doing_ajax() || ! is_user_logged_in() || current_user_can( 'edit_posts' ) ) {
			return;
		}
		$script = isset( $_SERVER['SCRIPT_NAME'] ) ? basename( sanitize_text_field( wp_unslash( $_SERVER['SCRIPT_NAME'] ) ) ) : '';
		if ( in_array( $script, array( 'admin-post.php', 'async-upload.php', 'admin-ajax.php' ), true ) ) {
			return;
		}
		wp_safe_redirect( ab_page_url( 'community' ) );
		exit;
	},
	1
);

/** No WordPress toolbar for members and contributors. */
add_filter(
	'show_admin_bar',
	function ( $show ) {
		return is_user_logged_in() && ! ab_is_staff() ? false : $show;
	}
);

/** After signing in on the WordPress screen, members and contributors land in the Community. */
add_filter(
	'login_redirect',
	function ( $redirect_to, $requested, $user ) {
		if ( $user instanceof WP_User && ! ab_is_staff( $user ) ) {
			return ab_page_url( 'community' );
		}
		return $redirect_to;
	},
	20,
	3
);

/** WordPress's own sign-up screen sends people to the Abahiriwe one. */
add_action(
	'login_form_register',
	function () {
		wp_safe_redirect( ab_account_url( 'new' ) );
		exit;
	}
);
add_filter(
	'register_url',
	function () {
		return ab_account_url( 'new' );
	}
);

/* ---------- Contributor data for the admin ---------- */

/** Extra columns under Users: WhatsApp, district, what they do, newsletter. */
add_filter(
	'manage_users_columns',
	function ( $cols ) {
		$cols['ab_phone']    = 'WhatsApp';
		$cols['ab_district'] = 'District';
		$cols['ab_job']      = 'Does';
		$cols['ab_nl']       = 'Newsletter';
		return $cols;
	}
);
add_filter(
	'manage_users_custom_column',
	function ( $out, $col, $user_id ) {
		switch ( $col ) {
			case 'ab_phone':
			case 'ab_district':
			case 'ab_job':
				return esc_html( (string) get_user_meta( $user_id, $col, true ) );
			case 'ab_nl':
				$ed = (string) get_user_meta( $user_id, 'ab_nl_edition', true );
				$e  = ab_nl_editions();
				return isset( $e[ $ed ] ) ? esc_html( $e[ $ed ] ) : '';
		}
		return $out;
	},
	10,
	3
);

/** Show and edit the same details on a user's profile (admins only reach it). */
function ab_user_fields( $user ) {
	echo '<h2>Abahiriwe account</h2><table class="form-table" role="presentation">';
	foreach ( array( 'ab_phone' => 'WhatsApp number', 'ab_district' => 'District', 'ab_job' => 'What they do' ) as $k => $label ) {
		printf( '<tr><th><label for="%1$s">%2$s</label></th><td><input class="regular-text" id="%1$s" name="%1$s" value="%3$s"></td></tr>', esc_attr( $k ), esc_html( $label ), esc_attr( get_user_meta( $user->ID, $k, true ) ) );
	}
	$ed = (string) get_user_meta( $user->ID, 'ab_nl_edition', true );
	echo '<tr><th><label for="ab_nl_edition">Newsletter edition</label></th><td><select id="ab_nl_edition" name="ab_nl_edition"><option value="">None</option>';
	foreach ( ab_nl_editions() as $k => $name ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $k ), selected( $ed, $k, false ), esc_html( $name ) );
	}
	echo '</select></td></tr></table>';
}
add_action( 'show_user_profile', 'ab_user_fields' );
add_action( 'edit_user_profile', 'ab_user_fields' );
function ab_user_fields_save( $user_id ) {
	if ( ! current_user_can( 'edit_user', $user_id ) ) {
		return;
	}
	foreach ( array( 'ab_phone', 'ab_district', 'ab_job' ) as $k ) {
		if ( isset( $_POST[ $k ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			update_user_meta( $user_id, $k, sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
		}
	}
	if ( isset( $_POST['ab_nl_edition'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$ed  = sanitize_key( $_POST['ab_nl_edition'] ); // phpcs:ignore WordPress.Security.NonceVerification
		$old = (string) get_user_meta( $user_id, 'ab_nl_edition', true );
		if ( $ed && $ed !== $old && isset( ab_nl_editions()[ $ed ] ) ) {
			$u = get_userdata( $user_id );
			ab_nl_subscribe( $u->user_email, $u->first_name, $u->last_name, $ed );
		}
		update_user_meta( $user_id, 'ab_nl_edition', $ed );
	}
}
add_action( 'personal_options_update', 'ab_user_fields_save' );
add_action( 'edit_user_profile_update', 'ab_user_fields_save' );
