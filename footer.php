<?php
/**
 * Site footer.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="ab-footer">
	<div class="ab-wrap ab-footer__in">
		<div class="ab-footer__brand">
			<a class="ab-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php echo ab_logo_img( 'white' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</a>
			<span class="ab-footer__product"><?php ab_e( 'teebah' ); ?></span>
		</div>
		<nav class="ab-footer__links" aria-label="Footer">
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
						'items_wrap'     => '%3$s',
					)
				);
			} else {
				foreach ( array( 'about', 'editorial-standards' => 'editorial', 'write' => 'creators', 'advertise', 'privacy' ) as $slug => $key ) {
					$slug = is_int( $slug ) ? $key : $slug;
					printf( '<a href="%s">%s</a>', esc_url( ab_page_url( $slug ) ), esc_html( ab_t( $key ) ) );
				}
			}
			?>
		</nav>
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Teebah Media Village</span>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
