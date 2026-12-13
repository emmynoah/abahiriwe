<?php
/**
 * Fixed pages (About, Editorial standards, Privacy, Advertise, Contributors, Learn,
 * Community, Map, Awards): copy from inc/pages.php in the visitor's language,
 * plus live blocks filled from the stories. Standard sidebar on the right.
 * Same for every visitor of a language (page-cache safe).
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

$ab_slug  = get_post_field( 'post_name', get_queried_object_id() );
$ab_copy  = ab_page_copy( $ab_slug );
$ab_icons = ab_info_pages();
$ab_rw    = 'rw' === ab_lang();
$ab_side  = get_posts( array( 'numberposts' => 3 ) );

get_header();
?>
<main id="main" class="ab-wrap">
	<section class="ab-top">
		<div class="ab-maincol ab-info ab-info--<?php echo esc_attr( $ab_slug ); ?>">
			<header class="ab-ghead">
				<span class="ab-ghead__badge"><?php echo ab_icon( $ab_icons[ $ab_slug ], 40 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<div class="ab-ghead__text">
					<span class="ab-ghead__kicker<?php echo ! empty( $ab_copy['soon'] ) ? ' is-soon' : ''; ?>"><?php echo esc_html( $ab_copy['kicker'] ); ?></span>
					<h1><?php echo esc_html( $ab_copy['title'] ); ?></h1>
				</div>
			</header>

			<p class="ab-info__lead"><?php echo ab_page_line( $ab_copy['lead'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>

			<?php if ( 'map' === $ab_slug ) : ?>
				<?php echo ab_render_map(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php endif; ?>

			<?php if ( 'awards' === $ab_slug ) : ?>
				<div class="ab-info__trio">
					<div><?php echo ab_icon( 'book', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><b><?php ab_e( 'award_story' ); ?></b><span><?php ab_e( 'award_story_s' ); ?></span></div>
					<div><?php echo ab_icon( 'pen', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><b><?php ab_e( 'award_creator' ); ?></b><span><?php ab_e( 'award_creator_s' ); ?></span></div>
					<div><?php echo ab_icon( 'trophy', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><b><?php ab_e( 'award_hero' ); ?></b><span><?php ab_e( 'award_hero_s' ); ?></span></div>
				</div>
			<?php endif; ?>

			<?php if ( 'learn' === $ab_slug ) : ?>
				<?php $ab_lessons = ab_learn_items(); ?>
				<div class="ab-lessons">
					<?php foreach ( $ab_lessons as $ab_i => $ab_l ) : ?>
						<?php
						$ab_p     = $ab_l['post'];
						$ab_name  = ab_hero_name( $ab_p );
						$ab_url   = get_permalink( $ab_p );
						$ab_topic = ab_post_topic( $ab_p->ID );
						$ab_cover = ab_cover_url( $ab_p, 'medium_large' );
						?>
						<article class="ab-lesson">
							<a class="ab-lesson__pic" href="<?php echo esc_url( $ab_url ); ?>" tabindex="-1" aria-hidden="true">
								<?php if ( $ab_cover ) : ?><img src="<?php echo esc_url( $ab_cover ); ?>" alt="" loading="lazy" decoding="async"><?php endif; ?>
								<span class="ab-lesson__num"><?php echo esc_html( sprintf( '%02d', $ab_i + 1 ) ); ?></span>
							</a>
							<div class="ab-lesson__body">
								<span class="ab-meta">
									<?php echo ab_country_tag( $ab_p ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
									<?php if ( $ab_topic ) : ?><a class="ab-kicker" href="<?php echo esc_url( get_category_link( $ab_topic ) ); ?>"><?php echo esc_html( ab_cat_name( $ab_topic ) ); ?></a><?php endif; ?>
								</span>
								<h2><a href="<?php echo esc_url( $ab_url ); ?>"><?php echo esc_html( $ab_name ? $ab_name : get_the_title( $ab_p ) ); ?></a></h2>
								<blockquote class="ab-lesson__quote">
									<span class="ab-lesson__label"><?php echo esc_html( $ab_rw ? 'Isomo' : 'The lesson' ); ?></span>
									<p><?php echo esc_html( $ab_l['lesson'] ); ?></p>
								</blockquote>
								<?php if ( $ab_l['steps'] ) : ?>
									<div class="ab-lesson__how">
										<span class="ab-lesson__label"><?php echo esc_html( $ab_rw ? 'Uko abigeraho' : 'How they do it' ); ?></span>
										<ol>
											<?php foreach ( $ab_l['steps'] as $ab_s ) : ?>
												<li><?php echo esc_html( $ab_s ); ?></li>
											<?php endforeach; ?>
										</ol>
									</div>
								<?php endif; ?>
								<a class="ab-lesson__more" href="<?php echo esc_url( $ab_url . '#' . ( $ab_l['how'] ? $ab_l['how'] : $ab_l['lesson_id'] ) ); ?>">
									<?php echo esc_html( $ab_rw ? 'Soma uko ' . $ab_name . ' abigeraho' : 'Read how ' . ( $ab_name ? $ab_name : 'they' ) . ' does it' ); ?> &rarr;
								</a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $ab_copy['soon'] ) ) : ?>
				<div class="ab-soon">
					<span class="ab-soon__tag"><?php echo esc_html( $ab_rw ? 'Biraje vuba' : 'Coming soon' ); ?></span>
					<p><?php echo esc_html( $ab_rw ? 'Turimo kubaka iki gice. Kizafungura ku basomyi bacu bose.' : 'We are building this now. It will open to all our readers.' ); ?></p>
				</div>
			<?php endif; ?>

			<div class="ab-info__body">
				<?php foreach ( $ab_copy['sections'] as $ab_sec ) : ?>
					<section class="ab-info__sec">
						<?php if ( '' !== $ab_sec['h'] ) : ?><h2><?php echo esc_html( $ab_sec['h'] ); ?></h2><?php endif; ?>
						<?php foreach ( isset( $ab_sec['p'] ) ? $ab_sec['p'] : array() as $ab_para ) : ?>
							<p><?php echo ab_page_line( $ab_para ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
						<?php endforeach; ?>
						<?php if ( ! empty( $ab_sec['list'] ) ) : ?>
							<ul class="ab-info__list">
								<?php foreach ( $ab_sec['list'] as $ab_li ) : ?>
									<li><?php echo ab_page_line( $ab_li ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php foreach ( isset( $ab_sec['after'] ) ? $ab_sec['after'] : array() as $ab_para ) : ?>
							<p><?php echo ab_page_line( $ab_para ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
						<?php endforeach; ?>
						<?php if ( ! empty( $ab_sec['steps'] ) ) : ?>
							<ol class="ab-info__steps">
								<?php foreach ( $ab_sec['steps'] as $ab_li ) : ?>
									<li><?php echo ab_page_line( $ab_li ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
								<?php endforeach; ?>
							</ol>
						<?php endif; ?>
					</section>
				<?php endforeach; ?>
			</div>

			<?php if ( 'map' === $ab_slug && ab_country_index() ) : ?>
				<section class="ab-sec ab-gsec">
					<div class="ab-sec__head">
						<h2><?php echo esc_html( $ab_rw ? 'Intwari ku gihugu' : 'Heroes by country' ); ?></h2>
						<a href="<?php echo esc_url( ab_galleries_url() ); ?>"><?php ab_e( 'all_galleries' ); ?> &rarr;</a>
					</div>
					<div class="ab-gcountries">
						<?php foreach ( ab_country_index() as $ab_c => $ab_ids ) : ?>
							<?php $ab_covers = array_slice( $ab_ids, 0, 3 ); ?>
							<a class="ab-gcountry" href="<?php echo esc_url( ab_country_url( $ab_c ) ); ?>">
								<span class="ab-gcountry__pics ab-gcountry__pics--<?php echo (int) count( $ab_covers ); ?>">
									<?php foreach ( $ab_covers as $ab_cid ) : ?>
										<?php $ab_u = ab_cover_url( $ab_cid, 'medium' ); ?>
										<?php if ( $ab_u ) : ?><img src="<?php echo esc_url( $ab_u ); ?>" alt="" loading="lazy" decoding="async"><?php endif; ?>
									<?php endforeach; ?>
								</span>
								<span class="ab-gcountry__name"><?php echo ab_flag( $ab_c, 'ab-gcountry__flag' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><b><?php echo esc_html( ab_heroes_in( $ab_c ) ); ?></b></span>
								<span class="ab-gcountry__count"><?php echo esc_html( ab_count_label( count( $ab_ids ) ) ); ?></span>
							</a>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endif; ?>

			<?php if ( 'awards' === $ab_slug ) : ?>
				<?php $ab_heroes = ab_hero_galleries( 0 ); ?>
				<?php if ( $ab_heroes ) : ?>
					<section class="ab-sec ab-gsec">
						<div class="ab-sec__head"><h2><?php echo esc_html( $ab_rw ? 'Intwari zimaze gusohoka' : 'Heroes published so far' ); ?></h2></div>
						<div class="ab-gheroes">
							<?php foreach ( $ab_heroes as $ab_hg ) : ?>
								<?php $ab_u = ab_cover_url( $ab_hg['post'], 'medium' ); ?>
								<a class="ab-ghero" href="<?php echo esc_url( get_term_link( $ab_hg['term'] ) ); ?>">
									<span class="ab-ghero__pic"><?php if ( $ab_u ) : ?><img src="<?php echo esc_url( $ab_u ); ?>" alt="" loading="lazy" decoding="async"><?php endif; ?>
										<?php $ab_hc = ab_story_countries( $ab_hg['post'] ); ?>
										<?php if ( $ab_hc ) : ?><span class="ab-ghero__flag"><?php echo ab_flag( $ab_hc[0] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><?php endif; ?>
									</span>
									<b><?php echo esc_html( $ab_hg['term']->name ); ?></b>
								</a>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>
			<?php endif; ?>

			<?php if ( $ab_copy['cta'] ) : ?>
				<div class="ab-info__cta">
					<?php foreach ( $ab_copy['cta'] as $ab_b ) : ?>
						<?php $ab_href = 'mailto-ads' === $ab_b[1] ? 'mailto:' . ab_ads_email() : ( 'mailto' === $ab_b[1] ? 'mailto:' . ab_contact_email() : strtr( $ab_b[1], ab_page_links() ) ); ?>
						<a class="ab-btn <?php echo 'cta' === $ab_b[2] ? 'ab-btn--amber' : 'ab-btn--line'; ?>" href="<?php echo esc_url( $ab_href ); ?>"><?php echo esc_html( $ab_b[0] ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<aside class="ab-side">
			<?php ab_ad( 'ad-sidebar' ); ?>
			<?php get_template_part( 'template-parts/more-stories', null, array( 'posts' => $ab_side ) ); ?>
		</aside>
	</section>
</main>
<?php
get_footer();
