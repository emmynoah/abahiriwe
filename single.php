<?php
/**
 * Hero story page, wikiHow-style: title card, journey map, numbered parts.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$topic       = ab_post_topic();
	$hero        = get_post_meta( get_the_ID(), 'ab_hero', true );
	$place       = get_post_meta( get_the_ID(), 'ab_place', true );
	$film        = get_post_meta( get_the_ID(), 'ab_film', true );
	$story_lang  = get_post_meta( get_the_ID(), 'ab_lang', true );
	$translation = get_post_meta( get_the_ID(), 'ab_translation', true );
	$url         = get_permalink();
	$title       = get_the_title();
	$split       = ab_story_parts( apply_filters( 'the_content', get_the_content() ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
	$posts_page  = (int) get_option( 'page_for_posts' );
	// More hero stories: same topic first, then the latest. Used by the sidebar and the video end screen.
	$related = get_posts(
		array(
			'numberposts'  => 4,
			'exclude'      => array( get_the_ID() ),
			'category__in' => $topic ? array( $topic->term_id ) : array(),
		)
	);
	if ( count( $related ) < 4 ) {
		$more    = get_posts( array( 'numberposts' => 4 - count( $related ), 'exclude' => array_merge( array( get_the_ID() ), wp_list_pluck( $related, 'ID' ) ) ) );
		$related = array_merge( $related, $more );
	}
	?>
<main id="main" class="ab-wrap ab-story">
	<div class="ab-story__main">
		<?php if ( 'publish' !== get_post_status() ) : ?>
			<div class="ab-pending"><?php ab_e( 'pending_notice' ); ?></div>
		<?php endif; ?>

		<section class="ab-box">
			<?php $yt = ab_youtube_id( get_the_ID() ); ?>
			<?php if ( $yt ) : // Featured video: a light click-to-play poster; the YouTube player loads only on click. ?>
				<?php $poster = has_post_thumbnail() ? get_the_post_thumbnail_url( null, ab_is_portrait( get_the_ID() ) ? 'large' : 'ab-wide' ) : 'https://i.ytimg.com/vi/' . $yt . '/hqdefault.jpg'; ?>
				<div class="ab-video">
					<button type="button" class="ab-video__btn" data-ab-yt="<?php echo esc_attr( $yt ); ?>"<?php $yt_start = ab_youtube_start( get_the_ID() ); echo $yt_start ? ' data-ab-start="' . (int) $yt_start . '"' : ''; ?> aria-label="<?php echo esc_attr( ab_t( 'watch_film' ) . ': ' . $title ); ?>">
						<img src="<?php echo esc_url( $poster ); ?>" alt="" loading="eager" fetchpriority="high"<?php echo ab_is_portrait( get_the_ID() ) ? ' class="is-portrait"' : ''; ?>>
						<span class="ab-video__play"><?php echo ab_icon( 'play', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					</button>
					<?php if ( $related ) : // Our own end screen: replay + more Abahiriwe stories, instead of YouTube suggestions. ?>
						<div class="ab-video__end" hidden>
							<button type="button" class="ab-video__replay" data-ab-replay><?php echo ab_icon( 'play', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php ab_e( 'watch_again' ); ?></button>
							<p class="ab-video__next"><?php ab_e( 'more_stories' ); ?></p>
							<div class="ab-video__cards">
								<?php foreach ( array_slice( $related, 0, 3 ) as $r ) : ?>
									<a class="ab-video__card" href="<?php echo esc_url( get_permalink( $r ) ); ?>">
										<?php if ( has_post_thumbnail( $r ) ) : ?>
											<?php echo get_the_post_thumbnail( $r, 'ab-card', array( 'loading' => 'lazy', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
										<?php endif; ?>
										<strong><?php echo esc_html( get_the_title( $r ) ); ?></strong>
									</a>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<nav class="ab-crumbs" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( $posts_page ? get_permalink( $posts_page ) : home_url( '/' ) ); ?>"><?php ab_e( 'stories' ); ?></a>
				<?php if ( $topic ) : ?>
					<span>&raquo;</span><a href="<?php echo esc_url( get_category_link( $topic ) ); ?>"><?php echo esc_html( ab_cat_name( $topic ) ); ?></a>
				<?php endif; ?>
				<?php if ( $place ) : ?>
					<span>&raquo;</span><?php echo esc_html( $place ); ?>
				<?php endif; ?>
			</nav>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="ab-dek"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
			<div class="ab-byline">
				<?php $teller = ab_story_teller(); ?>
				<?php if ( $teller ) : ?>
					<span class="ab-byline__author"><span class="ab-byline__initial" aria-hidden="true"><?php echo esc_html( mb_strtoupper( mb_substr( $teller, 0, 1 ) ) ); ?></span><?php ab_e( 'told_by' ); ?> <strong><?php echo esc_html( $teller ); ?></strong></span>
				<?php else : ?>
					<span class="ab-byline__author"><?php echo get_avatar( get_the_author_meta( 'ID' ), 32, '', '' ); ?><?php ab_e( 'told_by' ); ?> <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><strong><?php the_author(); ?></strong></a></span>
				<?php endif; ?>
				<?php if ( $hero ) : ?>
					<span><?php echo esc_html( 'rw' === ab_lang() ? 'Intwari' : 'Hero' ); ?>: <strong><?php echo esc_html( $hero ); ?></strong><?php echo $place ? esc_html( ', ' . $place ) : ''; ?></span>
				<?php endif; ?>
				<span><?php echo esc_html( get_the_date() ); ?> · <?php echo esc_html( ab_read_minutes() . ' ' . ab_t( 'min_read' ) ); ?> · <?php echo esc_html( 'rw' === $story_lang ? 'Kinyarwanda' : 'English' ); ?>
				<?php if ( $translation ) : ?>
					| <a href="<?php echo esc_url( $translation ); ?>"><?php echo esc_html( 'rw' === $story_lang ? 'Read in English' : 'Soma mu Kinyarwanda' ); ?></a>
				<?php endif; ?>
				</span>
				<?php $source = ab_source_label(); ?>
				<?php if ( $source ) : ?>
					<span><?php echo $source; // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<?php endif; ?>
			</div>
			<div class="ab-actions">
				<?php if ( $film && ! $yt ) : ?>
					<a class="ab-btn ab-btn--purple" href="<?php echo esc_url( $film ); ?>" target="_blank" rel="noopener"><?php echo ab_icon( 'play', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php ab_e( 'watch_film' ); ?></a>
				<?php endif; ?>
				<a class="ab-btn ab-btn--line" href="<?php echo esc_url( 'https://wa.me/?text=' . rawurlencode( $title . ' ' . $url ) ); ?>" target="_blank" rel="noopener">WhatsApp</a>
				<a class="ab-btn ab-btn--line" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $url ) ); ?>" target="_blank" rel="noopener">Facebook</a>
				<a class="ab-btn ab-btn--line" href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . rawurlencode( $url ) . '&text=' . rawurlencode( $title ) ); ?>" target="_blank" rel="noopener">X</a>
				<button class="ab-btn ab-btn--line" type="button" data-ab-copy="<?php echo esc_url( $url ); ?>"><?php ab_e( 'copy_link' ); ?></button>
				<button class="ab-btn ab-btn--line" type="button" data-ab-print><?php echo ab_icon( 'download', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php ab_e( 'download_pdf' ); ?></button>
			</div>
			<?php if ( has_post_thumbnail() && ! $yt ) : ?>
				<?php if ( ab_is_portrait( get_the_ID() ) ) : // Portrait photos are shown whole, on a blurred copy of themselves, never cut. ?>
					<div class="ab-cover ab-cover--portrait" style="<?php echo esc_attr( '--ab-bg:url(' . wp_get_attachment_image_url( get_post_thumbnail_id(), 'medium' ) . ')' ); ?>"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?></div>
				<?php else : ?>
					<div class="ab-cover"<?php echo ab_crop_style( get_the_ID() ); ?>><?php the_post_thumbnail( 'ab-wide', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?></div>
				<?php endif; ?>
			<?php endif; ?>
			<?php if ( trim( wp_strip_all_tags( $split['intro'], true ) ) || false !== strpos( $split['intro'], '<img' ) ) : ?>
				<div class="ab-intro"><?php echo $split['intro']; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php endif; ?>
		</section>

		<?php if ( count( $split['parts'] ) > 1 ) : ?>
			<nav class="ab-toc" aria-label="Story parts">
				<div class="ab-toc__label"><?php echo esc_html( ab_t( 'journey' ) . ' · ' . count( $split['parts'] ) ); ?></div>
				<ol>
					<?php foreach ( $split['parts'] as $i => $part ) : ?>
						<li><a href="#<?php echo esc_attr( $part['id'] ); ?>" class="<?php echo 'villain' === $part['kind'] ? 'is-villain' : ''; ?>"><b><?php echo (int) $i + 1; ?></b><?php echo esc_html( ab_part_title( $part['title'] ) ); ?></a></li>
					<?php endforeach; ?>
				</ol>
			</nav>
		<?php endif; ?>

		<?php foreach ( $split['parts'] as $i => $part ) : ?>
			<section id="<?php echo esc_attr( $part['id'] ); ?>" class="ab-part<?php echo $part['kind'] ? ' ab-part--' . esc_attr( $part['kind'] ) : ''; ?>">
				<div class="ab-part__head">
					<div class="ab-part__num"><small><?php ab_e( 'part' ); ?></small><b><?php echo (int) $i + 1; ?></b></div>
					<h2><?php echo esc_html( ab_part_title( $part['title'] ) ); ?></h2>
				</div>
				<div class="ab-part__body"><?php echo $part['body']; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</section>
			<?php
			if ( 'villain' === $part['kind'] ) {
				ab_ad( 'ad-story' );
			}
			?>
		<?php endforeach; ?>

		<?php if ( comments_open() || get_comments_number() ) : ?>
			<section class="ab-box ab-comments">
				<h2><?php ab_e( 'feedback' ); ?></h2>
				<?php comments_template(); ?>
			</section>
		<?php endif; ?>
	</div>

	<aside class="ab-aside">
		<?php ab_ad( 'ad-sidebar' ); ?>
		<?php if ( $related ) : ?>
			<section class="ab-more" aria-label="<?php echo esc_attr( ab_t( 'more_stories' ) ); ?>">
				<h3><?php ab_e( 'more_stories' ); ?></h3>
				<?php foreach ( $related as $r ) : ?>
					<?php $rtopic = ab_post_topic( $r->ID ); ?>
					<a class="ab-more__item" href="<?php echo esc_url( get_permalink( $r ) ); ?>">
						<?php if ( has_post_thumbnail( $r ) ) : ?>
							<span class="ab-more__img"<?php echo ab_crop_style( $r->ID ); ?>>
								<?php echo ab_is_portrait( $r->ID ) ? get_the_post_thumbnail( $r, 'medium_large', array( 'loading' => 'lazy', 'alt' => '', 'class' => 'is-portrait' ) ) : get_the_post_thumbnail( $r, 'ab-card', array( 'loading' => 'lazy', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							</span>
						<?php endif; ?>
						<?php if ( $rtopic ) : ?>
							<span class="ab-kicker"><?php echo esc_html( ab_cat_name( $rtopic ) ); ?></span>
						<?php endif; ?>
						<strong class="ab-more__title"><?php echo esc_html( get_the_title( $r ) ); ?></strong>
					</a>
				<?php endforeach; ?>
			</section>
		<?php endif; ?>
		<div class="ab-box ab-cta--amber">
			<h3><?php ab_e( 'know_someone' ); ?></h3>
			<p style="margin:0 0 12px;color:var(--ab-muted);font-size:14px"><?php ab_e( 'know_text' ); ?></p>
			<a class="ab-btn ab-btn--amber" href="<?php echo esc_url( ab_write_url() ); ?>"><?php ab_e( 'write_story' ); ?></a>
		</div>
	</aside>
</main>
	<?php
endwhile;

get_footer();
