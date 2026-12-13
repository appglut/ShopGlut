/**
 * Swatch style editor: a preview above the settings that follows every change, before saving.
 */
( function ( $ ) {
	'use strict';
	$( function () {
		var data = window.shopglutSwatchEditor;
		var wrap = document.querySelector( '.sg-panel-wrap' );
		var app = wrap && wrap.querySelector( '.agf-app' );
		if ( ! data || ! app || ! window.AppGlut || ! window.HTMLElement.prototype.attachShadow ) {
			return;
		}
		var t = data.i18n;
		var form = app.querySelector( '.agf-form' );

		var box = $( '<div class="sg-swatch-preview"></div>' );
		var head = $( '<div class="sg-swatch-preview-head"></div>' ).appendTo( box );
		$( '<strong></strong>' ).text( t.title ).appendTo( head );
		var pick = $( '<select></select>' ).attr( 'aria-label', t.show );
		data.attributes.forEach( function ( a ) {
			$( '<option></option>' ).val( a.id ).text( a.label ).appendTo( pick );
		} );
		if ( data.attributes.length > 1 ) {
			$( '<label></label>' ).text( t.show + ' ' ).append( pick ).appendTo( head );
		}
		var status = $( '<span class="sg-swatch-preview-status" role="status"></span>' ).appendTo( head );
		$( '<a></a>' ).attr( 'href', data.back ).text( t.back ).appendTo( head );
		var stage = $( '<div class="sg-swatch-preview-stage"></div>' ).appendTo( box );
		var note = $( '<p class="sg-swatch-preview-note"></p>' ).text( t.note ).appendTo( box );
		var pics = $( '<div class="sg-swatch-pictures" hidden></div>' ).appendTo( box );

		/* An image template: every value of the attribute takes its own picture. */
		function drawPictures( list ) {
			pics.empty();
			if ( ! list || ! list.length || ! data.canImages ) {
				pics.prop( 'hidden', true );
				return;
			}
			pics.prop( 'hidden', false );
			$( '<strong></strong>' ).text( t.pictures ).appendTo( pics );
			var row = $( '<div class="sg-swatch-pictures-row"></div>' ).appendTo( pics );
			list.forEach( function ( term ) {
				var cell = $( '<div class="sg-swatch-picture"></div>' ).appendTo( row );
				if ( term.image ) {
					$( '<img alt="">' ).attr( 'src', term.image ).appendTo( cell );
				} else {
					$( '<span class="sg-swatch-picture-none"></span>' ).appendTo( cell );
				}
				$( '<span class="sg-swatch-picture-name"></span>' ).text( term.name ).appendTo( cell );
				$( '<button type="button" class="button button-small"></button>' ).text( term.image_id ? t.change : t.upload ).on( 'click', function () {
					var frame = window.wp.media( { title: t.choose, library: { type: 'image' }, multiple: false } );
					frame.on( 'select', function () {
						setImage( term.id, frame.state().get( 'selection' ).first().id );
					} );
					frame.open();
				} ).appendTo( cell );
				if ( term.image_id ) {
					$( '<button type="button" class="button-link button-link-delete"></button>' ).text( t.remove ).on( 'click', function () {
						setImage( term.id, 0 );
					} ).appendTo( cell );
				}
			} );
		}
		function setImage( term, image ) {
			$.post( data.ajax, { action: 'shopglut_swatch_term_image', nonce: data.nonce, attribute: pick.val() || '', term: term, image_id: image } ).always( function () {
				shown = null;
			} );
		}
		$( '<style></style>' ).text(
			'.sg-swatch-preview{box-sizing:border-box;margin:0 0 16px;padding:10px 16px;background:#fff;border:1px solid #e5e7eb;border-radius:12px;box-shadow:0 8px 24px -16px rgba(0,0,0,.35)}' +
			'.admin-bar .sg-swatch-preview{top:40px}.sg-swatch-preview-head{display:flex;gap:16px;align-items:center;flex-wrap:wrap;margin-bottom:2px}.sg-swatch-preview-head a{margin-left:auto}.sg-swatch-preview-status{color:#6b7280;font-size:12px}' +
			'.sg-swatch-pictures{margin-top:10px;padding-top:10px;border-top:1px solid #f0f0f0}.sg-swatch-pictures-row{display:flex;gap:14px;flex-wrap:wrap;margin-top:8px}.sg-swatch-picture{display:flex;flex-direction:column;align-items:center;gap:4px;width:84px;text-align:center}.sg-swatch-picture img,.sg-swatch-picture-none{width:56px;height:56px;object-fit:cover;border-radius:8px;border:1px solid #e5e7eb;background:#f9fafb}.sg-swatch-picture-name{font-size:12px}' +
			'.sg-swatch-preview-stage{max-height:30vh;overflow:auto}.sg-swatch-preview-note{margin:0;color:#6b7280;font-size:12px}'
		).appendTo( document.head );
		$( wrap ).prepend( box );

		var root = stage[ 0 ].appendChild( document.createElement( 'div' ) ).attachShadow( { mode: 'open' } );
		var body = document.createElement( 'div' );
		var extra = document.createElement( 'div' );
		data.styles.forEach( function ( url ) {
			var link = document.createElement( 'link' );
			link.rel = 'stylesheet';
			link.href = url;
			root.appendChild( link );
		} );
		var css = document.createElement( 'style' );
		body.style.padding = '22px 10px 10px';
		root.appendChild( extra );
		root.appendChild( css );
		root.appendChild( body );
		root.addEventListener( 'click', function ( e ) {
			var item = e.target.closest( '.sgs-item' );
			if ( ! item ) {
				return;
			}
			var group = item.closest( '.sgs' );
			Array.prototype.forEach.call( group.querySelectorAll( '.sgs-item' ), function ( other ) {
				other.classList.toggle( 'is-on', other === item );
			} );
			var value = group.querySelector( '.sgs-chosen-value' );
			if ( value ) {
				value.textContent = item.getAttribute( 'data-name' );
			}
		} );

		function current() {
			return JSON.stringify( window.AppGlut.serialize( $( form ) ) );
		}
		var saved = current();
		var shown = null;
		var pending = saved;
		var busy = false;

		function draw( values ) {
			busy = true;
			$.post( data.ajax, { action: 'shopglut_swatch_style_preview', unique: app.getAttribute( 'data-unique' ), nonce: app.getAttribute( 'data-nonce' ), attribute: pick.val() || '', data: values } )
				.done( function ( res ) {
					if ( ! res || ! res.success ) {
						status.text( t.failed );
						return;
					}
					var have = Array.prototype.map.call( extra.querySelectorAll( 'link' ), function ( l ) {
						return l.getAttribute( 'href' );
					} );
					res.data.styles.forEach( function ( url ) {
						if ( have.indexOf( url ) < 0 ) {
							var link = document.createElement( 'link' );
							link.rel = 'stylesheet';
							link.href = url;
							extra.appendChild( link );
						}
					} );
					css.textContent = res.data.css;
					body.innerHTML = res.data.html;
					note.text( res.data.off ? t.off : ( res.data.sample ? t.sample : t.note ) );
					drawPictures( res.data.pictures );
					status.text( values === saved ? t.saved : t.unsaved );
				} )
				.fail( function () {
					status.text( t.failed );
				} )
				.always( function () {
					shown = values;
					busy = false;
				} );
		}

		/* Fields change in many ways (pickers, sliders), so the form itself is compared. */
		window.setInterval( function () {
			var now = current();
			var settled = now === pending;
			pending = now;
			if ( settled && now !== shown && ! busy ) {
				draw( now );
			}
		}, 500 );
		pick.on( 'change', function () {
			shown = null;
		} );
		draw( saved );

		$( document ).ajaxSuccess( function ( e, xhr, settings ) {
			if ( 'string' === typeof settings.data && -1 !== settings.data.indexOf( 'action=appglut_save' ) && xhr.responseJSON && xhr.responseJSON.success ) {
				saved = current();
				status.text( t.saved );
			}
		} );
	} );
}( window.jQuery ) );
