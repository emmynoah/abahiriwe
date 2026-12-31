<?php
/**
 * Inline SVG icons and the heart logo.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/**
 * Abahiriwe mark: bulb in a speech cloud, two figures forming a heart.
 *
 * @param string $variant "color" (purple + amber) or "white" (for purple or dark backgrounds).
 */
function ab_logo_svg( $variant = 'color' ) {
	$white = ( 'white' === $variant );
	$p     = $white ? '#FFFFFF' : '#4B1FA0';
	$a     = $white ? '#FFFFFF' : '#F9B208';
	$bulb  = $white
		? 'fill="none" stroke="#FFFFFF" stroke-width="23" stroke-linejoin="round"'
		: 'fill="' . $a . '"';
	return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="4 54 460 460" aria-hidden="true">'
		. '<path d="M92 382C45 382 20 350 20 309C20 267 51 236 92 232C99 161 157 112 229 112C297 112 352 157 365 221C410 224 448 260 448 306C448 351 415 382 372 382L337 382L337 450L286 382" fill="none" stroke="' . $p . '" stroke-width="25" stroke-linecap="round" stroke-linejoin="round"/>'
		. '<path d="M250 78C168 78 112 137 112 213C112 260 135 292 166 323C184 342 193 359 196 380L304 380C307 359 316 342 334 323C365 292 388 260 388 213C388 137 332 78 250 78Z" ' . $bulb . '/>'
		. '<circle cx="218" cy="211" r="21" fill="' . $p . '"/><circle cx="282" cy="211" r="21" fill="' . $p . '"/>'
		. '<path d="M178 282C180 248 198 234 218 234C237 234 247 248 250 270C253 248 263 234 282 234C302 234 320 248 322 282C301 294 279 301 250 301C221 301 199 294 178 282Z" fill="' . $p . '"/>'
		. '<path d="M250 350C233 334 207 316 207 294C207 276 228 269 250 291C272 269 293 276 293 294C293 316 267 334 250 350Z" fill="' . $p . '"/>'
		. '<path d="M195 395H305V420H195Z" fill="' . $p . '"/><path d="M204 432H296V455H204Z" fill="' . $p . '"/>'
		. '<path d="M215 468H285L273 490H227Z" fill="' . $a . '"/>'
		. '</svg>';
}

/**
 * Full logo (mark + "Abahiriwe" + tagline) as an image.
 *
 * @param string $variant "color" or "white".
 */
function ab_logo_img( $variant = 'color' ) {
	$white = ( 'white' === $variant );
	$file  = $white ? 'logo-white.png' : ( 'black' === $variant ? 'logo-black.png' : 'logo.png' );
	return sprintf(
		'<img class="ab-logo__img" src="%s" width="%d" height="160" alt="%s">',
		esc_url( get_template_directory_uri() . '/assets/brand/' . $file . '?v=' . AB_VERSION ),
		$white ? 558 : 575,
		esc_attr__( 'Abahiriwe, The Heroes of Service', 'abahiriwe' )
	);
}

/** Stroke icon by name. */
function ab_icon( $name, $size = 24 ) {
	$paths = array(
		'grid'      => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
		'heart'     => '<path d="M12 20s-7-4.4-7-10a4 4 0 017-2.6A4 4 0 0119 10c0 5.6-7 10-7 10z"/><path d="M9 11h2l1-2 1 4 1-2h1"/>',
		'book'      => '<path d="M3 5h6a3 3 0 013 3v12a2 2 0 00-2-2H3z"/><path d="M21 5h-6a3 3 0 00-3 3v12a2 2 0 012-2h7z"/>',
		'leaf'      => '<path d="M12 21V11"/><path d="M12 11c0-4 3-7 8-7 0 5-3 8-8 8"/><path d="M12 14c0-3-2-6-7-6 0 4 2 7 7 7"/>',
		'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 012-2h2a2 2 0 012 2v2"/><path d="M3 12h18"/>',
		'bed'       => '<path d="M3 18V6"/><path d="M3 14h18v4"/><path d="M21 14v-3a3 3 0 00-3-3h-7v6"/><circle cx="7" cy="11" r="2"/>',
		'bank'      => '<path d="M3 10l9-6 9 6"/><path d="M5 10v8M9.5 10v8M14.5 10v8M19 10v8"/><path d="M3 20h18"/>',
		'bulb'      => '<path d="M9 18h6M10 21h4"/><path d="M12 3a6 6 0 00-3.5 10.9V16h7v-2.1A6 6 0 0012 3z"/>',
		'people'    => '<circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M15 14.5c3 0 6 2 6 5.5"/>',
		'trophy'    => '<path d="M8 4h8v5a4 4 0 01-8 0z"/><path d="M8 6H5a3 3 0 003 4M16 6h3a3 3 0 01-3 4"/><path d="M12 13v4M8 21h8M9 17h6v4H9z"/>',
		'check'     => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 12l3 3 5-6"/>',
		'ball'      => '<circle cx="12" cy="12" r="9"/><path d="M12 7l4 3-1.5 4.5h-5L8 10z"/><path d="M12 3v4M16 10l4.5-1.5M14.5 14.5l2.5 4M9.5 14.5L7 18.5M8 10L3.5 8.5"/>',
		'mic'       => '<rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0014 0M12 18v3M8 21h8"/>',
		'music'     => '<path d="M9 18V5l11-2v13"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="17.5" cy="16" r="2.5"/>',
		'pen'       => '<path d="M4 20l4-1 11-11-3-3L5 16z"/><path d="M14 6l3 3"/>',
		'play'      => '<path d="M8 5l11 7-11 7z" fill="currentColor" stroke="none"/>',
		'chat'      => '<path d="M4 5h16v11H9l-5 4z"/>',
		'search'    => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
		'link'      => '<path d="M10 14a5 5 0 007 0l3-3a5 5 0 00-7-7l-1 1"/><path d="M14 10a5 5 0 00-7 0l-3 3a5 5 0 007 7l1-1"/>',
		'download'  => '<path d="M12 4v11M7 10l5 5 5-5"/><path d="M4 20h16"/>',
		'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'chev-left'  => '<path d="M15 6l-6 6 6 6"/>',
		'chev-right' => '<path d="M9 6l6 6-6 6"/>',
		'pause'     => '<path d="M8 5v14M16 5v14" stroke-width="3"/>',
		'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'map'       => '<path d="M12 21s-6-5.5-6-11a6 6 0 0112 0c0 5.5-6 11-6 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'clock'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'user'      => '<circle cx="12" cy="12" r="9.5"/><circle cx="12" cy="10" r="3.2"/><path d="M6.2 18.6a6.6 6.6 0 0111.6 0"/>',
		'heart-pulse' => '<path d="M12 20s-7.5-4.6-7.5-10.2A4.2 4.2 0 0112 7.3a4.2 4.2 0 017.5 2.5C19.5 15.4 12 20 12 20z"/><path d="M4.5 12h4l1.5-3 2.5 5 1.5-2h5.5"/>',
		'camera'    => '<path d="M4 8h3l2-3h6l2 3h3a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V9a1 1 0 011-1z"/><circle cx="12" cy="13.5" r="3.5"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%2$s</svg>',
		(int) $size,
		$paths[ $name ]
	);
}
