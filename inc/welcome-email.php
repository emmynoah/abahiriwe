<?php
/**
 * "Thank you for subscribing" email, sent the moment someone creates an
 * account, in the newsletter language they picked (English or Kinyarwanda).
 * Sent by WordPress itself, so it works before MailPoet's sending is set up.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/** Email copy: [English, Kinyarwanda (draft, to be checked by a native speaker)]. */
function ab_welcome_copy( $lang ) {
	$rw = 'rw' === $lang;
	return array(
		'subject' => $rw ? 'Murakoze kwiyandikisha kuri Amakuru y\'Abahiriwe' : 'Thank you for subscribing to Higher Self Room',
		'hello'   => $rw ? 'Muraho %s,' : 'Hi %s,',
		'p1'      => $rw
			? 'Murakoze kwinjira muri Abahiriwe no kwiyandikisha ku kinyamakuru cyacu, <strong>Amakuru y\'Abahiriwe</strong>. Kizabagezaho inkuru z\'Intwari mu Gutanga Serivisi hirya no hino ku isi, n\'amasomo y\'uko zikora akazi kazo neza.'
			: 'Thank you for joining Abahiriwe and subscribing to our newsletter, <strong>Higher Self Room</strong>. It brings you the stories of Heroes of Service from around the world, and the lessons in how they serve so well.',
		'p2'      => $rw
			? 'Ubu muri umunyamuryango w\'Umuryango w\'Abahiriwe. Nimuze mudusuhuze, mubaze ibibazo kandi musangize ibyo mwize mu kazi kanyu.'
			: 'You are now a member of the Abahiriwe Community. Come and say hello, ask questions and share what works in your service.',
		'cta'     => $rw ? 'Injira mu Muryango' : 'Go to the Community',
		'p3'      => $rw
			? 'Muzi umuntu utanga serivisi neza? <a href="%s" style="color:#D9381E">Mutubwire inkuru ye</a>.'
			: 'Know someone who serves well? <a href="%s" style="color:#D9381E">Tell us their story</a>.',
		'sign'    => $rw ? 'Itsinda rya Abahiriwe' : 'The Abahiriwe team',
		'foot'    => $rw
			? 'Abahiriwe ni igicuruzwa cya Teebah Media Village. Mwakiriye iyi meyili kubera ko mwafunguye konti kuri abahiriwe.com. Mushobora kwivana ku kinyamakuru igihe cyose, ukoresheje umurongo uri munsi ya buri kinyamakuru.'
			: 'Abahiriwe is a Teebah Media Village product. You received this email because you created an account on abahiriwe.com. You can unsubscribe at any time with the link at the bottom of every newsletter.',
	);
}

/** The email as HTML. */
function ab_welcome_html( $first_name, $lang ) {
	$c      = ab_welcome_copy( $lang );
	$logo   = get_template_directory_uri() . '/assets/brand/logo-white.png';
	$comm   = add_query_arg( 'lang', $lang, ab_page_url( 'community' ) );
	$write  = add_query_arg( 'lang', $lang, ab_page_url( 'write' ) );
	$p      = 'margin:0 0 16px;font-size:16px;line-height:1.6;color:#1B1530';
	ob_start();
	?>
<!doctype html>
<html lang="<?php echo esc_attr( $lang ); ?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title><?php echo esc_html( $c['subject'] ); ?></title></head>
<body style="margin:0;padding:0;background:#F5F3FA;font-family:Helvetica,Arial,sans-serif">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F5F3FA;padding:24px 12px"><tr><td align="center">
	<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#FFFFFF;border-radius:12px;overflow:hidden">
		<tr><td style="background:#0A0A0A;padding:22px 28px"><img src="<?php echo esc_url( $logo ); ?>" alt="Abahiriwe" width="186" style="display:block;width:186px;height:auto;border:0"></td></tr>
		<tr><td style="padding:32px 28px 8px">
			<p style="<?php echo esc_attr( $p ); ?>;font-size:18px;font-weight:bold"><?php echo esc_html( sprintf( $c['hello'], $first_name ) ); ?></p>
			<p style="<?php echo esc_attr( $p ); ?>"><?php echo wp_kses_post( $c['p1'] ); ?></p>
			<p style="<?php echo esc_attr( $p ); ?>"><?php echo esc_html( $c['p2'] ); ?></p>
			<p style="margin:24px 0 28px"><a href="<?php echo esc_url( $comm ); ?>" style="display:inline-block;background:#D9381E;color:#FFFFFF;text-decoration:none;font-weight:bold;font-size:16px;padding:14px 26px;border-radius:24px"><?php echo esc_html( $c['cta'] ); ?></a></p>
			<p style="<?php echo esc_attr( $p ); ?>"><?php echo wp_kses_post( sprintf( $c['p3'], esc_url( $write ) ) ); ?></p>
			<p style="<?php echo esc_attr( $p ); ?>;margin-top:24px"><?php echo esc_html( $c['sign'] ); ?></p>
		</td></tr>
		<tr><td style="padding:18px 28px 26px;border-top:1px solid #E6E1F2;font-size:13px;line-height:1.5;color:#5A5370"><?php echo esc_html( $c['foot'] ); ?></td></tr>
	</table>
</td></tr></table>
</body></html>
	<?php
	return ob_get_clean();
}

/** Send the thank-you email to a new account, in its newsletter language. */
function ab_send_welcome( $user_id, $lang ) {
	$u = get_userdata( $user_id );
	if ( ! $u || ! is_email( $u->user_email ) ) {
		return false;
	}
	$lang  = 'rw' === $lang ? 'rw' : 'en';
	$first = $u->first_name ? $u->first_name : $u->display_name;
	$from  = function_exists( 'ab_contact_email' ) ? ab_contact_email() : get_option( 'admin_email' );
	return wp_mail(
		$u->user_email,
		ab_welcome_copy( $lang )['subject'],
		ab_welcome_html( $first, $lang ),
		array(
			'Content-Type: text/html; charset=UTF-8',
			'From: Abahiriwe <' . $from . '>',
		)
	);
}
