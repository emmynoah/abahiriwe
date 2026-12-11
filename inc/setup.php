<?php
/**
 * One-time site setup when the theme is activated.
 *
 * Creates the pages, topics and settings the site needs, so the owner only has
 * to install WordPress and activate this theme. Safe to run more than once: it
 * never overwrites a page or category that already exists.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', 'ab_run_setup' );

/** Create pages, categories and settings. */
function ab_run_setup() {
	// Accounts: anyone can sign up and becomes a Contributor (writes, submits for review).
	update_option( 'users_can_register', 1 );
	update_option( 'default_role', 'contributor' );

	// Pretty links like abahiriwe.com/the-nurse-who-turns-care-into-hope/.
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	// Feedback (comments): open, first comment from a person held for approval.
	update_option( 'default_comment_status', 'open' );
	update_option( 'comment_previously_approved', 1 );

	// Topics.
	foreach ( ab_topics() as $slug => $t ) {
		if ( ! term_exists( $slug, 'category' ) ) {
			wp_insert_term( $t[0], 'category', array( 'slug' => $slug ) );
		}
	}

	// Pages.
	$pages = array(
		'home'                => array( 'Home', '' ),
		'stories'             => array( 'Stories', '' ),
		'write'               => array( 'Share a hero story', ab_setup_write_page() ),
		'learn'               => array( 'Learn', '<!-- wp:paragraph --><p>Each hero story ends with one practice anyone can copy. Lessons from the heroes will be collected here, step by step with photos.</p><!-- /wp:paragraph -->' ),
		'community'           => array( 'Community', '<!-- wp:paragraph --><p>Groups for nurses, teachers, drivers, hospitality teams and creators are coming. Create a free account now and you will be first in.</p><!-- /wp:paragraph -->' ),
		'map'                 => array( 'Map', '<!-- wp:paragraph --><p>The Abahiriwe Map will show heroes and great services across Rwanda, district by district. Coming soon.</p><!-- /wp:paragraph -->' ),
		'awards'              => array( 'Abahiriwe Heroes Award', '<!-- wp:paragraph --><p>Every year readers choose their favourite hero story. The story, the creator who told it and the hero in it are honoured together. Nominations and voting dates will be announced here.</p><!-- /wp:paragraph -->' ),
		'about'               => array( 'About Abahiriwe', '<!-- wp:paragraph --><p>Abahiriwe, The Heroes of Service, is a Teebah Media Village platform that discovers, documents and celebrates people who keep serving well against all odds.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>Abahiriwe is a place for inspiration, not debate. We celebrate people who serve, not people who govern: professionals, entrepreneurs, frontline workers and volunteers who serve others with excellence. We do not profile politicians, office-holders or party figures, so that every story stays a lesson anyone can learn.</p><!-- /wp:paragraph -->' ),
		'editorial-standards' => array( 'Editorial standards', ab_setup_standards_page() ),
		'privacy'             => array( 'Privacy', '<!-- wp:paragraph --><p>[Privacy policy to be written before launch: what we collect at sign-up, how we use it, and how to delete your account.]</p><!-- /wp:paragraph -->' ),
		'advertise'           => array( 'Advertise with us', '<!-- wp:paragraph --><p>Reach people who care about great service. Contact us for sponsored stories and banner placements: [CONTACT EMAIL].</p><!-- /wp:paragraph -->' ),
		'creators'            => array( 'Abahiriwe Creators', '' ),
	);
	$ids = array();
	foreach ( $pages as $slug => $p ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			continue;
		}
		$ids[ $slug ] = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $p[0],
				'post_content' => $p[1],
			)
		);
	}
	if ( ! empty( $ids['creators'] ) ) {
		update_post_meta( $ids['creators'], '_wp_page_template', 'page-creators.php' );
	}

	// Homepage = the news front page; Stories = the list of all stories.
	if ( ! empty( $ids['home'] ) && ! empty( $ids['stories'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
		update_option( 'page_for_posts', $ids['stories'] );
	}

	flush_rewrite_rules();
}

/** "Share a hero story" page content. */
function ab_setup_write_page() {
	return '<!-- wp:paragraph --><p>Abahiriwe is written by its readers, like Wikipedia. Anyone can create a free account and tell the story of a hero of service: a nurse, teacher, driver, farmer, officer or business that keeps serving well when most would give up.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>How it works</h2><!-- /wp:heading -->
<!-- wp:list {"ordered":true,"className":"ab-steps"} --><ol class="ab-steps"><li>Create a free account and sign in.</li><li>Click <strong>Write a hero story</strong>. The editor opens with the 7 parts of the hero\'s journey already in place.</li><li>Fill in each part and add photos. Write in English or Kinyarwanda.</li><li>Click <strong>Submit for review</strong>. Our editors check facts and consent, then publish it with your name as the creator.</li></ol><!-- /wp:list -->
<!-- wp:heading --><h2>What makes a hero story</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>A hero faces an impossible mission: strong obstacles stacked against them, the kind that make most people in the same role quit or stop caring. Doing a normal job well is not enough. People behind the obstacles are never named, and personal details are shared only with the hero\'s consent.</p><!-- /wp:paragraph -->';
}

/** Editorial standards page content. */
function ab_setup_standards_page() {
	return '<!-- wp:list --><ul><li>Every story is reviewed by an editor before it is published.</li><li>The hero agrees to the story and the photos.</li><li>People who make the mission hard are never named or identifiable.</li><li>Facts are checked with the hero and, where possible, a witness.</li><li>We do not profile politicians, office-holders or party figures.</li><li>Sponsored content is always labelled.</li></ul><!-- /wp:list -->';
}
