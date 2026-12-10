<?php
/**
 * Not found.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="ab-wrap ab-page">
	<div class="ab-page__in">
		<h1><?php ab_e( 'not_found' ); ?></h1>
		<p><a class="ab-btn ab-btn--purple" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php ab_e( 'back_home' ); ?></a></p>
	</div>
</main>
<?php
get_footer();
