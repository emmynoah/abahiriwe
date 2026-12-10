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
			<?php if ( is_page( 'write' ) ) : ?>
				<p>
					<?php if ( is_user_logged_in() ) : ?>
						<a class="ab-btn ab-btn--amber" href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>"><?php ab_e( 'write_story' ); ?></a>
					<?php else : ?>
						<a class="ab-btn ab-btn--amber" href="<?php echo esc_url( wp_registration_url() ); ?>"><?php ab_e( 'create_account' ); ?></a>
						&nbsp; <a href="<?php echo esc_url( wp_login_url( admin_url( 'post-new.php' ) ) ); ?>"><?php ab_e( 'sign_in' ); ?></a>
					<?php endif; ?>
				</p>
			<?php endif; ?>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
