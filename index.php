<?php
/**
 * Lists of stories: all stories, a topic, an author, or search results.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_search() ) {
	$heading = ab_t( 'results_for' ) . ' “' . get_search_query() . '”';
} elseif ( is_category() ) {
	$heading = ab_cat_name( get_queried_object() );
} elseif ( is_author() ) {
	$heading = ab_t( 'told_by' ) . ' ' . get_the_author_meta( 'display_name', get_queried_object_id() );
} else {
	$heading = ab_t( 'all_stories' );
}
?>
<main id="main" class="ab-wrap">
	<header class="ab-archive-head">
		<h1><?php echo esc_html( $heading ); ?></h1>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="ab-sec">
			<div class="ab-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					ab_card( get_post() );
				endwhile;
				?>
			</div>
		</div>
		<nav class="ab-pagination" aria-label="Pages">
			<?php echo paginate_links(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</nav>
	<?php else : ?>
		<div class="ab-sec"><div class="ab-empty"><?php ab_e( is_search() ? 'nothing_found' : 'no_stories' ); ?></div></div>
	<?php endif; ?>
</main>
<?php
get_footer();
