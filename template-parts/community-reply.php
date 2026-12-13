<?php
/**
 * One reply under a community post. Included from page-community.php, which
 * provides $ab_r (WP_Comment), $ab_p (the post), $ab_me, $ab_byline and $ab_button.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="ab-reply" id="r-<?php echo (int) $ab_r->comment_ID; ?>">
	<?php echo ab_comm_avatar( (int) $ab_r->user_id, 32 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<div class="ab-reply__bubble">
		<?php $ab_byline( (int) $ab_r->user_id, strtotime( $ab_r->comment_date_gmt . ' UTC' ), $ab_r->comment_author ); ?>
		<div class="ab-reply__text"><?php echo ab_comm_format( $ab_r->comment_content ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		<?php if ( ab_is_staff() || (int) $ab_r->user_id === (int) $ab_me->ID ) : ?>
			<?php $ab_button( 'delete_reply', $ab_p->ID, ab_ct( 'delete' ), 'ab-link-btn ab-link-btn--bad', '', array( 'ab_reply_id' => (int) $ab_r->comment_ID ) ); ?>
		<?php endif; ?>
	</div>
</div>
