<?php
/**
 * Plain page.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="ab-wrap ab-page">
	<div class="ab-page__in">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
