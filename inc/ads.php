<?php
/**
 * House ads: our own adverts (Teebah products such as Wamenta) that fill an ad
 * slot while it has no AdSense or sponsor widget. As soon as a real ad is added
 * to a slot under Appearance > Widgets, it takes the slot and the house ad stops
 * showing there.
 *
 * Video ads stay light: muted, no sound ever, nothing downloaded until the ad
 * scrolls into view (preload="none"), paused when it leaves the screen, and not
 * played at all for visitors who ask for reduced motion or data saving.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/**
 * The house ads. Add a new advertiser by adding an entry here (or through the
 * ab_house_ads filter). 'slots' maps each ad slot to a layout:
 *   video   = video card (sidebar)
 *   wide    = video beside the text (homepage band)
 *   compact = poster image beside the text, no video (inside stories)
 */
function ab_house_ads() {
	$base = get_template_directory_uri() . '/assets/ads/';
	$ads  = array(
		'wamenta' => array(
			'brand'    => 'Wamenta',
			'url'      => 'https://wamenta.com/',
			'video'    => $base . 'wamenta.mp4',
			'poster'   => $base . 'wamenta-poster.webp',
			'poster_w' => 854,
			'poster_h' => 480,
			// Still picture for the small in-story card (no video there).
			'card'     => $base . 'wamenta-card.webp',
			'card_w'   => 330,
			'card_h'   => 400,
			'title'    => array( 'Turn what you know into what pays you.', 'Hindura ibyo uzi bikwinjirize amafaranga.' ),
			'text'     => array( 'Create posts, books and courses in your own voice, then build and run your business with your team.', 'Kora inyandiko, ibitabo n\'amasomo mu ijwi ryawe, hanyuma wubake kandi uyobore ubucuruzi bwawe n\'ikipe yawe.' ),
			'cta'      => array( 'Start free on Wamenta', 'Tangira ku buntu kuri Wamenta' ),
			'slots'    => array(
				'ad-sidebar' => 'video',
				'ad-home'    => 'wide',
				'ad-story'   => 'compact',
			),
		),
	);
	return apply_filters( 'ab_house_ads', $ads );
}

/** HTML of the house ad for a slot, or '' if none is booked there. */
function ab_house_ad( $slot ) {
	foreach ( ab_house_ads() as $key => $ad ) {
		if ( empty( $ad['slots'][ $slot ] ) ) {
			continue;
		}
		$layout = $ad['slots'][ $slot ];
		$i      = 'rw' === ab_lang() ? 1 : 0;
		$url    = add_query_arg(
			array(
				'utm_source'   => 'abahiriwe',
				'utm_medium'   => 'house_ad',
				'utm_campaign' => $key,
				'utm_content'  => $slot,
			),
			$ad['url']
		);
		$href  = esc_url( $url );
		$pause = '';
		if ( 'compact' === $layout || empty( $ad['video'] ) ) {
			$media = sprintf(
				'<img src="%s" width="%d" height="%d" alt="" loading="lazy" decoding="async">',
				esc_url( empty( $ad['card'] ) ? $ad['poster'] : $ad['card'] ),
				(int) ( empty( $ad['card'] ) ? $ad['poster_w'] : $ad['card_w'] ),
				(int) ( empty( $ad['card'] ) ? $ad['poster_h'] : $ad['card_h'] )
			);
		} else {
			$media = sprintf(
				'<video muted loop playsinline preload="none" disablepictureinpicture poster="%s" width="%d" height="%d" data-ab-hvideo data-src="%s"></video>',
				esc_url( $ad['poster'] ),
				(int) $ad['poster_w'],
				(int) $ad['poster_h'],
				esc_url( $ad['video'] )
			);
			// A moving ad longer than 5 seconds needs a way to stop it (WCAG 2.2.2).
			$pause = sprintf( '<button type="button" class="ab-hadv__pause" data-ab-hpause hidden aria-label="%s"></button>', esc_attr( ab_t( 'pause_ad' ) ) );
		}

		return sprintf(
			'<div class="ab-hadv ab-hadv--%1$s ab-hadv--%2$s">'
			// The picture is a second link to the same place, hidden from screen readers and the Tab key.
			. '<div class="ab-hadv__media"><a href="%3$s" target="_blank" rel="sponsored noopener" tabindex="-1" aria-hidden="true">%4$s</a>%5$s</div>'
			. '<a class="ab-hadv__body" href="%3$s" target="_blank" rel="sponsored noopener">'
			. '<span class="ab-hadv__brand">%6$s</span><strong class="ab-hadv__title">%7$s</strong><span class="ab-hadv__text">%8$s</span>'
			. '<span class="ab-btn ab-btn--amber ab-hadv__cta">%9$s</span></a></div>',
			esc_attr( $layout ),
			esc_attr( $key ),
			$href,
			$media,
			$pause,
			esc_html( $ad['brand'] ),
			esc_html( $ad['title'][ $i ] ),
			esc_html( $ad['text'][ $i ] ),
			esc_html( $ad['cta'][ $i ] ) . ' &rarr;'
		);
	}
	return '';
}
