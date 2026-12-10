<?php
/**
 * Site header.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#main">Skip to content</a>
<header class="ab-header" id="ab-header">
	<div class="ab-wrap ab-header__in">
		<a class="ab-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php echo ab_logo_svg(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<span class="ab-logo__name"><b>Abahiriwe</b><span><?php ab_e( 'tagline' ); ?></span></span>
		</a>
		<button class="ab-menu-toggle" type="button" aria-controls="ab-header" aria-expanded="false" aria-label="<?php echo esc_attr( ab_t( 'menu' ) ); ?>"><?php echo ab_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		<nav class="ab-nav" aria-label="Main">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'depth'          => 1,
					)
				);
			} else {
				ab_nav_fallback();
			}
			?>
		</nav>
		<div class="ab-tools">
			<form class="ab-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="ab-q"><?php ab_e( 'search' ); ?></label>
				<?php echo ab_icon( 'search', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<input id="ab-q" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( ab_t( 'search_ph' ) ); ?>">
			</form>
			<div class="ab-lang" role="group" aria-label="Language">
				<a href="<?php echo ab_lang_url( 'en' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>" class="<?php echo 'en' === ab_lang() ? 'is-on' : ''; ?>" hreflang="en" lang="en">EN</a>
				<a href="<?php echo ab_lang_url( 'rw' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>" class="<?php echo 'rw' === ab_lang() ? 'is-on' : ''; ?>" hreflang="rw" lang="rw">RW</a>
			</div>
			<div class="ab-account">
				<?php if ( is_user_logged_in() ) : ?>
					<a href="<?php echo esc_url( admin_url( 'edit.php?author=' . get_current_user_id() ) ); ?>" title="<?php echo esc_attr( ab_t( 'my_stories' ) ); ?>"><?php echo get_avatar( get_current_user_id(), 36, '', '' ); ?></a>
				<?php else : ?>
					<a href="<?php echo esc_url( wp_login_url( home_url( add_query_arg( array() ) ) ) ); ?>"><?php ab_e( 'sign_in' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</header>
<?php ab_ad( 'ad-header' ); ?>
