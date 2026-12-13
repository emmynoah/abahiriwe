<?php
/**
 * Hero stories: the 7-part template, hero details, and the wikiHow-style parts.
 *
 * Writers use the normal WordPress editor. A new story opens with the 7 parts
 * already in place as Heading blocks. On the story page every Heading (H2)
 * becomes a numbered "Part" card, and the table of contents is built from them.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/** The seven parts of the hero's journey: [EN title, RW title (draft), hint, style]. */
function ab_journey_parts() {
	return array(
		array( 'The Hero', 'Intwari', 'Who is the hero, what do they do, and where? Why do people notice them?', '' ),
		array( 'The Calling', 'Umuhamagaro', 'Why do they serve this way? A memory, a promise, a turning point.', '' ),
		array( 'The Obstacles', 'Imbogamizi', 'The impossible mission. List every obstacle against them: at home, at work, the people they serve, missing tools, missing pay. Never name or identify a person.', 'is-villain' ),
		array( 'The Struggle', 'Urugamba', 'One moment when it nearly broke them. What happened, and what did they do next?', '' ),
		array( 'How They Do It', 'Uko Abigeraho', 'Their method, step by step, with a photo for each step, so others can copy it.', '' ),
		array( 'The Witness', 'Umuhamya', 'A quote from someone they served, a colleague, or a family member.', '' ),
		array( 'The Lesson', 'Isomo', 'One sentence everyone should remember, and one thing a reader can try tomorrow.', 'is-lesson' ),
	);
}

/** Block markup for a new story. */
function ab_story_template_markup() {
	$out  = '<!-- wp:paragraph {"placeholder":"Introduction: in 2 or 3 sentences, who is the hero and why is their mission impossible?"} --><p></p><!-- /wp:paragraph -->';
	$out .= '<!-- wp:group {"className":"ab-mission"} --><div class="wp-block-group ab-mission">';
	$out .= '<!-- wp:heading {"level":3,"className":"ab-mission__title"} --><h3 class="wp-block-heading ab-mission__title">The impossible mission</h3><!-- /wp:heading -->';
	$out .= '<!-- wp:columns --><div class="wp-block-columns">';
	foreach ( array( 'Against them', 'What most people do', 'What the hero does' ) as $i => $col ) {
		$hint = array( 'One line per obstacle', 'Quit, or stay and stop caring…', 'Keeps serving well by…' )[ $i ];
		$out .= '<!-- wp:column --><div class="wp-block-column">';
		$out .= '<!-- wp:heading {"level":4} --><h4 class="wp-block-heading">' . esc_html( $col ) . '</h4><!-- /wp:heading -->';
		$out .= '<!-- wp:paragraph {"placeholder":"' . esc_attr( $hint ) . '"} --><p></p><!-- /wp:paragraph -->';
		$out .= '</div><!-- /wp:column -->';
	}
	$out .= '</div><!-- /wp:columns --></div><!-- /wp:group -->';

	foreach ( ab_journey_parts() as $p ) {
		$class = $p[3] ? ',"className":"' . $p[3] . '"' : '';
		$attr  = $p[3] ? ' ' . $p[3] : '';
		$out  .= '<!-- wp:heading {"level":2' . $class . '} --><h2 class="wp-block-heading' . $attr . '">' . esc_html( $p[0] ) . '</h2><!-- /wp:heading -->';
		$out  .= '<!-- wp:image {"sizeSlug":"large"} --><figure class="wp-block-image size-large"><img alt=""/></figure><!-- /wp:image -->';
		if ( 'is-villain' === $p[3] || 'How They Do It' === $p[0] ) {
			$out .= '<!-- wp:list {"ordered":true} --><ol><!-- wp:list-item {"placeholder":"' . esc_attr( $p[2] ) . '"} --><li></li><!-- /wp:list-item --></ol><!-- /wp:list -->';
		} elseif ( 'The Witness' === $p[0] ) {
			$out .= '<!-- wp:quote --><blockquote class="wp-block-quote"><!-- wp:paragraph {"placeholder":"' . esc_attr( $p[2] ) . '"} --><p></p><!-- /wp:paragraph --><cite></cite></blockquote><!-- /wp:quote -->';
		} else {
			$out .= '<!-- wp:paragraph {"placeholder":"' . esc_attr( $p[2] ) . '"} --><p></p><!-- /wp:paragraph -->';
		}
	}
	return $out;
}

/** New stories start from the 7-part template. */
add_filter(
	'default_content',
	function ( $content, $post ) {
		if ( 'post' === $post->post_type && '' === $content ) {
			return ab_story_template_markup();
		}
		return $content;
	},
	10,
	2
);

/** Also offer it as a pattern (Insert > Patterns > Abahiriwe). */
add_action(
	'init',
	function () {
		register_block_pattern_category( 'abahiriwe', array( 'label' => 'Abahiriwe' ) );
		register_block_pattern(
			'abahiriwe/hero-journey',
			array(
				'title'       => 'Hero story in 7 parts',
				'description' => 'Introduction, the impossible mission box, and the 7 parts of the hero\'s journey.',
				'categories'  => array( 'abahiriwe' ),
				'postTypes'   => array( 'post' ),
				'content'     => ab_story_template_markup(),
			)
		);
	}
);

/* ---------- Hero details box (below the editor) ---------- */

/** Fields: key => [label, help]. */
function ab_story_fields() {
	return array(
		'ab_hero'        => array( 'Hero (name and role)', 'e.g. Nurse Aline, medical ward. Only with the hero\'s consent.' ),
		'ab_place'       => array( 'Place', 'e.g. Huye district' ),
		'ab_town'        => array( 'Town or city (for the map)', 'Where the hero serves, e.g. Kigali or Huye. Will place the hero on the Abahiriwe Map town by town. Leave empty if not sure.' ),
		'ab_country'     => array( 'Nationality (flag)', 'The hero\'s nationality. Its flag and name show on cards, the slider and the story page. Leave empty only if the hero might not want it shown.' ),
		'ab_serves_in'   => array( 'Country where the hero serves (second flag)', 'Only when it differs from the nationality, e.g. an Australian chef in Rwanda: Nationality Australia, serves in Rwanda.' ),
		'ab_film'        => array( 'Film link (optional)', 'A YouTube link plays at the top of the story. Facebook or Instagram links show a Watch film button.' ),
		'ab_lang'        => array( 'Story language', '' ),
		'ab_translation' => array( 'Link to the same story in the other language (optional)', '' ),
		'ab_consent'     => array( 'The hero agreed to this story and these photos', '' ),
	);
}

add_action(
	'add_meta_boxes',
	function () {
		add_meta_box( 'ab_story', 'Hero details', 'ab_story_box', 'post', 'normal', 'high' );
	}
);

/** Render the hero details box. */
function ab_story_box( $post ) {
	wp_nonce_field( 'ab_story', 'ab_story_nonce' );
	do_action( 'ab_story_box_top', $post );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( ab_story_fields() as $key => $f ) {
		$val = get_post_meta( $post->ID, $key, true );
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		if ( 'ab_lang' === $key ) {
			echo '<select id="ab_lang" name="ab_lang">';
			foreach ( array( 'en' => 'English', 'rw' => 'Kinyarwanda' ) as $k => $label ) {
				printf( '<option value="%s"%s>%s</option>', esc_attr( $k ), selected( $val ? $val : 'en', $k, false ), esc_html( $label ) );
			}
			echo '</select>';
		} elseif ( 'ab_country' === $key || 'ab_serves_in' === $key ) {
			printf( '<select id="%1$s" name="%1$s"><option value="">(none)</option>', esc_attr( $key ) );
			foreach ( ab_country_names() as $code => $label ) {
				printf( '<option value="%s"%s>%s</option>', esc_attr( $code ), selected( $val, $code, false ), esc_html( $label ) );
			}
			echo '</select>';
		} elseif ( 'ab_consent' === $key ) {
			printf( '<label><input type="checkbox" id="ab_consent" name="ab_consent" value="1"%s> Yes</label>', checked( $val, '1', false ) );
		} else {
			$type = in_array( $key, array( 'ab_film', 'ab_translation' ), true ) ? 'url' : 'text';
			printf( '<input class="large-text" type="%s" id="%s" name="%s" value="%s">', esc_attr( $type ), esc_attr( $key ), esc_attr( $key ), esc_attr( $val ) );
		}
		if ( $f[1] ) {
			echo '<p class="description">' . esc_html( $f[1] ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

add_action(
	'save_post_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['ab_story_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ab_story_nonce'] ) ), 'ab_story' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		foreach ( array_keys( ab_story_fields() ) as $key ) {
			$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			if ( 'ab_film' === $key || 'ab_translation' === $key ) {
				$val = esc_url_raw( $raw );
			} elseif ( 'ab_lang' === $key ) {
				$val = 'rw' === $raw ? 'rw' : 'en';
			} elseif ( 'ab_consent' === $key ) {
				$val = $raw ? '1' : '';
			} elseif ( 'ab_country' === $key || 'ab_serves_in' === $key ) {
				$val = ab_clean_country( $raw );
			} else {
				$val = sanitize_text_field( $raw );
			}
			update_post_meta( $post_id, $key, $val );
		}
	}
);

/* ---------- Splitting a story into parts ---------- */

/**
 * Split rendered content at each <h2>.
 *
 * @return array{intro:string, parts:array<int, array{title:string, id:string, kind:string, body:string}>}
 */
function ab_story_parts( $html ) {
	// Stories written with numbered h3 headings ("1. The hero") still become Part cards.
	if ( ! preg_match( '/<h2\b/i', $html ) ) {
		$html = preg_replace( '/<h3\b([^>]*)>\s*\d+\s*[.)]\s*(.*?)<\/h3>/is', '<h2$1>$2</h2>', $html );
	}
	// The theme numbers each part itself, so drop a typed "3." in front of a heading.
	$html   = preg_replace( '/(<h2\b[^>]*>)\s*\d+\s*[.)]\s+/i', '$1', $html );
	$chunks = preg_split( '/(<h2\b[^>]*>.*?<\/h2>)/is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	$intro  = array_shift( $chunks );
	$parts  = array();
	$n      = 0;
	for ( $i = 0; $i < count( $chunks ); $i += 2 ) { // phpcs:ignore Generic.CodeAnalysis.ForLoopWithTestFunctionCall
		$n++;
		$h2    = $chunks[ $i ];
		$body  = isset( $chunks[ $i + 1 ] ) ? $chunks[ $i + 1 ] : '';
		$title = trim( wp_strip_all_tags( $h2 ) );
		$kind  = '';
		if ( preg_match( '/class="[^"]*\bis-villain\b/', $h2 ) || preg_match( '/\b(villain|abanzi|obstacle|imbogamizi)/i', $title ) ) {
			$kind = 'villain';
		} elseif ( preg_match( '/class="[^"]*\bis-lesson\b/', $h2 ) || preg_match( '/\b(lesson|isomo)\b/i', $title ) ) {
			$kind = 'lesson';
		}
		$parts[] = array(
			'title' => $title,
			'id'    => 'part-' . $n,
			'kind'  => $kind,
			'body'  => ab_strip_empty_images( $body ),
		);
	}
	return array(
		'intro' => ab_strip_empty_images( $intro ),
		'parts' => $parts,
	);
}

/** Remove image blocks left empty from the template. */
function ab_strip_empty_images( $html ) {
	return preg_replace( '/<figure class="wp-block-image[^"]*">\s*<img alt=""\s*\/?>\s*<\/figure>/i', '', $html );
}

/** Translated title of a template part, if the heading still uses the English default. */
function ab_part_title( $title ) {
	if ( 'rw' !== ab_lang() ) {
		return $title;
	}
	foreach ( ab_journey_parts() as $p ) {
		if ( 0 === strcasecmp( $p[0], $title ) ) {
			return $p[1];
		}
	}
	return $title;
}

/* ---------- Publishing from other apps (e.g. Wamenta) ---------- */

/**
 * Expose hero details to the WordPress REST API so an outside app such as
 * Wamenta can send a story with POST /wp-json/wp/v2/posts, signed in as the
 * writer with an Application Password (Users > Profile > Application Passwords).
 * Contributors can only create stories with status "pending", so every story
 * sent this way still goes through editorial review.
 */
add_action(
	'init',
	function () {
		$fields = array_keys( ab_story_fields() );
		$fields[] = 'ab_source_url';
		foreach ( $fields as $key ) {
			register_post_meta(
				'post',
				$key,
				array(
					'type'          => 'string',
					'single'        => true,
					'show_in_rest'  => true,
					'auth_callback' => function ( $allowed, $meta_key, $post_id ) {
						return current_user_can( 'edit_post', $post_id );
					},
				)
			);
		}
	}
);

/** Show "First written on Wamenta" when a story came from there. */
function ab_source_label( $post_id = null ) {
	$src = get_post_meta( $post_id ? $post_id : get_the_ID(), 'ab_source_url', true );
	if ( ! $src ) {
		return '';
	}
	$host = wp_parse_url( $src, PHP_URL_HOST );
	return sprintf( '<a href="%s" target="_blank" rel="noopener">%s %s</a>', esc_url( $src ), esc_html( 'rw' === ab_lang() ? 'Yanditswe bwa mbere kuri' : 'First written on' ), esc_html( $host ? $host : $src ) );
}
