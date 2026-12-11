<?php
/**
 * Local profile photos: authors and contributors upload a photo on their
 * WordPress profile page, and it is used everywhere instead of Gravatar.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

const AB_AVATAR_META = 'ab_avatar_id';

/** Allow file uploads on the profile form. */
add_action(
	'user_edit_form_tag',
	function () {
		echo ' enctype="multipart/form-data"';
	}
);

/** Profile photo field on Profile and Edit User screens. */
function ab_avatar_field( $user ) {
	$id = (int) get_user_meta( $user->ID, AB_AVATAR_META, true );
	?>
	<h2><?php esc_html_e( 'Profile photo', 'abahiriwe' ); ?></h2>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="ab_avatar"><?php esc_html_e( 'Your photo', 'abahiriwe' ); ?></label></th>
			<td>
				<?php if ( $id ) : ?>
					<p><?php echo wp_get_attachment_image( $id, array( 96, 96 ), false, array( 'style' => 'border-radius:50%;object-fit:cover;width:96px;height:96px' ) ); ?></p>
				<?php endif; ?>
				<input type="file" name="ab_avatar" id="ab_avatar" accept="image/jpeg,image/png,image/webp">
				<p class="description"><?php esc_html_e( 'A clear square photo of your face works best. JPG, PNG or WebP, up to 2 MB. It appears next to your stories and comments.', 'abahiriwe' ); ?></p>
				<?php if ( $id ) : ?>
					<p><label><input type="checkbox" name="ab_avatar_remove" value="1"> <?php esc_html_e( 'Remove my photo', 'abahiriwe' ); ?></label></p>
				<?php endif; ?>
				<?php wp_nonce_field( 'ab_avatar_' . $user->ID, 'ab_avatar_nonce' ); ?>
			</td>
		</tr>
	</table>
	<?php
}
add_action( 'show_user_profile', 'ab_avatar_field' );
add_action( 'edit_user_profile', 'ab_avatar_field' );

/** Save or remove the photo. */
function ab_avatar_save( $user_id ) {
	if ( ! current_user_can( 'edit_user', $user_id ) ) {
		return;
	}
	if ( empty( $_POST['ab_avatar_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ab_avatar_nonce'] ) ), 'ab_avatar_' . $user_id ) ) {
		return;
	}

	$old = (int) get_user_meta( $user_id, AB_AVATAR_META, true );

	if ( ! empty( $_POST['ab_avatar_remove'] ) && $old ) {
		delete_user_meta( $user_id, AB_AVATAR_META );
		wp_delete_attachment( $old, true );
		$old = 0;
	}

	if ( empty( $_FILES['ab_avatar']['name'] ) ) {
		return;
	}
	if ( ! empty( $_FILES['ab_avatar']['size'] ) && (int) $_FILES['ab_avatar']['size'] > 2 * MB_IN_BYTES ) {
		return;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$id = media_handle_upload(
		'ab_avatar',
		0,
		array( 'post_author' => $user_id ),
		array(
			'test_form' => false,
			'mimes'     => array(
				'jpg|jpeg|jpe' => 'image/jpeg',
				'png'          => 'image/png',
				'webp'         => 'image/webp',
			),
		)
	);
	if ( is_wp_error( $id ) ) {
		return;
	}
	update_user_meta( $user_id, AB_AVATAR_META, $id );
	if ( $old && $old !== $id ) {
		wp_delete_attachment( $old, true );
	}
}
add_action( 'personal_options_update', 'ab_avatar_save' );
add_action( 'edit_user_profile_update', 'ab_avatar_save' );

/** Resolve a user ID from whatever get_avatar() was given. */
function ab_avatar_user_id( $id_or_email ) {
	if ( is_numeric( $id_or_email ) ) {
		return (int) $id_or_email;
	}
	if ( $id_or_email instanceof WP_User ) {
		return $id_or_email->ID;
	}
	if ( $id_or_email instanceof WP_Post ) {
		return (int) $id_or_email->post_author;
	}
	if ( $id_or_email instanceof WP_Comment ) {
		return (int) $id_or_email->user_id;
	}
	if ( is_string( $id_or_email ) && is_email( $id_or_email ) ) {
		$u = get_user_by( 'email', $id_or_email );
		return $u ? $u->ID : 0;
	}
	return 0;
}

/** Use the uploaded photo for avatars across the site and admin. */
add_filter(
	'pre_get_avatar_data',
	function ( $args, $id_or_email ) {
		$user_id = ab_avatar_user_id( $id_or_email );
		if ( ! $user_id ) {
			return $args;
		}
		$att = (int) get_user_meta( $user_id, AB_AVATAR_META, true );
		if ( ! $att ) {
			return $args;
		}
		$size = isset( $args['size'] ) ? (int) $args['size'] : 96;
		$img  = wp_get_attachment_image_src( $att, $size > 150 ? 'medium' : 'thumbnail' );
		if ( $img ) {
			$args['url']          = $img[0];
			$args['found_avatar'] = true;
		}
		return $args;
	},
	10,
	2
);

/** Replace the "change it on Gravatar" hint on the profile screen. */
add_filter(
	'user_profile_picture_description',
	function () {
		return esc_html__( 'Upload your photo under "Profile photo" below.', 'abahiriwe' );
	}
);
