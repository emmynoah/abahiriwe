<?php
/**
 * Explore all galleries (/heroes/): one gallery per hero, heroes by country, by topic, then the newest stories as a photo grid.
 * "Abahiriwe is an Instagram for Heroes." Same for every visitor (page-cache safe).
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

get_header();

$newest = get_posts( array( 'numberposts' => 9 ) );
$side   = array_slice( $newest, 0, 2 );
?>
<main id="main" class="ab-wrap">
	<section class="ab-top">
		<div class="ab-maincol">
			<header class="ab-ghead ab-ghead--explore">
				<span class="ab-ghead__badge"><?php echo ab_icon( 'grid', 34 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<div class="ab-ghead__text">
					<span class="ab-ghead__kicker"><?php ab_e( 'tagline' ); ?></span>
					<h1><?php ab_e( 'galleries' ); ?></h1>
					<p class="ab-ghead__line"><span class="ab-ghead__note"><?php ab_e( 'galleries_line' ); ?></span></p>
				</div>
			</header>

			<?php get_template_part( 'template-parts/gallery-more', null, array( 'full' => true ) ); ?>

			<?php if ( $newest ) : ?>
				<section class="ab-sec ab-gsec">
					<div class="ab-sec__head"><h2><?php ab_e( 'newest_heroes' ); ?></h2></div>
					<div class="ab-gallery">
						<?php foreach ( array_slice( $newest, 0, (int) ( max( 1, floor( count( $newest ) / 3 ) ) * 3 ) ) as $np ) : ?>
							<?php ab_tile( $np ); ?>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endif; ?>
		</div>

		<aside class="ab-side">
			<?php ab_ad( 'ad-sidebar' ); ?>
			<?php get_template_part( 'template-parts/more-stories', null, array( 'posts' => $side ) ); ?>
		</aside>
	</section>
</main>
<?php
get_footer();
