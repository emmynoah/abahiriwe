<?php
/**
 * The Abahiriwe Map (/map/): a map of Africa with a pin on every country that has heroes.
 *
 * - Built from the countries every story already carries (ab_country nationality + ab_serves_in),
 *   the same index the country galleries use (ab_country_index()), so a two-flag hero shows in both countries.
 * - The pin shows how many heroes; clicking a pin, a country or a row of the list opens /heroes/<country>/.
 * - Static inline SVG, no map service, no API key, no script: the page is the same for every visitor
 *   of a language (page-cache safe).
 * - Shapes: assets/map/africa.json, made once from Natural Earth (public domain) via the world-atlas
 *   package (ISC): Mercator, 1000 wide, simplified. Somaliland is drawn as part of Somalia.
 * - Town pins come later: stories can now carry a town or city (field ab_town), shown nowhere yet.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/** Map shapes: array( 'w', 'h', 'countries' => array( 'RW' => array( 'd', 'x', 'y' ) ) ). */
function ab_map_data() {
	static $data = null;
	if ( null === $data ) {
		$raw  = file_get_contents( get_template_directory() . '/assets/map/africa.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$data = $raw ? json_decode( $raw, true ) : null;
		if ( ! is_array( $data ) || empty( $data['countries'] ) ) {
			$data = array( 'w' => 1000, 'h' => 1000, 'countries' => array() );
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

/** The map block: Africa with pins, and the list of countries beside it. */
function ab_render_map() {
	$map    = ab_map_data();
	$counts = ab_map_counts();
	$rw     = 'rw' === ab_lang();
	$w      = (int) $map['w'];
	$h      = (int) $map['h'];
	$africa = array_intersect_key( $counts, $map['countries'] );
	$away   = array_diff_key( $counts, $map['countries'] );
	$total  = ab_map_total_heroes();

	ob_start();
	?>
	<section class="ab-map" aria-label="<?php echo esc_attr( $rw ? 'Ikarita ya Afurika' : 'Map of Africa' ); ?>">
		<div class="ab-map__stage">
			<div class="ab-map__canvas" style="aspect-ratio: <?php echo (int) $w; ?> / <?php echo (int) $h; ?>;">
				<svg class="ab-map__svg" viewBox="0 0 <?php echo (int) $w; ?> <?php echo (int) $h; ?>" role="img" aria-hidden="true" focusable="false">
					<?php foreach ( $map['countries'] as $code => $c ) : ?>
						<?php if ( isset( $counts[ $code ] ) ) : ?>
							<a href="<?php echo esc_url( ab_country_url( $code ) ); ?>" tabindex="-1"><path class="ab-map__land is-on" d="<?php echo esc_attr( $c['d'] ); ?>"><title><?php echo esc_html( ab_heroes_in( $code ) ); ?></title></path></a>
						<?php else : ?>
							<path class="ab-map__land" d="<?php echo esc_attr( $c['d'] ); ?>"><title><?php echo esc_html( ab_country_name( $code ) ); ?></title></path>
						<?php endif; ?>
					<?php endforeach; ?>
				</svg>
				<?php foreach ( $africa as $code => $n ) : ?>
					<?php $c = $map['countries'][ $code ]; ?>
					<a class="ab-map__pin" href="<?php echo esc_url( ab_country_url( $code ) ); ?>" style="left: <?php echo esc_attr( round( $c['x'] / $w * 100, 2 ) ); ?>%; top: <?php echo esc_attr( round( $c['y'] / $h * 100, 2 ) ); ?>%;">
						<b><?php echo (int) $n['heroes']; ?></b>
						<span class="ab-map__tip"><?php echo ab_flag( $code, 'ab-map__flag' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( ab_heroes_in( $code ) ); ?> &middot; <?php echo esc_html( ab_hero_count_label( $n['heroes'] ) ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
			<p class="ab-map__legend">
				<span class="ab-map__dot" aria-hidden="true">3</span>
				<?php echo esc_html( $rw ? 'Umubare w\'intwari mu gihugu. Kanda ku gihugu urebe intwari zacyo.' : 'Number of heroes in the country. Click a country to meet its heroes.' ); ?>
			</p>
		</div>

		<aside class="ab-map__list">
			<h2><?php echo esc_html( $rw ? 'Ibihugu biri ku ikarita' : 'Countries on the map' ); ?></h2>
			<p class="ab-map__total"><?php echo esc_html( $rw ? sprintf( 'Intwari %1$d mu bihugu %2$d', $total, count( $counts ) ) : sprintf( '%1$s in %2$s', ab_hero_count_label( $total ), 1 === count( $counts ) ? '1 country' : count( $counts ) . ' countries' ) ); ?></p>
			<?php if ( $africa ) : ?>
				<ul>
					<?php foreach ( $africa as $code => $n ) : ?>
						<li><a href="<?php echo esc_url( ab_country_url( $code ) ); ?>"><?php echo ab_flag( $code, 'ab-map__flag' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( ab_country_name( $code ) ); ?></span><b><?php echo esc_html( ab_hero_count_label( $n['heroes'] ) ); ?></b></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( $away ) : ?>
				<h3><?php echo esc_html( $rw ? 'Intwari zo mu bindi bice by\'isi' : 'Heroes in the rest of the world' ); ?></h3>
				<ul>
					<?php foreach ( $away as $code => $n ) : ?>
						<li><a href="<?php echo esc_url( ab_country_url( $code ) ); ?>"><?php echo ab_flag( $code, 'ab-map__flag' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( ab_country_name( $code ) ); ?></span><b><?php echo esc_html( ab_hero_count_label( $n['heroes'] ) ); ?></b></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<p class="ab-map__note"><?php echo esc_html( $rw ? 'Intwari ibarwa mu gihugu ikomokamo no mu gihugu ikoreramo.' : 'A hero counts in their home country and in the country where they serve.' ); ?></p>
		</aside>
	</section>
	<?php
	return ob_get_clean();
}
