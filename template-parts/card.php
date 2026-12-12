<?php
/**
 * Story card.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

$p     = $args['post'];
$topic = ab_post_topic( $p->ID );
$film  = get_post_meta( $p->ID, 'ab_film', true );
?>
<a class="ab-card" href="<?php echo esc_url( get_permalink( $p ) ); ?>">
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
	<h3><?php echo esc_html( get_the_title( $p ) ); ?></h3>
	<span class="ab-meta">
		<?php echo ab_country_tag( $p ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php if ( $topic ) : ?>
			<span class="ab-kicker"><?php echo esc_html( ab_cat_name( $topic ) ); ?></span>
		<?php endif; ?>
		<span><?php echo esc_html( ab_read_minutes( $p->ID ) . ' ' . ab_t( 'min_read' ) ); ?></span>
	</span>
</a>
