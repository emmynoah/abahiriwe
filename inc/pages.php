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
				'lead'     => 'Abahiriwe tells the stories of people anywhere in the world who have mastered what they do and serve others with it, and shows how they do it, so that anyone can learn from them.',
				'sections' => array(
					array(
						'h' => 'The world\'s role models, in one place',
						'p' => array(
							'Every day, somewhere in the world, someone keeps serving well when most people in the same role would give up: the nurse who stays, the teacher who comes early, the referee who stays fair when no one claps, the builder who brings success back home. Their work changes lives, yet their stories are rarely told.',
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
							'can come from any country and serve anywhere in the world;',
							'has mastered what they do through years of dedication;',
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
				'lead'     => 'Abahiriwe itangaza inkuru z\'abantu bo hirya no hino ku isi bageze ku buhanga buhanitse mu byo bakora kandi bakabukoresha bakorera abandi, ikerekana uko babigeraho, kugira ngo buri wese abigireho.',
				'sections' => array(
					array(
						'h' => 'Ingero nziza zo ku isi yose, ahantu hamwe',
						'p' => array(
							'Buri munsi, hirya no hino ku isi, hari umuntu ukomeza gutanga serivisi nziza aho abandi benshi bakora nk\'ibye bari kurekera: umuforomo udata abarwayi, umwarimu uza kare, umusifuzi ukomeza kuba indakemwa n\'iyo ntawe umukomera amashyi, uwubaka ugarura iwabo ibyo yagezeho. Umurimo wabo uhindura ubuzima, nyamara inkuru zabo ntizikunze kuvugwa.',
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
							'ishobora gukomoka mu gihugu icyo ari cyo cyose no gukorera aho ari ho hose ku isi;',
							'yageze ku buhanga buhanitse mu byo ikora kubera imyaka myinshi y\'umurava;',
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
				'title'    => 'Abahiriwe Editorial Standards',
				'lead'     => '<strong>Our commitment:</strong> Document service truthfully. Tell stories compellingly. Preserve contributions for generations.',
				'sections' => array(
					array(
						'h' => '',
						'p' => array(
							'Abahiriwe is a gallery and documentation platform celebrating people whose work makes a meaningful difference in the lives of others, anywhere in the world.',
							'We publish evergreen stories about people, their work, achievements, challenges, initiatives and ideas. Our aim is not simply to tell readers that someone is a hero, but to show what they do, how they do it, what they overcome and what others can learn from their example.',
							'These standards apply to every publication, whether written by our editorial team or submitted by a Contributor.',
						),
					),
					array(
						'h'     => '1. What makes someone a hero of service?',
						'p'     => array(
							'Being employed, holding a professional title or performing an ordinary job is not, by itself, enough to qualify someone for a hero story.',
							'We look for people whose service demonstrates meaningful commitment, excellence, courage, initiative, perseverance or an exceptional contribution to others. A compelling hero story should demonstrate:',
						),
						'list'  => array(
							'<strong>Meaningful service:</strong> The person uses their work, skills, knowledge or resources to serve others or address a real need.',
							'<strong>Character and commitment:</strong> Their actions demonstrate values and qualities worth learning from.',
							'<strong>Challenges and obstacles:</strong> The story explores the difficulties they face and how they respond to them.',
							'<strong>Demonstrable contribution:</strong> There is credible evidence that their work has made a difference.',
							'<strong>A lesson worth sharing:</strong> Readers can learn something from their experiences and apply it in their own lives or communities.',
						),
						'after' => array( 'Heroes do not have to be famous, wealthy or influential. Their contribution, not their public recognition, is what matters.' ),
					),
					array(
						'h'     => '2. Stories should outlive the moment',
						'p'     => array( 'Abahiriwe is not a breaking-news publication. We focus on feature stories, evergreen content and meaningful documentation. We publish stories that remain relevant beyond the day they are published. Our editorial formats include:' ),
						'list'  => array(
							'<strong>The Hero\'s Journey:</strong> A seven-part narrative exploring the hero, their calling, obstacles, breaking point, approach, witnesses and lessons.',
							'<strong>Profiles and Biographies:</strong> Documenting who someone is, their background, career, character and contribution.',
							'<strong>Achievements and Milestones:</strong> Exploring significant accomplishments and the work behind them.',
							'<strong>Initiatives and Enterprises:</strong> Documenting businesses, projects and solutions addressing real problems.',
							'<strong>Ideas and Lessons:</strong> Exploring useful ideas, principles and approaches that others can understand and apply.',
							'<strong>Photo Stories and Films:</strong> Using visual storytelling to document people, their work, communities and contributions.',
						),
						'after' => array( 'Events and important developments can also be documented when they reveal a significant achievement, turning point or contribution. We avoid publishing event coverage that has no enduring value.' ),
					),
					array(
						'h'     => '3. Show, don\'t just tell',
						'p'     => array( 'We believe a compelling story demonstrates heroism rather than simply describing it. We encourage Contributors and Editors to use:' ),
						'list'  => array(
							'Real examples and demonstrations of the person\'s work.',
							'First-hand experiences and testimonies.',
							'Interviews and direct quotations.',
							'Evidence of achievements and community impact.',
							'Photographs, films and relevant visual documentation.',
							'Specific experiences that reveal the person\'s character and approach.',
						),
						'after' => array(
							'Avoid exaggerated praise, unsupported superlatives and generic descriptions. Instead of simply saying someone is hardworking, show what they do, the challenges they face and the results of their efforts.',
							'Every story should leave readers with a clearer understanding of the person\'s service and something meaningful to learn.',
						),
					),
					array(
						'h'     => '4. Facts, verification and sources',
						'p'     => array( 'Credibility is essential. Every material factual claim must be checked before publication. Acceptable sources include:' ),
						'list'  => array(
							'Reputable media publications.',
							'Official websites, documents and institutional records.',
							'The hero\'s verified social media accounts and direct statements.',
							'First-hand interviews and testimony.',
							'Contributor-produced videos and original documentation.',
							'Independent witnesses and other credible sources.',
						),
						'after' => array(
							'Important claims should link to their supporting sources within the article or in accompanying source notes.',
							'Where a story is new to the public, Editors should seek direct information from the hero and, where possible, independent witnesses.',
							'Anything that cannot be reasonably verified must be omitted or clearly identified as unconfirmed.',
							'When a claim could seriously affect someone\'s reputation, the relevant person should be given a reasonable opportunity to respond.',
						),
					),
					array(
						'h'     => '5. Hero profiles and updating information',
						'p'     => array(
							'Every documented hero can have a permanent profile on Abahiriwe. The profile is different from an individual article. It provides a central record of the person\'s identity, biography, career, achievements, works and published stories.',
							'Profiles may be updated as new, verifiable information becomes available. For example, Editors may document:',
						),
						'list'  => array(
							'New achievements and career milestones.',
							'New businesses, projects or initiatives.',
							'Major life and professional developments.',
							'Additional contributions and recognitions.',
							'Corrections to previously published information.',
						),
						'after' => array( 'Profile updates must be reviewed and supported by credible information. The aim is to build a reliable record of people\'s contributions over time.' ),
					),
					array(
						'h'     => '6. Consent, dignity and privacy',
						'p'     => array( 'Every person deserves to be represented accurately and respectfully.' ),
						'list'  => array(
							'We seek the hero\'s participation and consent when documenting their personal experiences.',
							'Private details about family, health, finances and personal circumstances are published only with informed consent and when relevant to the story.',
							'Photographs and recordings supplied by other people require appropriate permission or a valid licence.',
							'We avoid exposing people to unnecessary harm, humiliation or harassment.',
							'Individuals involved in conflicts or allegations are not identified without verification and a clear editorial justification.',
						),
						'after' => array( 'Our objective is to celebrate meaningful service without compromising human dignity.' ),
					),
					array(
						'h'     => '7. Photography, films and copyright',
						'p'     => array( 'Images and films are important parts of Abahiriwe\'s storytelling. Every visual asset must have a legitimate source and appropriate usage rights. We accept:' ),
						'list'  => array(
							'Original photographs and films produced by Contributors.',
							'Images supplied with permission from the copyright holder.',
							'Properly licensed images from Wikimedia Commons and other legitimate sources.',
						),
						'after' => array(
							'<strong>Wikimedia Commons:</strong> each file there has its own licence. Before using one, open the file\'s page, check its licence, and credit it exactly as the licence asks: the author\'s name, the licence (for example CC BY-SA 4.0) and a link to the file. If the licence is unclear, or the file is marked non-free, do not use it.',
							'We do not assume that an image is free to use simply because it appears on Google or social media.',
							'Image credits, licensing information and permissions should be recorded before publication.',
						),
					),
					array(
						'h'     => '8. Non-partisan publishing',
						'p'     => array( 'Abahiriwe documents service, not political debate.' ),
						'list'  => array(
							'We do not publish political campaigning, partisan propaganda or political endorsements.',
							'We do not profile politicians, political office-holders or party figures simply because of their positions or influence.',
							'Frontline public servants, including nurses, teachers and other professionals serving communities, are welcome.',
							'Stories involving public institutions must focus on verifiable service and contribution, not political promotion.',
							'Controversies and personal disputes are not treated as hero stories.',
						),
						'after' => array( 'Our editorial focus remains on service and its impact on people.' ),
					),
					array(
						'h'     => '9. Identity, nationality and flags',
						'p'     => array( 'We identify heroes and the places where they serve accurately.' ),
						'list'  => array(
							'A hero\'s country of origin or nationality should be represented correctly.',
							'Where someone serves in a different country from their country of origin, both countries may be shown.',
							'National flags must represent the relevant country accurately.',
							'A flag may be omitted where the person has a legitimate privacy or safety concern.',
						),
						'after' => array( 'We celebrate service across borders while respecting people\'s identities.' ),
					),
					array(
						'h' => '10. Contributors and Editors',
						'p' => array(
							'Abahiriwe is built by a community of people with different responsibilities.',
							'<strong>Contributors tell the stories.</strong> They research, write, photograph or film people and their contributions. Contributors are credited on published stories as the people who documented or told them. <a href="{contributors}">Become a Contributor</a>.',
							'<strong>Editors protect quality and credibility.</strong> Every submitted article is reviewed before publication. Editors may verify facts, correct inaccuracies, improve structure, request additional information, shorten or complete an article, and approve or decline publication. Contributors should be informed about significant editorial changes.',
							'Each role contributes to making Abahiriwe a reliable and discoverable library of human service.',
						),
					),
					array(
						'h'     => '11. Recognition and the Heroes Award',
						'p'     => array( 'Abahiriwe celebrates both the people who serve and the people who document their contributions. The <a href="{awards}">Abahiriwe Heroes Award</a> should recognize meaningful service and storytelling that makes a difference. Recognition should consider:' ),
						'list'  => array(
							'The significance and consistency of the hero\'s contribution.',
							'The quality and credibility of the documented story.',
							'The lessons readers can learn and apply.',
							'Evidence of positive influence on individuals or communities.',
							'Reader feedback and testimonies describing how the story inspired meaningful action.',
						),
						'after' => array(
							'Views, likes and shares may help us understand audience interest, but popularity alone does not determine heroism.',
							'Sponsors cannot purchase recognition, influence editorial selections or buy a place in the awards.',
						),
					),
					array(
						'h'     => '12. Advertising and sponsored content',
						'p'     => array( 'Advertising must remain separate from editorial content.' ),
						'list'  => array(
							'Advertisements are clearly labelled Advertisement.',
							'Sponsored content is explicitly identified as sponsored.',
							'Advertisers and sponsors cannot buy favourable editorial coverage.',
							'Commercial partnerships cannot influence factual verification or editorial decisions.',
							'Sponsorship does not guarantee inclusion in a hero profile, gallery or award.',
						),
						'after' => array( 'Readers should always be able to distinguish editorial content from advertising.' ),
					),
					array(
						'h' => '13. Corrections and accountability',
						'p' => array(
							'We take accuracy seriously, even after publication. If you discover an error, write to {email} with the story or profile link and an explanation of the issue.',
							'Our Editors will review the request, verify the information and make appropriate corrections. Significant corrections will be acknowledged through an editorial note. We aim to maintain a trustworthy public record rather than silently changing important information.',
						),
					),
					array(
						'h' => 'Our editorial promise',
						'p' => array(
							'We document people, not just their achievements. We show service, not just success. We preserve experiences, not just events. And we publish lessons that people can carry into their own lives and communities.',
							'<strong>Abahiriwe: The Heroes of Service.</strong>',
						),
					),
				),
				'cta'      => array( array( 'Share a hero story', '{write}', 'cta' ), array( 'Become a Contributor', '{contributors}', 'line' ) ),
			),
			'rw' => array(
				'kicker'   => 'Uko dukora',
				'title'    => 'Amahame y\'ubwanditsi ya Abahiriwe',
				'lead'     => '<strong>Icyo twiyemeje:</strong> Kwandika serivisi uko iri koko. Kuvuga inkuru mu buryo bukora ku mutima. Kubika umusanzu w\'abantu ku bw\'ibisekuru bizaza.',
				'sections' => array(
					array(
						'h' => '',
						'p' => array(
							'Abahiriwe ni urubuga rw\'amafoto n\'inyandiko ruha agaciro abantu bafite umurimo uhindura ubuzima bw\'abandi, aho ari ho hose ku isi.',
							'Dutangaza inkuru zitazasaza ku bantu, umurimo wabo, ibyo bagezeho, imbogamizi bahura nazo, ibikorwa n\'ibitekerezo byabo. Intego yacu si ukubwira abasomyi gusa ko umuntu ari intwari, ahubwo ni ukwerekana icyo akora, uko abikora, ibyo atsinda n\'icyo abandi bamwigiraho.',
							'Aya mahame akurikizwa kuri buri nyandiko, yaba yanditswe n\'ikipe yacu y\'ubwanditsi cyangwa yoherejwe n\'umwe mu batanga inkuru.',
						),
					),
					array(
						'h'     => '1. Intwari ya serivisi ni nde?',
						'p'     => array(
							'Kugira akazi, kugira izina ry\'umwuga cyangwa gukora akazi gasanzwe ntibihagije ngo umuntu yandikweho inkuru y\'intwari.',
							'Dushaka abantu serivisi yabo igaragaza ubwitange, ubuhanga, ubutwari, guhanga udushya, kwihangana cyangwa umusanzu udasanzwe ku bandi. Inkuru y\'intwari ikomeye igomba kugaragaza:',
						),
						'list'  => array(
							'<strong>Serivisi ifite agaciro:</strong> Umuntu akoresha akazi ke, ubumenyi, ubushobozi cyangwa umutungo we gukorera abandi cyangwa gukemura ikibazo nyacyo.',
							'<strong>Imico n\'ubwitange:</strong> Ibikorwa bye bigaragaza indangagaciro n\'imico ikwiye kwigirwaho.',
							'<strong>Ingorane n\'imbogamizi:</strong> Inkuru igaragaza ingorane ahura nazo n\'uko azitwaramo.',
							'<strong>Umusanzu ugaragara:</strong> Hari ibimenyetso byizewe ko umurimo we wagize icyo uhindura.',
							'<strong>Isomo rikwiye gusangizwa:</strong> Abasomyi bashobora kugira icyo bigira ku byamubayeho bakagikoresha mu buzima bwabo cyangwa mu baturage babo.',
						),
						'after' => array( 'Intwari ntigomba kuba izwi, ikize cyangwa ikomeye. Igifite agaciro ni umusanzu wayo, si uko izwi n\'abantu.' ),
					),
					array(
						'h'     => '2. Inkuru zigomba kurenga igihe zandikiwemo',
						'p'     => array( 'Abahiriwe si ikinyamakuru cy\'amakuru ashyushye. Twibanda ku nkuru zicukumbuye, inyandiko zitazasaza n\'ububiko bufite agaciro. Dutangaza inkuru zikomeza kugira akamaro nyuma y\'umunsi zasohokeyeho. Uburyo bwacu bwo kwandika burimo:' ),
						'list'  => array(
							'<strong>Urugendo rw\'intwari:</strong> Inkuru y\'ibice birindwi ivuga ku ntwari, umuhamagaro wayo, imbogamizi, igihe byenda kunanirana, uburyo ikoresha, abahamya n\'amasomo.',
							'<strong>Imyirondoro n\'amateka y\'ubuzima:</strong> Kwandika uwo umuntu ari we, aho akomoka, umwuga we, imico ye n\'umusanzu we.',
							'<strong>Ibyagezweho n\'intambwe zikomeye:</strong> Gusobanura ibikorwa bikomeye n\'umurimo wabibyaye.',
							'<strong>Ibikorwa n\'imishinga:</strong> Kwandika ubucuruzi, imishinga n\'ibisubizo bikemura ibibazo nyabyo.',
							'<strong>Ibitekerezo n\'amasomo:</strong> Gusobanura ibitekerezo, amahame n\'uburyo bufite akamaro abandi bashobora kumva no gukoresha.',
							'<strong>Inkuru mu mafoto no muri filime:</strong> Gukoresha amashusho mu kwandika abantu, umurimo wabo, abaturage babo n\'umusanzu wabo.',
						),
						'after' => array( 'Ibirori n\'ibintu bikomeye na byo bishobora kwandikwa iyo bigaragaza igikorwa gikomeye, impinduka cyangwa umusanzu. Twirinda gutangaza inkuru z\'ibirori zidafite agaciro kirambye.' ),
					),
					array(
						'h'     => '3. Erekana, ntuvuge gusa',
						'p'     => array( 'Twemera ko inkuru ikomeye yerekana ubutwari aho kubusobanura gusa. Dushishikariza abatanga inkuru n\'abanditsi gukoresha:' ),
						'list'  => array(
							'Ingero nyazo n\'ibigaragaza umurimo w\'umuntu.',
							'Ibyo abantu biboneye n\'ubuhamya.',
							'Ibiganiro n\'amagambo yavuzwe nyirizina.',
							'Ibimenyetso by\'ibyagezweho n\'uruhare ku baturage.',
							'Amafoto, filime n\'andi mashusho abifitiye akamaro.',
							'Ibyabaye byihariye bigaragaza imico n\'uburyo bw\'umuntu.',
						),
						'after' => array(
							'Irinde ibisingizo birenze urugero, amagambo akomeye adafite gihamya n\'ibisobanuro rusange. Aho kuvuga gusa ko umuntu akora cyane, erekana icyo akora, ingorane ahura nazo n\'umusaruro w\'imbaraga ze.',
							'Buri nkuru igomba gusiga abasomyi basobanukiwe neza serivisi y\'umuntu kandi bafite icyo bigiyemo gifite agaciro.',
						),
					),
					array(
						'h'     => '4. Ukuri, igenzura n\'aho amakuru aturuka',
						'p'     => array( 'Kwizerwa ni ingenzi. Buri kintu gikomeye kivugwa kigomba kugenzurwa mbere yo gutangazwa. Aho amakuru yemewe aturuka harimo:' ),
						'list'  => array(
							'Ibitangazamakuru byubashywe.',
							'Imbuga z\'inzego, inyandiko n\'ububiko bw\'ibigo.',
							'Konti zemewe z\'intwari ku mbuga nkoranyambaga n\'ibyo yivugiye.',
							'Ibiganiro n\'ubuhamya bw\'ababyiboneye.',
							'Videwo n\'inyandiko by\'umwimerere by\'abatanga inkuru.',
							'Abahamya bigenga n\'andi masoko yizewe.',
						),
						'after' => array(
							'Ibivugwa by\'ingenzi bigomba guhuzwa n\'aho byavuye imbere mu nkuru cyangwa mu bisobanuro biyiherekeje.',
							'Iyo inkuru ari nshya ku bantu, abanditsi bagomba gushaka amakuru ku ntwari ubwayo kandi, aho bishoboka, ku bahamya bigenga.',
							'Icyo bidashoboka kugenzura mu buryo bwumvikana kigomba gukurwamo cyangwa kikagaragazwa nk\'ikitaremezwa.',
							'Iyo ikivugwa gishobora kwangiza cyane izina ry\'umuntu, uwo bireba agomba guhabwa umwanya uhagije wo kugira icyo abivugaho.',
						),
					),
					array(
						'h'     => '5. Imyirondoro y\'intwari no kuvugurura amakuru',
						'p'     => array(
							'Buri ntwari yanditsweho ishobora kugira umwirondoro uhoraho kuri Abahiriwe. Umwirondoro utandukanye n\'inkuru imwe. Ni ububiko bukuru bw\'uwo muntu: uwo ari we, amateka ye, umwuga we, ibyo yagezeho, ibikorwa bye n\'inkuru zamwanditsweho.',
							'Imyirondoro ishobora kuvugururwa uko amakuru mashya kandi agenzurwa aboneka. Urugero, abanditsi bashobora kwandika:',
						),
						'list'  => array(
							'Ibyagezweho bishya n\'intambwe nshya mu mwuga.',
							'Ubucuruzi, imishinga cyangwa ibikorwa bishya.',
							'Impinduka zikomeye mu buzima no mu mwuga.',
							'Undi musanzu n\'ibihembo bishya.',
							'Ikosorwa ry\'amakuru yatangajwe mbere.',
						),
						'after' => array( 'Ivugurura ry\'imyirondoro rigomba gusuzumwa kandi rigashingira ku makuru yizewe. Intego ni ukubaka ububiko bwizewe bw\'umusanzu w\'abantu uko imyaka igenda.' ),
					),
					array(
						'h'     => '6. Uburenganzira, agaciro k\'umuntu n\'ibanga',
						'p'     => array( 'Buri muntu akwiye kugaragazwa uko ari koko kandi yubashywe.' ),
						'list'  => array(
							'Dusaba uruhare n\'uburenganzira bw\'intwari iyo twandika ibyayibayeho.',
							'Ibijyanye n\'umuryango, ubuzima, amafaranga n\'imibereho bwite bitangazwa gusa nyirabyo yabyemeye abisobanukiwe kandi bifitiye inkuru akamaro.',
							'Amafoto n\'amajwi bitanzwe n\'abandi bisaba uruhushya rukwiye cyangwa uburenganzira bwemewe.',
							'Twirinda gushyira abantu mu kaga, mu isoni cyangwa mu itotezwa bidakenewe.',
							'Abantu bari mu makimbirane cyangwa bashinjwa ibintu ntibagaragazwa hatabanje igenzura n\'impamvu ifatika y\'ubwanditsi.',
						),
						'after' => array( 'Intego yacu ni uguha agaciro serivisi ifite akamaro tutabangamiye icyubahiro cya muntu.' ),
					),
					array(
						'h'     => '7. Amafoto, filime n\'uburenganzira bw\'umuhanzi',
						'p'     => array( 'Amafoto na filime ni igice cy\'ingenzi cy\'uko Abahiriwe ivuga inkuru. Buri shusho igomba kugira aho ikomoka hemewe n\'uburenganzira bukwiye bwo kuyikoresha. Twakira:' ),
						'list'  => array(
							'Amafoto na filime by\'umwimerere byakozwe n\'abatanga inkuru.',
							'Amafoto atanzwe ku ruhushya rwa nyir\'uburenganzira.',
							'Amafoto afite uruhushya rwemewe aturuka kuri Wikimedia Commons n\'ahandi hemewe.',
						),
						'after' => array(
							'<strong>Wikimedia Commons:</strong> buri foto iri yo igira uruhushya rwayo. Mbere yo kuyikoresha, fungura urupapuro rwayo, urebe uruhushya, maze uyandike nk\'uko uruhushya rubisaba: izina ry\'uwayifashe, uruhushya (urugero CC BY-SA 4.0) n\'umurongo ujya kuri iyo foto. Niba uruhushya rutumvikana cyangwa ifoto yanditseho ko itemewe gukoreshwa ku buntu, ntuyikoreshe.',
							'Ntitwemera ko ifoto ari ubuntu kubera gusa ko igaragara kuri Google cyangwa ku mbuga nkoranyambaga.',
							'Uwafashe ifoto, uruhushya n\'uburenganzira bigomba kwandikwa mbere yo gutangaza.',
						),
					),
					array(
						'h'     => '8. Nta ruhande rwa politiki',
						'p'     => array( 'Abahiriwe yandika serivisi, si impaka za politiki.' ),
						'list'  => array(
							'Ntidutangaza ibikorwa byo kwiyamamaza, poropaganda y\'amashyaka cyangwa gushyigikira abanyapolitiki.',
							'Ntitwandika ku banyapolitiki, abayobozi bari mu myanya ya politiki cyangwa abo mu mashyaka kubera gusa imyanya yabo cyangwa ububasha bwabo.',
							'Abakozi ba Leta bakorera abaturage ku murongo w\'imbere, nk\'abaforomo, abarimu n\'abandi banyamwuga, barakirwa.',
							'Inkuru zirebana n\'inzego za Leta zigomba kwibanda kuri serivisi n\'umusanzu bigenzurwa, si ku kwamamaza politiki.',
							'Amakimbirane n\'impaka bwite ntibifatwa nk\'inkuru z\'intwari.',
						),
						'after' => array( 'Ubwanditsi bwacu bukomeza kwibanda kuri serivisi n\'uruhare rwayo ku bantu.' ),
					),
					array(
						'h'     => '9. Umwirondoro, ubwenegihugu n\'amabendera',
						'p'     => array( 'Tugaragaza neza intwari n\'aho zikorera.' ),
						'list'  => array(
							'Igihugu intwari ikomokamo cyangwa ubwenegihugu bwayo bigomba kugaragazwa neza.',
							'Iyo umuntu akorera mu kindi gihugu kitari icyo akomokamo, ibihugu byombi bishobora kugaragazwa.',
							'Amabendera y\'ibihugu agomba kugaragaza neza igihugu kirebwa.',
							'Ibendera rishobora gukurwamo iyo umuntu afite impamvu zifatika z\'ibanga cyangwa umutekano.',
						),
						'after' => array( 'Duha agaciro serivisi irenga imipaka twubaha umwirondoro w\'abantu.' ),
					),
					array(
						'h' => '10. Abatanga inkuru n\'abanditsi',
						'p' => array(
							'Abahiriwe yubakwa n\'abantu bafite inshingano zitandukanye.',
							'<strong>Abatanga inkuru bavuga inkuru.</strong> Bakora ubushakashatsi, bandika, bafata amafoto cyangwa filime z\'abantu n\'umusanzu wabo. Bandikwa ku nkuru zatangajwe nk\'abazanditse cyangwa abazivuze. <a href="{contributors}">Ba umwe mu batanga inkuru</a>.',
							'<strong>Abanditsi barinda ubwiza n\'ukwizerwa.</strong> Buri nyandiko yoherejwe isuzumwa mbere yo gutangazwa. Abanditsi bashobora kugenzura ukuri, gukosora amakosa, kunoza imiterere, gusaba andi makuru, kugabanya cyangwa kuzuza inyandiko, no kwemeza cyangwa kwanga ko isohoka. Abatanga inkuru bagomba kumenyeshwa impinduka zikomeye z\'ubwanditsi.',
							'Buri ruhare rufasha Abahiriwe kuba isomero ryizewe kandi ryoroshye kubonamo serivisi z\'abantu.',
						),
					),
					array(
						'h'     => '11. Gushimira n\'Igihembo cy\'Intwari',
						'p'     => array( 'Abahiriwe iha agaciro abantu batanga serivisi n\'abantu bandika umusanzu wabo. <a href="{awards}">Igihembo cy\'Intwari z\'Abahiriwe</a> kigomba gushimira serivisi ifite agaciro n\'inkuru zigira icyo zihindura. Gushimira bigomba kureba:' ),
						'list'  => array(
							'Uburemere n\'ihame ry\'umusanzu w\'intwari.',
							'Ubwiza n\'ukwizerwa kw\'inkuru yanditswe.',
							'Amasomo abasomyi bashobora kwiga no gukoresha.',
							'Ibimenyetso by\'uruhare rwiza ku bantu cyangwa ku baturage.',
							'Ibitekerezo n\'ubuhamya bw\'abasomyi bivuga uko inkuru yabateye gukora igikorwa gifite agaciro.',
						),
						'after' => array(
							'Umubare w\'abayirebye, abayikunze n\'abayisangije bishobora kudufasha kumenya icyo abasomyi bakunda, ariko kumenyekana kwonyine ntikugena ubutwari.',
							'Abaterankunga ntibashobora kugura ishimwe, kugira uruhare ku mahitamo y\'ubwanditsi cyangwa kugura umwanya mu bihembo.',
						),
					),
					array(
						'h'     => '12. Kwamamaza n\'inkuru z\'abaterankunga',
						'p'     => array( 'Kwamamaza bigomba gukomeza gutandukana n\'inkuru z\'ubwanditsi.' ),
						'list'  => array(
							'Ibyamamazwa byandikwaho neza "Kwamamaza".',
							'Inkuru z\'abaterankunga zigaragazwa neza ko zatewe inkunga.',
							'Abamamaza n\'abaterankunga ntibashobora kugura inkuru zibavuga neza.',
							'Ubufatanye bw\'ubucuruzi ntibugira uruhare ku igenzura ry\'ukuri cyangwa ku byemezo by\'ubwanditsi.',
							'Gutera inkunga ntibyemeza kujya mu mwirondoro w\'intwari, mu cyumba cy\'amafoto cyangwa mu bihembo.',
						),
						'after' => array( 'Abasomyi bagomba guhora bashobora gutandukanya inkuru z\'ubwanditsi no kwamamaza.' ),
					),
					array(
						'h' => '13. Gukosora no kubazwa inshingano',
						'p' => array(
							'Twita cyane ku kuri, ndetse na nyuma yo gutangaza. Nubona ikosa, andikira {email} wohereze umurongo w\'inkuru cyangwa w\'umwirondoro n\'ibisobanuro by\'ikibazo.',
							'Abanditsi bacu bazasuzuma ubusabe, bagenzure amakuru kandi bakore ikosorwa rikwiye. Ikosorwa rikomeye rizamenyeshwa binyuze mu cyitonderwa cy\'ubwanditsi. Duharanira kugira ububiko rusange bwizewe aho guhindura amakuru y\'ingenzi bucece.',
						),
					),
					array(
						'h' => 'Isezerano ryacu ry\'ubwanditsi',
						'p' => array(
							'Twandika abantu, si ibyo bagezeho gusa. Twerekana serivisi, si intsinzi gusa. Tubika ibyabaye ku bantu, si ibirori gusa. Kandi dutangaza amasomo abantu bashobora kujyana mu buzima bwabo no mu baturage babo.',
							'<strong>Abahiriwe: Intwari za Serivisi.</strong>',
						),
					),
				),
				'cta'      => array( array( 'Sangiza inkuru y\'intwari', '{write}', 'cta' ), array( 'Ba umwe mu batanga inkuru', '{contributors}', 'line' ) ),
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
							'Families and communities sharing stories of people they are proud of, in Rwanda and beyond.',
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
							'Imiryango n\'abaturage basangiza inkuru z\'abantu babateye ishema, mu Rwanda no hanze yarwo.',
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
				'lead'     => 'You know a hero. Abahiriwe Contributors are readers who tell the stories of people who serve well around them, so the rest of the world can learn from them.',
				'sections' => array(
					array(
						'h'     => 'How it works',
						'steps' => array(
							'<strong>Find a hero.</strong> Someone, anywhere in the world, who has mastered what they do and keeps serving well when most people in the same role would give up.',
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
				'lead'     => 'Uzi intwari. Abatanga inkuru ba Abahiriwe ni abasomyi bavuga inkuru z\'abantu batanga serivisi nziza aho batuye, kugira ngo isi yose ibigireho.',
				'sections' => array(
					array(
						'h'     => 'Uko bikorwa',
						'steps' => array(
							'<strong>Shaka intwari.</strong> Umuntu, aho yaba ari hose ku isi, wageze ku buhanga buhanitse mu byo akora kandi ukomeza gutanga serivisi nziza aho abandi benshi bakora nk\'ibye bari kureka.',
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

		/* ---------------- Map ---------------- */
		'map'                 => array(
			'en' => array(
				'kicker'   => 'Heroes around the world',
				'title'    => 'The Abahiriwe Map',
				'lead'     => 'Find our heroes of service by country. Each pin on the map of Africa shows how many heroes we have told in that country, and heroes from the rest of the world are in the list of countries. Click a country to meet them.',
				'sections' => array(
					array(
						'h' => 'Town by town, next',
						'p' => array( 'Today the map shows heroes country by country. Next it will place them town by town, so you can find a great nurse, teacher, coach or business near you, and so travellers can find the people who make a place work.' ),
					),
					array(
						'h' => 'Put a hero on the map',
						'p' => array( 'The map grows with every story. If you know someone who serves well in your town, <a href="{write}">tell us their story</a> and they will be among the first on the map.' ),
					),
				),
				'cta'      => array( $cta_write_en, array( 'Explore the galleries', '{galleries}', 'line' ) ),
			),
			'rw' => array(
				'kicker'   => 'Intwari hirya no hino ku isi',
				'title'    => 'Ikarita ya Abahiriwe',
				'lead'     => 'Shaka intwari za serivisi ukurikije igihugu. Buri kimenyetso ku ikarita ya Afurika cyerekana umubare w\'intwari twanditse muri icyo gihugu, naho intwari zo mu bindi bice by\'isi ziri ku rutonde rw\'ibihugu. Kanda ku gihugu uzimenye.',
				'sections' => array(
					array(
						'h' => 'Umujyi ku wundi, vuba',
						'p' => array( 'Uyu munsi ikarita yerekana intwari igihugu ku kindi. Vuba izazishyira umujyi ku wundi, kugira ngo ubone umuforomo, umwarimu, umutoza cyangwa ubucuruzi bwiza bukuri hafi, kandi abagenzi babone abantu batuma ahantu hagenda neza.' ),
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
