/* Size chart: open / close the popup, switch charts, switch cm and inches. */
( function () {
	'use strict';
	function convert( text, factor ) {
		return text.replace( /\d+(?:[.,]\d+)?/g, function ( n ) {
			return String( Math.round( parseFloat( n.replace( ',', '.' ) ) * factor * 10 ) / 10 );
		} );
	}
	document.addEventListener( 'click', function ( e ) {
		var open = e.target.closest( '[data-sgsc-open]' );
		if ( open ) {
			e.preventDefault();
			var dialog = document.getElementById( open.getAttribute( 'data-sgsc-open' ) );
			if ( dialog && dialog.showModal ) {
				var later = dialog.querySelector( ':scope > template' );
				if ( later ) {
					dialog.appendChild( later.content );
					later.remove();
				}
				dialog.showModal();
			}
			return;
		}
		/* A click on the dark area around the popup closes it. */
		if ( e.target.matches( 'dialog.sg-size-dialog' ) ) {
			var box = e.target.getBoundingClientRect();
			if ( e.clientX < box.left || e.clientX > box.right || e.clientY < box.top || e.clientY > box.bottom ) {
				e.target.close();
			}
			return;
		}
		var tab = e.target.closest( '[data-sgsc-tab]' );
		if ( tab ) {
			var wrap = tab.closest( '.sg-size-charts' );
			wrap.querySelectorAll( '[data-sgsc-tab]' ).forEach( function ( b ) {
				b.setAttribute( 'aria-selected', b === tab ? 'true' : 'false' );
			} );
			wrap.querySelectorAll( '.sg-size-panel' ).forEach( function ( p, i ) {
				p.hidden = String( i ) !== tab.getAttribute( 'data-sgsc-tab' );
			} );
			return;
		}
		var view = e.target.closest( '[data-sgsc-view]' );
		if ( view ) {
			var holder = view.closest( '.sg-size-panel' );
			holder.querySelectorAll( '[data-sgsc-pane]' ).forEach( function ( pane ) {
				pane.hidden = pane.getAttribute( 'data-sgsc-pane' ) !== view.getAttribute( 'data-sgsc-view' );
			} );
			holder.querySelectorAll( '[data-sgsc-view]' ).forEach( function ( b ) {
				b.setAttribute( 'aria-selected', b === view ? 'true' : 'false' );
			} );
			return;
		}
		var sub = e.target.closest( '[data-sgsc-sub]' );
		if ( sub ) {
			var multi = sub.closest( '.sg-size-multi' );
			multi.querySelectorAll( '.sg-size-sub' ).forEach( function ( part, i ) {
				part.hidden = String( i ) !== sub.getAttribute( 'data-sgsc-sub' );
			} );
			multi.querySelectorAll( '[data-sgsc-sub]' ).forEach( function ( b ) {
				b.setAttribute( 'aria-selected', b === sub ? 'true' : 'false' );
			} );
			return;
		}
		var system = e.target.closest( '[data-sgsc-show]' );
		if ( system ) {
			var bar = system.parentNode;
			var wanted = system.getAttribute( 'data-sgsc-show' );
			bar.nextElementSibling.querySelectorAll( '[data-sgsc-system]' ).forEach( function ( cell ) {
				cell.hidden = !! wanted && cell.getAttribute( 'data-sgsc-system' ) !== wanted;
			} );
			bar.querySelectorAll( '[data-sgsc-show]' ).forEach( function ( b ) {
				b.setAttribute( 'aria-pressed', b === system ? 'true' : 'false' );
			} );
			return;
		}
		var unit = e.target.closest( '[data-sgsc-unit]' );
		if ( unit ) {
			var panel = unit.closest( '.sg-size-panel' );
			var to = unit.getAttribute( 'data-sgsc-unit' );
			var from = panel.getAttribute( 'data-unit' );
			var factor = to === from ? 1 : ( 'cm' === to ? 2.54 : 1 / 2.54 );
			panel.querySelectorAll( '[data-sgsc-value]' ).forEach( function ( cell ) {
				var value = cell.getAttribute( 'data-sgsc-value' );
				cell.textContent = 1 === factor ? value : convert( value, factor );
			} );
			panel.querySelectorAll( '[data-sgsc-unit]' ).forEach( function ( b ) {
				b.setAttribute( 'aria-pressed', b === unit ? 'true' : 'false' );
			} );
		}
	} );
	/* Highlight the column under the pointer. */
	function mark( e, on ) {
		var cell = e.target.closest && e.target.closest( '.sg-size-table.is-hover td' );
		if ( ! cell ) {
			return;
		}
		cell.closest( 'table' ).querySelectorAll( 'tr' ).forEach( function ( tr ) {
			if ( tr.cells[ cell.cellIndex ] ) {
				tr.cells[ cell.cellIndex ].classList.toggle( 'is-col', on );
			}
		} );
	}
	document.addEventListener( 'mouseover', function ( e ) { mark( e, true ); } );
	document.addEventListener( 'mouseout', function ( e ) { mark( e, false ); } );
}() );
