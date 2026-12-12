<?php
/**
 * Homepage: featured story, community box, topics, latest stories, award, calls to action.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

get_header();

$sticky   = get_option( 'sticky_posts' );
$featured = null;
if ( $sticky ) {
	$q = get_posts( array( 'post__in' => $sticky, 'numberposts' => 1, 'ignore_sticky_posts' => true ) );
	$featured = $q ? $q[0] : null;
}
if ( ! $featured ) {
	$q = get_posts( array( 'numberposts' => 1 ) );
	$featured = $q ? $q[0] : null;
}
$latest = get_posts(
	array(
		'numberposts' => 8,
		'exclude'     => $featured ? array( $featured->ID ) : array(),
	)
);
$posts_page = (int) get_option( 'page_for_posts' );
$stories_url = $posts_page ? get_permalink( $posts_page ) : home_url( '/' );
?>
<main id="main" class="ab-wrap">
	<section class="ab-top">
		<?php if ( $featured ) : ?>
			<article class="ab-feature<?php echo has_post_thumbnail( $featured ) ? ' has-media' : ''; ?>">
				<?php if ( has_post_thumbnail( $featured ) ) : ?>
					<a class="ab-feature__media" href="<?php echo esc_url( get_permalink( $featured ) ); ?>" tabindex="-1" aria-hidden="true"<?php echo ab_crop_style( $featured->ID ); ?>>
						<?php echo get_the_post_thumbnail( $featured, 'large', array( 'class' => 'ab-feature__img', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
					</a>
				<?php endif; ?>
				<div class="ab-feature__body">
					<span class="ab-pill"><?php ab_e( 'featured' ); ?></span>
					<h2><a href="<?php echo esc_url( get_permalink( $featured ) ); ?>"><?php echo esc_html( get_the_title( $featured ) ); ?></a></h2>
					<p><?php echo esc_html( ab_feature_dek( $featured ) ); ?></p>
					<div class="ab-feature__cta">
						<a class="ab-btn ab-btn--amber" href="<?php echo esc_url( get_permalink( $featured ) ); ?>"><?php ab_e( 'read_full' ); ?> <?php echo ab_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
					</div>
				</div>
			</article>
		<?php else : ?>
			<article class="ab-feature">
				<div class="ab-feature__body">
					<span class="ab-pill"><?php ab_e( 'tagline' ); ?></span>
					<h1><?php ab_e( 'know_someone' ); ?></h1>
					<p><?php ab_e( 'no_stories' ); ?></p>
					<div class="ab-feature__cta"><a class="ab-btn ab-btn--amber" href="<?php echo esc_url( ab_write_url() ); ?>"><?php ab_e( 'write_first' ); ?></a></div>
				</div>
			</article>
		<?php endif; ?>

		<div class="ab-side">
			<?php if ( ! is_user_logged_in() ) : ?>
				<div class="ab-join">
					<div class="ab-join__head"><?php echo ab_icon( 'people', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php ab_e( 'join_title' ); ?></div>
					<div class="ab-join__body">
						<p><?php ab_e( 'join_text' ); ?></p>
						<a class="ab-btn ab-btn--amber" href="<?php echo esc_url( wp_registration_url() ); ?>"><?php ab_e( 'create_account' ); ?> <?php echo ab_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
					</div>
				</div>
			<?php endif; ?>
			<div class="ab-now">
				<h3><?php ab_e( 'happening' ); ?></h3>
				<ul>
					<li><a href="<?php echo esc_url( ab_page_url( 'awards' ) ); ?>"><?php echo ab_icon( 'trophy', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php ab_e( 'nominate' ); ?></span></a></li>
					<li><a href="<?php echo esc_url( ab_page_url( 'learn' ) ); ?>"><?php echo ab_icon( 'check', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php ab_e( 'take_test' ); ?></span></a></li>
					<li><a href="<?php echo esc_url( ab_write_url() ); ?>"><?php echo ab_icon( 'pen', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php ab_e( 'share_story' ); ?></span></a></li>
				</ul>
			</div>
			<?php $side_stories = array_slice( $latest, 0, 4 ); // Filled automatically: newest hero stories, featured one left out. ?>
			<?php if ( $side_stories ) : ?>
				<section class="ab-now ab-side-stories" aria-label="<?php echo esc_attr( ab_t( 'more_stories' ) ); ?>">
					<h3><?php ab_e( 'more_stories' ); ?></h3>
					<?php foreach ( $side_stories as $s ) : ?>
						<?php $stopic = ab_post_topic( $s->ID ); ?>
						<a class="ab-side-story" href="<?php echo esc_url( get_permalink( $s ) ); ?>">
							<?php if ( has_post_thumbnail( $s ) ) : ?>
								<span class="ab-side-story__img"<?php echo ab_crop_style( $s->ID ); ?>><?php echo get_the_post_thumbnail( $s, 'medium', array( 'loading' => 'lazy', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<?php endif; ?>
							<span class="ab-side-story__text">
								<?php if ( $stopic ) : ?>
									<span class="ab-kicker"><?php echo esc_html( ab_cat_name( $stopic ) ); ?></span>
								<?php endif; ?>
								<strong><?php echo esc_html( get_the_title( $s ) ); ?></strong>
							</span>
						</a>
					<?php endforeach; ?>
				</section>
			<?php endif; ?>
		</div>
	</section>

	<nav class="ab-topics" aria-label="<?php echo esc_attr( ab_t( 'topics' ) ); ?>">
		<a class="is-on" href="<?php echo esc_url( $stories_url ); ?>"><?php echo ab_icon( 'grid' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php ab_e( 'all_stories' ); ?></a>
		<?php foreach ( ab_topics() as $slug => $t ) : ?>
			<?php $term = get_category_by_slug( $slug ); ?>
			<?php if ( $term ) : ?>
				<a href="<?php echo esc_url( get_category_link( $term ) ); ?>"><?php echo ab_icon( $t[2] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( ab_cat_name( $term ) ); ?></a>
			<?php endif; ?>
		<?php endforeach; ?>
		<a href="<?php echo esc_url( ab_page_url( 'community' ) ); ?>"><?php echo ab_icon( 'people' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php ab_e( 'community' ); ?></a>
	</nav>

	<section class="ab-sec">
		<div class="ab-sec__head">
			<h2><?php ab_e( 'latest' ); ?></h2>
			<a href="<?php echo esc_url( $stories_url ); ?>"><?php ab_e( 'view_all' ); ?> &rarr;</a>
		</div>
		<?php if ( $latest ) : ?>
			<div class="ab-grid">
				<?php foreach ( $latest as $p ) : ?>
					<?php ab_card( $p ); ?>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="ab-empty"><?php ab_e( 'no_stories' ); ?></div>
		<?php endif; ?>
	</section>

	<?php ab_ad( 'ad-home' ); ?>

	<section class="ab-award">
		<div>
			<span class="ab-pill"><?php ab_e( 'award_kicker' ); ?></span>
			<h2><?php ab_e( 'award_title' ); ?></h2>
			<p><?php ab_e( 'award_text' ); ?></p>
			<a class="ab-btn ab-btn--amber" href="<?php echo esc_url( ab_page_url( 'awards' ) ); ?>"><?php ab_e( 'award_cta' ); ?></a>
		</div>
		<div class="ab-award__trio">
			<div><b><?php ab_e( 'award_story' ); ?></b><span><?php ab_e( 'award_story_s' ); ?></span></div>
			<div><b><?php ab_e( 'award_creator' ); ?></b><span><?php ab_e( 'award_creator_s' ); ?></span></div>
			<div><b><?php ab_e( 'award_hero' ); ?></b><span><?php ab_e( 'award_hero_s' ); ?></span></div>
		</div>
	</section>

	<section class="ab-ctas">
		<div class="ab-cta ab-cta--amber">
			<h2><?php ab_e( 'know_someone' ); ?></h2>
			<p><?php ab_e( 'know_text' ); ?></p>
			<a class="ab-btn ab-btn--amber" href="<?php echo esc_url( ab_write_url() ); ?>"><?php ab_e( 'write_story' ); ?></a>
		</div>
		<div class="ab-cta ab-cta--purple">
			<h2><?php ab_e( 'become_creator' ); ?></h2>
			<p><?php ab_e( 'creator_text' ); ?></p>
			<a class="ab-btn ab-btn--purple" href="<?php echo esc_url( ab_page_url( 'write' ) ); ?>"><?php ab_e( 'how_it_works' ); ?></a>
		</div>
	</section>
</main>
<?php
get_footer();
