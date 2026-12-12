<?php
/**
 * "Share a hero story": a simple step-by-step form at /write/.
 *
 * Contributors first create an account on the same page (inc/accounts.php),
 * then never see wp-admin. They answer a few plain questions, add one
 * photo (and a film link if they have one) and press Send. The answers become a
 * story in the 7-part template with status "pending", so nothing goes live until
 * an editor publishes it. The admin and editors get an email with the details.
 *
 * Spam protection without any paid service: a hidden honeypot field, a signed
 * time token (forms sent in under 8 seconds are bots), and a limit of 3 stories
 * per hour from the same connection and 40 a day in total.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

const AB_FORM_MAX_PHOTO_MB = 10;
const AB_FORM_MAX_MORE     = 4;

/** Form strings: key => [English, Kinyarwanda (draft, to be checked by a native speaker)]. */
function ab_ft( $key ) {
	static $s = null;
	if ( null === $s ) {
		$s = array(
			'title'          => array( 'Share a hero story', 'Sangiza inkuru y\'intwari' ),
			'lead'           => array( 'Do you know someone who keeps serving well when most people would give up? Tell us in 4 short steps. Our editors write it up with you before anything is published.', 'Hari uwo uzi ukomeza gutanga serivisi nziza aho abandi benshi bacika intege? Bitubwire mu ntambwe 4 ngufi. Abanditsi bacu bazayitunganya nawe mbere y\'uko isohoka.' ),
			'time'           => array( 'About 5 minutes', 'Iminota nka 5' ),
			'step'           => array( 'Step', 'Intambwe' ),
			'of'             => array( 'of', 'kuri' ),
			'next'           => array( 'Next', 'Komeza' ),
			'back'           => array( 'Back', 'Subira inyuma' ),
			'skip'           => array( 'Skip this step', 'Simbuka iyi ntambwe' ),
			'send'           => array( 'Send the story', 'Ohereza inkuru' ),
			'sending'        => array( 'Sending…', 'Birimo koherezwa…' ),
			'required'       => array( 'Required', 'Birakenewe' ),
			'optional'       => array( 'optional', 'si ngombwa' ),

			's1'             => array( 'Who is the hero?', 'Intwari ni nde?' ),
			'hero_name'      => array( 'Hero\'s name', 'Izina ry\'intwari' ),
			'hero_name_ph'   => array( 'e.g. Aline Uwase', 'urugero: Aline Uwase' ),
			'role'           => array( 'What do they do, and where do they work?', 'Akora iki, kandi akorera he?' ),
			'role_ph'        => array( 'e.g. Nurse at Kibagabaga Hospital', 'urugero: Umuforomokazi ku bitaro bya Kibagabaga' ),
			'place'          => array( 'District or town', 'Akarere cyangwa umujyi' ),
			'place_ph'       => array( 'e.g. Gasabo', 'urugero: Gasabo' ),
			'sector'         => array( 'Which area of service?', 'Ni mu ruhe rwego rwa serivisi?' ),
			'photo'          => array( 'A photo of the hero', 'Ifoto y\'intwari' ),
			'photo_help'     => array( 'A clear photo of the hero at work, taken with their permission. JPG, PNG or WebP, up to 10 MB. Big photos are made smaller for you.', 'Ifoto igaragara neza y\'intwari iri mu kazi, yafashwe abyemeye. JPG, PNG cyangwa WebP, kugeza kuri MB 10. Amafoto manini turayagabanya.' ),
			'photo_tap'      => array( 'Tap to add a photo', 'Kanda hano wongeremo ifoto' ),
			'photo_change'   => array( 'Change photo', 'Hindura ifoto' ),

			's2'             => array( 'The impossible mission', 'Inshingano isa n\'idashoboka' ),
			's2_help'        => array( 'This is the heart of the story. Never write the name of a person who makes their work hard.', 'Iyi ni yo nkingi y\'inkuru. Ntuzigere wandika izina ry\'umuntu ubagora mu kazi.' ),
			'against'        => array( 'What is against them?', 'Ni iki kibarwanya?' ),
			'against_help'   => array( 'One problem per line: at home, at work, the people they serve, missing tools, missing pay…', 'Ikibazo kimwe kuri buri murongo: mu rugo, ku kazi, abo bakorera, ibikoresho bibura, umushahara ubura…' ),
			'most'           => array( 'What do most people in the same job do?', 'Abandi benshi bakora akazi nk\'ako bakora iki?' ),
			'most_ph'        => array( 'e.g. They leave, or stay and stop caring.', 'urugero: Barakavamo, cyangwa bakagumamo ariko ntibabyiteho.' ),
			'does'           => array( 'What does the hero do anyway?', 'Intwari yo ikora iki?' ),
			'does_ph'        => array( 'e.g. Comes early every day and…', 'urugero: Iza kare buri munsi kandi…' ),

			's3'             => array( 'Tell us more', 'Tubwire byinshi' ),
			's3_help'        => array( 'All optional. Answer what you know; our editors will ask you about the rest.', 'Byose si ngombwa. Subiza ibyo uzi; abanditsi bacu bazakubaza ibisigaye.' ),
			'calling'        => array( 'Why do they serve this way?', 'Kuki akora atyo?' ),
			'calling_ph'     => array( 'A memory, a promise, a turning point.', 'Urwibutso, isezerano, cyangwa ikintu cyamuhinduye.' ),
			'struggle'       => array( 'A moment when it nearly broke them', 'Igihe byenda kumunanira' ),
			'struggle_ph'    => array( 'What happened, and what did they do next?', 'Byagenze bite, kandi yakoze iki nyuma?' ),
			'how'            => array( 'How do they do it?', 'Abigeraho ate?' ),
			'how_help'       => array( 'One step per line, so others can copy it.', 'Intambwe imwe kuri buri murongo, kugira ngo abandi bayigireho.' ),
			'witness'        => array( 'What do people they served say about them?', 'Abo yakoreye bamuvugaho iki?' ),
			'witness_ph'     => array( '"She stayed with my mother all night…"', '"Yaraye ari kumwe na mama ijoro ryose…"' ),
			'witness_by'     => array( 'Who said it?', 'Ni nde wabivuze?' ),
			'witness_by_ph'  => array( 'e.g. A patient\'s son', 'urugero: Umuhungu w\'umurwayi' ),
			'lesson'         => array( 'What can others learn from them?', 'Abandi bamwigiraho iki?' ),
			'film'           => array( 'Video link', 'Umurongo wa videwo' ),
			'film_help'      => array( 'A YouTube link to a film about the hero, if there is one. It plays at the top of the story.', 'Umurongo wa YouTube wa filime ivuga ku ntwari, niba ihari. Izakinwa hejuru y\'inkuru.' ),
			'more_photos'    => array( 'More photos', 'Andi mafoto' ),
			'more_help'      => array( 'Up to 4 more photos of their work.', 'Kugeza ku mafoto 4 y\'akazi kabo.' ),

			's4'             => array( 'About you', 'Ibyawe' ),
			's4_help'        => array( 'So an editor can reach you about the story. We never publish your phone or email.', 'Kugira ngo umwanditsi akubone ku bijyanye n\'inkuru. Ntidushyira ahagaragara telefone cyangwa imeyili yawe.' ),
			'your_name'      => array( 'Your name', 'Izina ryawe' ),
			'your_name_help' => array( 'Shown on the story as the person who told it.', 'Rizagaragara ku nkuru nk\'uwayanditse.' ),
			'contact'        => array( 'WhatsApp number or email', 'Nimero ya WhatsApp cyangwa imeyili' ),
			'contact_ph'     => array( 'e.g. 078… or name@gmail.com', 'urugero: 078… cyangwa izina@gmail.com' ),
			'story_title'    => array( 'A title for the story', 'Umutwe w\'inkuru' ),
			'story_title_ph' => array( 'e.g. The nurse who never leaves a patient alone', 'urugero: Umuforomokazi utajya asiga umurwayi wenyine' ),
			'consent'        => array( 'The hero agreed to share this story and these photos.', 'Intwari yemeye ko iyi nkuru n\'aya mafoto bisangizwa abandi.' ),
			'no_names'       => array( 'I did not name or show anyone who made their work hard.', 'Sinanditse izina cyangwa ngo nerekane umuntu wabagoye mu kazi.' ),
			'true'           => array( 'What I wrote is true, as far as I know.', 'Ibyo nanditse ni ukuri, uko mbizi.' ),
			'review_note'    => array( 'Nothing is published until an editor checks it with you.', 'Nta kintu gisohoka umwanditsi atabanje kukigenzura nawe.' ),

			'thanks_title'   => array( 'Thank you! Your story is on its way.', 'Murakoze! Inkuru yanyu yageze iwacu.' ),
			'thanks_text'    => array( 'An Abahiriwe editor will read it and contact you, usually within a few days. When it is published, you will be credited as the person who told it.', 'Umwanditsi w\'Abahiriwe azayisoma akubwire, akenshi mu minsi mike. Nisohoka, uzashimirwa nk\'uwayanditse.' ),
			'another'        => array( 'Share another hero', 'Sangiza indi ntwari' ),
			'read_stories'   => array( 'Read hero stories', 'Soma inkuru z\'intwari' ),
			'editor_link'    => array( 'Editors: open the full WordPress editor.', 'Abanditsi bakuru: fungura porogaramu yuzuye ya WordPress.' ),

			'e_login'        => array( 'Please sign in or create your account first.', 'Banza winjire cyangwa ufungure konti yawe.' ),
			'e_generic'      => array( 'Something went wrong. Please check the form and send it again.', 'Habaye ikibazo. Ongera urebe ifishi, uyohereze bundi bushya.' ),
			'e_missing'      => array( 'Please fill in every required answer.', 'Uzuza ibisubizo byose bisabwa.' ),
			'e_photo'        => array( 'Please add a photo of the hero (JPG, PNG or WebP, up to 10 MB).', 'Ongeramo ifoto y\'intwari (JPG, PNG cyangwa WebP, kugeza kuri MB 10).' ),
			'e_contact'      => array( 'Please give a WhatsApp number or an email we can reach.', 'Andika nimero ya WhatsApp cyangwa imeyili tukubonaho.' ),
			'e_too_fast'     => array( 'That was very fast. Please wait a few seconds and send again.', 'Byihuse cyane. Tegereza amasegonda make, wongere wohereze.' ),
			'e_limit'        => array( 'You have sent several stories already. Please try again in an hour.', 'Umaze kohereza inkuru nyinshi. Ongera ugerageze nyuma y\'isaha.' ),
			'e_big'          => array( 'The photos were too big to send. Please choose smaller photos.', 'Amafoto ni manini cyane. Hitamo amato.' ),
			'e_repick'       => array( 'For safety, please choose the photos again.', 'Ku bw\'umutekano, ongera uhitemo amafoto.' ),
		);
	}
	if ( ! isset( $s[ $key ] ) ) {
		return $key;
	}
	return 'rw' === ab_lang() ? $s[ $key ][1] : $s[ $key ][0];
}

/** Echo an escaped form string. */
function ab_fe( $key ) {
	echo esc_html( ab_ft( $key ) );
}

/** True on the "Share a hero story" page. */
function ab_is_form_page() {
	return is_page( 'write' );
}

/** Text fields: name => [max length, required]. */
function ab_form_fields() {
	return array(
		'hero_name'   => array( 80, true ),
		'role'        => array( 140, true ),
		'place'       => array( 80, true ),
		'sector'      => array( 40, true ),
		'against'     => array( 2000, true ),
		'most'        => array( 600, true ),
		'does'        => array( 2000, true ),
		'calling'     => array( 2000, false ),
		'struggle'    => array( 2000, false ),
		'how'         => array( 2000, false ),
		'witness'     => array( 800, false ),
		'witness_by'  => array( 100, false ),
		'lesson'      => array( 600, false ),
		'film'        => array( 300, false ),
		'your_name'   => array( 80, true ),
		'contact'     => array( 120, true ),
		'story_title' => array( 140, false ),
	);
}

/** Signed time token: proves the form was opened on this site, and when. */
function ab_form_token( $time = null ) {
	$time = $time ? $time : time();
	return $time . '.' . substr( hash_hmac( 'sha256', 'ab_form|' . $time, wp_salt( 'nonce' ) ), 0, 20 );
}

/** Seconds since the token was made, or -1 when it is missing or forged. */
function ab_form_token_age( $token ) {
	if ( ! preg_match( '/^(\d{10})\.([a-f0-9]{20})$/', (string) $token, $m ) ) {
		return -1;
	}
	if ( ! hash_equals( ab_form_token( (int) $m[1] ), $token ) ) {
		return -1;
	}
	return time() - (int) $m[1];
}

/** Hashed visitor address for the rate limit (the address itself is never stored). */
function ab_form_ip_key() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return 'ab_form_ip_' . substr( md5( $ip . wp_salt( 'nonce' ) ), 0, 16 );
}

/** The form page is never cached: every visitor needs a fresh token and their own result. */
add_action(
	'template_redirect',
	function () {
		if ( ! ab_is_form_page() ) {
			return;
		}
		nocache_headers();
		if ( ! headers_sent() ) {
			header( 'X-LiteSpeed-Cache-Control: no-cache' );
		}
		do_action( 'litespeed_control_set_nocache', 'Abahiriwe story form' ); // phpcs:ignore WordPress.NamingConventions.ValidHookName

		if ( 'POST' === ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			$action = isset( $_POST['ab_action'] ) ? sanitize_key( $_POST['ab_action'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
			if ( 'signup' === $action ) {
				$GLOBALS['ab_form_state'] = ab_account_signup();
			} elseif ( 'signin' === $action ) {
				$GLOBALS['ab_form_state'] = ab_account_signin();
			} else {
				$GLOBALS['ab_form_state'] = ab_form_handle();
			}
		}
	},
	5
);

/** Soft background, like the story pages. */
add_filter(
	'body_class',
	function ( $classes ) {
		if ( ab_is_form_page() ) {
			$classes[] = 'ab-soft';
			$classes[] = 'ab-formpage-body';
		}
		return $classes;
	}
);

/** Load the form's own CSS and JS on that page only. */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! ab_is_form_page() ) {
			return;
		}
		$dir = get_template_directory();
		$uri = get_template_directory_uri();
		wp_enqueue_style( 'ab-submit', $uri . '/assets/submit.css', array( 'ab-style' ), AB_VERSION . '.' . filemtime( $dir . '/assets/submit.css' ) );
		wp_enqueue_script( 'ab-submit', $uri . '/assets/submit.js', array(), AB_VERSION . '.' . filemtime( $dir . '/assets/submit.js' ), true );
		wp_localize_script(
			'ab-submit',
			'abForm',
			array(
				'sending'  => ab_ft( 'sending' ),
				'required' => ab_ft( 'required' ),
				'change'   => ab_ft( 'photo_change' ),
				'photoErr' => ab_ft( 'e_photo' ),
				'maxMb'    => AB_FORM_MAX_PHOTO_MB,
				'maxMore'  => AB_FORM_MAX_MORE,
			)
		);
	}
);

/**
 * Handle a sent form.
 *
 * @return array{ok:bool, error?:string, values?:array}
 */
function ab_form_handle() {
	// A POST bigger than the server allows arrives empty.
	if ( empty( $_POST ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return array( 'ok' => false, 'error' => 'e_big', 'values' => array() );
	}
	// Only signed-in contributors can send a story.
	if ( ! is_user_logged_in() || ! current_user_can( 'edit_posts' ) ) {
		return array( 'ok' => false, 'error' => 'e_login', 'values' => array() );
	}
	$values = array();
	foreach ( ab_form_fields() as $key => $f ) {
		$raw = isset( $_POST[ 'ab_' . $key ] ) ? wp_unslash( $_POST[ 'ab_' . $key ] ) : ''; // phpcs:ignore WordPress.Security
		$raw = sanitize_textarea_field( (string) $raw );
		$values[ $key ] = mb_substr( trim( $raw ), 0, $f[0] );
	}
	foreach ( array( 'consent', 'no_names', 'true' ) as $box ) {
		$values[ $box ] = ! empty( $_POST[ 'ab_' . $box ] ); // phpcs:ignore WordPress.Security.NonceVerification
	}
	$fail = function ( $code ) use ( $values ) {
		return array( 'ok' => false, 'error' => $code, 'values' => $values );
	};

	// Honeypot: people never see this field, bots fill it. Pretend it worked.
	if ( ! empty( $_POST['ab_hpf'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return array( 'ok' => true );
	}
	$age = ab_form_token_age( isset( $_POST['ab_token'] ) ? sanitize_text_field( wp_unslash( $_POST['ab_token'] ) ) : '' ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( $age < 0 || $age > 2 * DAY_IN_SECONDS ) {
		return $fail( 'e_generic' );
	}
	if ( $age < 8 ) {
		return $fail( 'e_too_fast' );
	}
	$ip_key = ab_form_ip_key();
	$sent   = (int) get_transient( $ip_key );
	$today  = 'ab_form_day_' . gmdate( 'Ymd' );
	if ( $sent >= 3 || (int) get_transient( $today ) >= 40 ) {
		return $fail( 'e_limit' );
	}

	foreach ( ab_form_fields() as $key => $f ) {
		if ( $f[1] && '' === $values[ $key ] ) {
			return $fail( 'e_missing' );
		}
	}
	if ( ! $values['consent'] || ! $values['no_names'] || ! $values['true'] ) {
		return $fail( 'e_missing' );
	}
	$contact = $values['contact'];
	$digits  = preg_replace( '/\D/', '', $contact );
	if ( ! is_email( $contact ) && strlen( $digits ) < 9 ) {
		return $fail( 'e_contact' );
	}
	$topics = ab_topics();
	if ( ! isset( $topics[ $values['sector'] ] ) ) {
		return $fail( 'e_missing' );
	}
	if ( $values['film'] && ! preg_match( '~^https?://[^\s/$.?#][^\s]*$~i', $values['film'] ) ) {
		$values['film'] = 'https://' . ltrim( $values['film'], '/' ); // "youtu.be/abc" typed without https://
		if ( ! filter_var( $values['film'], FILTER_VALIDATE_URL ) ) {
			$values['film'] = '';
		}
	}

	// Check the main photo before creating anything.
	$photo_err = ab_form_check_file( isset( $_FILES['ab_photo'] ) ? $_FILES['ab_photo'] : null ); // phpcs:ignore WordPress.Security
	if ( $photo_err ) {
		return $fail( 'e_photo' );
	}

	$post_id = ab_form_create_story( $values );
	if ( ! $post_id ) {
		return $fail( 'e_generic' );
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$alt      = $values['hero_name'] . ', ' . $values['role'];
	$photo_id = ab_form_save_photo( $_FILES['ab_photo'], $post_id, $alt ); // phpcs:ignore WordPress.Security
	if ( ! $photo_id ) {
		wp_delete_post( $post_id, true );
		return $fail( 'e_photo' );
	}
	set_post_thumbnail( $post_id, $photo_id );

	// Extra photos go in a gallery at the end for the editor to place in the parts.
	$more = array();
	if ( ! empty( $_FILES['ab_more']['name'] ) && is_array( $_FILES['ab_more']['name'] ) ) { // phpcs:ignore WordPress.Security
		$count = min( AB_FORM_MAX_MORE, count( $_FILES['ab_more']['name'] ) ); // phpcs:ignore WordPress.Security
		for ( $i = 0; $i < $count; $i++ ) {
			$file = array();
			foreach ( array( 'name', 'type', 'tmp_name', 'error', 'size' ) as $k ) {
				$file[ $k ] = $_FILES['ab_more'][ $k ][ $i ]; // phpcs:ignore WordPress.Security
			}
			if ( UPLOAD_ERR_NO_FILE === (int) $file['error'] || ab_form_check_file( $file ) ) {
				continue;
			}
			$id = ab_form_save_photo( $file, $post_id, $alt );
			if ( $id ) {
				$more[] = $id;
			}
		}
	}
	if ( $more ) {
		$ids     = implode( ',', $more );
		$gallery = '<!-- wp:gallery {"linkTo":"none","className":"ab-form-photos"} --><figure class="wp-block-gallery has-nested-images columns-default is-cropped ab-form-photos">';
		foreach ( $more as $id ) {
			$gallery .= '<!-- wp:image {"id":' . (int) $id . ',"sizeSlug":"large"} --><figure class="wp-block-image size-large">' . wp_get_attachment_image( $id, 'large', false, array( 'class' => 'wp-image-' . $id ) ) . '</figure><!-- /wp:image -->';
		}
		$gallery .= '</figure><!-- /wp:gallery -->';
		wp_update_post(
			array(
				'ID'           => $post_id,
				'post_content' => get_post_field( 'post_content', $post_id ) . $gallery,
			)
		);
		update_post_meta( $post_id, 'ab_form_photos', $ids );
	}

	set_transient( $ip_key, $sent + 1, HOUR_IN_SECONDS );
	set_transient( $today, (int) get_transient( $today ) + 1, DAY_IN_SECONDS );

	ab_form_notify_editors( $post_id );

	wp_safe_redirect( add_query_arg( 'sent', '1', get_permalink() ) );
	exit;
}

/** Return an error code for an uploaded image, or '' when it is fine. */
function ab_form_check_file( $file ) {
	if ( ! is_array( $file ) || ! isset( $file['error'], $file['tmp_name'], $file['size'] ) || UPLOAD_ERR_OK !== (int) $file['error'] ) {
		return 'missing';
	}
	if ( $file['size'] <= 0 || $file['size'] > AB_FORM_MAX_PHOTO_MB * MB_IN_BYTES ) {
		return 'size';
	}
	$info = @getimagesize( $file['tmp_name'] ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	if ( ! $info || ! in_array( $info['mime'], array( 'image/jpeg', 'image/png', 'image/webp' ), true ) ) {
		return 'type';
	}
	return '';
}

/** Save an uploaded image to the media library, made no larger than 2000px. */
function ab_form_save_photo( $file, $post_id, $alt ) {
	$info = getimagesize( $file['tmp_name'] );
	$ext  = array(
		'image/jpeg' => 'jpg',
		'image/png'  => 'png',
		'image/webp' => 'webp',
	)[ $info['mime'] ];
	// Our own safe file name; never trust the one from the phone.
	$file['name'] = sanitize_file_name( 'hero-' . $post_id . '-' . wp_generate_password( 6, false ) . '.' . $ext );

	$editor = wp_get_image_editor( $file['tmp_name'] );
	if ( ! is_wp_error( $editor ) ) {
		$size = $editor->get_size();
		if ( $size['width'] > 2000 || $size['height'] > 2000 ) {
			$editor->resize( 2000, 2000, false );
			$editor->set_quality( 82 );
			$saved = $editor->save( $file['tmp_name'], $info['mime'] );
			if ( ! is_wp_error( $saved ) ) {
				$file['size'] = filesize( $file['tmp_name'] );
			}
		}
	}

	$upload = wp_handle_upload(
		$file,
		array(
			'test_form' => false,
			'action'    => 'ab_form',
			'mimes'     => array(
				'jpg|jpeg' => 'image/jpeg',
				'png'      => 'image/png',
				'webp'     => 'image/webp',
			),
		)
	);
	if ( empty( $upload['file'] ) || ! empty( $upload['error'] ) ) {
		return 0;
	}
	$id = wp_insert_attachment(
		array(
			'post_mime_type' => $upload['type'],
			'post_title'     => $alt,
			'post_status'    => 'inherit',
			'post_author'    => (int) get_post_field( 'post_author', $post_id ),
		),
		$upload['file'],
		$post_id
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return $id;
}

/** A form story belongs to the signed-in contributor who sent it. */
function ab_form_author() {
	return get_current_user_id();
}

/** Create the pending story from the answers, in the 7-part template. */
function ab_form_create_story( $v ) {
	$p = function ( $text ) {
		$out = '';
		foreach ( preg_split( "/\n\s*\n/", trim( $text ) ) as $para ) {
			if ( '' !== trim( $para ) ) {
				$out .= '<!-- wp:paragraph --><p>' . nl2br( esc_html( trim( $para ) ) ) . '</p><!-- /wp:paragraph -->';
			}
		}
		return $out;
	};
	$list = function ( $text ) {
		$items = array_filter( array_map( 'trim', preg_split( '/\R/', $text ) ) );
		if ( ! $items ) {
			return '';
		}
		$out = '<!-- wp:list {"ordered":true} --><ol>';
		foreach ( $items as $item ) {
			$item = preg_replace( '/^(\d+[.)]|[-*•])\s*/u', '', $item );
			$out .= '<!-- wp:list-item --><li>' . esc_html( $item ) . '</li><!-- /wp:list-item -->';
		}
		return $out . '</ol><!-- /wp:list -->';
	};
	$hint = function ( $text ) {
		return '<!-- wp:paragraph {"placeholder":"' . esc_attr( $text ) . '"} --><p></p><!-- /wp:paragraph -->';
	};

	$hero_line = sprintf( '%s, %s, %s.', $v['hero_name'], $v['role'], $v['place'] );

	$out  = $hint( 'Introduction: in 2 or 3 sentences, who is the hero and why is their mission impossible?' );
	$out .= '<!-- wp:group {"className":"ab-mission"} --><div class="wp-block-group ab-mission">';
	$out .= '<!-- wp:heading {"level":3,"className":"ab-mission__title"} --><h3 class="wp-block-heading ab-mission__title">The impossible mission</h3><!-- /wp:heading -->';
	$out .= '<!-- wp:columns --><div class="wp-block-columns">';
	$cols = array(
		'Against them'        => $list( $v['against'] ),
		'What most people do' => $p( $v['most'] ),
		'What the hero does'  => $p( $v['does'] ),
	);
	foreach ( $cols as $h => $body ) {
		$out .= '<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":4} --><h4 class="wp-block-heading">' . esc_html( $h ) . '</h4><!-- /wp:heading -->' . $body . '</div><!-- /wp:column -->';
	}
	$out .= '</div><!-- /wp:columns --></div><!-- /wp:group -->';

	$answers = array(
		'The Hero'       => $p( $hero_line ),
		'The Calling'    => $p( $v['calling'] ),
		'The Obstacles'  => $list( $v['against'] ),
		'The Struggle'   => $p( $v['struggle'] ),
		'How They Do It' => $list( $v['how'] ),
		'The Witness'    => $v['witness'] ? '<!-- wp:quote --><blockquote class="wp-block-quote"><!-- wp:paragraph --><p>' . esc_html( trim( $v['witness'], " \t\n\r\"“”" ) ) . '</p><!-- /wp:paragraph --><cite>' . esc_html( $v['witness_by'] ) . '</cite></blockquote><!-- /wp:quote -->' : '',
		'The Lesson'     => $p( $v['lesson'] ),
	);
	foreach ( ab_journey_parts() as $part ) {
		$class = $part[3] ? ',"className":"' . $part[3] . '"' : '';
		$attr  = $part[3] ? ' ' . $part[3] : '';
		$out  .= '<!-- wp:heading {"level":2' . $class . '} --><h2 class="wp-block-heading' . $attr . '">' . esc_html( $part[0] ) . '</h2><!-- /wp:heading -->';
		$out  .= $answers[ $part[0] ] ? $answers[ $part[0] ] : $hint( $part[2] );
	}

	$title = $v['story_title'] ? $v['story_title'] : sprintf( '%s, %s', $v['hero_name'], $v['role'] );
	$cat   = get_term_by( 'slug', $v['sector'], 'category' );

	$post_id = wp_insert_post(
		array(
			'post_type'     => 'post',
			'post_status'   => 'pending',
			'post_title'    => $title,
			'post_content'  => $out,
			'post_author'   => ab_form_author(),
			'post_category' => $cat ? array( (int) $cat->term_id ) : array(),
			'comment_status' => get_option( 'default_comment_status' ),
			'meta_input'    => array(
				'ab_via_form'            => '1',
				'ab_hero'                => $v['hero_name'] . ', ' . $v['role'],
				'ab_place'               => $v['place'],
				'ab_film'                => $v['film'] ? esc_url_raw( $v['film'] ) : '',
				'ab_lang'                => ab_lang(),
				'ab_consent'             => '1',
				'ab_contributor_name'    => $v['your_name'],
				'ab_contributor_contact' => $v['contact'],
			),
		),
		true
	);
	return is_wp_error( $post_id ) ? 0 : (int) $post_id;
}

/** Email the admin and editors about a new form story, with everything needed to follow up. */
function ab_form_notify_editors( $post_id ) {
	$post = get_post( $post_id );
	$site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$to   = array( get_option( 'admin_email' ) );
	foreach ( get_users( array( 'role__in' => array( 'editor' ), 'fields' => array( 'user_email' ) ) ) as $u ) {
		$to[] = $u->user_email;
	}
	$m       = function ( $k ) use ( $post_id ) {
		return (string) get_post_meta( $post_id, $k, true );
	};
	$contact = $m( 'ab_contributor_contact' );
	$digits  = preg_replace( '/\D/', '', $contact );
	$reach   = is_email( $contact ) ? 'mailto:' . $contact : 'https://wa.me/' . ( 0 === strpos( $digits, '0' ) ? '250' . substr( $digits, 1 ) : $digits );
	$lines   = array(
		'A new hero story was sent with the website form. It is waiting for your review and is not public.',
		'',
		'Title: ' . $post->post_title,
		'Hero: ' . $m( 'ab_hero' ),
		'Place: ' . $m( 'ab_place' ),
		'Language: ' . ( 'rw' === $m( 'ab_lang' ) ? 'Kinyarwanda' : 'English' ),
		'Film: ' . ( $m( 'ab_film' ) ? $m( 'ab_film' ) : 'none' ),
		'',
		'Sent by: ' . $m( 'ab_contributor_name' ),
		'Contact: ' . $contact . ' (' . $reach . ')',
		'',
		'Review, edit and publish: ' . admin_url( 'post.php?post=' . $post_id . '&action=edit' ),
		'Preview: ' . get_preview_post_link( $post ),
	);
	wp_mail( array_unique( $to ), sprintf( '[%s] New story from the form: %s', $site, $post->post_title ), implode( "\n", $lines ) );
}

/** Form stories send their own richer email, so skip the general "submitted for review" one. */
add_filter(
	'ab_send_pending_email',
	function ( $send, $post ) {
		return $send && ! get_post_meta( $post->ID, 'ab_via_form', true );
	},
	10,
	2
);

/** When a form story is published, thank the person who sent it if they gave an email. */
add_action(
	'transition_post_status',
	function ( $new, $old, $post ) {
		if ( 'post' !== $post->post_type || 'publish' !== $new || 'publish' === $old || ! get_post_meta( $post->ID, 'ab_via_form', true ) ) {
			return;
		}
		$contact = (string) get_post_meta( $post->ID, 'ab_contributor_contact', true );
		if ( ! is_email( $contact ) ) {
			return;
		}
		$site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
		wp_mail(
			$contact,
			sprintf( '[%s] Your hero story is live: %s', $site, $post->post_title ),
			sprintf( "Thank you for telling this hero's story. It is now published on Abahiriwe:\n%s\n\nShare it with the hero and their community.", get_permalink( $post ) )
		);
	},
	10,
	3
);

/** On the story page, credit the person who sent the story with the form. */
function ab_story_teller( $post_id = null ) {
	$name = (string) get_post_meta( $post_id ? $post_id : get_the_ID(), 'ab_contributor_name', true );
	return trim( $name );
}

/** Show who sent a form story, and how to reach them, in the editor's Hero details box. */
add_action(
	'ab_story_box_top',
	function ( $post ) {
		if ( ! get_post_meta( $post->ID, 'ab_via_form', true ) ) {
			return;
		}
		$name    = get_post_meta( $post->ID, 'ab_contributor_name', true );
		$contact = get_post_meta( $post->ID, 'ab_contributor_contact', true );
		echo '<div class="notice notice-info inline" style="margin:8px 0 4px"><p><strong>Sent with the website form</strong> by ' . esc_html( $name ) . ' (' . esc_html( $contact ) . '). Their name is shown as "Told by" on the story. Extra photos they sent are in a gallery at the end: move them into the parts, then delete the gallery.</p></div>';
	}
);
