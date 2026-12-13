<?php
/**
 * Abahiriwe Community: Skool-style groups with a feed, posts and comments.
 *
 * - Everyone who has an account is in the General community.
 * - Contributors (people who write hero stories) are also in Contributors.
 * - Editors and admins are also in Admins, and can see and moderate every community.
 * - More communities can be added later with the "ab_communities" filter
 *   (for example by field of service, or one run by a hero's organisation).
 *
 * Posts are a private post type ("Community posts" in wp-admin, for moderation).
 * Replies are WordPress comments on those posts. Everything happens on the
 * /community/ page, which is never cached because every view belongs to one
 * signed-in person.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

const AB_CPOST           = 'ab_cpost';
const AB_COMM_POST_MAX   = 5000;
const AB_COMM_TITLE_MAX  = 120;
const AB_COMM_REPLY_MAX  = 2000;
const AB_COMM_PER_PAGE   = 15;
const AB_COMM_POSTS_HOUR = 10;
const AB_COMM_REPLY_HOUR = 60;

/** Community strings: key => [English, Kinyarwanda (draft, to be checked by a native speaker)]. */
function ab_ct( $key ) {
	static $s = null;
	if ( null === $s ) {
		$s = array(
			'kicker'        => array( 'Abahiriwe Community', 'Umuryango w\'Abahiriwe' ),
			'title'         => array( 'Community', 'Umuryango' ),
			'guest_lead'    => array( 'A place to learn from each other: people who serve, the people they serve, and the Contributors who tell their stories. Ask questions, share what works and celebrate good service.', 'Ahantu ho kwigira ku bandi: abatanga serivisi, abo bakorera, n\'Abatanga inkuru zabo. Baza ibibazo, sangiza ibikora kandi wishimire serivisi nziza.' ),
			'your_groups'   => array( 'Your communities', 'Imiryango yawe' ),
			'members_only'  => array( 'Members only', 'Abanyamuryango gusa' ),
			'auto_join'     => array( 'You join automatically when you create your account.', 'Winjiramo ako kanya iyo ufunguye konti yawe.' ),
			'contrib_join'  => array( 'For people who tell hero stories on Abahiriwe.', 'Ku bantu batanga inkuru z\'intwari kuri Abahiriwe.' ),
			'members_n'     => array( '%s members', 'Abanyamuryango %s' ),
			'member_1'      => array( '1 member', 'Umunyamuryango 1' ),
			'posts_n'       => array( '%s posts', 'Ibyanditswe %s' ),
			'post_1'        => array( '1 post', 'Icyanditswe 1' ),
			'signed_in_as'  => array( 'Signed in as', 'Winjiye nka' ),
			'sign_out'      => array( 'Sign out', 'Sohoka' ),
			'write_ph'      => array( 'Write something…', 'Andika ikintu…' ),
			'title_ph'      => array( 'Title (optional)', 'Umutwe (si ngombwa)' ),
			'body_ph'       => array( 'Share a lesson, a question or a win from your work.', 'Sangiza isomo, ikibazo cyangwa intsinzi yo mu kazi kawe.' ),
			'add_photo'     => array( 'Add a photo', 'Ongeraho ifoto' ),
			'post'          => array( 'Post', 'Ohereza' ),
			'cancel'        => array( 'Cancel', 'Reka' ),
			'rules_h'       => array( 'Community rules', 'Amategeko y\'umuryango' ),
			'rule_1'        => array( 'Talk about service: lessons, questions, wins and the people who inspire you.', 'Vuga kuri serivisi: amasomo, ibibazo, intsinzi n\'abantu bagutera imbaraga.' ),
			'rule_2'        => array( 'No political debate. We tell stories of Service Heroes.', 'Nta mpaka za politiki. Tuvuga inkuru z\'Intwari mu Gutanga Serivisi.' ),
			'rule_3'        => array( 'Be kind. No insults, no adverts, no spam.', 'Gira ikinyabupfura. Nta gutukana, nta kwamamaza, nta butumwa bw\'akajagari.' ),
			'pinned'        => array( 'Pinned', 'Byashyizwe imbere' ),
			'like'          => array( 'Like', 'Nkunze' ),
			'liked'         => array( 'Liked', 'Wakunze' ),
			'reply'         => array( 'Reply', 'Subiza' ),
			'replies_n'     => array( '%s replies', 'Ibisubizo %s' ),
			'reply_1'       => array( '1 reply', 'Igisubizo 1' ),
			'reply_ph'      => array( 'Write a reply…', 'Andika igisubizo…' ),
			'delete'        => array( 'Delete', 'Siba' ),
			'delete_q'      => array( 'Delete this for everyone?', 'Gusiba ibi burundu?' ),
			'pin'           => array( 'Pin to top', 'Shyira imbere' ),
			'unpin'         => array( 'Unpin', 'Kuramo imbere' ),
			'empty'         => array( 'No posts yet. Start the conversation!', 'Nta byanditswe biraba. Tangiza ikiganiro!' ),
			'older'         => array( 'Older posts', 'Ibyanditswe bya kera' ),
			'newer'         => array( 'Newer posts', 'Ibyanditswe bishya' ),
			'just_now'      => array( 'just now', 'nonaha' ),
			'ago'           => array( '%s ago', 'hashize %s' ),
			'role_admin'    => array( 'Admin', 'Umuyobozi' ),
			'role_contrib'  => array( 'Contributor', 'Utanga inkuru' ),
			'role_member'   => array( 'Member', 'Umunyamuryango' ),
			'welcome'       => array( 'Your account is ready. Welcome to the Abahiriwe Community!', 'Konti yawe iteguye. Murakaza neza mu Muryango w\'Abahiriwe!' ),
			'e_empty'       => array( 'Please write something first.', 'Banza wandike ikintu.' ),
			'e_photo'       => array( 'The photo must be a JPG, PNG or WebP under 8 MB.', 'Ifoto igomba kuba JPG, PNG cyangwa WebP itarenze 8 MB.' ),
			'e_limit'       => array( 'You are posting very fast. Please wait a little and try again.', 'Urimo kohereza vuba cyane. Tegereza gato wongere ugerageze.' ),
			'e_denied'      => array( 'You cannot do that here.', 'Ntushobora gukora ibyo hano.' ),
			'e_expired'     => array( 'This page was open too long. Please try again.', 'Iyi paji yamaze igihe kirekire ifunguye. Ongera ugerageze.' ),
			'write_story'   => array( 'Tell a hero story', 'Tanga inkuru y\'intwari' ),
			'admin_link'    => array( 'Dashboard', 'Ibiro' ),
		);
	}
	if ( ! isset( $s[ $key ] ) ) {
		return $key;
	}
	return 'rw' === ab_lang() ? $s[ $key ][1] : $s[ $key ][0];
}

/** Echo an escaped community string. */
function ab_ce( $key ) {
	echo esc_html( ab_ct( $key ) );
}

/**
 * The communities. Each one: names and descriptions in both languages, an icon,
 * and the WordPress roles whose members belong to it (empty = every account).
 * Editors and admins can always open every community.
 */
function ab_communities() {
	$list = array(
		'general'      => array(
			'name'  => array( 'General', 'Rusange' ),
			'desc'  => array( 'Everyone on Abahiriwe. Share lessons, questions and wins from your service, and meet people who serve well.', 'Abantu bose bo kuri Abahiriwe. Sangiza amasomo, ibibazo n\'intsinzi byo muri serivisi yawe, uhure n\'abatanga serivisi neza.' ),
			'icon'  => 'people',
			'roles' => array(),
		),
		'contributors' => array(
			'name'  => array( 'Contributors', 'Abatanga inkuru' ),
			'desc'  => array( 'For the people who tell hero stories: story ideas, research tips, photos and help from the editors.', 'Ku batanga inkuru z\'intwari: ibitekerezo by\'inkuru, inama z\'ubushakashatsi, amafoto n\'ubufasha bw\'abanditsi bakuru.' ),
			'icon'  => 'pen',
			'roles' => array( 'contributor', 'author', 'editor', 'administrator' ),
		),
		'admins'       => array(
			'name'  => array( 'Admins', 'Abayobozi' ),
			'desc'  => array( 'The Abahiriwe team: editors and admins. Plan stories, review the queue and look after the community.', 'Itsinda rya Abahiriwe: abanditsi bakuru n\'abayobozi. Gutegura inkuru, gusuzuma izitegereje no kwita ku muryango.' ),
			'icon'  => 'check',
			'roles' => array( 'editor', 'administrator' ),
		),
	);
	return apply_filters( 'ab_communities', $list );
}

/** A community's name or description in the visitor's language. */
function ab_comm_text( $slug, $field ) {
	$c = ab_communities();
	if ( ! isset( $c[ $slug ][ $field ] ) ) {
		return '';
	}
	return 'rw' === ab_lang() ? $c[ $slug ][ $field ][1] : $c[ $slug ][ $field ][0];
}

/** True when a user (default: the visitor) belongs to a community. */
function ab_comm_is_member( $slug, $user = null ) {
	$user = $user ? $user : wp_get_current_user();
	$c    = ab_communities();
	if ( ! $user || ! $user->exists() || ! isset( $c[ $slug ] ) ) {
		return false;
	}
	if ( user_can( $user, 'edit_others_posts' ) || ! $c[ $slug ]['roles'] ) {
		return true;
	}
	return (bool) array_intersect( (array) $user->roles, $c[ $slug ]['roles'] );
}

/** The communities the visitor belongs to: slug => definition. */
function ab_my_communities() {
	return array_filter(
		ab_communities(),
		function ( $slug ) {
			return ab_comm_is_member( $slug );
		},
		ARRAY_FILTER_USE_KEY
	);
}

/** Number of members of a community. */
function ab_comm_member_count( $slug ) {
	$c = ab_communities();
	if ( ! isset( $c[ $slug ] ) ) {
		return 0;
	}
	$counts = count_users();
	if ( ! $c[ $slug ]['roles'] ) {
		return (int) $counts['total_users'];
	}
	$n = 0;
	foreach ( array_unique( array_merge( $c[ $slug ]['roles'], array( 'editor', 'administrator' ) ) ) as $role ) {
		$n += isset( $counts['avail_roles'][ $role ] ) ? (int) $counts['avail_roles'][ $role ] : 0;
	}
	return $n;
}

/** A few member avatars for a community header: newest first. */
function ab_comm_faces( $slug, $n = 6 ) {
	$c    = ab_communities();
	$args = array(
		'number'  => $n,
		'orderby' => 'registered',
		'order'   => 'DESC',
		'fields'  => array( 'ID', 'display_name' ),
	);
	if ( ! empty( $c[ $slug ]['roles'] ) ) {
		$args['role__in'] = array_unique( array_merge( $c[ $slug ]['roles'], array( 'editor', 'administrator' ) ) );
	}
	return get_users( $args );
}

/** Role label shown next to a name: Admin, Contributor or Member. */
function ab_comm_role( $user_id ) {
	$u = get_userdata( $user_id );
	if ( ! $u ) {
		return '';
	}
	if ( user_can( $u, 'edit_others_posts' ) ) {
		return 'admin';
	}
	if ( array_intersect( (array) $u->roles, array( 'contributor', 'author' ) ) ) {
		return 'contrib';
	}
	return 'member';
}

/** "3 members", "1 post" in the visitor's language. */
function ab_comm_count( $n, $one, $many ) {
	return 1 === (int) $n ? ab_ct( $one ) : sprintf( ab_ct( $many ), number_format_i18n( $n ) );
}

/** "5 minutes ago" in the visitor's language. */
function ab_comm_ago( $gmt_time ) {
	$diff = time() - (int) $gmt_time;
	if ( $diff < 60 ) {
		return ab_ct( 'just_now' );
	}
	if ( 'rw' !== ab_lang() ) {
		return sprintf( ab_ct( 'ago' ), human_time_diff( (int) $gmt_time ) );
	}
	$units = array(
		array( YEAR_IN_SECONDS, 'umwaka', 'imyaka' ),
		array( MONTH_IN_SECONDS, 'ukwezi', 'amezi' ),
		array( WEEK_IN_SECONDS, 'icyumweru', 'ibyumweru' ),
		array( DAY_IN_SECONDS, 'umunsi', 'iminsi' ),
		array( HOUR_IN_SECONDS, 'isaha', 'amasaha' ),
		array( MINUTE_IN_SECONDS, 'umunota', 'iminota' ),
	);
	foreach ( $units as $u ) {
		if ( $diff >= $u[0] ) {
			$n = (int) floor( $diff / $u[0] );
			return sprintf( ab_ct( 'ago' ), 1 === $n ? $u[1] . ' 1' : $u[2] . ' ' . $n );
		}
	}
	return ab_ct( 'just_now' );
}

/** Link to a community feed (and optionally one post in it). */
function ab_comm_url( $slug = '', $post_id = 0 ) {
	$url = ab_page_url( 'community' );
	if ( $slug ) {
		$url = add_query_arg( 'c', $slug, $url );
	}
	return $post_id ? $url . '#p-' . (int) $post_id : $url;
}

/** Text a member wrote, made safe: paragraphs and clickable links, nothing else. */
function ab_comm_format( $text ) {
	return wpautop( make_clickable( esc_html( $text ) ) );
}

/* ---------- Content type ---------- */

add_action(
	'init',
	function () {
		register_post_type(
			AB_CPOST,
			array(
				'labels'              => array(
					'name'          => 'Community posts',
					'singular_name' => 'Community post',
					'menu_name'     => 'Community',
					'all_items'     => 'All community posts',
					'edit_item'     => 'Edit community post',
					'search_items'  => 'Search community posts',
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_rest'        => false,
				'exclude_from_search' => true,
				'menu_icon'           => 'dashicons-groups',
				'menu_position'       => 25,
				'supports'            => array( 'title', 'editor', 'author', 'comments', 'thumbnail', 'custom-fields' ),
				'capability_type'     => 'post',
				'map_meta_cap'        => true,
				'capabilities'        => array( 'create_posts' => 'edit_others_posts' ),
			)
		);
	}
);

/** Community column in wp-admin, so moderators see where a post was written. */
add_filter(
	'manage_' . AB_CPOST . '_posts_columns',
	function ( $cols ) {
		$cols['ab_comm'] = 'Community';
		return $cols;
	}
);
add_action(
	'manage_' . AB_CPOST . '_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'ab_comm' === $col ) {
			$c = ab_communities();
			$s = get_post_meta( $post_id, 'ab_community', true );
			echo esc_html( isset( $c[ $s ] ) ? $c[ $s ]['name'][0] : $s );
		}
	},
	10,
	2
);

/** Community replies never show in the site's "recent comments" or story comment counts. */
add_filter(
	'comments_clauses',
	function ( $clauses, $query ) {
		if ( is_admin() || ! empty( $query->query_vars['post_id'] ) || ! empty( $query->query_vars['post_type'] ) ) {
			return $clauses;
		}
		global $wpdb;
		if ( false === strpos( $clauses['join'], $wpdb->posts ) ) {
			$clauses['join'] .= " JOIN {$wpdb->posts} AS ab_cp ON ab_cp.ID = {$wpdb->comments}.comment_post_ID";
			$clauses['where'] .= $wpdb->prepare( ' AND ab_cp.post_type <> %s', AB_CPOST );
		}
		return $clauses;
	},
	10,
	2
);

/* ---------- The page: never cached, actions handled before output ---------- */

/** True on the /community/ page. */
function ab_is_community_page() {
	return is_page( 'community' );
}

/** The community the visitor is looking at: from ?c=, else their first one. */
function ab_current_community() {
	$mine = ab_my_communities();
	$want = isset( $_GET['c'] ) ? sanitize_key( $_GET['c'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $want && isset( $mine[ $want ] ) ) {
		return $want;
	}
	return $mine ? (string) array_key_first( $mine ) : '';
}

add_action(
	'template_redirect',
	function () {
		if ( ! ab_is_community_page() ) {
			return;
		}
		nocache_headers();
		if ( ! headers_sent() ) {
			header( 'X-LiteSpeed-Cache-Control: no-cache' );
		}
		do_action( 'litespeed_control_set_nocache', 'Abahiriwe community' ); // phpcs:ignore WordPress.NamingConventions.ValidHookName

		if ( ! is_user_logged_in() ) {
			$GLOBALS['ab_account_state'] = ab_account_handle_post();
			return;
		}
		if ( isset( $_GET['ab_signout'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			check_admin_referer( 'ab_signout' );
			wp_logout();
			wp_safe_redirect( ab_page_url( 'community' ) );
			exit;
		}
		if ( 'POST' === ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			$GLOBALS['ab_comm_error'] = ab_comm_handle_post();
		}
	},
	5
);

/** Sign-out link for the community page. */
function ab_comm_signout_url() {
	return wp_nonce_url( add_query_arg( 'ab_signout', '1', ab_page_url( 'community' ) ), 'ab_signout' );
}

/** Soft background and the community's own CSS and JS. */
add_filter(
	'body_class',
	function ( $classes ) {
		if ( ab_is_community_page() ) {
			$classes[] = 'ab-soft';
			$classes[] = 'ab-comm-body';
		}
		return $classes;
	}
);
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! ab_is_community_page() ) {
			return;
		}
		$dir = get_template_directory();
		$uri = get_template_directory_uri();
		wp_enqueue_style( 'ab-community', $uri . '/assets/community.css', array( 'ab-style' ), AB_VERSION . '.' . filemtime( $dir . '/assets/community.css' ) );
		wp_enqueue_script( 'ab-community', $uri . '/assets/community.js', array(), AB_VERSION . '.' . filemtime( $dir . '/assets/community.js' ), true );
		wp_localize_script(
			'ab-community',
			'abComm',
			array(
				'deleteQ'  => ab_ct( 'delete_q' ),
				'photoErr' => ab_ct( 'e_photo' ),
				'maxMb'    => 8,
			)
		);
	}
);

/* ---------- Actions: post, reply, like, pin, delete ---------- */

/** Per-user hourly counter. True when the limit is reached; $count adds one. */
function ab_comm_limit( $what, $max, $count = false ) {
	$key = 'ab_comm_' . $what . '_' . get_current_user_id();
	$n   = (int) get_transient( $key );
	if ( $count ) {
		set_transient( $key, $n + 1, HOUR_IN_SECONDS );
	}
	return $n >= $max && ! ab_is_staff();
}

/** A community post the visitor may act on, or null. */
function ab_comm_post_for_action( $post_id ) {
	$post = get_post( (int) $post_id );
	if ( ! $post || AB_CPOST !== $post->post_type || 'publish' !== $post->post_status ) {
		return null;
	}
	return ab_comm_is_member( (string) get_post_meta( $post->ID, 'ab_community', true ) ) ? $post : null;
}

/**
 * Handle a community form. Redirects back to the feed when it works.
 *
 * @return string Error key when it fails.
 */
function ab_comm_handle_post() {
	$do = isset( $_POST['ab_do'] ) ? sanitize_key( $_POST['ab_do'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! $do ) {
		return empty( $_POST ) ? 'e_photo' : ''; // phpcs:ignore WordPress.Security.NonceVerification -- an empty POST means the upload was too big.
	}
	if ( ! isset( $_POST['_abnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_abnonce'] ) ), 'ab_comm_' . $do ) ) {
		return 'e_expired';
	}
	$back = function ( $slug, $anchor = '' ) {
		wp_safe_redirect( add_query_arg( 'c', $slug, ab_page_url( 'community' ) ) . ( $anchor ? '#' . $anchor : '' ) );
		exit;
	};
	$uid = get_current_user_id();

	if ( 'post' === $do ) {
		$slug = isset( $_POST['ab_c'] ) ? sanitize_key( $_POST['ab_c'] ) : '';
		if ( ! ab_comm_is_member( $slug ) ) {
			return 'e_denied';
		}
		$title = mb_substr( trim( sanitize_text_field( wp_unslash( isset( $_POST['ab_title'] ) ? $_POST['ab_title'] : '' ) ) ), 0, AB_COMM_TITLE_MAX );
		$body  = mb_substr( trim( sanitize_textarea_field( wp_unslash( isset( $_POST['ab_body'] ) ? $_POST['ab_body'] : '' ) ) ), 0, AB_COMM_POST_MAX );
		if ( '' === $body && '' === $title ) {
			return 'e_empty';
		}
		$file = isset( $_FILES['ab_photo'] ) && UPLOAD_ERR_NO_FILE !== (int) $_FILES['ab_photo']['error'] ? $_FILES['ab_photo'] : null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( $file && '' !== ab_comm_check_photo( $file ) ) {
			return 'e_photo';
		}
		if ( ab_comm_limit( 'post', AB_COMM_POSTS_HOUR ) ) {
			return 'e_limit';
		}
		$id = wp_insert_post(
			array(
				'post_type'      => AB_CPOST,
				'post_status'    => 'publish',
				'post_author'    => $uid,
				'post_title'     => $title,
				'post_content'   => $body,
				'comment_status' => 'open',
				'meta_input'     => array(
					'ab_community' => $slug,
					'ab_lang'      => ab_lang(),
				),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			return 'e_denied';
		}
		ab_comm_limit( 'post', AB_COMM_POSTS_HOUR, true );
		if ( $file ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
			$att = ab_form_save_photo( $file, $id, $title ? $title : wp_trim_words( $body, 8, '' ) );
			if ( $att ) {
				set_post_thumbnail( $id, $att );
			}
		}
		$back( $slug, 'p-' . $id );
	}

	$post = ab_comm_post_for_action( isset( $_POST['ab_post'] ) ? absint( $_POST['ab_post'] ) : 0 );
	if ( ! $post ) {
		return 'e_denied';
	}
	$slug = (string) get_post_meta( $post->ID, 'ab_community', true );

	switch ( $do ) {
		case 'reply':
			$text = mb_substr( trim( sanitize_textarea_field( wp_unslash( isset( $_POST['ab_reply'] ) ? $_POST['ab_reply'] : '' ) ) ), 0, AB_COMM_REPLY_MAX );
			if ( '' === $text ) {
				return 'e_empty';
			}
			if ( ab_comm_limit( 'reply', AB_COMM_REPLY_HOUR ) ) {
				return 'e_limit';
			}
			$me  = wp_get_current_user();
			$cid = wp_insert_comment(
				array(
					'comment_post_ID'      => $post->ID,
					'comment_content'      => $text,
					'user_id'              => $uid,
					'comment_author'       => $me->display_name,
					'comment_author_email' => $me->user_email,
					'comment_approved'     => 1,
					'comment_type'         => 'comment',
				)
			);
			ab_comm_limit( 'reply', AB_COMM_REPLY_HOUR, true );
			$back( $slug, $cid ? 'r-' . $cid : 'p-' . $post->ID );
			break;

		case 'like':
			$likes = array_map( 'intval', (array) get_post_meta( $post->ID, 'ab_likes', true ) );
			$likes = array_values( array_filter( $likes ) );
			if ( in_array( $uid, $likes, true ) ) {
				$likes = array_values( array_diff( $likes, array( $uid ) ) );
			} else {
				$likes[] = $uid;
			}
			update_post_meta( $post->ID, 'ab_likes', $likes );
			update_post_meta( $post->ID, 'ab_like_count', count( $likes ) );
			$back( $slug, 'p-' . $post->ID );
			break;

		case 'pin':
			if ( ! ab_is_staff() ) {
				return 'e_denied';
			}
			if ( get_post_meta( $post->ID, 'ab_pinned', true ) ) {
				delete_post_meta( $post->ID, 'ab_pinned' );
			} else {
				update_post_meta( $post->ID, 'ab_pinned', 1 );
			}
			$back( $slug, 'p-' . $post->ID );
			break;

		case 'delete':
			if ( (int) $post->post_author !== $uid && ! ab_is_staff() ) {
				return 'e_denied';
			}
			wp_trash_post( $post->ID );
			$back( $slug );
			break;

		case 'delete_reply':
			$c = get_comment( isset( $_POST['ab_reply_id'] ) ? absint( $_POST['ab_reply_id'] ) : 0 );
			if ( ! $c || (int) $c->comment_post_ID !== $post->ID || ( (int) $c->user_id !== $uid && ! ab_is_staff() ) ) {
				return 'e_denied';
			}
			wp_trash_comment( $c );
			$back( $slug, 'p-' . $post->ID );
			break;
	}
	return 'e_denied';
}

/** '' when an uploaded photo is fine, else a reason. */
function ab_comm_check_photo( $file ) {
	if ( ! is_array( $file ) || UPLOAD_ERR_OK !== (int) $file['error'] || $file['size'] <= 0 || $file['size'] > 8 * MB_IN_BYTES ) {
		return 'bad';
	}
	$info = @getimagesize( $file['tmp_name'] ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	return $info && in_array( $info['mime'], array( 'image/jpeg', 'image/png', 'image/webp' ), true ) ? '' : 'bad';
}

/** The feed of one community: pinned posts first on page 1, then newest first. */
function ab_comm_feed( $slug, $paged = 1 ) {
	$base = array(
		'post_type'      => AB_CPOST,
		'post_status'    => 'publish',
		'meta_key'       => 'ab_community', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'     => $slug, // phpcs:ignore WordPress.DB.SlowDBQuery
		'no_found_rows'  => false,
	);
	$pinned = get_posts(
		array_merge(
			$base,
			array(
				'numberposts' => 5,
				'meta_query'  => array( array( 'key' => 'ab_pinned', 'compare' => 'EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		)
	);
	$q = new WP_Query(
		array_merge(
			$base,
			array(
				'posts_per_page' => AB_COMM_PER_PAGE,
				'paged'          => max( 1, (int) $paged ),
				'post__not_in'   => wp_list_pluck( $pinned, 'ID' ),
			)
		)
	);
	return array(
		'posts' => 1 === max( 1, (int) $paged ) ? array_merge( $pinned, $q->posts ) : $q->posts,
		'pages' => (int) $q->max_num_pages,
	);
}

/** Number of posts in a community. */
function ab_comm_post_count( $slug ) {
	$q = new WP_Query(
		array(
			'post_type'      => AB_CPOST,
			'post_status'    => 'publish',
			'meta_key'       => 'ab_community', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $slug, // phpcs:ignore WordPress.DB.SlowDBQuery
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	return (int) $q->found_posts;
}

/** A member's face: their own profile photo, or their initials on a colour. */
function ab_comm_avatar( $user_id, $size = 44 ) {
	$photo = (int) get_user_meta( $user_id, 'ab_avatar_id', true );
	if ( $photo ) {
		$src = wp_get_attachment_image_url( $photo, 'thumbnail' );
		if ( $src ) {
			return sprintf( '<img class="ab-face" src="%s" alt="" width="%2$d" height="%2$d" loading="lazy" decoding="async">', esc_url( $src ), (int) $size );
		}
	}
	$u     = get_userdata( $user_id );
	$name  = $u ? trim( $u->display_name ) : '?';
	$parts = preg_split( '/\s+/', $name );
	$ini   = mb_strtoupper( mb_substr( $parts[0], 0, 1 ) . ( count( $parts ) > 1 ? mb_substr( end( $parts ), 0, 1 ) : '' ) );
	$hues  = array( '#4B1FA0', '#D9381E', '#0F766E', '#B45309', '#1D4ED8', '#9D174D', '#0A0A0A' );
	$bg    = $hues[ (int) $user_id % count( $hues ) ];
	return sprintf( '<span class="ab-face ab-face--ini" style="width:%1$dpx;height:%1$dpx;font-size:%2$dpx;background:%3$s" aria-hidden="true">%4$s</span>', (int) $size, (int) round( $size * 0.4 ), esc_attr( $bg ), esc_html( $ini ) );
}
