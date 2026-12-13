<?php
/**
 * Site footer: a big news-site footer (like CNN's). Search on top, then a column per topic
 * with its newest stories (automatic from categories), then site, take-part and about links,
 * then the brand line and copyright.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

// Topic columns: every topic that has stories, in the site's topic order, newest 4 stories each.
$ab_foot_topics = array();
$ab_order       = array_keys( ab_topics() );
$ab_cats        = get_categories(
	array(
		'hide_empty' => true,
		'exclude'    => array( (int) get_option( 'default_category' ) ),
	)
);
usort(
	$ab_cats,
	function ( $a, $b ) use ( $ab_order ) {
		$ia = array_search( $a->slug, $ab_order, true );
		$ib = array_search( $b->slug, $ab_order, true );
		$ia = false === $ia ? 99 : $ia;
		$ib = false === $ib ? 99 : $ib;
		return $ia === $ib ? strcmp( $a->name, $b->name ) : $ia - $ib;
	}
);
foreach ( $ab_cats as $ab_cat ) {
	if ( in_array( $ab_cat->slug, array( 'blog', 'uncategorized' ), true ) ) {
		continue;
	}
	$ab_foot_topics[] = array(
		'term'  => $ab_cat,
		'posts' => get_posts(
			array(
				'numberposts'      => 4,
				'category'         => $ab_cat->term_id,
				'suppress_filters' => false,
			)
		),
	);
}
$ab_posts_page = (int) get_option( 'page_for_posts' );
$ab_explore    = array(
	'home'      => home_url( '/' ),
	'stories'   => $ab_posts_page ? get_permalink( $ab_posts_page ) : home_url( '/stories/' ),
	'galleries' => ab_galleries_url(),
	'learn'     => ab_page_url( 'learn' ),
	'community' => ab_page_url( 'community' ),
	'map'       => ab_page_url( 'map' ),
	'awards'    => ab_page_url( 'awards' ),
);
// Every topic, even one still waiting for its first story (links to the topic page).
$ab_alltopics  = array();
foreach ( array_keys( ab_topics() ) as $ab_slug ) {
	$ab_term = get_category_by_slug( $ab_slug );
	if ( $ab_term ) {
		$ab_alltopics[ ab_cat_name( $ab_term ) ] = get_category_link( $ab_term );
	}
}
$ab_takepart   = array(
	'write_story' => ab_write_url(),
	'creators'    => ab_page_url( 'contributors' ),
	'advertise'   => ab_page_url( 'advertise' ),
);
$ab_about      = array(
	'about'     => ab_page_url( 'about' ),
	'editorial' => ab_page_url( 'editorial-standards' ),
	'privacy'   => ab_page_url( 'privacy' ),
);
?>
<footer class="ab-footer">
	<div class="ab-wrap">
		<form class="ab-footer__search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="ab-foot-q"><?php ab_e( 'search' ); ?></label>
			<input id="ab-foot-q" type="search" name="s" placeholder="<?php echo esc_attr( ab_t( 'search_ph' ) ); ?>">
			<button type="submit" aria-label="<?php echo esc_attr( ab_t( 'search' ) ); ?>"><?php echo ab_icon( 'search', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		</form>

		<div class="ab-footer__cols">
			<?php foreach ( $ab_foot_topics as $ab_col ) : ?>
				<nav class="ab-footer__col" aria-label="<?php echo esc_attr( ab_cat_name( $ab_col['term'] ) ); ?>">
					<h2><a href="<?php echo esc_url( get_category_link( $ab_col['term'] ) ); ?>"><?php echo esc_html( ab_cat_name( $ab_col['term'] ) ); ?></a></h2>
					<ul>
						<?php foreach ( $ab_col['posts'] as $ab_p ) : ?>
							<li><a href="<?php echo esc_url( get_permalink( $ab_p ) ); ?>"><?php echo esc_html( ab_short_title( $ab_p ) ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endforeach; ?>

			<?php if ( $ab_alltopics ) : ?>
				<nav class="ab-footer__col" aria-label="<?php echo esc_attr( ab_t( 'topics' ) ); ?>">
					<h2><?php ab_e( 'topics' ); ?></h2>
					<ul>
						<?php foreach ( $ab_alltopics as $ab_name => $ab_url ) : ?>
							<li><a href="<?php echo esc_url( $ab_url ); ?>"><?php echo esc_html( $ab_name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>

			<?php
			foreach ( array( 'foot_explore' => $ab_explore, 'foot_takepart' => $ab_takepart, 'foot_about' => $ab_about ) as $ab_head => $ab_links ) :
				?>
				<nav class="ab-footer__col" aria-label="<?php echo esc_attr( ab_t( $ab_head ) ); ?>">
					<h2><?php ab_e( $ab_head ); ?></h2>
					<ul>
						<?php foreach ( $ab_links as $ab_key => $ab_url ) : ?>
							<li><a href="<?php echo esc_url( $ab_url ); ?>"><?php echo esc_html( ab_t( $ab_key ) ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endforeach; ?>
		</div>

		<div class="ab-footer__base">
			<div class="ab-footer__brand">
				<a class="ab-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php echo ab_logo_img( 'white' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</a>
				<span class="ab-footer__product"><?php ab_e( 'teebah' ); ?></span>
			</div>
			<span class="ab-footer__copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Teebah Media Village</span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
