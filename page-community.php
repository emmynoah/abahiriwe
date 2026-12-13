<?php
/**
 * Community page: Skool-style communities with a feed, posts and replies.
 * Guests see what the communities are and create an account or sign in.
 * Never cached (see inc/community.php).
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

$ab_rw   = 'rw' === ab_lang();
$ab_side = get_posts( array( 'numberposts' => 3 ) );
$ab_page = ab_page_url( 'community' );

/** A small form with one button, for like / pin / delete. */
$ab_button = function ( $do, $post_id, $label, $class, $icon = '', $extra = array() ) {
	?>
	<form method="post" action="<?php echo esc_url( add_query_arg( 'c', ab_current_community(), ab_page_url( 'community' ) ) ); ?>" class="ab-inline<?php echo 'delete' === $do || 'delete_reply' === $do ? ' ab-js-confirm' : ''; ?>">
		<input type="hidden" name="ab_do" value="<?php echo esc_attr( $do ); ?>">
		<input type="hidden" name="ab_post" value="<?php echo (int) $post_id; ?>">
		<?php foreach ( $extra as $k => $v ) : ?>
			<input type="hidden" name="<?php echo esc_attr( $k ); ?>" value="<?php echo esc_attr( $v ); ?>">
		<?php endforeach; ?>
		<?php wp_nonce_field( 'ab_comm_' . $do, '_abnonce', false ); ?>
		<button type="submit" class="<?php echo esc_attr( $class ); ?>"><?php echo $icon ? ab_icon( $icon, 18 ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $label ); ?></span></button>
	</form>
	<?php
};

/** Name line: name, role badge, time. */
$ab_byline = function ( $user_id, $gmt_time, $fallback_name = '' ) {
	$u    = get_userdata( $user_id );
	$role = ab_comm_role( $user_id );
	?>
	<span class="ab-by">
		<b class="ab-by__name"><?php echo esc_html( $u ? $u->display_name : $fallback_name ); ?></b>
		<?php if ( $role && 'member' !== $role ) : ?>
			<span class="ab-badge ab-badge--<?php echo esc_attr( $role ); ?>"><?php ab_ce( 'role_' . $role ); ?></span>
		<?php endif; ?>
		<span class="ab-by__time"><?php echo esc_html( ab_comm_ago( $gmt_time ) ); ?></span>
	</span>
	<?php
};

get_header();
?>
<main id="main" class="ab-wrap">
	<section class="ab-top">
		<div class="ab-maincol ab-comm">
			<header class="ab-ghead">
				<span class="ab-ghead__badge"><?php echo ab_icon( 'people', 40 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<div class="ab-ghead__text">
					<span class="ab-ghead__kicker"><?php ab_ce( 'kicker' ); ?></span>
					<h1><?php ab_ce( 'title' ); ?></h1>
				</div>
			</header>

			<?php if ( ! is_user_logged_in() ) : ?>
				<?php $ab_state = isset( $GLOBALS['ab_account_state'] ) ? $GLOBALS['ab_account_state'] : null; ?>
				<p class="ab-info__lead"><?php ab_ce( 'guest_lead' ); ?></p>

				<div class="ab-comm-cards">
					<?php foreach ( array( 'general', 'contributors' ) as $ab_s ) : ?>
						<?php $ab_def = ab_communities()[ $ab_s ]; ?>
						<div class="ab-comm-card">
							<span class="ab-comm-card__icon"><?php echo ab_icon( $ab_def['icon'], 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<div>
								<h2><?php echo esc_html( ab_comm_text( $ab_s, 'name' ) ); ?></h2>
								<p><?php echo esc_html( ab_comm_text( $ab_s, 'desc' ) ); ?></p>
								<span class="ab-comm-card__who"><?php ab_ce( 'general' === $ab_s ? 'auto_join' : 'contrib_join' ); ?></span>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="ab-comm-rules">
					<h2><?php ab_ce( 'rules_h' ); ?></h2>
					<ul><li><?php ab_ce( 'rule_1' ); ?></li><li><?php ab_ce( 'rule_2' ); ?></li><li><?php ab_ce( 'rule_3' ); ?></li></ul>
				</div>

				<?php
				get_template_part(
					'template-parts/account-gate',
					null,
					array(
						'state' => $ab_state,
						'tab'   => $ab_state ? $ab_state['tab'] : ( isset( $_GET['tab'] ) && 'in' === $_GET['tab'] ? 'in' : 'new' ), // phpcs:ignore WordPress.Security.NonceVerification
					)
				);
				?>

			<?php else : ?>
				<?php
				$ab_me    = wp_get_current_user();
				$ab_mine  = ab_my_communities();
				$ab_c     = ab_current_community();
				$ab_paged = isset( $_GET['pg'] ) ? max( 1, absint( $_GET['pg'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification
				$ab_feed  = ab_comm_feed( $ab_c, $ab_paged );
				$ab_err   = isset( $GLOBALS['ab_comm_error'] ) ? $GLOBALS['ab_comm_error'] : '';
				$ab_def   = ab_communities()[ $ab_c ];
				$ab_n_mem = ab_comm_member_count( $ab_c );
				?>
				<div class="ab-comm-me">
					<?php echo ab_comm_avatar( $ab_me->ID, 36 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span><?php ab_ce( 'signed_in_as' ); ?> <b><?php echo esc_html( $ab_me->display_name ); ?></b></span>
					<span class="ab-comm-me__links">
						<a href="<?php echo esc_url( ab_write_url() ); ?>"><?php ab_ce( 'write_story' ); ?></a>
						<?php if ( ab_is_staff() ) : ?><a href="<?php echo esc_url( admin_url() ); ?>"><?php ab_ce( 'admin_link' ); ?></a><?php endif; ?>
						<a href="<?php echo esc_url( ab_comm_signout_url() ); ?>"><?php ab_ce( 'sign_out' ); ?></a>
					</span>
				</div>

				<?php if ( isset( $_GET['welcome'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
					<div class="ab-comm-note ab-comm-note--ok" role="status"><?php ab_ce( 'welcome' ); ?></div>
				<?php endif; ?>

				<nav class="ab-comm-tabs" aria-label="<?php echo esc_attr( ab_ct( 'your_groups' ) ); ?>">
					<?php foreach ( $ab_mine as $ab_s => $ab_d ) : ?>
						<a href="<?php echo esc_url( ab_comm_url( $ab_s ) ); ?>" class="<?php echo $ab_s === $ab_c ? 'is-on' : ''; ?>"<?php echo $ab_s === $ab_c ? ' aria-current="page"' : ''; ?>>
							<?php echo ab_icon( $ab_d['icon'], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( ab_comm_text( $ab_s, 'name' ) ); ?>
						</a>
					<?php endforeach; ?>
				</nav>

				<section class="ab-comm-head">
					<span class="ab-comm-head__icon"><?php echo ab_icon( $ab_def['icon'], 30 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<div class="ab-comm-head__text">
						<h2><?php echo esc_html( ab_comm_text( $ab_c, 'name' ) ); ?></h2>
						<p><?php echo esc_html( ab_comm_text( $ab_c, 'desc' ) ); ?></p>
						<div class="ab-comm-head__meta">
							<span class="ab-faces">
								<?php foreach ( ab_comm_faces( $ab_c, 6 ) as $ab_f ) : ?>
									<?php echo ab_comm_avatar( $ab_f->ID, 30 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<?php endforeach; ?>
							</span>
							<span><?php echo esc_html( ab_comm_count( $ab_n_mem, 'member_1', 'members_n' ) ); ?></span>
							<span>·</span>
							<span><?php echo esc_html( ab_comm_count( ab_comm_post_count( $ab_c ), 'post_1', 'posts_n' ) ); ?></span>
						</div>
					</div>
				</section>

				<details class="ab-comm-rules ab-comm-rules--small">
					<summary><?php ab_ce( 'rules_h' ); ?></summary>
					<ul><li><?php ab_ce( 'rule_1' ); ?></li><li><?php ab_ce( 'rule_2' ); ?></li><li><?php ab_ce( 'rule_3' ); ?></li></ul>
				</details>

				<?php if ( $ab_err ) : ?>
					<div class="ab-comm-note ab-comm-note--bad" role="alert"><?php ab_ce( $ab_err ); ?></div>
				<?php endif; ?>

				<details class="ab-compose"<?php echo $ab_err && 'e_denied' !== $ab_err ? ' open' : ''; ?>>
					<summary>
						<?php echo ab_comm_avatar( $ab_me->ID, 44 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<span class="ab-compose__fake"><?php ab_ce( 'write_ph' ); ?></span>
					</summary>
					<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( add_query_arg( 'c', $ab_c, $ab_page ) ); ?>" class="ab-compose__form">
						<input type="hidden" name="ab_do" value="post">
						<input type="hidden" name="ab_c" value="<?php echo esc_attr( $ab_c ); ?>">
						<?php wp_nonce_field( 'ab_comm_post', '_abnonce', false ); ?>
						<label class="screen-reader-text" for="ab-c-title"><?php ab_ce( 'title_ph' ); ?></label>
						<input id="ab-c-title" class="ab-compose__title" type="text" name="ab_title" maxlength="<?php echo (int) AB_COMM_TITLE_MAX; ?>" placeholder="<?php echo esc_attr( ab_ct( 'title_ph' ) ); ?>">
						<label class="screen-reader-text" for="ab-c-body"><?php ab_ce( 'body_ph' ); ?></label>
						<textarea id="ab-c-body" name="ab_body" rows="4" maxlength="<?php echo (int) AB_COMM_POST_MAX; ?>" placeholder="<?php echo esc_attr( ab_ct( 'body_ph' ) ); ?>"></textarea>
						<div class="ab-compose__preview" hidden><img alt=""></div>
						<div class="ab-compose__bar">
							<label class="ab-compose__photo">
								<?php echo ab_icon( 'camera', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<span><?php ab_ce( 'add_photo' ); ?></span>
								<input type="file" name="ab_photo" accept="image/jpeg,image/png,image/webp">
							</label>
							<span class="ab-compose__where"><?php echo esc_html( ab_comm_text( $ab_c, 'name' ) ); ?></span>
							<button type="submit" class="ab-btn ab-btn--amber"><?php ab_ce( 'post' ); ?></button>
						</div>
					</form>
				</details>

				<div class="ab-feed">
					<?php if ( ! $ab_feed['posts'] ) : ?>
						<p class="ab-feed__empty"><?php ab_ce( 'empty' ); ?></p>
					<?php endif; ?>

					<?php foreach ( $ab_feed['posts'] as $ab_p ) : ?>
						<?php
						$ab_likes   = array_map( 'intval', (array) get_post_meta( $ab_p->ID, 'ab_likes', true ) );
						$ab_liked   = in_array( (int) $ab_me->ID, $ab_likes, true );
						$ab_n_likes = count( array_filter( $ab_likes ) );
						$ab_pinned  = (bool) get_post_meta( $ab_p->ID, 'ab_pinned', true );
						$ab_mine_p  = (int) $ab_p->post_author === (int) $ab_me->ID;
						$ab_replies = get_comments(
							array(
								'post_id' => $ab_p->ID,
								'status'  => 'approve',
								'orderby' => 'comment_date_gmt',
								'order'   => 'ASC',
							)
						);
						$ab_n_rep   = count( $ab_replies );
						$ab_older   = $ab_n_rep > 3 ? array_slice( $ab_replies, 0, $ab_n_rep - 3 ) : array();
						$ab_recent  = $ab_n_rep > 3 ? array_slice( $ab_replies, -3 ) : $ab_replies;
						?>
						<article class="ab-cpost<?php echo $ab_pinned ? ' is-pinned' : ''; ?>" id="p-<?php echo (int) $ab_p->ID; ?>">
							<header class="ab-cpost__head">
								<?php echo ab_comm_avatar( (int) $ab_p->post_author, 44 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<?php $ab_byline( (int) $ab_p->post_author, get_post_time( 'U', true, $ab_p ) ); ?>
								<?php if ( $ab_pinned ) : ?><span class="ab-cpost__pin"><?php ab_ce( 'pinned' ); ?></span><?php endif; ?>
								<?php if ( ab_is_staff() || $ab_mine_p ) : ?>
									<div class="ab-cpost__tools">
										<?php if ( ab_is_staff() ) : ?>
											<?php $ab_button( 'pin', $ab_p->ID, ab_ct( $ab_pinned ? 'unpin' : 'pin' ), 'ab-link-btn' ); ?>
										<?php endif; ?>
										<?php $ab_button( 'delete', $ab_p->ID, ab_ct( 'delete' ), 'ab-link-btn ab-link-btn--bad' ); ?>
									</div>
								<?php endif; ?>
							</header>
							<?php if ( '' !== $ab_p->post_title ) : ?>
								<h3 class="ab-cpost__title"><?php echo esc_html( $ab_p->post_title ); ?></h3>
							<?php endif; ?>
							<div class="ab-cpost__body"><?php echo ab_comm_format( $ab_p->post_content ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
							<?php if ( has_post_thumbnail( $ab_p ) ) : ?>
								<div class="ab-cpost__photo"><?php echo get_the_post_thumbnail( $ab_p, 'large', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?></div>
							<?php endif; ?>
							<div class="ab-cpost__acts">
								<?php $ab_button( 'like', $ab_p->ID, ( $ab_n_likes ? number_format_i18n( $ab_n_likes ) . ' · ' : '' ) . ab_ct( $ab_liked ? 'liked' : 'like' ), 'ab-act' . ( $ab_liked ? ' is-on' : '' ), 'heart' ); ?>
								<a class="ab-act" href="#reply-<?php echo (int) $ab_p->ID; ?>"><?php echo ab_icon( 'chat', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $ab_n_rep ? ab_comm_count( $ab_n_rep, 'reply_1', 'replies_n' ) : ab_ct( 'reply' ) ); ?></span></a>
							</div>

							<div class="ab-replies">
								<?php if ( $ab_older ) : ?>
									<details class="ab-replies__older">
										<summary><?php echo esc_html( ab_comm_count( count( $ab_older ), 'reply_1', 'replies_n' ) ); ?></summary>
										<?php foreach ( $ab_older as $ab_r ) : ?>
											<?php include locate_template( 'template-parts/community-reply.php' ); ?>
										<?php endforeach; ?>
									</details>
								<?php endif; ?>
								<?php foreach ( $ab_recent as $ab_r ) : ?>
									<?php include locate_template( 'template-parts/community-reply.php' ); ?>
								<?php endforeach; ?>

								<form method="post" class="ab-reply-form" id="reply-<?php echo (int) $ab_p->ID; ?>" action="<?php echo esc_url( add_query_arg( 'c', $ab_c, $ab_page ) ); ?>">
									<?php echo ab_comm_avatar( $ab_me->ID, 32 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
									<input type="hidden" name="ab_do" value="reply">
									<input type="hidden" name="ab_post" value="<?php echo (int) $ab_p->ID; ?>">
									<?php wp_nonce_field( 'ab_comm_reply', '_abnonce', false ); ?>
									<label class="screen-reader-text" for="ab-r-<?php echo (int) $ab_p->ID; ?>"><?php ab_ce( 'reply_ph' ); ?></label>
									<textarea id="ab-r-<?php echo (int) $ab_p->ID; ?>" name="ab_reply" rows="1" maxlength="<?php echo (int) AB_COMM_REPLY_MAX; ?>" placeholder="<?php echo esc_attr( ab_ct( 'reply_ph' ) ); ?>" required></textarea>
									<button type="submit" class="ab-btn ab-btn--amber ab-reply-form__send"><?php ab_ce( 'reply' ); ?></button>
								</form>
							</div>
						</article>
					<?php endforeach; ?>

					<?php if ( $ab_feed['pages'] > 1 ) : ?>
						<nav class="ab-feed__pages">
							<?php if ( $ab_paged > 1 ) : ?>
								<a class="ab-btn ab-btn--line" href="<?php echo esc_url( add_query_arg( array( 'c' => $ab_c, 'pg' => $ab_paged - 1 ), $ab_page ) ); ?>">&larr; <?php ab_ce( 'newer' ); ?></a>
							<?php endif; ?>
							<?php if ( $ab_paged < $ab_feed['pages'] ) : ?>
								<a class="ab-btn ab-btn--line" href="<?php echo esc_url( add_query_arg( array( 'c' => $ab_c, 'pg' => $ab_paged + 1 ), $ab_page ) ); ?>"><?php ab_ce( 'older' ); ?> &rarr;</a>
							<?php endif; ?>
						</nav>
					<?php endif; ?>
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
