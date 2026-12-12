<?php
/**
 * House ads: our own adverts (Teebah products such as Wamenta) that fill an ad
 * slot while it has no AdSense or sponsor widget. As soon as a real ad is added
 * to a slot under Appearance > Widgets, it takes the slot over.
 *
 * Every ad is a plain banner at a standard size (IAB), like on news sites: the
 * advertiser's own picture or video and nothing styled by Abahiriwe, so readers
 * can always tell an ad from our stories.
 *
 * Video banners are muted, never have sound, download nothing until they are on
 * screen (preload="none"), pause when they leave it, and are not played at all
 * for visitors who ask for reduced motion or data saving.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/**
 * The house ads. For each slot, 'desktop' and 'mobile' (screens under 760px)
 * give a creative in assets/ads: [ file, width, height ]. A file ending in .mp4
 * is a video banner; its poster is the same name in .webp.
 */
function ab_house_ads() {
	$ads = array(
		'wamenta' => array(
			'brand' => 'Wamenta',
			'url'   => 'https://wamenta.com/',
			'slots' => array(
				'ad-header'  => array(
					'desktop' => array( 'wamenta-728x90.webp', 728, 90 ),
					'mobile'  => array( 'wamenta-320x100.webp', 320, 100 ),
				),
				'ad-home'    => array(
					'desktop' => array( 'wamenta-970x250.mp4', 970, 250 ),
					'mobile'  => array( 'wamenta-300x250.mp4', 300, 250 ),
				),
				'ad-sidebar' => array(
					'desktop' => array( 'wamenta-300x250.mp4', 300, 250 ),
				),
				'ad-story'   => array(
					'desktop' => array( 'wamenta-728x90.webp', 728, 90 ),
					'mobile'  => array( 'wamenta-300x250.webp', 300, 250 ),
				),
			),
		),
	);
	return apply_filters( 'ab_house_ads', $ads );
}

/** One creative (image or muted video), as a link to the advertiser. */
function ab_house_creative( $c, $url, $brand, $class ) {
	$base = get_template_directory_uri() . '/assets/ads/';
	list( $file, $w, $h ) = $c;
	$pause = '';
	if ( '.mp4' === substr( $file, -4 ) ) {
		$media = sprintf(
			'<video muted loop playsinline preload="none" disablepictureinpicture poster="%s" width="%d" height="%d" data-ab-hvideo data-src="%s"></video>',
			esc_url( $base . substr( $file, 0, -4 ) . '.webp' ),
			(int) $w,
			(int) $h,
			esc_url( $base . $file )
		);
		// A moving ad longer than 5 seconds needs a way to stop it (WCAG 2.2.2). Kept outside the link.
		$pause = sprintf( '<button type="button" class="ab-banner__pause" data-ab-hpause hidden aria-label="%s"></button>', esc_attr( ab_t( 'pause_ad' ) ) );
	} else {
		$media = sprintf( '<img src="%s" width="%d" height="%d" alt="" loading="lazy" decoding="async">', esc_url( $base . $file ), (int) $w, (int) $h );
	}
	return sprintf(
		'<div class="ab-banner %s" style="max-width:%dpx"><a href="%s" target="_blank" rel="sponsored noopener" aria-label="%s">%s</a>%s</div>',
		esc_attr( $class ),
		(int) $w,
		esc_url( $url ),
		esc_attr( $brand ),
		$media,
		$pause
	);
}

/** HTML of the house ad for a slot, or '' if none is booked there. */
function ab_house_ad( $slot ) {
	foreach ( ab_house_ads() as $key => $ad ) {
		if ( empty( $ad['slots'][ $slot ] ) ) {
			continue;
		}
		$s   = $ad['slots'][ $slot ];
		$url = add_query_arg(
			array(
				'utm_source'   => 'abahiriwe',
				'utm_medium'   => 'house_ad',
				'utm_campaign' => $key,
				'utm_content'  => $slot,
			),
			$ad['url']
		);
		if ( empty( $s['mobile'] ) ) {
			return ab_house_creative( $s['desktop'], $url, $ad['brand'], 'is-all' );
		}
		return ab_house_creative( $s['desktop'], $url, $ad['brand'], 'is-desktop' ) . ab_house_creative( $s['mobile'], $url, $ad['brand'], 'is-mobile' );
	}
	return '';
}
