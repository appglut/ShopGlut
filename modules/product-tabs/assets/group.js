/* [shopglut_tab_group]: click or arrow keys switch the panel. */
document.querySelectorAll( '.sg-tab-group' ).forEach( function ( group ) {
	var buttons = group.querySelectorAll( ':scope > [role=tablist] > button' );
	function open( button ) {
		buttons.forEach( function ( b ) {
			b.setAttribute( 'aria-selected', b === button ? 'true' : 'false' );
			document.getElementById( b.getAttribute( 'aria-controls' ) ).hidden = b !== button;
		} );
	}
	buttons.forEach( function ( b, i ) {
		b.addEventListener( 'click', function () {
			open( b );
		} );
		b.addEventListener( 'keydown', function ( e ) {
			var step = 'ArrowRight' === e.key ? 1 : ( 'ArrowLeft' === e.key ? -1 : 0 );
			if ( step ) {
				var next = buttons[ ( i + step + buttons.length ) % buttons.length ];
				next.focus();
				open( next );
			}
		} );
	} );
} );
