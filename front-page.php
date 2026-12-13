<?php
/**
 * Homepage (news-site layout): left column = top stories slider, topics, latest stories, topic sections;
 * right = the standard sidebar (ad, then More hero stories). Then the award and calls to action.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

get_header();

// Top stories slider: pinned (sticky) stories first, then the newest, up to 5 slides.
$slides = ab_top_stories( 5 );
$latest = get_posts(
	array(
		'numberposts' => 6,
		'exclude'     => $slides ? array( $slides[0]->ID ) : array(),
	)
);
// Sidebar cards: stories that are not in the slider; if there are too few, any of the latest.
$slide_ids = wp_list_pluck( $slides, 'ID' );
$side      = array_values( array_filter( $latest, function ( $p ) use ( $slide_ids ) { return ! in_array( $p->ID, $slide_ids, true ); } ) );
$side      = array_slice( count( $side ) >= 2 ? $side : $latest, 0, 2 );
// Latest grid shows full rows of 3 only (3 or 6 stories), so it never ends on a lonely card.
if ( count( $latest ) > 3 ) {
	$latest = array_slice( $latest, 0, (int) ( floor( count( $latest ) / 3 ) * 3 ) );
}
// Topic sections under the latest stories (news-site style): topics with at least 3 stories, newest first, one full row each.
$topic_secs = array();
foreach ( ab_topics() as $slug => $t ) {
	$term = get_category_by_slug( $slug );
	if ( ! $term || ! $term->count ) {
		continue;
	}
	$tp = get_posts( array( 'numberposts' => 3, 'category' => $term->term_id ) );
	if ( count( $tp ) >= 3 ) {
		$topic_secs[] = array( 'term' => $term, 'posts' => $tp, 'newest' => strtotime( $tp[0]->post_date_gmt ) );
	}
}
usort( $topic_secs, function ( $a, $b ) { return $b['newest'] - $a['newest']; } );
$topic_secs = array_slice( $topic_secs, 0, 4 );
$posts_page = (int) get_option( 'page_for_posts' );
$stories_url = $posts_page ? get_permalink( $posts_page ) : home_url( '/' );
?>
<main id="main" class="ab-wrap ab-home">
	<section class="ab-top">
		<div class="ab-maincol">
	<?php if ( $slides ) : ?>
		<?php $n = count( $slides ); ?>
		<div class="ab-slider" data-ab-slider>
			<section class="ab-hero" aria-roledescription="carousel" aria-label="<?php echo esc_attr( ab_t( 'top_stories' ) ); ?>">
				<div class="ab-slider__stage">
					<?php foreach ( $slides as $i => $s ) : ?>
						<?php $topic = ab_post_topic( $s->ID ); ?>
						<article class="ab-slide<?php echo 0 === $i ? ' is-on' : ''; ?>" id="ab-slide-<?php echo (int) $i; ?>" role="tabpanel" aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( ab_t( 'story_n_of' ), $i + 1, $n ) ); ?>"<?php echo 0 === $i ? '' : ' aria-hidden="true"'; ?>>
							<?php if ( has_post_thumbnail( $s ) ) : // Blurred copy of the photo fills the whole banner behind the text. ?>
								<span class="ab-slide__bg" aria-hidden="true"><?php echo get_the_post_thumbnail( $s, 'medium', array( 'alt' => '', 'loading' => 0 === $i ? 'eager' : 'lazy' ) ); ?></span>
							<?php endif; ?>
							<a class="ab-slide__media" href="<?php echo esc_url( get_permalink( $s ) ); ?>" tabindex="-1" aria-hidden="true" style="--ab-slide-pos: <?php echo esc_attr( ab_slide_focus( $s ) ); ?>; --ab-slide-zoom: <?php echo esc_attr( ab_slide_zoom( $s ) ); ?>">
								<?php $slide_img = ab_slide_image( $s ); ?>
								<?php if ( $slide_img ) : ?>
									<img class="ab-slide__img" src="<?php echo esc_url( $slide_img ); ?>" alt="" loading="<?php echo 0 === $i ? 'eager' : 'lazy'; ?>" decoding="async">
								<?php elseif ( has_post_thumbnail( $s ) ) : ?>
									<?php
									echo get_the_post_thumbnail(
										$s,
										'full',
										array(
											'class'         => 'ab-slide__img',
											'alt'           => '',
											'loading'       => 0 === $i ? 'eager' : 'lazy',
											'fetchpriority' => 0 === $i ? 'high' : 'low',
											'sizes'         => '(max-width: 640px) 100vw, 60vw',
										)
									);
									?>
								<?php endif; ?>
							</a>
							<div class="ab-slide__body">
								<div class="ab-slide__meta">
									<?php if ( $topic ) : ?>
										<span class="ab-pill"><?php echo esc_html( ab_cat_name( $topic ) ); ?></span>
									<?php endif; ?>
									<?php echo ab_country_tag( $s, 'dark' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								</div>
								<h2><a href="<?php echo esc_url( get_permalink( $s ) ); ?>"<?php echo 0 === $i ? '' : ' tabindex="-1"'; ?>><?php echo esc_html( get_the_title( $s ) ); ?></a></h2>
								<?php $dek = ab_feature_dek( $s ); ?>
								<?php if ( $dek ) : ?>
									<p class="ab-slide__dek"><?php echo esc_html( $dek ); ?></p>
								<?php endif; ?>
								<?php // One button only: readers open the article (Emmanuel, 2026-12-13: no "Watch highlights"). ?>
								<a class="ab-btn ab-btn--amber ab-slide__cta" href="<?php echo esc_url( get_permalink( $s ) ); ?>"<?php echo 0 === $i ? '' : ' tabindex="-1"'; ?>><?php ab_e( 'read_full' ); ?> <?php echo ab_icon( 'arrow', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
							</div>
						</article>
					<?php endforeach; ?>
					<?php if ( $n > 1 ) : ?>
						<div class="ab-hero__ctl">
							<button type="button" class="ab-hero__arrow" data-ab-prev aria-label="<?php echo esc_attr( ab_t( 'prev_story' ) ); ?>"><?php echo ab_icon( 'chev-left', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
							<?php foreach ( $slides as $i => $s ) : ?>
								<button type="button" class="ab-hero__dot" aria-controls="ab-slide-<?php echo (int) $i; ?>" aria-label="<?php echo esc_attr( sprintf( ab_t( 'story_n_of' ), $i + 1, $n ) ); ?>"<?php echo 0 === $i ? ' aria-current="true"' : ''; ?>></button>
							<?php endforeach; ?>
							<button type="button" class="ab-hero__arrow" data-ab-next aria-label="<?php echo esc_attr( ab_t( 'next_story' ) ); ?>"><?php echo ab_icon( 'chev-right', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
							<button type="button" class="ab-hero__arrow ab-slider__btn" data-ab-pause aria-label="<?php echo esc_attr( ab_t( 'pause_slides' ) ); ?>" data-label-pause="<?php echo esc_attr( ab_t( 'pause_slides' ) ); ?>" data-label-play="<?php echo esc_attr( ab_t( 'play_slides' ) ); ?>"><span class="ab-i-pause"><?php echo ab_icon( 'pause', 12 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><span class="ab-i-play"><?php echo ab_icon( 'play', 12 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></button>
						</div>
					<?php endif; ?>
				</div>
			</section>

			<?php if ( $n > 1 ) : // Featured Heroes: one numbered avatar per slide; the one on screen is highlighted. ?>
				<section class="ab-featured" aria-label="<?php echo esc_attr( ab_t( 'featured_heroes' ) ); ?>">
					<div class="ab-featured__in">
						<a class="ab-featured__title" href="<?php echo esc_url( ab_galleries_url() ); ?>">
							<span><?php ab_e( 'featured_heroes' ); ?></span>
							<i aria-hidden="true"><?php echo ab_icon( 'chev-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></i>
						</a>
						<div class="ab-featured__list ab-slider__tabs" role="tablist" aria-label="<?php echo esc_attr( ab_t( 'featured_heroes' ) ); ?>">
							<?php foreach ( $slides as $i => $s ) : ?>
								<?php $name = trim( strtok( ab_short_title( $s ), ',' ) ); // Name only ("Jimmy Gatete"), never a role after a comma or the long Hero field. ?>
								<button type="button" role="tab" class="ab-slider__tab" id="ab-tab-<?php echo (int) $i; ?>" aria-controls="ab-slide-<?php echo (int) $i; ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"<?php echo 0 === $i ? '' : ' tabindex="-1"'; ?>>
									<span class="ab-featured__face">
										<?php if ( has_post_thumbnail( $s ) ) : ?>
											<?php echo get_the_post_thumbnail( $s, 'thumbnail', array( 'alt' => '', 'loading' => 'lazy', 'style' => 'object-position: ' . esc_attr( ab_slide_focus( $s ) ) ) ); ?>
										<?php endif; ?>
									</span>
									<b><?php echo (int) ( $i + 1 ); ?></b>
									<span class="ab-featured__name"><?php echo esc_html( $name ); ?></span>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
				</section>
			<?php endif; ?>
		</div>
	<?php else : ?>
		<div>
			<article class="ab-feature">
				<div class="ab-feature__body">
					<span class="ab-pill"><?php ab_e( 'tagline' ); ?></span>
					<h1><?php ab_e( 'know_someone' ); ?></h1>
					<p><?php ab_e( 'no_stories' ); ?></p>
					<div class="ab-feature__cta"><a class="ab-btn ab-btn--amber" href="<?php echo esc_url( ab_write_url() ); ?>"><?php ab_e( 'write_first' ); ?></a></div>
				</div>
			</article>
		</div>
	<?php endif; ?>

	<nav class="ab-explore" aria-label="<?php echo esc_attr( ab_t( 'explore_fields' ) ); ?>">
		<div class="ab-explore__title"><b><?php ab_e( 'explore' ); ?></b><span><?php ab_e( 'explore_fields' ); ?></span></div>
		<div class="ab-explore__list">
			<a class="is-on" href="<?php echo esc_url( $stories_url ); ?>"><?php echo ab_icon( 'grid', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php ab_e( 'all_stories' ); ?></span></a>
			<?php foreach ( ab_topics() as $slug => $t ) : ?>
				<?php $term = get_category_by_slug( $slug ); ?>
				<?php if ( $term ) : ?>
					<a href="<?php echo esc_url( get_category_link( $term ) ); ?>"><?php echo ab_icon( 'heart' === $t[2] ? 'heart-pulse' : ( 'mic' === $t[2] ? 'camera' : $t[2] ), 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( ab_cat_name( $term ) ); ?></span></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</nav>

		<section class="ab-sec">
			<div class="ab-sec__head">
				<h2><?php ab_e( 'latest' ); ?></h2>
				<a href="<?php echo esc_url( $stories_url ); ?>"><?php ab_e( 'view_all' ); ?> &rarr;</a>
			</div>
			<?php if ( $latest ) : ?>
				<div class="ab-grid ab-grid--col">
					<?php foreach ( $latest as $p ) : ?>
						<?php ab_card( $p ); ?>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="ab-empty"><?php ab_e( 'no_stories' ); ?></div>
			<?php endif; ?>
		</section>

		<?php foreach ( $topic_secs as $ts ) : ?>
			<section class="ab-sec">
				<div class="ab-sec__head">
					<h2><?php echo esc_html( ab_cat_name( $ts['term'] ) ); ?></h2>
					<a href="<?php echo esc_url( get_category_link( $ts['term'] ) ); ?>"><?php ab_e( 'view_all' ); ?> &rarr;</a>
				</div>
				<div class="ab-grid ab-grid--col">
					<?php foreach ( $ts['posts'] as $p ) : ?>
						<?php ab_card( $p ); ?>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endforeach; ?>
		</div>

		<aside class="ab-side">
			<?php ab_ad( 'ad-sidebar' ); // Same standard sidebar as story pages: ad on top (house ads for voting, awards...), then stories. ?>
			<?php get_template_part( 'template-parts/more-stories', null, array( 'posts' => $side ) ); ?>
		</aside>
	</section>

	<?php // No 970x250 band (ad-home) on the homepage on purpose: the top leaderboard and sidebar ads are enough. The slot stays registered. ?>

	<?php
	$ab_img = get_template_directory_uri() . '/assets/takepart/';
	$ab_ico = array(
		'book'   => '<path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2z"/><path d="M22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/>',
		'video'  => '<rect x="2" y="6" width="14" height="12" rx="2"/><path d="m22 8-6 4 6 4z"/>',
		'people' => '<circle cx="12" cy="8" r="3"/><circle cx="5" cy="10" r="2.4"/><circle cx="19" cy="10" r="2.4"/><path d="M6.5 20a5.5 5.5 0 0 1 11 0z"/><path d="M1.5 19a4 4 0 0 1 5-3.8M22.5 19a4 4 0 0 0-5-3.8"/>',
		'arrow'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		// Take part 01: a hero's medal with a star (recognising someone who serves well).
		'medal'  => '<path d="M8.6 10.6 5.4 2.5h4.1l2.5 6"/><path d="M15.4 10.6l3.2-8.1h-4.1L13 6.3"/><circle cx="12" cy="15.6" r="6"/><path class="ab-take__fill" d="M12 11.9l1.13 2.29 2.53.37-1.83 1.78.43 2.52L12 17.67l-2.26 1.19.43-2.52-1.83-1.78 2.53-.37z" stroke-width="1"/>',
		// Take part 02: a story page with a pen (contributors write the stories).
		'story'  => '<path d="M13 3H5.5A1.5 1.5 0 0 0 4 4.5v15A1.5 1.5 0 0 0 5.5 21h11a1.5 1.5 0 0 0 1.5-1.5V12"/><path d="M7.5 8h4M7.5 11.5h3M7.5 15h5"/><path d="M19.6 2.6a1.7 1.7 0 0 1 2.4 2.4l-6.6 6.6-3.2.8.8-3.2z"/>',
	);
	$ab_svg = function ( $name, $size = 24 ) use ( $ab_ico ) {
		return '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $ab_ico[ $name ] . '</svg>';
	};
	?>
	<section class="ab-award">
		<div class="ab-award__text">
			<span class="ab-pill"><?php ab_e( 'award_kicker' ); ?></span>
			<h2><?php ab_e( 'award_title' ); ?></h2>
			<p><?php ab_e( 'award_text' ); ?></p>
			<a class="ab-btn ab-btn--amber" href="<?php echo esc_url( ab_page_url( 'awards' ) ); ?>"><?php ab_e( 'award_cta' ); ?></a>
		</div>
		<img class="ab-award__trophy" src="<?php echo esc_url( $ab_img . 'trophy.jpg' ); ?>" width="394" height="364" alt="" loading="lazy" decoding="async">
		<div class="ab-award__trio">
			<div><?php echo $ab_svg( 'book', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><b><?php ab_e( 'award_story' ); ?></b><span><?php ab_e( 'award_story_s' ); ?></span></div>
			<div><?php echo $ab_svg( 'video', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><b><?php ab_e( 'award_creator' ); ?></b><span><?php ab_e( 'award_creator_s' ); ?></span></div>
			<div><?php echo $ab_svg( 'people', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><b><?php ab_e( 'award_hero' ); ?></b><span><?php ab_e( 'award_hero_s' ); ?></span></div>
		</div>
	</section>

	<section class="ab-take">
		<div class="ab-take__card ab-take__card--purple">
			<img class="ab-take__img" src="<?php echo esc_url( $ab_img . 'kili.jpg' ); ?>" width="1258" height="360" alt="" loading="lazy" decoding="async">
			<div class="ab-take__icon"><?php echo $ab_svg( 'medal', 96 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<div class="ab-take__body">
				<span class="ab-take__pill"><?php ab_e( 'take_part' ); ?> &middot; 01</span>
				<h2><?php ab_e( 'know_someone' ); ?></h2>
				<p><?php ab_e( 'know_text' ); ?></p>
				<a class="ab-btn ab-btn--amber" href="<?php echo esc_url( ab_write_url() ); ?>"><?php ab_e( 'tell_their_story' ); ?> <?php echo $ab_svg( 'arrow', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			</div>
		</div>
		<div class="ab-take__card ab-take__card--gold">
			<img class="ab-take__img" src="<?php echo esc_url( $ab_img . 'camera.jpg' ); ?>" width="1018" height="352" alt="" loading="lazy" decoding="async">
			<div class="ab-take__icon"><?php echo $ab_svg( 'story', 88 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<div class="ab-take__body">
				<span class="ab-take__pill"><?php ab_e( 'take_part' ); ?> &middot; 02</span>
				<h2><?php ab_e( 'become_creator' ); ?></h2>
				<p><?php ab_e( 'creator_text_long' ); ?></p>
				<a class="ab-btn ab-take__btn--purple" href="<?php echo esc_url( ab_page_url( 'write' ) ); ?>"><?php ab_e( 'explore_programme' ); ?> <?php echo $ab_svg( 'arrow', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
