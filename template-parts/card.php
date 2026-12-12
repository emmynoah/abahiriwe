<?php
/**
 * Story card. The title link stretches over the whole card; the flag and topic tags on top of it
 * are their own links (to the country and topic galleries), so there are no links inside links.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

$p     = $args['post'];
$topic = ab_post_topic( $p->ID );
$film  = get_post_meta( $p->ID, 'ab_film', true );
?>
<article class="ab-card">
	<div class="ab-card__img">
		<?php if ( has_post_thumbnail( $p ) ) : ?>
			<?php echo ( ab_is_portrait( $p->ID ) ? get_the_post_thumbnail( $p, 'medium_large', array( 'loading' => 'lazy', 'alt' => '', 'class' => 'is-portrait' ) ) : get_the_post_thumbnail( $p, 'ab-card', array( 'loading' => 'lazy', 'alt' => '' ) ) ); ?>
		<?php else : ?>
			<span class="ab-noimg"><?php echo ab_logo_svg(); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
		<?php endif; ?>
		<?php if ( $film ) : ?>
			<span class="ab-card__play"><?php echo ab_icon( 'play', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
		<?php endif; ?>
	</div>
	<h3><a class="ab-stretch" href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h3>
	<span class="ab-meta">
		<?php echo ab_country_tag( $p ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php if ( $topic ) : ?>
			<a class="ab-kicker" href="<?php echo esc_url( get_category_link( $topic ) ); ?>"><?php echo esc_html( ab_cat_name( $topic ) ); ?></a>
		<?php endif; ?>
		<span><?php echo esc_html( ab_read_minutes( $p->ID ) . ' ' . ab_t( 'min_read' ) ); ?></span>
	</span>
</article>
