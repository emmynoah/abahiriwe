<?php
/**
 * Gallery page: a country (Heroes in Rwanda), a topic (Business) or one hero (all their stories and films).
 * Left: gallery head, photo grid, then more galleries. Right: the standard sidebar.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

get_header();

global $wp_query;
$type  = ab_gallery_type();
$count = (int) $wp_query->found_posts;
$films = 0;
foreach ( $wp_query->posts as $gp ) {
	if ( get_post_meta( $gp->ID, 'ab_film', true ) ) {
		++$films;
	}
}
$code  = 'country' === $type ? ab_gallery_country() : '';
$term  = in_array( $type, array( 'topic', 'hero' ), true ) ? get_queried_object() : null;
$shown = wp_list_pluck( $wp_query->posts, 'ID' );

// Sidebar: stories that are not in this gallery, else the newest.
$side = get_posts( array( 'numberposts' => 3, 'exclude' => $shown ) );
if ( ! $side ) {
	$side = get_posts( array( 'numberposts' => 3 ) );
}
?>
<main id="main" class="ab-wrap">
	<section class="ab-top">
		<div class="ab-maincol">
			<header class="ab-ghead ab-ghead--<?php echo esc_attr( $type ); ?>">
				<?php if ( 'country' === $type ) : ?>
					<span class="ab-ghead__badge ab-ghead__badge--flag"><?php echo ab_flag( $code, 'ab-ghead__flag' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<?php elseif ( 'topic' === $type ) : ?>
					<?php $topics = ab_topics(); ?>
					<span class="ab-ghead__badge"><?php echo ab_icon( isset( $topics[ $term->slug ] ) ? $topics[ $term->slug ][2] : 'grid', 34 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<?php elseif ( 'hero' === $type && $wp_query->posts ) : ?>
					<?php $cover = ab_cover_url( $wp_query->posts[0], 'medium' ); ?>
					<span class="ab-ghead__badge ab-ghead__badge--hero"><?php if ( $cover ) : ?><img src="<?php echo esc_url( $cover ); ?>" alt=""><?php endif; ?></span>
				<?php endif; ?>
				<div class="ab-ghead__text">
					<a class="ab-ghead__kicker" href="<?php echo esc_url( ab_galleries_url() ); ?>"><?php ab_e( 'hero' === $type ? 'hero_gallery' : 'gallery' ); ?></a>
					<h1>
						<?php
						if ( 'country' === $type ) {
							echo esc_html( ab_heroes_in( $code ) );
						} elseif ( $term ) {
							echo esc_html( 'topic' === $type ? ab_cat_name( $term ) : $term->name );
						}
						?>
					</h1>
					<p class="ab-ghead__line">
						<?php if ( 'hero' === $type && $wp_query->posts ) : ?>
							<?php echo ab_country_tag( $wp_query->posts[0] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<?php $ht = ab_post_topic( $wp_query->posts[0]->ID ); ?>
							<?php if ( $ht ) : ?>
								<a class="ab-kicker" href="<?php echo esc_url( get_category_link( $ht ) ); ?>"><?php echo esc_html( ab_cat_name( $ht ) ); ?></a>
							<?php endif; ?>
						<?php endif; ?>
						<span class="ab-ghead__count"><?php echo esc_html( ab_count_label( $count ) ); ?><?php echo $films ? esc_html( ' · ' . sprintf( ab_t( 1 === $films ? 'n_film' : 'n_films' ), $films ) ) : ''; ?></span>
						<?php if ( 'country' === $type ) : ?>
							<span class="ab-ghead__note"><?php echo esc_html( sprintf( ab_t( 'country_note' ), ab_country_name( $code ) ) ); ?></span>
						<?php endif; ?>
					</p>
				</div>
			</header>

			<?php if ( have_posts() ) : ?>
				<div class="ab-gallery">
					<?php
					while ( have_posts() ) :
						the_post();
						ab_tile( get_post() );
					endwhile;
					?>
				</div>
				<?php $links = paginate_links(); ?>
				<?php if ( $links ) : ?>
					<nav class="ab-pagination" aria-label="Pages"><?php echo $links; // phpcs:ignore WordPress.Security.EscapeOutput ?></nav>
				<?php endif; ?>
			<?php else : ?>
				<div class="ab-gempty">
					<p><?php ab_e( 'gallery_empty' ); ?></p>
					<a class="ab-btn ab-btn--amber" href="<?php echo esc_url( ab_write_url() ); ?>"><?php ab_e( 'write_story' ); ?></a>
				</div>
			<?php endif; ?>

			<?php
			get_template_part(
				'template-parts/gallery-more',
				null,
				array(
					'country' => $code,
					'topic'   => 'topic' === $type ? $term->term_id : 0,
					'hero'    => 'hero' === $type ? $term->term_id : 0,
				)
			);
			?>
		</div>

		<aside class="ab-side">
			<?php ab_ad( 'ad-sidebar' ); ?>
			<?php get_template_part( 'template-parts/more-stories', null, array( 'posts' => $side ) ); ?>
		</aside>
	</section>
</main>
<?php
get_footer();
