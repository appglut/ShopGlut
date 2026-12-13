/* Product videos: add and remove rows, pick from the media library. */
jQuery( function ( $ ) {
	$( document ).on( 'click', '#sgpv-add', function () {
		$( '#sgpv-rows' ).append( $( '#sgpv-template' ).html().split( '__i__' ).join( 'n' + Date.now() ) );
	} );
	$( document ).on( 'click', '.sgpv-remove', function () {
		$( this ).closest( '.sgpv-row' ).remove();
	} );
	$( document ).on( 'click', '.sgpv-pick', function () {
		var input = $( this ).prev( 'input' );
		var key = $( this ).data( 'value' ) || 'url';
		var frame = wp.media( { library: { type: $( this ).data( 'type' ) }, multiple: false } );
		frame.on( 'select', function () {
			input.val( frame.state().get( 'selection' ).first().toJSON()[ key ] ).trigger( 'change' );
		} );
		frame.open();
	} );

	/* Cover picture from a frame of a video file. */
	$( document ).on( 'click', '.sgpv-frame', function () {
		var row = $( this ).closest( '.sgpv-row' );
		var url = row.find( 'input[name$="[url]"]' ).val();
		if ( ! /\.(mp4|m4v|webm|ogv|ogg|mov)(\?.*)?$/i.test( url ) ) {
			window.alert( sgVideoAdmin.file );
			return;
		}
		var box = $( '<dialog style="width:min(640px,90vw)"><video controls muted preload="auto" style="width:100%"></video><p><button type="button" class="button button-primary"></button> <button type="button" class="button"></button></p></dialog>' ).appendTo( 'body' );
		var video = box.find( 'video' )[ 0 ];
		video.src = url;
		box.find( 'button' ).eq( 0 ).text( sgVideoAdmin.use ).on( 'click', function () {
			var canvas = document.createElement( 'canvas' );
			canvas.width = video.videoWidth;
			canvas.height = video.videoHeight;
			canvas.getContext( '2d' ).drawImage( video, 0, 0 );
			canvas.toBlob( function ( blob ) {
				var data = new FormData();
				data.append( 'action', 'sg_video_upload' );
				data.append( '_wpnonce', sgVideoAdmin.nonce );
				data.append( 'file', blob, 'video-cover.jpg' );
				$.ajax( { url: sgVideoAdmin.ajax, method: 'POST', data: data, processData: false, contentType: false } )
					.done( function ( r ) {
						if ( r.success ) {
							row.find( 'input[name$="[poster]"]' ).val( r.data.url );
							box.remove();
						} else {
							window.alert( sgVideoAdmin.fail );
						}
					} )
					.fail( function () { window.alert( sgVideoAdmin.fail ); } );
			}, 'image/jpeg', 0.9 );
		} );
		box.find( 'button' ).eq( 1 ).text( sgVideoAdmin.close ).on( 'click', function () { box.remove(); } );
		box[ 0 ].showModal();
	} );
} );
