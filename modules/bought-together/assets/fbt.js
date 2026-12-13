/* Bought together: live total and options in the box, and the pop-up after add to cart. */
( function () {
	'use strict';

	function box( form ) {
		var total = form.querySelector( '.sg-fbt-total strong' );
		var was = form.querySelector( '.sg-fbt-total del' );
		var saved = form.querySelector( '.sg-fbt-saved' );
		var button = form.querySelector( 'button[type=submit]' );
		var cfg = JSON.parse( total.getAttribute( 'data-fmt' ) );

		function money( value ) {
			var parts = value.toFixed( cfg.dec ).split( '.' );
			var n = parts[0].replace( /\B(?=(\d{3})+(?!\d))/g, cfg.thousand ) + ( parts[1] ? cfg.point + parts[1] : '' );
			return 0 === cfg.pos.indexOf( 'left' ) ? cfg.symbol + ( 'left_space' === cfg.pos ? ' ' : '' ) + n : n + ( 'right_space' === cfg.pos ? ' ' : '' ) + cfg.symbol;
		}
		// Money off one unit by an item's own cut.
		function cutOff( input, price ) {
			var raw = input.getAttribute( 'data-cut' );
			if ( ! raw ) {
				return 0;
			}
			var cut = JSON.parse( raw );
			return 'percent' === cut.type ? price * cut.amount / 100 : Math.min( price, cut.amount );
		}
		function qtyOf( row ) {
			var q = row.querySelector( '.sg-fbt-qty' );
			return q ? Math.max( 1, parseInt( q.value, 10 ) || 1 ) : 1;
		}
		function update() {
			var rows = Array.prototype.slice.call( form.querySelectorAll( 'li[data-id]' ) );
			var ticked = rows.filter( function ( row ) {
				return row.querySelector( 'input[type=checkbox]' ).checked;
			} );
			var main = ticked.filter( function ( row ) {
				return '1' === row.querySelector( 'input[type=checkbox]' ).getAttribute( 'data-main' );
			} )[0];
			var sum = 0, unit = 0, times = Infinity, items = 0, off = 0, others = 0;
			rows.forEach( function ( row ) {
				var input = row.querySelector( 'input[type=checkbox]' );
				var picture = form.parentNode.querySelector( '.sg-fbt-row figure[data-id="' + input.value + '"]' );
				if ( picture ) {
					picture.style.opacity = input.checked ? '' : '.35';
				}
				row.classList.toggle( 'is-off', ! input.checked );
			} );
			ticked.forEach( function ( row ) {
				var input = row.querySelector( 'input[type=checkbox]' );
				var price = parseFloat( input.getAttribute( 'data-price' ) ) || 0;
				var qty = qtyOf( row );
				items += qty;
				sum += price * qty;
				unit += price;
				times = Math.min( times, qty );
				if ( '1' !== input.getAttribute( 'data-main' ) ) {
					others += qty;
					if ( main ) {
						off += cutOff( input, price ) * Math.min( qty, qtyOf( main ) );
					}
				}
			} );
			if ( main && others ) {
				var mainInput = main.querySelector( 'input[type=checkbox]' );
				off += cutOff( mainInput, parseFloat( mainInput.getAttribute( 'data-price' ) ) || 0 ) * Math.min( others, qtyOf( main ) );
			}
			if ( cfg.off > 0 && main && ticked.length >= cfg.need && ticked.length > 1 ) {
				off += ( 'percent' === cfg.type ? unit * cfg.off / 100 : Math.min( unit, cfg.off ) ) * times;
			}
			off = Math.min( off, sum );
			was.hidden = off < 0.005;
			was.textContent = off ? money( sum ) : '';
			total.textContent = money( sum - off );
			saved.hidden = off < 0.005;
			saved.textContent = cfg.saveText.replace( '{amount}', money( off ) );
			button.textContent = button.getAttribute( 'data-label' ).replace( '{count}', items ).replace( '{total}', money( sum - off ) );
			button.disabled = ! ticked.length;
		}
		// A chosen set of options picks the variation and its price.
		function choose( holder ) {
			var chosen = {};
			holder.querySelectorAll( 'select' ).forEach( function ( s ) {
				chosen[ s.getAttribute( 'data-attribute' ) ] = s.value;
			} );
			var found = JSON.parse( holder.getAttribute( 'data-variations' ) ).filter( function ( v ) {
				return Object.keys( chosen ).every( function ( key ) {
					return '' !== chosen[ key ] && ( ! v.a[ key ] || v.a[ key ] === chosen[ key ] );
				} );
			} )[0];
			var row = holder.closest( 'li' );
			var input = row.querySelector( 'input[type=checkbox]' );
			var price = row.querySelector( '.sg-fbt-price' );
			holder.querySelector( 'input[type=hidden]' ).value = found ? found.id : '';
			if ( found ) {
				input.setAttribute( 'data-price', found.p );
				if ( price ) {
					var less = cutOff( input, found.p );
					price.textContent = money( found.p - less );
					if ( less ) {
						var del = document.createElement( 'del' );
						del.textContent = money( found.p );
						price.prepend( del, ' ' );
					}
				}
			}
		}
		form.addEventListener( 'change', function ( e ) {
			var holder = e.target.closest( '.sg-fbt-options' );
			if ( holder ) {
				choose( holder );
			}
			update();
		} );
		form.addEventListener( 'submit', function ( e ) {
			var missing = Array.prototype.filter.call( form.querySelectorAll( 'li .sg-fbt-options' ), function ( holder ) {
				return holder.closest( 'li' ).querySelector( 'input[type=checkbox]' ).checked && ! holder.querySelector( 'input[type=hidden]' ).value;
			} )[0];
			if ( missing ) {
				e.preventDefault();
				missing.classList.add( 'is-missing' );
				missing.querySelector( 'select' ).focus();
			}
		} );
		update();
	}

	document.querySelectorAll( '.sg-fbt-form' ).forEach( box );

	document.addEventListener( 'click', function ( e ) {
		var link = e.target.closest( 'a[data-sg-quickview]' );
		if ( link && window.shopglutQuickViewOpen ) {
			e.preventDefault();
			window.shopglutQuickViewOpen( link.getAttribute( 'data-sg-quickview' ) );
		}
	} );

	/* ---------------- Pop-up ---------------- */
	function popup() {
		var pop = document.querySelector( '.sg-fbt-pop' );
		if ( ! pop || ! window.sgFbtPopup ) {
			return;
		}
		var body = pop.querySelector( '.sg-fbt-pop-body' );
		function seen() {
			return Number( sgFbtPopup.once ) && sessionStorage.getItem( 'sgFbtPop' );
		}
		function push( name, detail ) {
			if ( Number( sgFbtPopup.events ) && window.dataLayer ) {
				window.dataLayer.push( Object.assign( { event: name }, detail || {} ) );
			}
		}
		function open() {
			if ( ! body.children.length || seen() ) {
				return;
			}
			sessionStorage.setItem( 'sgFbtPop', '1' );
			pop.hidden = false;
			push( 'sg_fbt_popup_view' );
		}
		pop.addEventListener( 'click', function ( e ) {
			if ( e.target === pop || e.target.closest( '.sg-fbt-pop-close' ) ) {
				pop.hidden = true;
			}
			var add = e.target.closest( '.add_to_cart_button' );
			if ( add ) {
				push( 'sg_fbt_popup_add_to_cart', { product_id: add.getAttribute( 'data-product_id' ) } );
			}
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key ) {
				pop.hidden = true;
			}
		} );
		function added( id ) {
			if ( ! id || ! pop.hidden || seen() ) {
				return;
			}
			fetch( sgFbtPopup.ajax + '?action=sg_fbt_popup&product=' + encodeURIComponent( id ), { credentials: 'same-origin' } )
				.then( function ( r ) { return r.json(); } )
				.then( function ( r ) {
					if ( r.success && r.data.html ) {
						body.innerHTML = r.data.html;
						open();
					}
				} );
		}
		if ( window.jQuery ) {
			window.jQuery( document.body ).on( 'added_to_cart', function ( e, fragments, hash, $button ) {
				// Adding from inside the pop-up only marks the button.
				if ( $button && ! $button.closest( '.sg-fbt-pop' ).length ) {
					added( $button.data( 'product_id' ) );
				}
			} );
		}
		var last = 0;
		document.addEventListener( 'click', function ( e ) {
			var button = e.target.closest( '.wp-block-woocommerce-product-button [data-product_id], .wc-block-components-product-button button' );
			if ( button && ! pop.contains( button ) ) {
				var holder = button.closest( '[data-product_id], [data-product-id], li.product' );
				last = button.getAttribute( 'data-product_id' ) || ( holder && ( holder.getAttribute( 'data-product_id' ) || holder.getAttribute( 'data-product-id' ) || ( holder.className.match( /post-(\d+)/ ) || [] )[1] ) ) || 0;
			}
		}, true );
		document.body.addEventListener( 'wc-blocks_added_to_cart', function () {
			added( last );
			last = 0;
		} );
		open();
	}
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', popup );
	} else {
		popup();
	}
}() );
