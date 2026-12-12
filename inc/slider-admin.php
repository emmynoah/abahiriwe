<?php
/**
 * "Homepage slider" box on the story edit screen: pick a photo just for the top-stories slider,
 * then move it up/down, left/right and zoom, with a live preview of the slide's photo frame.
 * Saves to ab_slide_image_id, ab_slide_focus ("X% Y%") and ab_slide_zoom (1 to 2).
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'add_meta_boxes',
	function () {
		add_meta_box( 'ab_slider', 'Homepage slider photo', 'ab_slider_box', 'post', 'side', 'default' );
	}
);

/** Render the slider photo box. */
function ab_slider_box( $post ) {
	wp_nonce_field( 'ab_slider', 'ab_slider_nonce' );
	$id    = (int) get_post_meta( $post->ID, 'ab_slide_image_id', true );
	$src   = ab_slide_image( $post );
	if ( ! $src && has_post_thumbnail( $post ) ) {
		$src = get_the_post_thumbnail_url( $post, 'large' );
	}
	$focus = explode( ' ', str_replace( '%', '', ab_slide_focus( $post ) ) );
	$x     = isset( $focus[0] ) ? (float) $focus[0] : 50;
	$y     = isset( $focus[1] ) ? (float) $focus[1] : 12;
	$zoom  = (float) ab_slide_zoom( $post );
	?>
	<div class="ab-sbox">
		<div class="ab-sbox__frame"><img id="ab-sbox-img" src="<?php echo esc_url( (string) $src ); ?>" alt="" <?php echo $src ? '' : 'hidden'; ?>></div>
		<p class="description">This frame shows what the slider shows on a computer.</p>
		<input type="hidden" id="ab_slide_image_id" name="ab_slide_image_id" value="<?php echo esc_attr( $id ? (string) $id : '' ); ?>">
		<p>
			<button type="button" class="button button-primary" id="ab-sbox-pick">Choose slider photo</button>
			<button type="button" class="button-link" id="ab-sbox-clear" <?php echo $id ? '' : 'hidden'; ?>>Use the story photo</button>
		</p>
		<label class="ab-sbox__row">Up / down <input type="range" id="ab-sbox-y" min="0" max="100" step="1" value="<?php echo esc_attr( (string) $y ); ?>"></label>
		<label class="ab-sbox__row">Left / right <input type="range" id="ab-sbox-x" min="0" max="100" step="1" value="<?php echo esc_attr( (string) $x ); ?>"></label>
		<label class="ab-sbox__row">Zoom <input type="range" id="ab-sbox-z" min="1" max="2" step="0.05" value="<?php echo esc_attr( (string) $zoom ); ?>"></label>
		<input type="hidden" id="ab_slide_focus" name="ab_slide_focus" value="<?php echo esc_attr( $x . '% ' . $y . '%' ); ?>">
		<input type="hidden" id="ab_slide_zoom" name="ab_slide_zoom" value="<?php echo esc_attr( (string) $zoom ); ?>">
		<p class="description">To show this story in the slider, tick "Stick to the top of the blog" in the Post panel. Up to 5 stories show.</p>
	</div>
	<?php
}

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || 'post' !== get_post_type() ) {
			return;
		}
		wp_enqueue_media();
		wp_register_style( 'ab-slider-admin', false, array(), '1' );
		wp_enqueue_style( 'ab-slider-admin' );
		wp_add_inline_style(
			'ab-slider-admin',
			'.ab-sbox__frame{position:relative;aspect-ratio:1.1;overflow:hidden;border-radius:6px;background:#1B1530}'
			. '.ab-sbox__frame img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}'
			. '.ab-sbox__row{display:block;margin:8px 0}.ab-sbox__row input{width:100%}'
		);
		wp_register_script( 'ab-slider-admin', false, array( 'jquery' ), '1', true );
		wp_enqueue_script( 'ab-slider-admin' );
		wp_add_inline_script(
			'ab-slider-admin',
			<<<'JS'
(function ($) {
	var $img = $('#ab-sbox-img'), $x = $('#ab-sbox-x'), $y = $('#ab-sbox-y'), $z = $('#ab-sbox-z');
	if (!$img.length) { return; }
	var storyPhoto = $img.attr('src');
	function draw() {
		var pos = $x.val() + '% ' + $y.val() + '%';
		$img.css({ objectPosition: pos, transformOrigin: pos, transform: 'scale(' + $z.val() + ')' });
		$('#ab_slide_focus').val(pos);
		$('#ab_slide_zoom').val($z.val());
	}
	$x.add($y).add($z).on('input change', draw);
	draw();
	var frame;
	$('#ab-sbox-pick').on('click', function () {
		frame = frame || wp.media({ title: 'Choose the slider photo', button: { text: 'Use this photo' }, library: { type: 'image' }, multiple: false });
		frame.off('select').on('select', function () {
			var a = frame.state().get('selection').first().toJSON();
			var url = (a.sizes && a.sizes.large) ? a.sizes.large.url : a.url;
			$('#ab_slide_image_id').val(a.id);
			$img.attr('src', url).prop('hidden', false);
			$('#ab-sbox-clear').prop('hidden', false);
			$y.val(20); $x.val(50); $z.val(1); draw();
		});
		frame.open();
	});
	$('#ab-sbox-clear').on('click', function () {
		$('#ab_slide_image_id').val('');
		$img.attr('src', storyPhoto);
		$(this).prop('hidden', true);
	});
})(jQuery);
JS
		);
	}
);

add_action(
	'save_post_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['ab_slider_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ab_slider_nonce'] ) ), 'ab_slider' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$id = isset( $_POST['ab_slide_image_id'] ) ? absint( $_POST['ab_slide_image_id'] ) : 0;
		if ( $id && wp_attachment_is_image( $id ) ) {
			update_post_meta( $post_id, 'ab_slide_image_id', $id );
		} else {
			delete_post_meta( $post_id, 'ab_slide_image_id' );
		}
		$focus = isset( $_POST['ab_slide_focus'] ) ? sanitize_text_field( wp_unslash( $_POST['ab_slide_focus'] ) ) : '';
		if ( preg_match( '/^[0-9.]+% [0-9.]+%$/', $focus ) ) {
			update_post_meta( $post_id, 'ab_slide_focus', $focus );
		}
		$zoom = isset( $_POST['ab_slide_zoom'] ) ? (float) $_POST['ab_slide_zoom'] : 1;
		update_post_meta( $post_id, 'ab_slide_zoom', (string) min( 2, max( 1, $zoom ) ) );
	}
);
