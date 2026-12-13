/* Abahiriwe Community: photo preview, confirm before delete, focus the writing box. */
( function () {
	var t = window.abComm || {};

	// Ask before deleting a post or reply.
	document.querySelectorAll( '.ab-js-confirm' ).forEach( function ( f ) {
		f.addEventListener( 'submit', function ( e ) {
			if ( ! window.confirm( t.deleteQ || 'Delete?' ) ) {
				e.preventDefault();
			}
		} );
	} );

	// Opening the "Write something" box puts the cursor in it.
	var box = document.querySelector( '.ab-compose' );
	if ( box ) {
		box.addEventListener( 'toggle', function () {
			if ( box.open ) {
				var ta = box.querySelector( 'textarea' );
				if ( ta ) {
					ta.focus();
				}
			}
		} );
	}

	// Show the chosen photo before posting; refuse files that are too big or not photos.
	var input = document.querySelector( '.ab-compose__photo input' );
	var prev = document.querySelector( '.ab-compose__preview' );
	if ( input && prev ) {
		input.addEventListener( 'change', function () {
			var f = input.files && input.files[ 0 ];
			if ( ! f ) {
				prev.hidden = true;
				return;
			}
			if ( ! /^image\/(jpeg|png|webp)$/.test( f.type ) || f.size > ( t.maxMb || 8 ) * 1048576 ) {
				window.alert( t.photoErr || 'Photo not accepted' );
				input.value = '';
				prev.hidden = true;
				return;
			}
			prev.querySelector( 'img' ).src = URL.createObjectURL( f );
			prev.hidden = false;
		} );
	}

	// Don't send the same post twice on a slow connection.
	document.querySelectorAll( '.ab-compose__form, .ab-reply-form' ).forEach( function ( f ) {
		f.addEventListener( 'submit', function () {
			var b = f.querySelector( 'button[type=submit]' );
			if ( b ) {
				setTimeout( function () {
					b.disabled = true;
				}, 0 );
			}
		} );
	} );
}() );
