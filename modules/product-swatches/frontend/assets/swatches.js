/**
 * ShopGlut Variation Swatches: swatches drive the hidden WooCommerce <select>, and follow which
 * choices are still available and in stock.
 *
 * Other scripts (ShopGlut Pro) listen to "shopglut_swatches_ready" and "shopglut_swatches_refresh" on
 * the variations form.
 */
( function ( $ ) {
	'use strict';

	var cfg = window.shopglutSwatches || {};

	function selectOf( box ) {
		return box.find( '.sgs-select select' );
	}

	/** Variations known to the page: WooCommerce's own list, else the list ShopGlut Pro adds. */
	function variationsOf( form ) {
		var list = form.data( 'product_variations' );
		if ( list && list.length ) {
			return list;
		}
		var extra = form.find( '[data-sgs-variations]' ).first().attr( 'data-sgs-variations' );
		try {
			return extra ? JSON.parse( extra ) : [];
		} catch ( e ) {
			return [];
		}
	}

	function chosenValues( form ) {
		var out = {};
		form.find( '.variations select' ).each( function () {
			var name = $( this ).attr( 'data-attribute_name' ) || this.name;
			out[ name ] = $( this ).val() || '';
		} );
		return out;
	}

	/** The variations that fit a value of one attribute together with the other choices. */
	function matching( variations, chosen, name, value ) {
		return variations.filter( function ( v ) {
			var own = v.attributes[ name ];
			if ( own && own !== value ) {
				return false;
			}
			return Object.keys( chosen ).every( function ( other ) {
				return other === name || ! chosen[ other ] || ! v.attributes[ other ] || v.attributes[ other ] === chosen[ other ];
			} );
		} );
	}

	function refresh( box, form ) {
		var select = selectOf( box );
		var current = select.val();
		var check = '0' !== box.attr( 'data-check' );
		var available = {};
		select.find( 'option' ).each( function () {
			if ( this.value && ! this.disabled ) {
				available[ this.value ] = true;
			}
		} );
		var variations = variationsOf( form );
		var chosen = chosenValues( form );
		var name = box.attr( 'data-attribute' );
		var tabbable = false;
		box.find( '.sgs-item' ).each( function () {
			var item = $( this );
			var value = item.attr( 'data-value' );
			var on = value === current;
			var unavailable = check && ! available[ value ];
			var out = false;
			if ( check && variations.length && ! unavailable ) {
				var fits = matching( variations, chosen, name, value );
				// With variations loaded on demand the dropdown keeps every option: our list decides.
				unavailable = ! form.data( 'product_variations' ) && 0 === fits.length;
				out = fits.length > 0 && fits.every( function ( v ) {
					return false === v.is_in_stock;
				} );
			}
			item.toggleClass( 'is-on', on ).attr( 'aria-checked', on ? 'true' : 'false' );
			item.toggleClass( 'is-unavailable', unavailable ).toggleClass( 'is-oos', out );
			item.attr( 'aria-disabled', unavailable || ( out && '0' === box.attr( 'data-oosclick' ) ) ? 'true' : 'false' );
			item.attr( 'tabindex', on ? '0' : '-1' );
			tabbable = tabbable || on;
		} );
		if ( ! tabbable ) {
			box.find( '.sgs-item' ).filter( ':visible' ).first().attr( 'tabindex', '0' );
		}
		var chosenName = box.find( '.sgs-item.is-on' ).attr( 'data-name' ) || '';
		box.find( '.sgs-chosen-value' ).text( chosenName );
		// Show the value next to the theme's own label ("Color: Blue") when there is one.
		if ( box.find( '.sgs-chosen' ).length && ! cfg.hideLabel ) {
			var label = $( 'label[for="' + select.attr( 'id' ) + '"]' );
			if ( label.length && label.is( ':visible' ) ) {
				box.find( '.sgs-chosen' ).hide();
				var span = label.find( '.sgs-label-value' );
				if ( ! span.length ) {
					span = $( '<span class="sgs-label-value"></span>' ).appendTo( label );
				}
				span.text( chosenName ? ( cfg.separator || ':' ) + ' ' + chosenName : '' );
			}
		}
	}

	function storageKey( form ) {
		return 'shopglut_swatches_' + form.attr( 'data-product_id' );
	}

	function stored( form ) {
		try {
			return JSON.parse( window.localStorage.getItem( storageKey( form ) ) || '{}' );
		} catch ( e ) {
			return {};
		}
	}

	function urlHasChoices() {
		return /[?&]attribute_/.test( window.location.search );
	}

	/** The main price outside the variation area. */
	function mainPrice( form ) {
		var scope = form.closest( '.product, .sgd-page, body' );
		return scope.find( cfg.priceSelector ).filter( function () {
			var el = $( this );
			return ! el.closest( '.variations_form, .related, .upsells, .sgd-related, .sgd-recent, li.product, .pc' ).length;
		} ).first();
	}

	function init( form ) {
		var boxes = form.find( '.sgs:not(.sgs-t1)' );
		var any = form.find( '.sgs' );
		if ( ! any.length || form.data( 'shopglutSwatches' ) ) {
			return;
		}
		form.data( 'shopglutSwatches', true );

		function refreshAll() {
			boxes.each( function () {
				refresh( $( this ), form );
			} );
			form.trigger( 'shopglut_swatches_refresh' );
		}

		if ( cfg.layout ) {
			form.addClass( 'sgs-form-' + cfg.layout );
		}
		if ( cfg.hideLabel ) {
			form.addClass( 'sgs-form-nolabel' );
		}
		if ( 'hide' === cfg.clearLink ) {
			form.addClass( 'sgs-form-noclear' );
		}
		if ( cfg.clearText ) {
			form.find( '.reset_variations' ).text( cfg.clearText );
		}

		function pick( box, value ) {
			var select = selectOf( box );
			// A choice that no longer fits the other choices: start over with this one.
			if ( value && ! select.find( 'option' ).filter( function () {
				return this.value === value;
			} ).length ) {
				form.find( '.reset_variations' ).trigger( 'click' );
			}
			select.val( value ).trigger( 'change' );
			refreshAll();
		}

		form.on( 'click', '.sgs-item', function ( e ) {
			var item = $( this );
			var box = item.closest( '.sgs' );
			if ( ! selectOf( box ).length ) {
				return;
			}
			e.preventDefault();
			var value = item.attr( 'data-value' );
			if ( item.hasClass( 'is-oos' ) && '0' === box.attr( 'data-oosclick' ) ) {
				return;
			}
			if ( item.hasClass( 'is-on' ) ) {
				if ( '1' !== box.attr( 'data-deselect' ) ) {
					return;
				}
				value = '';
			}
			form.data( 'shopglutPicked', true );
			pick( box, value );
			if ( value && 'after' === cfg.autoSelect ) {
				selectFirsts();
			}
		} );

		// A radio group: arrows move and choose, space and enter come with the button.
		form.on( 'keydown', '.sgs-item', function ( e ) {
			var step = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[ e.key ];
			if ( ! step ) {
				return;
			}
			e.preventDefault();
			var box = $( this ).closest( '.sgs' );
			var items = box.find( '.sgs-item:visible' ).not( '[aria-disabled="true"]' );
			var next = items.eq( ( items.index( this ) + step + items.length ) % items.length );
			if ( next.length && next[ 0 ] !== this ) {
				next.trigger( 'focus' );
				if ( ! next.hasClass( 'is-on' ) ) {
					next.trigger( 'click' );
				}
			}
		} );

		/** Choose the first choice that can be bought for every attribute still empty. */
		function selectFirsts() {
			boxes.each( function () {
				var box = $( this );
				if ( selectOf( box ).val() ) {
					return;
				}
				var item = box.find( '.sgs-item' ).not( '.is-unavailable, .is-oos' ).first();
				if ( item.length ) {
					pick( box, item.attr( 'data-value' ) );
				}
			} );
		}

		// WooCommerce rebuilt the options (after any change) or reset the form.
		form.on( 'woocommerce_update_variation_values reset_data', function () {
			setTimeout( refreshAll, 0 );
		} );

		form.on( 'change', '.variations select', function () {
			var chosen = chosenValues( form );
			if ( cfg.updateUrl && window.history && window.history.replaceState && form.data( 'shopglutPicked' ) && ! form.closest( '.sgqv, .shopglut-quick-view, dialog' ).length ) {
				var url = new URL( window.location.href );
				Object.keys( chosen ).forEach( function ( key ) {
					if ( chosen[ key ] ) {
						url.searchParams.set( key, chosen[ key ] );
					} else {
						url.searchParams.delete( key );
					}
				} );
				window.history.replaceState( null, '', url.toString() );
			}
			if ( cfg.remember && form.data( 'shopglutPicked' ) ) {
				try {
					window.localStorage.setItem( storageKey( form ), JSON.stringify( chosen ) );
				} catch ( e ) {}
			}
			form.data( 'shopglutPicked', true );
		} );

		if ( cfg.priceUpdate ) {
			var price = mainPrice( form );
			var original = price.html();
			form.on( 'show_variation', function ( e, variation ) {
				if ( price.length && variation.price_html ) {
					price.html( $( '<div>' ).html( variation.price_html ).find( '.price' ).html() || variation.price_html );
					form.addClass( 'sgs-form-priced' );
				}
			} );
			form.on( 'hide_variation reset_data', function () {
				if ( price.length ) {
					price.html( original );
					form.removeClass( 'sgs-form-priced' );
				}
			} );
		}

		// WooCommerce sets up the form in the same tick; choices are made after it.
		setTimeout( function () {
			if ( cfg.remember && ! urlHasChoices() ) {
				var saved = stored( form );
				boxes.each( function () {
					var box = $( this );
					var value = saved[ box.attr( 'data-attribute' ) ];
					if ( value && box.find( '.sgs-item' ).filter( function () {
						return $( this ).attr( 'data-value' ) === value && ! $( this ).is( '.is-unavailable, .is-oos' );
					} ).length ) {
						pick( box, value );
					}
				} );
			}
			if ( 'load' === cfg.autoSelect ) {
				selectFirsts();
			}
			refreshAll();
			boxes.removeClass( 'sgs-preload' );
			form.data( 'shopglutPicked', false ).trigger( 'shopglut_swatches_ready' );
		}, 60 );
		refreshAll();
	}

	$( function () {
		$( '.variations_form' ).each( function () {
			init( $( this ) );
		} );
	} );
	// Quick views and other forms added later.
	$( document.body ).on( 'wc_variation_form', function ( e ) {
		init( $( e.target ) );
	} );
}( jQuery ) );
