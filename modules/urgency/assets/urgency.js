/* Countdowns count in the browser from a timestamp, so cached pages stay right. */
( function ( $ ) {
	'use strict';
	function two( n ) {
		return n < 10 ? '0' + n : String( n );
	}
	function tick() {
		var now = Date.now() / 1000;
		document.querySelectorAll( '.sg-countdown[data-end]' ).forEach( function ( el ) {
			var left = Math.max( 0, Math.floor( el.getAttribute( 'data-end' ) - now ) );
			if ( ! left ) {
				var ended = el.getAttribute( 'data-ended' );
				el.removeAttribute( 'data-end' );
				if ( ended ) {
					el.textContent = ended;
					el.classList.add( 'is-over' );
				} else {
					el.hidden = true;
				}
				return;
			}
			var parts = [ Math.floor( left / 86400 ), Math.floor( left % 86400 / 3600 ), Math.floor( left % 3600 / 60 ), left % 60 ];
			el.querySelectorAll( '.sg-cd-unit' ).forEach( function ( unit, i ) {
				unit.querySelector( 'b' ).textContent = two( parts[ i ] );
				unit.hidden = 0 === i && ! parts[ 0 ];
			} );
		} );
	}
	tick();
	setInterval( tick, 1000 );
	if ( $ ) {
		$( document ).on( 'found_variation', 'form.variations_form', function ( e, variation ) {
			var form = $( this );
			form.next( '.sg-variation-urgency' ).remove();
			if ( variation && variation.sg_urgency_html ) {
				form.after( $( '<div class="sg-variation-urgency"></div>' ).html( variation.sg_urgency_html ) );
				tick();
			}
		} );
		$( document ).on( 'reset_data', 'form.variations_form', function () {
			$( this ).next( '.sg-variation-urgency' ).remove();
		} );
	}
}( window.jQuery ) );
