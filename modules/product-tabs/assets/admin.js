/* Product > Tabs panel: drag to reorder own tabs and a visual editor for their content. */
jQuery( function ( $ ) {
	var rows = $( '#sgpt-rows' );
	var settings = { tinymce: { wpautop: true, toolbar1: 'formatselect,bold,italic,bullist,numlist,link,unlink,alignleft,aligncenter' }, quicktags: true, mediaButtons: true };

	function editors() {
		if ( ! window.wp || ! wp.editor || ! $( '#sgpt_product_data' ).is( ':visible' ) ) {
			return;
		}
		$( '#sgpt_product_data textarea.sgpt-editor:visible' ).each( function () {
			if ( ! this.dataset.ready && this.id.indexOf( '__i__' ) < 0 ) {
				this.dataset.ready = '1';
				wp.editor.initialize( this.id, settings );
			}
		} );
	}

	rows.sortable( {
		handle: '.sgpt-handle',
		start: function ( e, ui ) {
			// TinyMCE loses its content when its frame moves: take it down first.
			var area = ui.item.find( 'textarea.sgpt-editor' )[ 0 ];
			if ( area && area.dataset.ready ) {
				wp.editor.remove( area.id );
				delete area.dataset.ready;
			}
		},
		stop: function () {
			rows.find( '.sgpt-row input[type=number]' ).each( function ( i ) {
				this.value = 45 + i;
			} );
			editors();
		}
	} );
	$( document ).on( 'click', '.sgpt_options a, .sgpt_tab a, a[href="#sgpt_product_data"], #sgpt_product_data button, #sgpt_product_data summary', function () {
		setTimeout( editors, 100 );
	} );
	$( 'form#post' ).on( 'submit', function () {
		if ( window.tinymce ) {
			tinymce.triggerSave();
		}
	} );
} );
