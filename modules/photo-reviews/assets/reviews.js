/* Review photos open in a viewer with previous / next; "helpful" votes. */
( function () {
	'use strict';
	var cfg = window.sgReviews;
	function viewer( group, index ) {
		var links = group.querySelectorAll( 'a[data-sg-photo]' );
		var dialog = document.createElement( 'dialog' );
		dialog.className = 'sg-photo-view';
		var img = document.createElement( 'img' );
		img.alt = '';
		dialog.appendChild( img );
		function show( i ) {
			index = ( i + links.length ) % links.length;
			img.src = links[ index ].href;
		}
		function button( cls, text, label, run ) {
			var b = document.createElement( 'button' );
			b.type = 'button';
			b.className = cls;
			b.textContent = text;
			b.setAttribute( 'aria-label', label );
			b.addEventListener( 'click', run );
			dialog.appendChild( b );
		}
		button( 'is-close', '×', cfg.close, function () { dialog.close(); } );
		if ( links.length > 1 ) {
			button( 'is-prev', '‹', cfg.prev, function () { show( index - 1 ); } );
			button( 'is-next', '›', cfg.next, function () { show( index + 1 ); } );
		}
		dialog.addEventListener( 'keydown', function ( e ) {
			if ( 'ArrowLeft' === e.key ) {
				show( index - 1 );
			} else if ( 'ArrowRight' === e.key ) {
				show( index + 1 );
			}
		} );
		dialog.addEventListener( 'click', function ( e ) {
			if ( e.target === dialog ) {
				dialog.close();
			}
		} );
		dialog.addEventListener( 'close', function () { dialog.remove(); } );
		document.body.appendChild( dialog );
		show( index );
		dialog.showModal();
	}
	document.addEventListener( 'click', function ( e ) {
		var photo = e.target.closest( 'a[data-sg-photo]' );
		if ( photo && ! e.ctrlKey && ! e.metaKey && window.HTMLDialogElement ) {
			e.preventDefault();
			var group = photo.parentNode;
			viewer( group, Array.prototype.indexOf.call( group.querySelectorAll( 'a[data-sg-photo]' ), photo ) );
			return;
		}
		var vote = e.target.closest( '.sg-review-vote' );
		if ( vote && ! vote.disabled ) {
			vote.disabled = true;
			var data = new FormData();
			data.append( 'action', 'sg_review_vote' );
			data.append( 'review', vote.getAttribute( 'data-review' ) );
			fetch( cfg.ajax, { method: 'POST', body: data, credentials: 'same-origin' } ).then( function ( r ) { return r.json(); } ).then( function ( r ) {
				if ( r.success ) {
					vote.querySelector( 'span' ).textContent = r.data;
				}
			} );
		}
	} );
}() );
/* Check the chosen files and shrink large photos before upload. */
( function () {
	'use strict';
	var cfg = window.sgReviews || {};
	function shrink( file ) {
		if ( ! cfg.maxSide || ! /^image\/(jpeg|png|webp)$/.test( file.type ) || ! window.createImageBitmap ) {
			return Promise.resolve( file );
		}
		return createImageBitmap( file, { imageOrientation: 'from-image' } ).then( function ( bitmap ) {
			var scale = cfg.maxSide / Math.max( bitmap.width, bitmap.height );
			if ( scale >= 1 ) {
				return file;
			}
			var canvas = document.createElement( 'canvas' );
			canvas.width = Math.round( bitmap.width * scale );
			canvas.height = Math.round( bitmap.height * scale );
			canvas.getContext( '2d' ).drawImage( bitmap, 0, 0, canvas.width, canvas.height );
			return new Promise( function ( resolve ) {
				canvas.toBlob( function ( blob ) {
					resolve( blob && blob.type === file.type ? new File( [ blob ], file.name, { type: file.type } ) : file );
				}, file.type, 0.86 );
			} );
		} ).catch( function () { return file; } );
	}
	document.addEventListener( 'change', function ( e ) {
		var input = e.target;
		if ( 'sg_review_photos[]' !== input.name || ! input.files.length ) {
			return;
		}
		var files = Array.prototype.slice.call( input.files );
		var max = parseInt( input.getAttribute( 'data-max' ), 10 );
		var message = '';
		if ( files.some( function ( f ) { return /\.hei[cf]$/i.test( f.name ); } ) ) {
			message = cfg.heic;
		} else if ( max && files.length > max ) {
			message = cfg.tooMany.replace( '%d', max );
		}
		input.setCustomValidity( message );
		if ( message ) {
			input.reportValidity();
			return;
		}
		if ( ! window.DataTransfer ) {
			return;
		}
		var button = input.form && input.form.querySelector( '[type="submit"]' );
		if ( button ) {
			button.disabled = true;
		}
		Promise.all( files.map( shrink ) ).then( function ( done ) {
			var data = new DataTransfer();
			done.forEach( function ( f ) { data.items.add( f ); } );
			input.files = data.files;
		} ).finally( function () {
			if ( button ) {
				button.disabled = false;
			}
		} );
	} );
}() );
/* Quick phrases and starting values of the review form. */
( function () {
	'use strict';
	function start() {
		document.querySelectorAll( '.sg-review-helpers' ).forEach( function ( box ) {
			var form = box.closest( 'form' );
			if ( ! form ) {
				return;
			}
			var text = form.querySelector( 'textarea[name="comment"]' );
			var rating = form.querySelector( 'select[name="rating"]' );
			var stars = parseInt( box.getAttribute( 'data-stars' ), 10 );
			if ( text && ! text.value ) {
				text.value = box.getAttribute( 'data-text' ) || '';
			}
			if ( rating && stars && ! rating.value ) {
				// WooCommerce draws stars over the select; clicking one keeps both in step.
				var star = form.querySelector( 'p.stars a:nth-child(' + stars + ')' );
				if ( star ) {
					star.click();
				} else {
					rating.value = stars;
				}
			}
		} );
	}
	document.addEventListener( 'click', function ( e ) {
		var phrase = e.target.closest( '.sg-canned' );
		var text = phrase && phrase.closest( 'form' ).querySelector( 'textarea[name="comment"]' );
		if ( text ) {
			text.value = ( text.value ? text.value.replace( /\s+$/, '' ) + ' ' : '' ) + phrase.textContent;
			text.focus();
		}
	} );
	window.addEventListener( 'load', function () { setTimeout( start, 100 ); } );
}() );
/* Send a review without reloading, showing the upload progress. */
( function () {
	'use strict';
	var cfg = window.sgReviews || {};
	if ( ! cfg.ajaxSubmit ) {
		return;
	}
	document.addEventListener( 'submit', function ( e ) {
		var form = e.target;
		var own = form.classList.contains( 'sg-review-form' );
		if ( e.defaultPrevented || ! ( own || ( 'commentform' === form.id && form.querySelector( '[name="rating"]' ) ) ) ) {
			return;
		}
		e.preventDefault();
		var status = form.querySelector( '.sg-send-status' );
		if ( ! status ) {
			status = document.createElement( 'p' );
			status.className = 'sg-send-status';
			status.setAttribute( 'role', 'status' );
			form.appendChild( status );
		}
		var buttons = form.querySelectorAll( '[type="submit"]' );
		function busy( on ) {
			buttons.forEach( function ( b ) { b.disabled = on; } );
		}
		function fail( message ) {
			status.textContent = message || cfg.failed;
			busy( false );
			// A used robot check token cannot be sent twice.
			[ window.turnstile, window.hcaptcha, window.grecaptcha ].forEach( function ( c ) {
				try { if ( c && c.reset ) { c.reset(); } } catch ( err ) {}
			} );
			if ( window.sgRecaptcha ) {
				window.sgRecaptcha();
			}
		}
		busy( true );
		status.textContent = cfg.sending;
		var request = new XMLHttpRequest();
		request.open( 'POST', form.getAttribute( 'action' ) );
		request.upload.onprogress = function ( p ) {
			if ( p.lengthComputable ) {
				status.textContent = cfg.sending + ' ' + Math.round( 100 * p.loaded / p.total ) + '%';
			}
		};
		request.onerror = function () { fail(); };
		request.onload = function () {
			var page = new DOMParser().parseFromString( request.responseText, 'text/html' );
			var message;
			if ( request.status >= 400 ) {
				message = page.querySelector( '.wp-die-message p, .wp-die-message' );
				fail( message && message.textContent.trim() );
				return;
			}
			if ( own && page.body.classList.contains( 'sg-review-page' ) ) {
				var id = form.querySelector( '[name="comment_post_ID"]' );
				message = page.querySelector( '[role="status"]' );
				var again = id ? page.querySelector( '[name="comment_post_ID"][value="' + id.value + '"]' ) : page.querySelector( '.sg-shop-form' );
				if ( again ) {
					fail( message && message.textContent );
					return;
				}
			} else {
				message = page.querySelector( '.woocommerce-message[role="status"]' );
			}
			status.textContent = message ? message.textContent.trim() : cfg.sent;
			// A thank-you popup comes with the answer page; its script does not run there, so open it here.
			var pop = page.getElementById( 'sg-thanks-pop' );
			if ( pop ) {
				pop = document.importNode( pop, true );
				document.body.appendChild( pop );
				pop.showModal();
			}
			Array.prototype.forEach.call( form.children, function ( child ) {
				child.hidden = child !== status;
			} );
		};
		request.send( new FormData( form ) );
	} );
}() );
