/* Order bump: ticking an offer on the classic or the block checkout. */
( function ( $ ) {
	'use strict';
	if ( ! window.sgBump ) {
		return;
	}
	var api = window.wc && window.wc.blocksCheckout && window.wc.blocksCheckout.extensionCartUpdate;
	var busy = false;

	function chosen( box ) {
		var holder = box.querySelector( '.sg-bump-options' );
		var out = { variation: 0, attributes: {}, complete: true };
		if ( ! holder ) {
			return out;
		}
		holder.querySelectorAll( 'select' ).forEach( function ( s ) {
			out.attributes[ s.getAttribute( 'data-attribute' ) ] = s.value;
		} );
		var found = JSON.parse( holder.getAttribute( 'data-variations' ) ).filter( function ( v ) {
			return Object.keys( out.attributes ).every( function ( key ) {
				return '' !== out.attributes[ key ] && ( ! v.a[ key ] || v.a[ key ] === out.attributes[ key ] );
			} );
		} )[0];
		out.variation = found ? found.id : 0;
		out.complete = !! found;
		return out;
	}

	function say( box, message ) {
		var p = box.querySelector( '.sg-bump-error' );
		if ( ! p ) {
			p = document.createElement( 'p' );
			p.className = 'sg-bump-error';
			p.setAttribute( 'role', 'alert' );
			box.appendChild( p );
		}
		p.textContent = message;
	}

	function send( box, want ) {
		var pick = chosen( box );
		var input = box.querySelector( 'input[type=checkbox]' );
		if ( want && ! pick.complete ) {
			input.checked = false;
			box.querySelector( '.sg-bump-options' ).classList.add( 'is-missing' );
			box.querySelector( '.sg-bump-options select' ).focus();
			return;
		}
		var data = { id: box.getAttribute( 'data-id' ), want: want ? 1 : 0, variation: pick.variation, attributes: pick.attributes };
		var failed = function ( message ) {
			input.checked = ! want;
			say( box, message || sgBump.error );
		};
		busy = true;
		box.classList.add( 'is-busy' );
		var done = function () {
			busy = false;
			box.classList.remove( 'is-busy' );
		};
		if ( api && document.querySelector( '.wp-block-woocommerce-checkout' ) ) {
			api( { namespace: 'shopglut-order-bump', data: data } ).then( function () {
				done();
				refresh();
			}, function ( error ) {
				done();
				failed( error && error.message );
			} );
			return;
		}
		$.post( sgBump.toggle, $.extend( { nonce: sgBump.nonce }, data ) ).done( function ( r ) {
			if ( ! r || ! r.success ) {
				failed( r && r.data && r.data.message );
			}
			$( document.body ).trigger( 'update_checkout' );
		} ).fail( function () {
			failed();
		} ).always( done );
	}

	$( document.body ).on( 'change', '.sg-bump input[type=checkbox]', function () {
		send( this.closest( '.sg-bump' ), this.checked );
	} ).on( 'change', '.sg-bump select', function () {
		var box = this.closest( '.sg-bump' );
		box.querySelector( '.sg-bump-options' ).classList.remove( 'is-missing' );
		if ( box.querySelector( 'input[type=checkbox]' ).checked && chosen( box ).complete ) {
			send( box, true );
		}
	} ).on( 'click', '.sg-bump-pop', function ( e ) {
		if ( e.target === this || e.target.closest( '.sg-bump-pop-close' ) ) {
			this.hidden = true;
		}
	} );

	// Offers that start ticked are added once.
	function precheck() {
		var box = document.querySelector( '.sg-bump[data-precheck]' );
		if ( box && ! busy && ! sessionStorage.getItem( 'sgBumpPre' + box.getAttribute( 'data-id' ) ) ) {
			sessionStorage.setItem( 'sgBumpPre' + box.getAttribute( 'data-id' ), '1' );
			box.querySelector( 'input[type=checkbox]' ).checked = true;
			send( box, true );
		}
	}

	function popup() {
		var pop = document.querySelector( '.sg-bump-pop' );
		if ( pop && pop.querySelector( '.sg-bump' ) && ! sessionStorage.getItem( 'sgBumpPop' ) ) {
			sessionStorage.setItem( 'sgBumpPop', '1' );
			pop.hidden = false;
		}
	}
	document.addEventListener( 'keydown', function ( e ) {
		var pop = document.querySelector( '.sg-bump-pop' );
		if ( pop && 'Escape' === e.key ) {
			pop.hidden = true;
		}
	} );

	/* ---------------- Block checkout ---------------- */
	// Where each place is on the block checkout: element, and whether the area goes before or after it.
	var spots = {
		before_submit: [ '.wp-block-woocommerce-checkout-actions-block', 'before' ],
		after_submit: [ '.wp-block-woocommerce-checkout-actions-block', 'after' ],
		before_payment: [ '.wp-block-woocommerce-checkout-payment-block', 'before' ],
		after_payment: [ '.wp-block-woocommerce-checkout-payment-block', 'after' ],
		after_customer: [ '.wp-block-woocommerce-checkout-additional-information-block, .wp-block-woocommerce-checkout-order-note-block', 'before' ],
		after_notes: [ '.wp-block-woocommerce-checkout-order-note-block', 'after' ],
		before_billing: [ '.wp-block-woocommerce-checkout-fields-block form', 'before' ],
		before_review: [ '.wp-block-woocommerce-checkout-order-summary-block', 'before' ]
	};
	var timer = 0;
	var areas = {};

	function place() {
		Object.keys( areas ).forEach( function ( key ) {
			var spot = spots[ key ];
			var area = areas[ key ];
			if ( ! spot ) {
				return;
			}
			var target = document.querySelector( spot[0] ) || document.querySelector( spots.before_submit[0] );
			if ( ! target ) {
				return;
			}
			// Several areas may share an element, so it is enough that this one is on the right side of it.
			var side = area.parentNode === target.parentNode && ( area.compareDocumentPosition( target ) & ( 'before' === spot[1] ? Node.DOCUMENT_POSITION_FOLLOWING : Node.DOCUMENT_POSITION_PRECEDING ) );
			if ( ! side ) {
				target.parentNode.insertBefore( area, 'before' === spot[1] ? target : target.nextSibling );
			}
		} );
	}

	function refresh() {
		if ( ! api || ! document.querySelector( '.wp-block-woocommerce-checkout' ) ) {
			return;
		}
		clearTimeout( timer );
		timer = setTimeout( function () {
			$.get( sgBump.boxes ).done( function ( r ) {
				if ( r && r.success ) {
					document.querySelectorAll( '.sg-bumps[data-place]' ).forEach( function ( area ) {
						var html = r.data[ area.getAttribute( 'data-place' ) ];
						if ( undefined !== html ) {
							area.innerHTML = html;
						}
					} );
					precheck();
				}
			} );
		}, 300 );
	}

	function start() {
		if ( document.querySelector( '.wp-block-woocommerce-checkout' ) && window.wp && window.wp.data ) {
			document.querySelectorAll( '.sg-bump-parking > .sg-bumps' ).forEach( function ( area ) {
				areas[ area.getAttribute( 'data-place' ) ] = area;
			} );
			// The checkout is drawn after the page loads and may be redrawn.
			var pending = false;
			new MutationObserver( function () {
				if ( ! pending ) {
					pending = true;
					requestAnimationFrame( function () {
						pending = false;
						place();
					} );
				}
			} ).observe( document.querySelector( '.wp-block-woocommerce-checkout' ), { childList: true, subtree: true } );
			place();
			var last = null;
			window.wp.data.subscribe( function () {
				var cart = window.wp.data.select( 'wc/store/cart' );
				var data = cart && cart.getCartData && cart.getCartData();
				if ( ! data || ! data.items || ! data.items.length ) {
					return;
				}
				var now = JSON.stringify( [ data.items.map( function ( i ) {
					return [ i.key, i.quantity ];
				} ), data.coupons.map( function ( c ) {
					return c.code;
				} ) ] );
				if ( null !== last && now !== last ) {
					refresh();
				}
				last = now;
			} );
		} else {
			$( document.body ).on( 'updated_checkout', precheck );
		}
		popup();
		precheck();
	}
	$( start );
}( window.jQuery ) );
