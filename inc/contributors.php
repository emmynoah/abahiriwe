<?php
/**
 * Wikipedia-style contributors with editorial review.
 *
 * - Anyone can sign up (role: Contributor).
 * - Contributors write stories, add photos, and "Submit for review".
 * - Editors/admins get an email for every submission and publish it.
 * - The writer gets an email when their story goes live.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/** Contributors may upload photos for their own stories. */
add_action(
	'init',
	function () {
		$role = get_role( 'contributor' );
		if ( $role && ! $role->has_cap( 'upload_files' ) ) {
			$role->add_cap( 'upload_files' );
		}
	}
);

/** Contributors only see their own uploads in the media library. */
add_filter(
	'ajax_query_attachments_args',
	function ( $query ) {
		if ( ! current_user_can( 'edit_others_posts' ) ) {
			$query['author'] = get_current_user_id();
		}
		return $query;
	}
);

/** Email editors when a story is submitted for review; email the writer when it is published. */
add_action(
	'transition_post_status',
	function ( $new, $old, $post ) {
		if ( 'post' !== $post->post_type || $new === $old ) {
			return;
		}
		$site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
		if ( 'pending' === $new ) {
			$author = get_userdata( $post->post_author );
			$to     = array( get_option( 'admin_email' ) );
			foreach ( get_users( array( 'role__in' => array( 'editor' ), 'fields' => array( 'user_email' ) ) ) as $u ) {
				$to[] = $u->user_email;
			}
			wp_mail(
				array_unique( $to ),
				sprintf( '[%s] New story to review: %s', $site, $post->post_title ),
				sprintf(
					"%s submitted a story for review.\n\nTitle: %s\nReview and publish: %s\n",
					$author ? $author->display_name : 'A contributor',
					$post->post_title,
					admin_url( 'post.php?post=' . $post->ID . '&action=edit' )
				)
			);
		}
		if ( 'publish' === $new && in_array( $old, array( 'pending', 'draft' ), true ) ) {
			$author = get_userdata( $post->post_author );
			if ( $author && ! user_can( $author, 'publish_posts' ) ) {
				$link = get_permalink( $post );
				$name = $author->first_name ? $author->first_name : $author->display_name;
				$en   = sprintf( "Hello %s,\n\nYour hero story \"%s\" is now live on Abahiriwe:\n%s\n\nThank you for showing the world a hero of service. Send the link to the hero first, then share it with their community, on WhatsApp, Facebook and Instagram. Every share helps the story reach the Abahiriwe Heroes Award.\n\nDo you know another hero? Write the next story: %s\n\nThe Abahiriwe team\nA Teebah Media Village product", $name, $post->post_title, $link, admin_url( 'post-new.php' ) );
				$rw   = sprintf( "Muraho %s,\n\nInkuru y'intwari wanditse \"%s\" yasohotse kuri Abahiriwe:\n%s\n\nMurakoze kwereka isi intwari mu gutanga serivisi. Banza woherereze intwari ubu buryo, hanyuma uyisangize umuryango wayo kuri WhatsApp, Facebook na Instagram. Buri gusangiza bifasha inkuru kugera ku Gihembo cy'Intwari z'Abahiriwe.\n\nHari indi ntwari uzi? Andika inkuru ikurikira: %s\n\nItsinda rya Abahiriwe\nIgicuruzwa cya Teebah Media Village", $name, $post->post_title, $link, admin_url( 'post-new.php' ) );
				$rw_first = ( 'rw' === get_user_meta( $author->ID, 'ab_lang', true ) );
				wp_mail(
					$author->user_email,
					$rw_first
						? sprintf( '[%s] Inkuru yawe yasohotse / Your story is live: %s', $site, $post->post_title )
						: sprintf( '[%s] Your story is live / Inkuru yawe yasohotse: %s', $site, $post->post_title ),
					$rw_first ? $rw . "\n\n----------\n\n" . $en : $en . "\n\n----------\n\n" . $rw
				);
			}
		}
	},
	10,
	3
);

/** After sign-in, writers go to their stories; admins to the dashboard. */
add_filter(
	'login_redirect',
	function ( $redirect_to, $requested, $user ) {
		if ( $user instanceof WP_User && ! user_can( $user, 'edit_others_posts' ) && ( ! $requested || admin_url() === $requested ) ) {
			return admin_url( 'edit.php?author=' . $user->ID );
		}
		return $redirect_to;
	},
	10,
	3
);

/** Simple dashboard for contributors. */
add_action(
	'wp_dashboard_setup',
	function () {
		if ( current_user_can( 'edit_others_posts' ) ) {
			wp_add_dashboard_widget( 'ab_review', 'Stories waiting for review', 'ab_dashboard_review' );
			return;
		}
		remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
		remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
		remove_meta_box( 'dashboard_site_health', 'dashboard', 'normal' );
		remove_meta_box( 'dashboard_activity', 'dashboard', 'normal' );
		wp_add_dashboard_widget( 'ab_welcome', 'Welcome, Abahiriwe Creator', 'ab_dashboard_welcome' );
	}
);

/** Contributor welcome widget. */
function ab_dashboard_welcome() {
	echo '<p>Tell the story of a hero of service in 7 parts. The editor opens with the parts ready; replace the grey hints with your words and photos.</p>';
	echo '<p><a class="button button-primary button-hero" href="' . esc_url( admin_url( 'post-new.php' ) ) . '">Write a hero story</a></p>';
	echo '<p>When you are done, click <strong>Submit for review</strong>. An editor will check it and publish it with your name.</p>';
	echo '<p><a href="' . esc_url( ab_page_url( 'editorial-standards' ) ) . '" target="_blank">Read the editorial standards</a></p>';
}

/** Editor widget listing pending stories. */
function ab_dashboard_review() {
	$pending = get_posts( array( 'post_status' => 'pending', 'numberposts' => 10 ) );
	if ( ! $pending ) {
		echo '<p>Nothing waiting right now.</p>';
		return;
	}
	echo '<ul>';
	foreach ( $pending as $p ) {
		$author = get_userdata( $p->post_author );
		printf(
			'<li><a href="%s"><strong>%s</strong></a> by %s</li>',
			esc_url( admin_url( 'post.php?post=' . $p->ID . '&action=edit' ) ),
			esc_html( $p->post_title ),
			esc_html( $author ? $author->display_name : '?' )
		);
	}
	echo '</ul>';
}

/** Branded sign-in and sign-up pages. */
add_action(
	'login_enqueue_scripts',
	function () {
		$logo = 'data:image/svg+xml;base64,' . base64_encode( ab_logo_svg() ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
		?>
		<style>
			body.login { background: #F5F3FA; font-family: Inter, system-ui, sans-serif; }
			.login h1 a { background-image: url("<?php echo esc_attr( $logo ); ?>"); background-size: 84px; width: 84px; height: 84px; }
			.login form { border-radius: 12px; border: 1px solid #E6E1F2; box-shadow: none; }
			.wp-core-ui .button-primary { background: #4B1FA0; border-color: #4B1FA0; border-radius: 22px; padding: 0 20px; }
			.wp-core-ui .button-primary:hover { background: #36157A; border-color: #36157A; }
			.login #nav a, .login #backtoblog a { color: #4B1FA0; }
			.login .message, .login .notice { border-left-color: #F9B208; }
		</style>
		<?php
	}
);
add_filter( 'login_headerurl', fn() => home_url( '/' ) );
add_filter( 'login_headertext', fn() => 'Abahiriwe' );
add_filter(
	'login_message',
	function ( $message ) {
		$action = isset( $_REQUEST['action'] ) ? sanitize_key( $_REQUEST['action'] ) : 'login'; // phpcs:ignore WordPress.Security.NonceVerification
		if ( 'register' === $action ) {
			return '<p class="message">Join Abahiriwe to write hero stories, give feedback and vote. We will email you a link to set your password.</p>' . $message;
		}
		return $message;
	}
);
