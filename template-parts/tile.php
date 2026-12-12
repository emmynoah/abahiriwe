<?php
/**
 * Gallery tile, Instagram-style: the photo fills the tile, the title sits on a dark fade at the bottom.
 * Flags and topic are their own links (country and topic galleries) above the stretched story link.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

$p     = $args['post'];
$topic = ab_post_topic( $p->ID );
$film  = ab_youtube_id( $p->ID ) || get_post_meta( $p->ID, 'ab_film', true );
?>
<article class="ab-tile">
	<?php if ( has_post_thumbnail( $p ) ) : ?>
		<?php echo get_the_post_thumbnail( $p, 'medium_large', array( 'loading' => 'lazy', 'alt' => '', 'class' => 'ab-tile__img', 'sizes' => '(max-width: 700px) 50vw, 400px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<?php else : ?>
		<span class="ab-tile__img ab-noimg"><?php echo ab_logo_svg(); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
	<?php endif; ?>
	<?php if ( $film ) : ?>
		<span class="ab-tile__film"><?php echo ab_icon( 'play', 12 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php ab_e( 'film' ); ?></span>
	<?php endif; ?>
	<div class="ab-tile__body">
		<span class="ab-tile__meta">
			<?php echo ab_country_tag( $p, 'dark' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php if ( $topic ) : ?>
				<a class="ab-tile__topic" href="<?php echo esc_url( get_category_link( $topic ) ); ?>"><?php echo esc_html( ab_cat_name( $topic ) ); ?></a>
			<?php endif; ?>
		</span>
		<h3><a class="ab-stretch" href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h3>
	</div>
</article>
