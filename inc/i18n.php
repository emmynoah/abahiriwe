<?php
/**
 * Interface language: English (en) and Kinyarwanda (rw).
 *
 * Visitors switch with ?lang=rw or ?lang=en; the choice is kept in a cookie.
 * Kinyarwanda strings below are a FIRST DRAFT and must be checked by a native
 * speaker before launch.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/** Current interface language: 'en' or 'rw'. */
function ab_lang() {
	static $lang = null;
	if ( null !== $lang ) {
		return $lang;
	}
	$lang = 'en';
	if ( isset( $_GET['lang'] ) && in_array( $_GET['lang'], array( 'en', 'rw' ), true ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$lang = sanitize_key( $_GET['lang'] ); // phpcs:ignore WordPress.Security.NonceVerification
	} elseif ( isset( $_COOKIE['ab_lang'] ) && in_array( $_COOKIE['ab_lang'], array( 'en', 'rw' ), true ) ) {
		$lang = sanitize_key( $_COOKIE['ab_lang'] );
	}
	return $lang;
}

add_action(
	'init',
	function () {
		if ( isset( $_GET['lang'] ) && in_array( $_GET['lang'], array( 'en', 'rw' ), true ) && ! headers_sent() ) { // phpcs:ignore WordPress.Security.NonceVerification
			setcookie( 'ab_lang', sanitize_key( $_GET['lang'] ), time() + YEAR_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), false ); // phpcs:ignore WordPress.Security.NonceVerification
		}
	}
);

/** URL of the current page in the other language. */
function ab_lang_url( $lang ) {
	return esc_url( add_query_arg( 'lang', $lang ) );
}

/** Translate a UI string by key. */
function ab_t( $key ) {
	static $s = null;
	if ( null === $s ) {
		$s = array(
			'tagline'          => array( 'The Heroes of Service', 'Intwari mu Gutanga Serivisi' ),
			'home'             => array( 'Home', 'Ahabanza' ),
			'stories'          => array( 'Stories', 'Inkuru' ),
			'learn'            => array( 'Learn', 'Iga' ),
			'community'        => array( 'Community', 'Umuryango' ),
			'map'              => array( 'Map', 'Ikarita' ),
			'awards'           => array( 'Awards', 'Ibihembo' ),
			'search_ph'        => array( 'Search heroes, stories, services', 'Shakisha intwari, inkuru, serivisi' ),
			'search'           => array( 'Search', 'Shakisha' ),
			'sign_in'          => array( 'Sign in', 'Injira' ),
			'sign_out'         => array( 'Sign out', 'Sohoka' ),
			'my_stories'       => array( 'My stories', 'Inkuru zanjye' ),
			'menu'             => array( 'Menu', 'Ibikubiyemo' ),
			'featured'         => array( 'Featured story', 'Inkuru yihariye' ),
			'top_stories'      => array( 'Top stories', 'Inkuru z\'ingenzi' ),
			'top_story_n_of'   => array( 'Top story %1$d of %2$d', 'Inkuru ya %1$d kuri %2$d' ),
			'story_n_of'       => array( '%1$d of %2$d', '%1$d kuri %2$d' ),
			'prev_story'       => array( 'Previous story', 'Inkuru ibanza' ),
			'next_story'       => array( 'Next story', 'Inkuru ikurikira' ),
			'pause_slides'     => array( 'Pause the top stories', 'Hagarika inkuru zihinduranya' ),
			'play_slides'      => array( 'Play the top stories', 'Komeza inkuru zihinduranya' ),
			'read_full'        => array( 'Read the full story', 'Soma inkuru yose' ),
			'watch_film'       => array( 'Watch the film', 'Reba filime' ),
			'watch_again'      => array( 'Watch again', 'Ongera urebe' ),
			'v_play'           => array( 'Play', 'Kina' ),
			'v_pause'          => array( 'Pause', 'Hagarika' ),
			'v_mute'           => array( 'Mute', 'Zimya ijwi' ),
			'v_unmute'         => array( 'Sound on', 'Fungura ijwi' ),
			'v_full'           => array( 'Full screen', 'Ecran yose' ),
			'v_seek'           => array( 'Video position', 'Aho video igeze' ),
			'v_continue'       => array( 'Continue watching', 'Komeza urebe' ),
			'join_title'       => array( 'Join the Abahiriwe Community', 'Injira mu muryango w\'Abahiriwe' ),
			'join_text'        => array( 'Read, share, discuss, vote and celebrate people doing great work. Members can write hero stories too.', 'Soma, sangiza, ganira, tora kandi wishimire abantu bakora neza. Abanyamuryango bashobora no kwandika inkuru z\'intwari.' ),
			'create_account'   => array( 'Create free account', 'Fungura konti ku buntu' ),
			'happening'        => array( 'Happening now', 'Ibiri kuba ubu' ),
			'nominate'         => array( 'Nominate a hero for the Abahiriwe Heroes Awards', 'Tanga umukandida mu bihembo by\'Intwari z\'Abahiriwe' ),
			'take_test'        => array( 'Take the Good Service personality test', 'Kora isuzuma rya serivisi nziza' ),
			'share_story'      => array( 'Share a story from your community', 'Sangiza inkuru yo mu gace kawe' ),
			'all_stories'      => array( 'All stories', 'Inkuru zose' ),
			'latest'           => array( 'Latest stories', 'Inkuru nshya' ),
			'view_all'         => array( 'View all', 'Reba zose' ),
			'min_read'         => array( 'min read', 'umunota wo gusoma' ),
			'no_stories'       => array( 'No stories published yet. The first hero story will appear here.', 'Nta nkuru irasohoka. Inkuru ya mbere y\'intwari izagaragara hano.' ),
			'write_first'      => array( 'Write the first story', 'Andika inkuru ya mbere' ),
			'award_kicker'     => array( 'Abahiriwe Heroes Award', 'Igihembo cy\'Intwari z\'Abahiriwe' ),
			'award_title'      => array( 'One story wins. Three people are honoured.', 'Inkuru imwe iratsinda. Abantu batatu barashimirwa.' ),
			'award_text'       => array( 'Readers choose their favourite story of the year. The story, the contributor who told it, and the hero in it each receive the award.', 'Abasomyi bahitamo inkuru bakunze kurusha izindi mu mwaka. Inkuru, uwayanditse n\'intwari iyirimo bose barahembwa.' ),
			'award_story'      => array( 'The story', 'Inkuru' ),
			'award_story_s'    => array( 'Chosen by readers', 'Yatowe n\'abasomyi' ),
			'award_creator'    => array( 'Its contributor', 'Uwayitanze' ),
			'award_creator_s'  => array( 'Who wrote or filmed it', 'Uwayanditse cyangwa uwayifashe amashusho' ),
			'award_hero'       => array( 'Its hero', 'Intwari yayo' ),
			'award_hero_s'     => array( 'The service provider', 'Utanga serivisi' ),
			'award_cta'        => array( 'About the award', 'Ibyerekeye igihembo' ),
			'know_someone'     => array( 'Know someone who serves well?', 'Hari uwo uzi utanga serivisi neza?' ),
			'know_text'        => array( 'Tell us about someone whose work is making a difference in their community. Help us bring their story to a wider audience.', 'Tubwire umuntu umurimo we uhindura ubuzima bw\'abo mu muryango we. Udufashe kugeza inkuru ye ku bantu benshi.' ),
			'take_part'        => array( 'Take part', 'Gira uruhare' ),
			'tell_their_story' => array( 'Tell us their story', 'Tubwire inkuru ye' ),
			'creator_text_long' => array( 'Write, photograph or film the stories of people making a difference across Africa. Give their work the attention it deserves and be credited for your contribution.', 'Andika, fotora cyangwa ufate amashusho y\'inkuru z\'abantu bahindura ibintu muri Afurika. Ibikorwa byabo bihabwe agaciro bikwiye, nawe ushimirwe uruhare rwawe.' ),
			'explore_programme' => array( 'Explore the contributor programme', 'Menya gahunda y\'Abatanga inkuru' ),
			'write_story'      => array( 'Write a hero story', 'Andika inkuru y\'intwari' ),
			'become_creator'   => array( 'Become an Abahiriwe Contributor', 'Tanga inkuru kuri Abahiriwe' ),
			'creator_text'     => array( 'Write, photograph or film hero stories. Contributors are credited on every story and can win the Heroes Award.', 'Andika, fotora cyangwa ufate amashusho y\'inkuru z\'intwari. Abatanga inkuru bashimirwa kuri buri nkuru kandi bashobora gutsindira igihembo.' ),
			'how_it_works'     => array( 'How it works', 'Uko bikorwa' ),
			'told_by'          => array( 'Told by', 'Yanditswe na' ),
			'published'        => array( 'Published', 'Yasohotse' ),
			'share'            => array( 'Share', 'Sangiza' ),
			'copy_link'        => array( 'Copy link', 'Koporora umurongo' ),
			'copied'           => array( 'Link copied', 'Umurongo wakoporowe' ),
			'download_pdf'     => array( 'Download PDF', 'Kuramo PDF' ),
			'journey'          => array( 'The hero\'s journey', 'Urugendo rw\'intwari' ),
			'part'             => array( 'Part', 'Igice' ),
			'more_stories'     => array( 'More hero stories', 'Izindi nkuru z\'intwari' ),
			'feedback'         => array( 'Feedback', 'Ibitekerezo' ),
			'pending_notice'   => array( 'This story is waiting for editorial review. Only you and the editors can see it.', 'Iyi nkuru itegereje gusuzumwa n\'abanditsi. Ni wowe n\'abanditsi gusa muyibona.' ),
			'results_for'      => array( 'Results for', 'Ibisubizo bya' ),
			'nothing_found'    => array( 'Nothing found. Try another word.', 'Nta cyabonetse. Gerageza irindi jambo.' ),
			'about'            => array( 'About', 'Abo turi bo' ),
			'editorial'        => array( 'Editorial standards', 'Amahame y\'ubwanditsi' ),
			'advertise'        => array( 'Advertise with us', 'Kwamamaza' ),
			'privacy'          => array( 'Privacy', 'Ibanga' ),
			'foot_explore'     => array( 'Explore', 'Sura' ),
			'foot_takepart'    => array( 'Take part', 'Gira uruhare' ),
			'foot_about'       => array( 'About us', 'Ibyerekeye twe' ),
			'creators'         => array( 'Abahiriwe Contributors', 'Abatanga inkuru kuri Abahiriwe' ),
			'teebah'           => array( 'A Teebah Media Village product · Create to transform', 'Igicuruzwa cya Teebah Media Village · Create to transform' ),
			'advertisement'    => array( 'Advertisement', 'Kwamamaza' ),
			'pause_ad'         => array( 'Pause the advert video', 'Hagarika amashusho y\'iyamamaza' ),
			'play_ad'          => array( 'Play the advert video', 'Kina amashusho y\'iyamamaza' ),
			'not_found'        => array( 'Page not found', 'Iyi paji ntibonetse' ),
			'back_home'        => array( 'Back to the homepage', 'Subira ahabanza' ),
			'topics'           => array( 'Topics', 'Ingingo' ),
			'galleries'        => array( 'Galleries', 'Galeri' ),
			'featured_heroes'  => array( 'Featured Heroes', 'Intwari z\'ingenzi' ),
			'explore'          => array( 'Explore', 'Sura' ),
			'explore_fields'   => array( 'Stories by Field of Service', 'Inkuru hakurikijwe umurimo' ),
			'gallery'          => array( 'Gallery', 'Galeri' ),
			'hero_gallery'     => array( 'Hero gallery', 'Galeri y\'intwari' ),
			'heroes_in'        => array( 'Heroes in %s', 'Intwari zo muri %s' ),
			'n_story'          => array( '%d story', 'Inkuru %d' ),
			'n_stories'        => array( '%d stories', 'Inkuru %d' ),
			'n_film'           => array( '%d film', 'Filime %d' ),
			'n_films'          => array( '%d films', 'Filime %d' ),
			'film'             => array( 'Film', 'Filime' ),
			'country_note'     => array( 'Heroes from %1$s and heroes who serve in %1$s.', 'Intwari zikomoka muri %1$s n\'izikorera muri %1$s.' ),
			'gallery_empty'    => array( 'No hero stories here yet. Know someone who serves well?', 'Nta nkuru y\'intwari iraba hano. Hari uwo uzi utanga serivisi neza?' ),
			'by_country'       => array( 'Heroes by country', 'Intwari mu bihugu' ),
			'by_topic'         => array( 'Galleries by topic', 'Galeri ku ngingo' ),
			'by_hero'          => array( 'Hero galleries', 'Galeri z\'intwari' ),
			'more_countries'   => array( 'Heroes in other countries', 'Intwari zo mu bindi bihugu' ),
			'more_topics'      => array( 'More galleries by topic', 'Izindi galeri ku ngingo' ),
			'more_heroes'      => array( 'Hero galleries', 'Galeri z\'intwari' ),
			'all_galleries'    => array( 'All galleries', 'Galeri zose' ),
			'galleries_line'   => array( 'Heroes of Service in pictures: by hero, by country and by topic.', 'Intwari mu gutanga serivisi mu mafoto: ku ntwari, ku gihugu no ku ngingo.' ),
			'newest_heroes'    => array( 'Newest in the gallery', 'Inshya muri galeri' ),
		);
	}
	if ( ! isset( $s[ $key ] ) ) {
		return $key;
	}
	return 'rw' === ab_lang() ? $s[ $key ][1] : $s[ $key ][0];
}

/** Echo an escaped UI string. */
function ab_e( $key ) {
	echo esc_html( ab_t( $key ) );
}

/** Set <html lang>. */
add_filter(
	'language_attributes',
	function ( $output ) {
		return preg_replace( '/lang="[^"]*"/', 'lang="' . ( 'rw' === ab_lang() ? 'rw' : 'en' ) . '"', $output );
	}
);
