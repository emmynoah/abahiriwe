<?php
/**
 * The Abahiriwe Map (/map/): a world map with a pin on every country that has heroes.
 *
 * - Built from the countries every story already carries (ab_country nationality + ab_serves_in),
 *   the same index the country galleries use (ab_country_index()), so a two-flag hero shows in both countries.
 * - The pin shows how many heroes; clicking a pin, a country or a row of the list opens /heroes/<country>/.
 * - Static inline SVG, no map service, no API key, no script: the page is the same for every visitor
 *   of a language (page-cache safe).
 * - Projection: Equal Earth, the "Correct the Map" projection (UN General Assembly, 4 September 2026):
 *   every country keeps its true relative size. Centred on 11 degrees east so Russia is not cut in two.
 * - Shapes: assets/map/world.json, made once from Natural Earth 1:50m (public domain) via the world-atlas
 *   package (ISC), 1000 wide, simplified. Somaliland is drawn as part of Somalia, Northern Cyprus as part
 *   of Cyprus and Crimea as part of Ukraine, as on United Nations maps.
 * - Neighbours such as Rwanda and Uganda are a few pixels apart on a world map, so ab_map_spread() moves
 *   crowded pins aside and a short line ties each one to its country (one layout for wide screens, one for phones).
 * - Town pins come later: stories can now carry a town or city (field ab_town), shown nowhere yet.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/** Map shapes: array( 'w', 'h', 'sphere', 'grid', 'countries' => array( 'RW' => array( 'd', 'x', 'y' ) ) ). */
function ab_map_data() {
	static $data = null;
	if ( null === $data ) {
		$raw  = file_get_contents( get_template_directory() . '/assets/map/world.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$data = $raw ? json_decode( $raw, true ) : null;
		if ( ! is_array( $data ) || empty( $data['countries'] ) ) {
			$data = array( 'w' => 1000, 'h' => 487, 'sphere' => '', 'grid' => '', 'countries' => array() );
		}
	}
	return $data;
}

/** Town or city where the hero serves (field ab_town), or ''. For town pins later. */
function ab_story_town( $post = null ) {
	$post = get_post( $post );
	return $post ? trim( (string) get_post_meta( $post->ID, 'ab_town', true ) ) : '';
}

/**
 * Heroes per country: array( 'RW' => array( 'heroes' => 3, 'stories' => 4 ) ), most heroes first.
 * Several stories about one hero count as one hero.
 */
function ab_map_counts() {
	$out = array();
	foreach ( ab_country_index() as $code => $ids ) {
		$heroes = array();
		foreach ( $ids as $id ) {
			$term = function_exists( 'ab_post_hero' ) ? ab_post_hero( $id ) : null;
			$heroes[ $term ? 't' . $term->term_id : 'p' . $id ] = true;
		}
		$out[ $code ] = array(
			'heroes'  => count( $heroes ),
			'stories' => count( $ids ),
		);
	}
	uasort(
		$out,
		function ( $a, $b ) {
			return ( $b['heroes'] - $a['heroes'] ) ?: ( $b['stories'] - $a['stories'] );
		}
	);
	return $out;
}

/** Heroes on the map in all (a two-flag hero counts once). */
function ab_map_total_heroes() {
	$heroes = array();
	foreach ( ab_country_index() as $ids ) {
		foreach ( $ids as $id ) {
			$term = function_exists( 'ab_post_hero' ) ? ab_post_hero( $id ) : null;
			$heroes[ $term ? 't' . $term->term_id : 'p' . $id ] = true;
		}
	}
	return count( $heroes );
}

/** "1 hero" / "4 heroes" (RW draft: "Intwari 1" / "Intwari 4"). */
function ab_hero_count_label( $n ) {
	$n = (int) $n;
	if ( 'rw' === ab_lang() ) {
		return 'Intwari ' . $n;
	}
	return 1 === $n ? '1 hero' : $n . ' heroes';
}

/**
 * Pin places that do not cover each other: array( 'RW' => array( x, y ) ), in map units.
 *
 * @param array $codes Country codes that get a pin.
 * @param float $gap   Smallest distance between two pin centres, in map units.
 */
function ab_map_spread( $codes, $gap ) {
	$map = ab_map_data();
	$pos = array();
	foreach ( $codes as $code ) {
		$pos[ $code ] = array( (float) $map['countries'][ $code ]['x'], (float) $map['countries'][ $code ]['y'] );
	}
	$half = $gap / 2;
	for ( $round = 0; $round < 300; $round++ ) {
		$moved = false;
		foreach ( $codes as $i => $a ) {
			foreach ( array_slice( $codes, $i + 1 ) as $b ) {
				$dx = $pos[ $b ][0] - $pos[ $a ][0];
				$dy = $pos[ $b ][1] - $pos[ $a ][1];
				$d  = sqrt( $dx * $dx + $dy * $dy );
				if ( $d >= $gap - 0.1 ) {
					continue;
				}
				if ( $d < 0.01 ) {
					$dx = 1;
					$dy = 0;
					$d  = 1;
				}
				$push          = ( $gap - $d ) / 2;
				$pos[ $a ][0] -= $dx / $d * $push;
				$pos[ $a ][1] -= $dy / $d * $push;
				$pos[ $b ][0] += $dx / $d * $push;
				$pos[ $b ][1] += $dy / $d * $push;
				$moved         = true;
			}
		}
		foreach ( $codes as $code ) {
			$pos[ $code ][0] = max( $half, min( $map['w'] - $half, $pos[ $code ][0] ) );
			$pos[ $code ][1] = max( $half, min( $map['h'] - $half, $pos[ $code ][1] ) );
		}
		if ( ! $moved ) {
			break;
		}
	}
	return $pos;
}

/** Lines from moved pins back to their countries, as SVG. */
function ab_map_leaders( $spread, $class ) {
	$map = ab_map_data();
	$out = '';
	foreach ( $spread as $code => $p ) {
		$c = $map['countries'][ $code ];
		if ( hypot( $p[0] - $c['x'], $p[1] - $c['y'] ) < 3 ) {
			continue;
		}
		$out .= sprintf( '<line x1="%1$s" y1="%2$s" x2="%3$s" y2="%4$s"/><circle cx="%1$s" cy="%2$s" r="2"/>', $c['x'], $c['y'], round( $p[0], 1 ), round( $p[1], 1 ) );
	}
	return '<g class="ab-map__lead ' . esc_attr( $class ) . '">' . $out . '</g>';
}

/** The map block: the world with pins, and the list of countries under it. */
function ab_render_map() {
	$map    = ab_map_data();
	$counts = ab_map_counts();
	$rw     = 'rw' === ab_lang();
	$w      = (int) $map['w'];
	$h      = (int) $map['h'];
	$codes  = array_keys( array_intersect_key( $counts, $map['countries'] ) );
	$wide   = ab_map_spread( $codes, 32 );
	$phone  = ab_map_spread( $codes, 49 );
	$total  = ab_map_total_heroes();

	ob_start();
	?>
	<section class="ab-map" aria-label="<?php echo esc_attr( $rw ? 'Ikarita y\'isi' : 'World map' ); ?>">
		<div class="ab-map__stage">
			<div class="ab-map__canvas" style="aspect-ratio: <?php echo (int) $w; ?> / <?php echo (int) $h; ?>;">
				<svg class="ab-map__svg" viewBox="0 0 <?php echo (int) $w; ?> <?php echo (int) $h; ?>" role="img" aria-hidden="true" focusable="false">
					<path class="ab-map__sea" d="<?php echo esc_attr( $map['sphere'] ); ?>"/>
					<path class="ab-map__grid" d="<?php echo esc_attr( $map['grid'] ); ?>"/>
					<?php foreach ( $map['countries'] as $code => $c ) : ?>
						<?php if ( isset( $counts[ $code ] ) ) : ?>
							<a href="<?php echo esc_url( ab_country_url( $code ) ); ?>" tabindex="-1"><path class="ab-map__land is-on" d="<?php echo esc_attr( $c['d'] ); ?>"><title><?php echo esc_html( ab_heroes_in( $code ) ); ?></title></path></a>
						<?php else : ?>
							<path class="ab-map__land" d="<?php echo esc_attr( $c['d'] ); ?>"><title><?php echo esc_html( ab_country_name( $code ) ); ?></title></path>
						<?php endif; ?>
					<?php endforeach; ?>
					<?php echo ab_map_leaders( $wide, 'is-wide' ) . ab_map_leaders( $phone, 'is-phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</svg>
				<?php foreach ( $codes as $code ) : ?>
					<?php $n = $counts[ $code ]; ?>
					<a class="ab-map__pin" href="<?php echo esc_url( ab_country_url( $code ) ); ?>" style="<?php echo esc_attr( sprintf( '--x:%s%%;--y:%s%%;--px:%s%%;--py:%s%%', round( $wide[ $code ][0] / $w * 100, 2 ), round( $wide[ $code ][1] / $h * 100, 2 ), round( $phone[ $code ][0] / $w * 100, 2 ), round( $phone[ $code ][1] / $h * 100, 2 ) ) ); ?>">
						<b><?php echo (int) $n['heroes']; ?></b>
						<span class="ab-map__tip"><?php echo ab_flag( $code, 'ab-map__flag' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( ab_heroes_in( $code ) ); ?> &middot; <?php echo esc_html( ab_hero_count_label( $n['heroes'] ) ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
			<p class="ab-map__legend">
				<span class="ab-map__dot" aria-hidden="true">3</span>
				<span><?php echo esc_html( $rw ? 'Umubare w\'intwari mu gihugu. Kanda ku gihugu urebe intwari zacyo.' : 'Number of heroes in the country. Click a country to meet its heroes.' ); ?></span>
			</p>
			<p class="ab-map__note"><?php echo esc_html( $rw ? 'Iyi ni ikarita ya Equal Earth: buri gihugu kigaragara mu bunini bwacyo nyakuri ugereranyije n\'ibindi.' : 'This is the Equal Earth map: every country is drawn at its true size compared with the others.' ); ?></p>
		</div>

		<div class="ab-map__list">
			<h2><?php echo esc_html( $rw ? 'Ibihugu biri ku ikarita' : 'Countries on the map' ); ?></h2>
			<p class="ab-map__total"><?php echo esc_html( $rw ? sprintf( 'Intwari %1$d mu bihugu %2$d', $total, count( $counts ) ) : sprintf( '%1$s in %2$s', ab_hero_count_label( $total ), 1 === count( $counts ) ? '1 country' : count( $counts ) . ' countries' ) ); ?></p>
			<?php if ( $counts ) : ?>
				<ul>
					<?php foreach ( $counts as $code => $n ) : ?>
						<li><a href="<?php echo esc_url( ab_country_url( $code ) ); ?>"><?php echo ab_flag( $code, 'ab-map__flag' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( ab_country_name( $code ) ); ?></span><b><?php echo esc_html( ab_hero_count_label( $n['heroes'] ) ); ?></b></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<p class="ab-map__note"><?php echo esc_html( $rw ? 'Intwari ibarwa mu gihugu ikomokamo no mu gihugu ikoreramo.' : 'A hero counts in their home country and in the country where they serve.' ); ?></p>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
