<?php
/**
 * Reader feedback on a story.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
if ( have_comments() ) {
	echo '<ol class="comment-list">';
	wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 36, 'short_ping' => true ) );
	echo '</ol>';
	the_comments_navigation();
}
comment_form( array( 'title_reply' => '' ) );
