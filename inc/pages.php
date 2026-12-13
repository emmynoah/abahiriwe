<?php
/**
 * Launch content for the site's fixed pages, in English and Kinyarwanda.
 *
 * About, Editorial standards, Privacy, Advertise with us, Abahiriwe Contributors,
 * Learn, Community, Map and Awards are drawn by page-info.php from the copy
 * below, so both languages stay in the theme and follow the EN | RW switch.
 * Learn, Map and Awards also fill themselves from the published stories.
 * Kinyarwanda copy is a FIRST DRAFT for a native speaker to check.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/** Contact email shown on Advertise, Privacy and Editorial standards (Settings > General option "ab_contact_email"). */
function ab_contact_email() {
	$email = get_option( 'ab_contact_email' );
	return is_email( $email ) ? $email : 'info@abahiriwe.com';
}

/** Advertising email shown on Advertise with us (option "ab_ads_email"). Same inbox as info@ (alias). */
function ab_ads_email() {
	$email = get_option( 'ab_ads_email' );
	return is_email( $email ) ? $email : 'ads@abahiriwe.com';
}

/** Pages drawn by page-info.php: slug => icon. */
function ab_info_pages() {
	return array(
		'about'               => 'bulb',
		'editorial-standards' => 'check',
		'privacy'             => 'user',
		'advertise'           => 'mic',
		'contributors'        => 'pen',
		'learn'               => 'book',
		'community'           => 'people',
		'map'                 => 'map',
		'awards'              => 'trophy',
	);
}

add_filter(
	'template_include',
	function ( $template ) {
		if ( is_page() ) {
			$slug = get_post_field( 'post_name', get_queried_object_id() );
			if ( isset( ab_info_pages()[ $slug ] ) ) {
				$info = locate_template( 'page-info.php' );
				if ( $info ) {
					return $info;
				}
			}
		}
		return $template;
	}
);

// The Abahiriwe Contributors page did not exist before launch: create it once.
add_action(
	'init',
	function () {
		if ( get_option( 'ab_pages_version' ) === '1' ) {
			return;
		}
		if ( ! get_page_by_path( 'contributors' ) ) {
			wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_name'   => 'contributors',
					'post_title'  => 'Abahiriwe Contributors',
				)
			);
		}
		update_option( 'ab_pages_version', '1', true );
	},
	30
);

/** Links usable in the copy as {name}. */
function ab_page_links() {
	$posts_page = (int) get_option( 'page_for_posts' );
	$email      = ab_contact_email();
	return array(
		'{write}'        => esc_url( ab_page_url( 'write' ) ),
		'{stories}'      => esc_url( $posts_page ? get_permalink( $posts_page ) : home_url( '/stories/' ) ),
		'{galleries}'    => esc_url( ab_galleries_url() ),
		'{learn}'        => esc_url( ab_page_url( 'learn' ) ),
		'{awards}'       => esc_url( ab_page_url( 'awards' ) ),
		'{contributors}' => esc_url( ab_page_url( 'contributors' ) ),
		'{editorial}'    => esc_url( ab_page_url( 'editorial-standards' ) ),
		'{privacy}'      => esc_url( ab_page_url( 'privacy' ) ),
		'{advertise}'    => esc_url( ab_page_url( 'advertise' ) ),
		'{about}'        => esc_url( ab_page_url( 'about' ) ),
		'{email}'        => '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>',
		'{ads_email}'    => '<a href="mailto:' . esc_attr( ab_ads_email() ) . '">' . esc_html( ab_ads_email() ) . '</a>',
	);
}

/** Replace {links} in a line of copy. Copy is written by us, so its own <a>/<strong> tags are kept. */
function ab_page_line( $text ) {
	return wp_kses_post( strtr( $text, ab_page_links() ) );
}

/**
 * Copy of one page in the current language.
 *
 * Keys: kicker, title, lead, sections (h, p[], list[], steps[]), soon (bool), cta[] ([label, link, style]).
 */
function ab_page_copy( $slug ) {
	$all = ab_pages_copy();
	if ( ! isset( $all[ $slug ] ) ) {
		return null;
	}
	$lang = ab_lang();
	return isset( $all[ $slug ][ $lang ] ) ? $all[ $slug ][ $lang ] : $all[ $slug ]['en'];
}

/** All page copy. */
function ab_pages_copy() {
	$cta_write_en = array( 'Share a hero story', '{write}', 'cta' );
	$cta_write_rw = array( 'Sangiza inkuru y\'intwari', '{write}', 'cta' );
	$cta_read_en  = array( 'Read the hero stories', '{stories}', 'line' );
	$cta_read_rw  = array( 'Soma inkuru z\'intwari', '{stories}', 'line' );

	return array(

		/* ---------------- About ---------------- */
		'about'               => array(
			'en' => array(
				'kicker'   => 'The Heroes of Service',
				'title'    => 'About Abahiriwe',
				'lead'     => 'Abahiriwe tells the stories of people based in Africa who serve well in what they do, and shows how they do it, so that anyone can learn from them.',
				'sections' => array(
					array(
						'h' => 'Africa\'s role models, in one place',
						'p' => array(
							'Every day, across Africa, someone keeps serving well when most people in the same role would give up: the nurse who stays, the teacher who comes early, the referee who stays fair when no one claps, the builder who brings success back home. Their work changes lives, yet their stories are rarely told.',
							'Abahiriwe finds these people, documents their journey with photos and film, and puts their stories where everyone can find them: by hero, by country and by field of service in our <a href="{galleries}">galleries</a>.',
						),
					),
					array(
						'h' => 'A field school, not an encyclopedia',
						'p' => array(
							'Wikipedia is free knowledge. Abahiriwe is a field school: a place where heroism is learned. Every story shows how the hero does it, step by step, and ends with a lesson anyone can try tomorrow. The lessons are collected in <a href="{learn}">Learn</a>.',
						),
					),
					array(
						'h'    => 'Who is a hero of service?',
						'p'    => array( 'Service is not only hospitality. It is what anyone does with their work, every day, for other people. A hero of service:' ),
						'list' => array(
							'is based in Africa, whatever their nationality;',
							'faces an impossible mission: obstacles stacked so high that most people in the same role would quit or stop caring;',
							'keeps serving well anyway, and the people they serve are better for it.',
						),
					),
					array(
						'h' => 'What we leave out',
						'p' => array(
							'We tell stories of service, not of politics. We do not profile politicians or office-holders, and we leave out anything that starts a political debate. People who made a hero\'s mission hard are never named. Read our <a href="{editorial}">editorial standards</a>.',
						),
					),
					array(
						'h' => 'Written with our readers',
						'p' => array(
							'Like Wikipedia, Abahiriwe grows with its readers. Abahiriwe Contributors tell the stories of heroes they know, and our editors check every story before it is published. <a href="{contributors}">Become a Contributor</a>.',
						),
					),
					array(
						'h' => 'A Teebah Media Village product',
						'p' => array(
							'Abahiriwe is made by Teebah Media Village. Our motto is Create to Transform: we believe a well-told story can change how a young person sees their own future. Abahiriwe is available in English and Kinyarwanda.',
							'Contact us: {email}',
						),
					),
				),
				'cta'      => array( $cta_read_en, $cta_write_en ),
			),
			'rw' => array(
				'kicker'   => 'Intwari za Serivisi',
				'title'    => 'Ibyerekeye Abahiriwe',
				'lead'     => 'Abahiriwe itangaza inkuru z\'abantu bakorera muri Afurika batanga serivisi nziza mu byo bakora, ikerekana uko babigeraho, kugira ngo buri wese abigireho.',
				'sections' => array(
					array(
						'h' => 'Ingero nziza za Afurika, ahantu hamwe',
						'p' => array(
							'Buri munsi, hirya no hino muri Afurika, hari umuntu ukomeza gutanga serivisi nziza aho abandi benshi bakora nk\'ibye bari kurekera: umuforomo udata abarwayi, umwarimu uza kare, umusifuzi ukomeza kuba indakemwa n\'iyo ntawe umukomera amashyi, uwubaka ugarura iwabo ibyo yagezeho. Umurimo wabo uhindura ubuzima, nyamara inkuru zabo ntizikunze kuvugwa.',
							'Abahiriwe ibashakisha, ikandika urugendo rwabo ifashishije amafoto na filime, maze inkuru zabo zigashyirwa aho buri wese azisanga: ku ntwari, ku gihugu no ku rwego rwa serivisi, mu <a href="{galleries}">byumba by\'amafoto</a>.',
						),
					),
					array(
						'h' => 'Ishuri ry\'ubuzima, si inkoranyamagambo',
						'p' => array(
							'Wikipedia ni ubumenyi butangwa ku buntu. Abahiriwe ni ishuri ry\'ubuzima: ahantu umuntu yigira ubutwari. Buri nkuru yerekana uko intwari ibigeraho, intambwe ku yindi, ikarangirana n\'isomo buri wese yagerageza ejo. Amasomo yose ari muri <a href="{learn}">Iga</a>.',
						),
					),
					array(
						'h'    => 'Intwari ya serivisi ni nde?',
						'p'    => array( 'Serivisi si ukwakira abantu gusa. Ni icyo buri wese akora mu kazi ke, buri munsi, ku bw\'abandi. Intwari ya serivisi:' ),
						'list' => array(
							'ikorera muri Afurika, uko ubwenegihugu bwayo bwaba bumeze kose;',
							'ihura n\'ubutumwa busa n\'ubudashoboka: imbogamizi nyinshi zatuma abandi benshi bakora nk\'ibyayo bareka cyangwa bakabicamo;',
							'ikomeza gutanga serivisi nziza, kandi abo ikorera bakabyungukiramo.',
						),
					),
					array(
						'h' => 'Ibyo tudashyiramo',
						'p' => array(
							'Tuvuga inkuru za serivisi, si iza politiki. Ntitwandika ku banyapolitiki cyangwa abayobozi bari mu myanya, kandi twirinda icyakurura impaka za politiki. Abantu bagoye intwari ntibavugwa amazina. Soma <a href="{editorial}">amahame y\'ubwanditsi</a>.',
						),
					),
					array(
						'h' => 'Twandika hamwe n\'abasomyi bacu',
						'p' => array(
							'Nka Wikipedia, Abahiriwe ikura ku bw\'abasomyi bayo. Abatanga inkuru ba Abahiriwe bavuga inkuru z\'intwari bazi, kandi abanditsi bacu basuzuma buri nkuru mbere y\'uko isohoka. <a href="{contributors}">Ba umwe mu batanga inkuru</a>.',
						),
					),
					array(
						'h' => 'Igicuruzwa cya Teebah Media Village',
						'p' => array(
							'Abahiriwe ikorwa na Teebah Media Village. Intego yacu ni Create to Transform (Hanga uhindure): twemera ko inkuru ivuzwe neza ishobora guhindura uko umusore cyangwa inkumi abona ejo hazaza he. Abahiriwe iboneka mu Cyongereza no mu Kinyarwanda.',
							'Twandikire: {email}',
						),
					),
				),
				'cta'      => array( $cta_read_rw, $cta_write_rw ),
			),
		),

		/* ---------------- Editorial standards ---------------- */
		'editorial-standards' => array(
			'en' => array(
				'kicker'   => 'How we work',
				'title'    => 'Editorial standards',
				'lead'     => 'A hero story is only worth learning from if it is true. These are the rules every Abahiriwe story follows, whether our editors write it or a Contributor tells it.',
				'sections' => array(
					array(
						'h'    => 'The bar for a hero story',
						'p'    => array( 'Doing a normal job well is not enough. We publish a story when:' ),
						'list' => array(
							'the hero is based in Africa and serves other people through their work;',
							'the hero faces an impossible mission: strong obstacles stacked against them, the kind that make most people in the same role give up;',
							'the hero keeps serving well anyway, and someone they served can say so.',
						),
					),
					array(
						'h'    => 'Facts and sources',
						'list' => array(
							'Every fact is checked before publication.',
							'Facts link to their source inside the text: notable media, official websites, the hero\'s verified social accounts, or the Contributor\'s own video.',
							'Anything we could not confirm is left out.',
							'Heroes do not need to be famous. When a story is new to the public, we check it with the hero and, where possible, a witness.',
						),
					),
					array(
						'h'    => 'Consent, photos and privacy',
						'list' => array(
							'The hero agrees to the story and the photos before they are published.',
							'Personal details (family, health, money) are shared only with the hero\'s consent.',
							'People who made the mission hard are never named or shown in a way that identifies them.',
						),
					),
					array(
						'h'    => 'No politics',
						'list' => array(
							'We tell stories of service heroes, not of political debate.',
							'We do not profile politicians, office-holders or party figures. Frontline public workers, such as nurses and teachers, are welcome.',
							'Controversies and disputes stay out of hero stories.',
						),
					),
					array(
						'h'    => 'Identity and flags',
						'list' => array(
							'A hero\'s nationality is shown with their flag. Heroes from elsewhere who serve in another African country carry two flags: where they come from and where they serve.',
							'We leave a flag out only if a hero would not want it shown.',
						),
					),
					array(
						'h'    => 'Contributors and credit',
						'list' => array(
							'Stories sent by Contributors are reviewed by an editor before anything is published.',
							'The Contributor is credited on the story as the person who told it.',
							'Editors may shorten, correct or complete a story, and will contact the Contributor about important changes.',
						),
					),
					array(
						'h'    => 'Advertising is kept apart',
						'list' => array(
							'Ads look like ads, are marked "Advertisement", and are never placed inside the text of a story as if they were part of it.',
							'Sponsored content is always labelled. Sponsors cannot buy a place in a story or in the Abahiriwe Heroes Award.',
						),
					),
					array(
						'h' => 'Corrections',
						'p' => array( 'If you see a mistake in a story, write to {email} with the story link and what is wrong. We check every request and correct the story, with a note when the change matters.' ),
					),
				),
				'cta'      => array( $cta_write_en, array( 'Become a Contributor', '{contributors}', 'line' ) ),
			),
			'rw' => array(
				'kicker'   => 'Uko dukora',
				'title'    => 'Amahame y\'ubwanditsi',
				'lead'     => 'Inkuru y\'intwari igira akamaro ari uko ari ukuri. Aya ni amahame buri nkuru ya Abahiriwe ikurikiza, yaba yanditswe n\'abanditsi bacu cyangwa itanzwe n\'umwe mu batanga inkuru.',
				'sections' => array(
					array(
						'h'    => 'Icyo inkuru y\'intwari isabwa',
						'p'    => array( 'Gukora akazi gasanzwe neza ntibihagije. Dusohora inkuru iyo:' ),
						'list' => array(
							'intwari ikorera muri Afurika kandi ikorera abandi binyuze mu kazi kayo;',
							'intwari ihura n\'ubutumwa busa n\'ubudashoboka: imbogamizi zikomeye kandi nyinshi, zatuma abandi benshi bakora nk\'ibyayo bareka;',
							'intwari ikomeza gutanga serivisi nziza, kandi umwe mu bo yakoreye ashobora kubihamya.',
						),
					),
					array(
						'h'    => 'Ukuri n\'aho amakuru aturuka',
						'list' => array(
							'Buri kintu kigenzurwa mbere y\'uko inkuru isohoka.',
							'Amakuru ahuzwa n\'aho yavuye imbere mu nkuru: ibitangazamakuru bizwi, imbuga z\'inzego, konti zemewe z\'intwari, cyangwa videwo y\'uwatanze inkuru.',
							'Icyo tutashoboye kwemeza ntigishyirwamo.',
							'Intwari ntigomba kuba izwi n\'abantu benshi. Iyo inkuru ari nshya, tuyigenzura n\'intwari ubwayo, kandi aho bishoboka n\'umuhamya.',
						),
					),
					array(
						'h'    => 'Uburenganzira, amafoto n\'ibanga',
						'list' => array(
							'Intwari yemera inkuru n\'amafoto mbere y\'uko bisohoka.',
							'Ibijyanye n\'ubuzima bwite (umuryango, ubuzima, amafaranga) bitangazwa gusa intwari ibyemeye.',
							'Abantu bagoye intwari ntibavugwa amazina kandi ntibagaragazwa ku buryo bamenyekana.',
						),
					),
					array(
						'h'    => 'Nta politiki',
						'list' => array(
							'Tuvuga inkuru z\'intwari za serivisi, si impaka za politiki.',
							'Ntitwandika ku banyapolitiki, abayobozi bari mu myanya cyangwa abo mu mashyaka. Abakozi ba Leta bakorera abaturage ku murongo w\'imbere, nk\'abaforomo n\'abarimu, barakirwa.',
							'Amakimbirane n\'impaka ntibishyirwa mu nkuru z\'intwari.',
						),
					),
					array(
						'h'    => 'Ubwenegihugu n\'amabendera',
						'list' => array(
							'Ubwenegihugu bw\'intwari bugaragazwa n\'ibendera ryayo. Intwari ikomoka ahandi ikorera mu kindi gihugu cya Afurika igira amabendera abiri: aho ikomoka n\'aho ikorera.',
							'Ibendera rikurwamo gusa iyo intwari itabyifuza.',
						),
					),
					array(
						'h'    => 'Abatanga inkuru n\'uko bashimirwa',
						'list' => array(
							'Inkuru zitanzwe n\'abasomyi zisuzumwa n\'umwanditsi mbere y\'uko hagira igisohoka.',
							'Uwatanze inkuru yandikwa ku nkuru nk\'uwayivuze.',
							'Abanditsi bashobora kugabanya, gukosora cyangwa kuzuza inkuru, kandi bavugana n\'uwayitanze ku mpinduka zikomeye.',
						),
					),
					array(
						'h'    => 'Kwamamaza bitandukanywa n\'inkuru',
						'list' => array(
							'Kwamamaza bigaragara nko kwamamaza, byanditseho "Kwamamaza", kandi ntibishyirwa mu nyandiko y\'inkuru nk\'aho ari igice cyayo.',
							'Ibyamamajwe n\'abaterankunga bihora byanditseho. Nta muterankunga ugura umwanya mu nkuru cyangwa mu Gihembo cy\'Intwari z\'Abahiriwe.',
						),
					),
					array(
						'h' => 'Gukosora',
						'p' => array( 'Nubona ikosa mu nkuru, andikira {email} wohereze umurongo w\'inkuru n\'icyo kitari cyo. Dusuzuma buri busabe tugakosora inkuru, tukongeraho icyitonderwa iyo impinduka ikomeye.' ),
					),
				),
				'cta'      => array( $cta_write_rw, array( 'Ba umwe mu batanga inkuru', '{contributors}', 'line' ) ),
			),
		),

		/* ---------------- Privacy ---------------- */
		'privacy'             => array(
			'en' => array(
				'kicker'   => 'Your data',
				'title'    => 'Privacy',
				'lead'     => 'This page explains what Abahiriwe collects, why, and how you can see, correct or delete it. Abahiriwe is run by Teebah Media Village.',
				'sections' => array(
					array(
						'h'    => 'What we collect',
						'list' => array(
							'<strong>When you share a hero story:</strong> your name, your WhatsApp number or email, the story and the photos you send.',
							'<strong>When you create an account:</strong> your name, email address and password (stored encrypted), and the stories you write.',
							'<strong>When you comment:</strong> your name, email and comment.',
							'<strong>When you subscribe to our newsletter:</strong> your email address and the edition you chose.',
							'<strong>When you visit:</strong> basic technical data that every website receives, such as your browser type and IP address, used to keep the site fast and safe.',
						),
					),
					array(
						'h'    => 'Why we use it',
						'list' => array(
							'To review and publish stories, and to contact you about the story you sent.',
							'To credit you as the person who told a story.',
							'To send you our newsletter, if you subscribed. You can unsubscribe from any email.',
							'To understand which stories readers value, so we can tell more of them.',
							'To protect the site from spam and abuse.',
						),
					),
					array(
						'h'    => 'What we never do',
						'list' => array(
							'We never sell your personal data.',
							'We never publish your phone number or email.',
							'We never publish a hero\'s personal details without the hero\'s consent.',
						),
					),
					array(
						'h'    => 'Cookies and your browser',
						'list' => array(
							'We remember your language choice (English or Kinyarwanda) in a small cookie.',
							'The story form keeps your answers on your own phone until you send them, so nothing is lost if the connection drops.',
							'When we show advertising from partners such as Google, they may use cookies to measure and choose ads. Their own privacy policies apply.',
						),
					),
					array(
						'h' => 'Your rights',
						'p' => array( 'You can ask to see the personal data we hold about you, to correct it, or to delete it and your account. Write to {email}. We answer within 30 days. We follow Rwanda\'s law on the protection of personal data and privacy.' ),
					),
					array(
						'h' => 'Changes',
						'p' => array( 'If we change how we use personal data, we will update this page. Last updated: December 2026.' ),
					),
				),
				'cta'      => array(),
			),
			'rw' => array(
				'kicker'   => 'Amakuru yawe',
				'title'    => 'Ibanga',
				'lead'     => 'Uru rupapuro rusobanura amakuru Abahiriwe yakira, impamvu, n\'uko ushobora kuyabona, kuyakosora cyangwa kuyasiba. Abahiriwe icungwa na Teebah Media Village.',
				'sections' => array(
					array(
						'h'    => 'Amakuru twakira',
						'list' => array(
							'<strong>Iyo usangije inkuru y\'intwari:</strong> izina ryawe, nimero ya WhatsApp cyangwa imeyili, inkuru n\'amafoto wohereje.',
							'<strong>Iyo ufunguye konti:</strong> izina ryawe, imeyili n\'ijambo ry\'ibanga (ribikwa mu ibanga), n\'inkuru wanditse.',
							'<strong>Iyo utanze igitekerezo:</strong> izina ryawe, imeyili n\'igitekerezo.',
							'<strong>Iyo wiyandikishije ku kinyamakuru cyacu:</strong> imeyili yawe n\'inyandiko wahisemo.',
							'<strong>Iyo usuye urubuga:</strong> amakuru y\'ibanze buri rubuga rwakira, nk\'ubwoko bwa mushakisha na aderesi ya IP, akoreshwa mu gutuma urubuga rwihuta kandi rutekanye.',
						),
					),
					array(
						'h'    => 'Impamvu tuyakoresha',
						'list' => array(
							'Gusuzuma no gusohora inkuru, no kukuvugisha ku nkuru wohereje.',
							'Kukwandika nk\'uwavuze inkuru.',
							'Kukoherereza ikinyamakuru cyacu, niba wariyandikishije. Ushobora kwikuramo uhereye kuri imeyili iyo ari yo yose.',
							'Kumenya inkuru abasomyi bakunda, kugira ngo tuvuge nyinshi nk\'izo.',
							'Kurinda urubuga ubutumwa butifuzwa n\'ihohoterwa.',
						),
					),
					array(
						'h'    => 'Ibyo tudakora na rimwe',
						'list' => array(
							'Ntitugurisha amakuru yawe bwite.',
							'Ntidutangaza nimero ya telefoni yawe cyangwa imeyili yawe.',
							'Ntidutangaza ibijyanye n\'ubuzima bwite bw\'intwari itabyemeye.',
						),
					),
					array(
						'h'    => 'Cookies na mushakisha yawe',
						'list' => array(
							'Twibuka ururimi wahisemo (Icyongereza cyangwa Ikinyarwanda) muri cookie nto.',
							'Ifishi y\'inkuru ibika ibisubizo byawe kuri telefoni yawe kugeza ubyohereje, kugira ngo ntibitakare iyo interineti icitse.',
							'Iyo twerekana kwamamaza kw\'abafatanyabikorwa nka Google, bashobora gukoresha cookies mu gupima no guhitamo ibyamamazwa. Amabwiriza yabo y\'ibanga arakurikizwa.',
						),
					),
					array(
						'h' => 'Uburenganzira bwawe',
						'p' => array( 'Ushobora gusaba kubona amakuru yawe bwite tubitse, kuyakosora, cyangwa kuyasiba hamwe na konti yawe. Andikira {email}. Dusubiza mu minsi 30. Twubahiriza itegeko ry\'u Rwanda ryerekeye kurengera amakuru bwite n\'ubuzima bwite.' ),
					),
					array(
						'h' => 'Impinduka',
						'p' => array( 'Nituhindura uko dukoresha amakuru bwite, tuzavugurura uru rupapuro. Byavuguruwe bwa nyuma: Ukuboza 2026.' ),
					),
				),
				'cta'      => array(),
			),
		),

		/* ---------------- Advertise ---------------- */
		'advertise'           => array(
			'en' => array(
				'kicker'   => 'Partners',
				'title'    => 'Advertise with us',
				'lead'     => 'Abahiriwe readers come for stories of people who serve well. Put your brand in front of an audience that cares about quality, in English and Kinyarwanda.',
				'sections' => array(
					array(
						'h'    => 'Who reads Abahiriwe',
						'list' => array(
							'Young people looking for role models and practical lessons.',
							'Professionals in healthcare, education, sport, media, hospitality and business who want to serve better.',
							'Families and communities sharing stories of people they are proud of, in Rwanda and across Africa.',
						),
					),
					array(
						'h'    => 'Banner advertising',
						'p'    => array( 'Plain advertiser banners at standard sizes, so your ad looks like your brand, not like our pages:' ),
						'list' => array(
							'<strong>Top leaderboard</strong>, 728×90, above the header on every page (320×100 on phones).',
							'<strong>Sidebar</strong>, 300×250 image or muted video, beside every story and on the homepage.',
							'<strong>In-story banner</strong>, 728×90, between the parts of a story, clearly marked "Advertisement" (300×250 on phones).',
						),
					),
					array(
						'h'    => 'Sponsorship',
						'list' => array(
							'<strong>Sponsor a field of service</strong>, such as Healthcare, Education or Sport: your brand on that topic\'s page and gallery.',
							'<strong>Sponsor the Abahiriwe Heroes Award</strong>, the yearly award for the best story, its Contributor and its hero.',
							'<strong>Sponsored stories</strong>, always labelled "Sponsored" and held to our <a href="{editorial}">editorial standards</a>.',
						),
					),
					array(
						'h'    => 'Our rules',
						'list' => array(
							'Ads are always marked "Advertisement".',
							'Sponsors cannot buy a place in a hero story or influence the Award.',
							'We do not accept political advertising.',
						),
					),
					array(
						'h' => 'Talk to us',
						'p' => array( 'For rates and available dates, write to {ads_email} with your brand, the format you are interested in and your campaign dates.' ),
					),
				),
				'cta'      => array( array( 'Email us', 'mailto-ads', 'cta' ) ),
			),
			'rw' => array(
				'kicker'   => 'Abafatanyabikorwa',
				'title'    => 'Kwamamaza kuri Abahiriwe',
				'lead'     => 'Abasomyi ba Abahiriwe baza gusoma inkuru z\'abantu batanga serivisi nziza. Geza ikirango cyawe ku bantu bita ku bwiza, mu Cyongereza no mu Kinyarwanda.',
				'sections' => array(
					array(
						'h'    => 'Abasoma Abahiriwe',
						'list' => array(
							'Urubyiruko rushakisha ingero nziza n\'amasomo afatika.',
							'Abakora mu buvuzi, uburezi, imikino, itangazamakuru, kwakira abantu n\'ubucuruzi bashaka gutanga serivisi nziza kurushaho.',
							'Imiryango n\'abaturage basangiza inkuru z\'abantu babateye ishema, mu Rwanda no muri Afurika yose.',
						),
					),
					array(
						'h'    => 'Kwamamaza ukoresheje ibyapa',
						'p'    => array( 'Ibyapa by\'abamamaza bisanzwe, ku ngano zizwi, kugira ngo kwamamaza kwawe kugaragare nk\'ikirango cyawe, atari nk\'impapuro zacu:' ),
						'list' => array(
							'<strong>Hejuru y\'urupapuro</strong>, 728×90, hejuru y\'umutwe w\'urubuga ku rupapuro rwose (320×100 kuri telefoni).',
							'<strong>Ku ruhande</strong>, 300×250, ifoto cyangwa videwo icecetse, iruhande rwa buri nkuru no ku rupapuro rw\'itangiriro.',
							'<strong>Mu nkuru</strong>, 728×90, hagati y\'ibice by\'inkuru, byanditseho "Kwamamaza" (300×250 kuri telefoni).',
						),
					),
					array(
						'h'    => 'Ubuterankunga',
						'list' => array(
							'<strong>Tera inkunga urwego rwa serivisi</strong>, nk\'Ubuvuzi, Uburezi cyangwa Imikino: ikirango cyawe ku rupapuro n\'icyumba cy\'amafoto by\'urwo rwego.',
							'<strong>Tera inkunga Igihembo cy\'Intwari z\'Abahiriwe</strong>, igihembo cya buri mwaka gihabwa inkuru nziza, uwayitanze n\'intwari yayo.',
							'<strong>Inkuru z\'abaterankunga</strong>, zihora zanditseho "Byatewe inkunga" kandi zikurikiza <a href="{editorial}">amahame y\'ubwanditsi</a>.',
						),
					),
					array(
						'h'    => 'Amategeko yacu',
						'list' => array(
							'Kwamamaza guhora kwanditseho "Kwamamaza".',
							'Nta muterankunga ugura umwanya mu nkuru y\'intwari cyangwa ngo agire uruhare ku Gihembo.',
							'Ntitwemera kwamamaza kwa politiki.',
						),
					),
					array(
						'h' => 'Tuvugane',
						'p' => array( 'Ku biciro n\'amatariki ahari, andikira {ads_email} uvuge ikirango cyawe, uburyo ushaka n\'amatariki y\'ubukangurambaga bwawe.' ),
					),
				),
				'cta'      => array( array( 'Twandikire', 'mailto-ads', 'cta' ) ),
			),
		),

		/* ---------------- Contributors ---------------- */
		'contributors'        => array(
			'en' => array(
				'kicker'   => 'Take part',
				'title'    => 'Abahiriwe Contributors',
				'lead'     => 'You know a hero. Abahiriwe Contributors are readers who tell the stories of people who serve well around them, so the rest of Africa can learn from them.',
				'sections' => array(
					array(
						'h'     => 'How it works',
						'steps' => array(
							'<strong>Find a hero.</strong> Someone based in Africa who keeps serving well when most people in the same role would give up.',
							'<strong>Ask their permission.</strong> The hero must agree to the story and the photos.',
							'<strong>Tell the story.</strong> Use our <a href="{write}">story form</a>: four short steps, in English or Kinyarwanda, with at least one photo. A YouTube film link is welcome.',
							'<strong>An editor checks it with you.</strong> We check the facts and may contact you or the hero before publishing.',
							'<strong>It is published with your name.</strong> The story carries your name as the person who told it, and joins the hero\'s gallery.',
						),
					),
					array(
						'h'    => 'What makes a strong story',
						'list' => array(
							'An impossible mission: show every obstacle the hero faces, without naming anyone who made it hard.',
							'The people they serve: what changed for them, ideally in their own words.',
							'The method: how the hero does it, step by step, so readers can copy it.',
							'One lesson anyone can try tomorrow.',
							'Clear photos of the hero at work.',
						),
					),
					array(
						'h'    => 'The rules',
						'list' => array(
							'Tell only what is true and what you can show.',
							'No politicians or office-holders, and no political debate.',
							'Never name or show the people who made the hero\'s work hard.',
							'Read the full <a href="{editorial}">editorial standards</a>.',
						),
					),
					array(
						'h'    => 'What you get',
						'list' => array(
							'Your name on every story you tell.',
							'Your stories gathered in the hero\'s gallery, by country and by field of service.',
							'A chance to be honoured in the <a href="{awards}">Abahiriwe Heroes Award</a>: the best story of the year honours its hero and the Contributor who told it.',
						),
					),
				),
				'cta'      => array( array( 'Share a hero story', '{write}', 'cta' ), array( 'Read our editorial standards', '{editorial}', 'line' ) ),
			),
			'rw' => array(
				'kicker'   => 'Gira uruhare',
				'title'    => 'Abatanga inkuru ba Abahiriwe',
				'lead'     => 'Uzi intwari. Abatanga inkuru ba Abahiriwe ni abasomyi bavuga inkuru z\'abantu batanga serivisi nziza aho batuye, kugira ngo Afurika yose ibigireho.',
				'sections' => array(
					array(
						'h'     => 'Uko bikorwa',
						'steps' => array(
							'<strong>Shaka intwari.</strong> Umuntu ukorera muri Afurika ukomeza gutanga serivisi nziza aho abandi benshi bakora nk\'ibye bari kureka.',
							'<strong>Saba uburenganzira.</strong> Intwari igomba kwemera inkuru n\'amafoto.',
							'<strong>Vuga inkuru.</strong> Koresha <a href="{write}">ifishi y\'inkuru</a>: intambwe enye ngufi, mu Cyongereza cyangwa mu Kinyarwanda, n\'ifoto nibura imwe. Umurongo wa filime kuri YouTube urakirwa.',
							'<strong>Umwanditsi ayigenzura nawe.</strong> Tugenzura ukuri, kandi dushobora kukuvugisha cyangwa kuvugisha intwari mbere yo gusohora.',
							'<strong>Isohoka yanditseho izina ryawe.</strong> Inkuru yandikwaho izina ryawe nk\'uwayivuze, ikajya mu cyumba cy\'amafoto cy\'intwari.',
						),
					),
					array(
						'h'    => 'Ibituma inkuru ikomera',
						'list' => array(
							'Ubutumwa busa n\'ubudashoboka: erekana imbogamizi zose intwari ihura nazo, utavuze izina ry\'uwayigoye.',
							'Abo ikorera: icyahindutse kuri bo, byaba byiza mu magambo yabo.',
							'Uburyo: uko intwari ibigeraho, intambwe ku yindi, kugira ngo abasomyi babyigane.',
							'Isomo rimwe buri wese yagerageza ejo.',
							'Amafoto agaragara neza y\'intwari iri mu kazi.',
						),
					),
					array(
						'h'    => 'Amategeko',
						'list' => array(
							'Vuga ukuri gusa n\'ibyo ushobora kwerekana.',
							'Nta banyapolitiki cyangwa abayobozi bari mu myanya, kandi nta mpaka za politiki.',
							'Ntuvuge izina cyangwa ngo werekane abagoye intwari mu kazi.',
							'Soma <a href="{editorial}">amahame y\'ubwanditsi</a> yose.',
						),
					),
					array(
						'h'    => 'Icyo ubikuramo',
						'list' => array(
							'Izina ryawe kuri buri nkuru uvuze.',
							'Inkuru zawe mu cyumba cy\'amafoto cy\'intwari, ku gihugu no ku rwego rwa serivisi.',
							'Amahirwe yo gushimirwa mu <a href="{awards}">Gihembo cy\'Intwari z\'Abahiriwe</a>: inkuru nziza y\'umwaka ishimira intwari yayo n\'uwayivuze.',
						),
					),
				),
				'cta'      => array( array( 'Sangiza inkuru y\'intwari', '{write}', 'cta' ), array( 'Soma amahame y\'ubwanditsi', '{editorial}', 'line' ) ),
			),
		),

		/* ---------------- Learn ---------------- */
		'learn'               => array(
			'en' => array(
				'kicker'   => 'The field school',
				'title'    => 'Learn from the heroes',
				'lead'     => 'Every hero story shows how the hero does it and ends with one lesson anyone can try. Here are all the lessons in one place. Read one, try it tomorrow.',
				'sections' => array(),
				'cta'      => array( $cta_read_en, $cta_write_en ),
			),
			'rw' => array(
				'kicker'   => 'Ishuri ry\'ubuzima',
				'title'    => 'Igira ku ntwari',
				'lead'     => 'Buri nkuru y\'intwari yerekana uko ibigeraho kandi ikarangirana n\'isomo rimwe buri wese yagerageza. Amasomo yose ari hano. Soma rimwe, urigerageze ejo.',
				'sections' => array(),
				'cta'      => array( $cta_read_rw, $cta_write_rw ),
			),
		),

		/* ---------------- Community ---------------- */
		'community'           => array(
			'en' => array(
				'kicker'   => 'Coming soon',
				'title'    => 'Community',
				'lead'     => 'The Abahiriwe Community will bring together people who serve, the people they serve, and the Contributors who tell their stories.',
				'soon'     => true,
				'sections' => array(
					array(
						'h'    => 'What is coming',
						'list' => array(
							'<strong>Groups by field of service</strong>: nurses, teachers, referees and coaches, hospitality teams, journalists, entrepreneurs, sharing what works.',
							'<strong>A Contributors circle</strong> for people who tell hero stories.',
							'<strong>Your voice</strong> in choosing the heroes of the year for the Abahiriwe Heroes Award.',
						),
					),
					array(
						'h'    => 'What you can do today',
						'list' => array(
							'Read a story and leave a message for the hero at the bottom of the page.',
							'Share a story on WhatsApp or Facebook with the share buttons on every story.',
							'Tell us about a hero you know with our <a href="{write}">story form</a>.',
							'Explore heroes by country and field of service in the <a href="{galleries}">galleries</a>.',
						),
					),
				),
				'cta'      => array( $cta_write_en, array( 'Explore the galleries', '{galleries}', 'line' ) ),
			),
			'rw' => array(
				'kicker'   => 'Biraje vuba',
				'title'    => 'Umuryango',
				'lead'     => 'Umuryango wa Abahiriwe uzahuza abatanga serivisi, abo bakorera, n\'abatanga inkuru zabo.',
				'soon'     => true,
				'sections' => array(
					array(
						'h'    => 'Ibiri kuza',
						'list' => array(
							'<strong>Amatsinda ku nzego za serivisi</strong>: abaforomo, abarimu, abasifuzi n\'abatoza, abakira abantu, abanyamakuru, ba rwiyemezamirimo, basangira ibikora.',
							'<strong>Itsinda ry\'abatanga inkuru</strong> ku bavuga inkuru z\'intwari.',
							'<strong>Ijwi ryawe</strong> mu guhitamo intwari z\'umwaka mu Gihembo cy\'Intwari z\'Abahiriwe.',
						),
					),
					array(
						'h'    => 'Ibyo wakora uyu munsi',
						'list' => array(
							'Soma inkuru usigire intwari ubutumwa hasi ku rupapuro.',
							'Sangiza inkuru kuri WhatsApp cyangwa Facebook ukoresheje utubuto two gusangiza turi kuri buri nkuru.',
							'Tubwire intwari uzi ukoresheje <a href="{write}">ifishi y\'inkuru</a>.',
							'Reba intwari ku gihugu no ku rwego rwa serivisi mu <a href="{galleries}">byumba by\'amafoto</a>.',
						),
					),
				),
				'cta'      => array( $cta_write_rw, array( 'Reba ibyumba by\'amafoto', '{galleries}', 'line' ) ),
			),
		),

		/* ---------------- Map ---------------- */
		'map'                 => array(
			'en' => array(
				'kicker'   => 'Coming soon',
				'title'    => 'The Abahiriwe Map',
				'lead'     => 'Soon you will find heroes of service on a map of Africa: where they serve, what they do, and how to reach their service.',
				'soon'     => true,
				'sections' => array(
					array(
						'h' => 'Heroes near you',
						'p' => array( 'The map will place every hero where they serve, country by country and town by town, so you can find a great nurse, teacher, coach or business near you, and so travellers can find the people who make a place work.' ),
					),
					array(
						'h' => 'Put a hero on the map',
						'p' => array( 'The map grows with every story. If you know someone who serves well in your town, <a href="{write}">tell us their story</a> and they will be among the first on the map.' ),
					),
				),
				'cta'      => array( $cta_write_en, array( 'Explore the galleries', '{galleries}', 'line' ) ),
			),
			'rw' => array(
				'kicker'   => 'Biraje vuba',
				'title'    => 'Ikarita ya Abahiriwe',
				'lead'     => 'Vuba aha uzabona intwari za serivisi ku ikarita ya Afurika: aho zikorera, icyo zikora, n\'uko wagera kuri serivisi zabo.',
				'soon'     => true,
				'sections' => array(
					array(
						'h' => 'Intwari zikuri hafi',
						'p' => array( 'Ikarita izashyira buri ntwari aho ikorera, igihugu ku kindi n\'umujyi ku wundi, kugira ngo ubone umuforomo, umwarimu, umutoza cyangwa ubucuruzi bwiza bukuri hafi, kandi abagenzi babone abantu batuma ahantu hagenda neza.' ),
					),
					array(
						'h' => 'Shyira intwari ku ikarita',
						'p' => array( 'Ikarita ikura uko inkuru ziyongera. Niba uzi umuntu utanga serivisi nziza iwanyu, <a href="{write}">tubwire inkuru ye</a>, azaba mu ba mbere bari ku ikarita.' ),
					),
				),
				'cta'      => array( $cta_write_rw, array( 'Reba ibyumba by\'amafoto', '{galleries}', 'line' ) ),
			),
		),

		/* ---------------- Awards ---------------- */
		'awards'              => array(
			'en' => array(
				'kicker'   => 'Every year',
				'title'    => 'Abahiriwe Heroes Award',
				'lead'     => 'One story wins. Three people are honoured. Each year readers choose their favourite hero story, and the story, the Contributor who told it and the hero in it receive the award together.',
				'sections' => array(
					array(
						'h'     => 'How it works',
						'steps' => array(
							'<strong>Stories are published.</strong> Every hero story published on Abahiriwe during the year can take part.',
							'<strong>Nominations open.</strong> Readers and Contributors nominate the stories that moved them most.',
							'<strong>Readers vote.</strong> The finalists are put to a public vote on Abahiriwe.',
							'<strong>Three are honoured.</strong> The winning story, its Contributor and its hero are announced and celebrated together.',
						),
					),
					array(
						'h' => 'Dates',
						'p' => array( 'Nomination and voting dates for the first Abahiriwe Heroes Award will be announced on this page. Until then, the best way to take part is to read, share and <a href="{write}">tell the story of a hero you know</a>.' ),
					),
					array(
						'h' => 'Partners',
						'p' => array( 'Organisations that want to support the Award can <a href="{advertise}">contact us</a>. Sponsors never influence the result.' ),
					),
				),
				'cta'      => array( $cta_write_en, $cta_read_en ),
			),
			'rw' => array(
				'kicker'   => 'Buri mwaka',
				'title'    => 'Igihembo cy\'Intwari z\'Abahiriwe',
				'lead'     => 'Inkuru imwe iratsinda. Abantu batatu barashimirwa. Buri mwaka abasomyi bahitamo inkuru y\'intwari bakunze kurusha izindi, maze inkuru, uwayitanze n\'intwari iyirimo bagahabwa igihembo hamwe.',
				'sections' => array(
					array(
						'h'     => 'Uko bikorwa',
						'steps' => array(
							'<strong>Inkuru zirasohoka.</strong> Buri nkuru y\'intwari isohotse kuri Abahiriwe mu mwaka ishobora kwitabira.',
							'<strong>Gutanga abakandida.</strong> Abasomyi n\'abatanga inkuru batanga inkuru zabakoze ku mutima kurusha izindi.',
							'<strong>Abasomyi baratora.</strong> Inkuru zageze ku musozo zitorwa n\'abantu bose kuri Abahiriwe.',
							'<strong>Batatu barashimirwa.</strong> Inkuru yatsinze, uwayitanze n\'intwari yayo batangazwa kandi bagashimirwa hamwe.',
						),
					),
					array(
						'h' => 'Amatariki',
						'p' => array( 'Amatariki yo gutanga abakandida no gutora ku Gihembo cya mbere cy\'Intwari z\'Abahiriwe azatangarizwa kuri uru rupapuro. Kugeza icyo gihe, uburyo bwiza bwo kwitabira ni ugusoma, gusangiza no <a href="{write}">kuvuga inkuru y\'intwari uzi</a>.' ),
					),
					array(
						'h' => 'Abafatanyabikorwa',
						'p' => array( 'Ibigo bishaka gutera inkunga Igihembo <a href="{advertise}">byatwandikira</a>. Abaterankunga ntibagira uruhare ku byavuyemo.' ),
					),
				),
				'cta'      => array( $cta_write_rw, $cta_read_rw ),
			),
		),
	);
}

/* ---------- Learn: the lessons, taken from the stories themselves ---------- */

/** First paragraph text of an HTML chunk. */
function ab_first_paragraph( $html ) {
	if ( preg_match_all( '/<p\b[^>]*>(.*?)<\/p>/is', $html, $m ) ) {
		foreach ( $m[1] as $p ) {
			$t = trim( wp_strip_all_tags( $p ) );
			if ( '' !== $t ) {
				return $t;
			}
		}
	}
	return trim( wp_strip_all_tags( $html ) );
}

/** First sentence of a text. */
function ab_first_sentence( $text ) {
	$text = trim( preg_replace( '/\s+/', ' ', $text ) );
	// A one-word lead-in such as "Music." joins the sentence after it: "Music: Gael brought...".
	if ( preg_match( '/^([^.!?]{1,24})[.!?]\s+(.+)$/u', $text, $m ) ) {
		return $m[1] . ': ' . ab_first_sentence( $m[2] );
	}
	if ( preg_match( '/^(.{20,220}?[.!?])(\s|$)/u', $text, $m ) ) {
		return $m[1];
	}
	return wp_trim_words( $text, 24 );
}

/**
 * One lesson per published story: the lesson, up to three "how they do it" steps, and links.
 *
 * @return array<int, array{post:WP_Post, lesson:string, steps:string[], how:string, lesson_id:string}>
 */
function ab_learn_items() {
	$items = array();
	$posts = get_posts(
		array(
			'numberposts'      => 60,
			'suppress_filters' => false,
		)
	);
	foreach ( $posts as $p ) {
		$parts = ab_story_parts( apply_filters( 'the_content', $p->post_content ) );
		$item  = array(
			'post'      => $p,
			'lesson'    => '',
			'steps'     => array(),
			'how'       => '',
			'lesson_id' => '',
		);
		foreach ( $parts['parts'] as $part ) {
			if ( 'lesson' === $part['kind'] && '' === $item['lesson'] ) {
				$item['lesson']    = wp_trim_words( ab_first_paragraph( $part['body'] ), 60 );
				$item['lesson_id'] = $part['id'];
			} elseif ( preg_match( '/^(how|uko)\b/i', $part['title'] ) && ! $item['steps'] ) {
				$item['how'] = $part['id'];
				if ( preg_match_all( '/<(p|li)\b[^>]*>(.*?)<\/\1>/is', $part['body'], $m ) ) {
					foreach ( $m[2] as $para ) {
						$t = trim( wp_strip_all_tags( $para ) );
						if ( '' !== $t ) {
							$item['steps'][] = ab_first_sentence( $t );
						}
						if ( count( $item['steps'] ) >= 3 ) {
							break;
						}
					}
				}
			}
		}
		if ( '' !== $item['lesson'] ) {
			$items[] = $item;
		}
	}
	return $items;
}
