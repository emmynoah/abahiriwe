<?php
/**
 * Standard sidebar list: More hero stories, large image cards. Used on story pages and the homepage.
 * Args: posts (array of WP_Post).
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

$more_posts = isset( $args['posts'] ) ? (array) $args['posts'] : array();
?>
<?php if ( $more_posts ) : ?>
	<section class="ab-more" aria-label="<?php echo esc_attr( ab_t( 'more_stories' ) ); ?>">
		<h3><?php ab_e( 'more_stories' ); ?></h3>
		<?php foreach ( $more_posts as $r ) : ?>
			<?php $rtopic = ab_post_topic( $r->ID ); ?>
			<article class="ab-more__item">
				<?php if ( has_post_thumbnail( $r ) ) : ?>
					<span class="ab-more__img"<?php echo ab_crop_style( $r->ID ); ?>>
						<?php echo ab_is_portrait( $r->ID ) ? get_the_post_thumbnail( $r, 'medium_large', array( 'loading' => 'lazy', 'alt' => '', 'class' => 'is-portrait' ) ) : get_the_post_thumbnail( $r, 'ab-card', array( 'loading' => 'lazy', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</span>
				<?php endif; ?>
				<span class="ab-meta">
					<?php echo ab_country_tag( $r ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php if ( $rtopic ) : ?>
						<a class="ab-kicker" href="<?php echo esc_url( get_category_link( $rtopic ) ); ?>"><?php echo esc_html( ab_cat_name( $rtopic ) ); ?></a>
					<?php endif; ?>
				</span>
				<a class="ab-more__title ab-stretch" href="<?php echo esc_url( get_permalink( $r ) ); ?>"><?php echo esc_html( get_the_title( $r ) ); ?></a>
			</article>
		<?php endforeach; ?>
	</section>
<?php endif; ?>
