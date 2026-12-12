<?php
/**
 * More galleries: heroes by country, by topic, and one gallery per hero.
 * Args: country (ISO code to leave out), topic (term id to leave out), hero (term id to leave out), full (bool: the Explore page).
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

$skip_country = isset( $args['country'] ) ? $args['country'] : '';
$skip_topic   = isset( $args['topic'] ) ? (int) $args['topic'] : 0;
$skip_hero    = isset( $args['hero'] ) ? (int) $args['hero'] : 0;
$full         = ! empty( $args['full'] );

$countries = array();
foreach ( ab_country_index() as $c => $ids ) {
	if ( $c !== $skip_country ) {
		$countries[ $c ] = $ids;
	}
}
$topic_gals = ab_topic_galleries( $skip_topic );
$hero_gals  = ab_hero_galleries( $full ? 0 : 12, $skip_hero );
$parts      = array();
ob_start();
?>
<?php if ( $countries ) : ?>
	<section class="ab-sec ab-gsec">
		<div class="ab-sec__head">
			<h2><?php ab_e( $full ? 'by_country' : 'more_countries' ); ?></h2>
			<?php if ( ! $full ) : ?><a href="<?php echo esc_url( ab_galleries_url() ); ?>"><?php ab_e( 'all_galleries' ); ?> &rarr;</a><?php endif; ?>
		</div>
		<div class="ab-gcountries">
			<?php foreach ( $countries as $c => $ids ) : ?>
				<?php $covers = array_slice( $ids, 0, 3 ); ?>
				<a class="ab-gcountry" href="<?php echo esc_url( ab_country_url( $c ) ); ?>">
					<span class="ab-gcountry__pics ab-gcountry__pics--<?php echo (int) count( $covers ); ?>">
						<?php foreach ( $covers as $cid ) : ?>
							<?php $u = ab_cover_url( $cid, 'medium' ); ?>
							<?php if ( $u ) : ?><img src="<?php echo esc_url( $u ); ?>" alt="" loading="lazy" decoding="async"><?php endif; ?>
						<?php endforeach; ?>
					</span>
					<span class="ab-gcountry__name"><?php echo ab_flag( $c, 'ab-gcountry__flag' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><b><?php echo esc_html( ab_heroes_in( $c ) ); ?></b></span>
					<span class="ab-gcountry__count"><?php echo esc_html( ab_count_label( count( $ids ) ) ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>
<?php $parts['countries'] = ob_get_clean(); ob_start(); ?>
<?php if ( $topic_gals ) : ?>
	<section class="ab-sec ab-gsec">
		<div class="ab-sec__head">
			<h2><?php ab_e( $full ? 'by_topic' : 'more_topics' ); ?></h2>
		</div>
		<div class="ab-gtopics">
			<?php foreach ( $topic_gals as $tg ) : ?>
				<?php $u = ab_cover_url( $tg['post'], 'medium_large' ); ?>
				<a class="ab-gtopic" href="<?php echo esc_url( get_category_link( $tg['term'] ) ); ?>">
					<?php if ( $u ) : ?><img src="<?php echo esc_url( $u ); ?>" alt="" loading="lazy" decoding="async"><?php endif; ?>
					<span class="ab-gtopic__body"><b><?php echo esc_html( ab_cat_name( $tg['term'] ) ); ?></b><small><?php echo esc_html( ab_count_label( $tg['term']->count ) ); ?></small></span>
				</a>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>
<?php $parts['topics'] = ob_get_clean(); ob_start(); ?>
<?php if ( $hero_gals ) : ?>
	<section class="ab-sec ab-gsec">
		<div class="ab-sec__head">
			<h2><?php ab_e( $full ? 'by_hero' : 'more_heroes' ); ?></h2>
		</div>
		<div class="ab-gheroes">
			<?php foreach ( $hero_gals as $hg ) : ?>
				<?php $u = ab_cover_url( $hg['post'], 'medium' ); ?>
				<a class="ab-ghero" href="<?php echo esc_url( get_term_link( $hg['term'] ) ); ?>">
					<span class="ab-ghero__pic"><?php if ( $u ) : ?><img src="<?php echo esc_url( $u ); ?>" alt="" loading="lazy" decoding="async"><?php endif; ?>
						<?php $hc = ab_story_countries( $hg['post'] ); ?>
						<?php if ( $hc ) : ?><span class="ab-ghero__flag"><?php echo ab_flag( $hc[0] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><?php endif; ?>
					</span>
					<b><?php echo esc_html( $hg['term']->name ); ?></b>
					<small><?php echo esc_html( ab_count_label( $hg['term']->count ) ); ?></small>
				</a>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>
<?php
$parts['heroes'] = ob_get_clean();
// Explore page: hero circles first (like Instagram stories); elsewhere countries first.
$order = $full ? array( 'heroes', 'countries', 'topics' ) : array( 'countries', 'topics', 'heroes' );
foreach ( $order as $k ) {
	echo $parts[ $k ]; // phpcs:ignore WordPress.Security.EscapeOutput
}
