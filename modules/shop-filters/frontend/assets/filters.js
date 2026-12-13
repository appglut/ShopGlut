/**
 * ShopGlut Shop Filters: collect the choices into clean URL parameters and submit.
 */
( function () {
	'use strict';

	function sync( form ) {
		// Term lists: checked boxes / radios / dropdown -> the hidden comma list.
		form.querySelectorAll( '.sgf-terms[data-param]' ).forEach( function ( box ) {
			var hidden = box.querySelector( 'input[type=hidden][name="' + box.getAttribute( 'data-param' ) + '"]' );
			if ( ! hidden ) {
				return;
			}
			var select = box.querySelector( 'select.sgf-select' );
			var values = select ? ( select.value ? [ select.value ] : [] ) : Array.prototype.map.call( box.querySelectorAll( 'input:checked' ), function ( i ) {
				return i.value;
			} );
			hidden.value = values.join( ',' );
		} );
		// Price ranges (radio design).
		var drop = form.querySelector( '.sgf-price-select' );
		var range = drop ? drop.options[ drop.selectedIndex ] : form.querySelector( 'input[name=sgf_price_range]:checked' );
		if ( drop || range ) {
			form.querySelector( '.sgf-price-ranges [name=min_price]' ).value = range.getAttribute( 'data-min' ) || '';
			form.querySelector( '.sgf-price-ranges [name=max_price]' ).value = range.getAttribute( 'data-max' ) || '';
		}
		// Rating.
		var rating = form.querySelector( '.sgf-rating input:checked, .sgf-rating select' );
		var ratingField = form.querySelector( '[name=rating_filter]' );
		if ( ratingField ) {
			ratingField.value = rating ? rating.value : '';
		}
	}

	function cleanSubmit( form ) {
		sync( form );
		var params = new URLSearchParams();
		var hasTerms = {};
		form.querySelectorAll( '.sgf-terms[data-param] input[type=hidden]' ).forEach( function ( h ) {
			if ( h.name.indexOf( 'query_type_' ) !== 0 && h.name.slice( -5 ) !== '_type' ) {
				hasTerms[ h.name ] = !! h.value;
			}
		} );
		Array.prototype.forEach.call( form.elements, function ( el ) {
			if ( ! el.name || el.disabled || 'sgf_price_range' === el.name || 'sgf_rating' === el.name || /_(c|r)$/.test( el.name ) || el.type === 'range' ) {
				return;
			}
			if ( ( el.type === 'checkbox' || el.type === 'radio' ) && ! el.checked ) {
				return;
			}
			if ( '' === el.value ) {
				return;
			}
			// Query type only goes with a chosen term list.
			if ( 0 === el.name.indexOf( 'query_type_' ) && ! hasTerms[ 'filter_' + el.name.slice( 11 ) ] ) {
				return;
			}
			if ( el.name.slice( -5 ) === '_type' && 0 === el.name.indexOf( 'sgf_' ) && ! hasTerms[ el.name.slice( 0, -5 ) ] ) {
				return;
			}
			// Price at its full range is no filter.
			if ( ( 'min_price' === el.name || 'max_price' === el.name ) && el.hasAttribute( 'data-default' ) && parseFloat( el.value ) === parseFloat( el.getAttribute( 'data-default' ) ) ) {
				return;
			}
			params.append( el.name, el.value );
		} );
		var q = params.toString();
		go( form.getAttribute( 'action' ) + ( q ? ( form.getAttribute( 'action' ).indexOf( '?' ) > -1 ? '&' : '?' ) + q : '' ), true );
	}

	/* The parts of a shop page that change with a filter. Only a page with exactly one product area is updated in place. */
	var AREAS = '.sgd-listing, .woocommerce ul.products, ul.products, .wp-block-woocommerce-product-collection, .woocommerce-info.woocommerce-no-products-found, .wc-block-no-products';
	function holder( doc ) {
		var list = doc.querySelector( AREAS );
		return list ? ( list.closest( 'main, #primary, #main, .site-main, .content-area' ) ) : null;
	}
	var asked = 0;
	function go( url, push ) {
		var here = holder( document );
		var panel = document.querySelector( '.shopglut-filters' );
		var enabled = window.shopglutFilters && window.shopglutFilters.ajax;
		if ( ! enabled || ! window.fetch || ! window.history.pushState || ! here || ! panel || ! here.contains( panel ) ) {
			window.location.href = url;
			return;
		}
		var ticket = ++asked;
		here.setAttribute( 'aria-busy', 'true' );
		here.style.opacity = '.5';
		fetch( url, { credentials: 'same-origin' } ).then( function ( r ) {
			if ( ! r.ok ) {
				throw new Error( r.status );
			}
			return r.text();
		} ).then( function ( text ) {
			if ( ticket !== asked ) {
				return;
			}
			var doc = new DOMParser().parseFromString( text, 'text/html' );
			var next = doc.querySelector( '.shopglut-filters' );
			var area = next && next.closest( 'main, #primary, #main, .site-main, .content-area' );
			if ( ! area ) {
				throw new Error( 'no area' );
			}
			here.innerHTML = area.innerHTML;
			if ( window.shopglutFilters.scrollTop ) {
				here.scrollIntoView( { behavior: 'smooth' } );
			}
			here.style.opacity = '';
			here.removeAttribute( 'aria-busy' );
			document.title = doc.title;
			if ( push ) {
				window.history.pushState( { sgf: 1 }, '', url );
			}
			start();
			if ( window.jQuery ) {
				window.jQuery( document.body ).trigger( 'wc_fragment_refresh' ).trigger( 'post-load' );
				window.jQuery( '.variations_form' ).each( function () {
					if ( window.jQuery.fn.wc_variation_form ) {
						window.jQuery( this ).wc_variation_form();
					}
				} );
			}
			document.dispatchEvent( new CustomEvent( 'shopglut:filtered' ) );
		} ).catch( function () {
			if ( ticket === asked ) {
				window.location.href = url;
			}
		} );
	}
	/* WooCommerce's own sort box also updates in place. */
	document.addEventListener( 'change', function ( e ) {
		var form = e.target.matches && e.target.matches( 'select.orderby' ) && e.target.closest( '.woocommerce-ordering' );
		if ( ! form || ! window.shopglutFilters || ! window.shopglutFilters.ajax || ! document.querySelector( '.shopglut-filters' ) ) {
			return;
		}
		e.stopImmediatePropagation();
		var url = new URL( window.location.href );
		url.searchParams.set( 'orderby', e.target.value );
		url.searchParams.delete( 'paged' );
		url.pathname = url.pathname.replace( /\/page\/\d+\/?$/, '/' );
		go( url.toString(), true );
	}, true );
	window.addEventListener( 'popstate', function () {
		if ( window.shopglutFilters && window.shopglutFilters.ajax && document.querySelector( '.shopglut-filters' ) ) {
			go( window.location.href, false );
		}
	} );

	document.addEventListener( 'submit', function ( e ) {
		if ( e.target.classList && e.target.classList.contains( 'shopglut-filters' ) ) {
			e.preventDefault();
			cleanSubmit( e.target );
		}
	} );

	document.addEventListener( 'click', function ( e ) {
		document.querySelectorAll( '.shopglut-filters.sgf-bar' ).forEach( function ( bar ) {
			closeBar( bar, e.target.closest( '.sgf-group' ) );
		} );
		var t = e.target.closest( '.sgf-title' );
		if ( t ) {
			var body = document.getElementById( t.getAttribute( 'aria-controls' ) );
			var open = 'true' === t.getAttribute( 'aria-expanded' );
			t.setAttribute( 'aria-expanded', open ? 'false' : 'true' );
			if ( body ) {
				body.hidden = open;
			}
			return;
		}
		var toggle = e.target.closest( '.sgf-toggle' );
		if ( toggle ) {
			var form = toggle.closest( '.shopglut-filters' );
			var expanded = 'true' === toggle.getAttribute( 'aria-expanded' );
			toggle.setAttribute( 'aria-expanded', expanded ? 'false' : 'true' );
			form.classList.toggle( 'is-collapsed', expanded );
		}
	} );

	/* Close the dropdowns of a bar, except the one being used. */
	function closeBar( bar, keep ) {
		bar.querySelectorAll( '.sgf-group' ).forEach( function ( group ) {
			var title = group.querySelector( '.sgf-title' ), body = group.querySelector( '.sgf-body' );
			if ( group !== keep && title && body ) {
				title.setAttribute( 'aria-expanded', 'false' );
				body.hidden = true;
			}
		} );
	}

	/* Escape closes an open dropdown or drawer. */
	document.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' !== e.key ) {
			return;
		}
		document.querySelectorAll( '.shopglut-filters.sgf-bar' ).forEach( function ( bar ) {
			closeBar( bar );
		} );
		var drawer = document.querySelector( '.shopglut-filters.sgf-offcanvas:not(.is-collapsed) .sgf-toggle' );
		if ( drawer ) {
			drawer.click();
		}
	} );

	/* A dropdown with checkboxes names what is picked. */
	document.addEventListener( 'change', function ( e ) {
		var multi = e.target.closest( '.sgf-multi' );
		if ( multi ) {
			var names = Array.prototype.map.call( multi.querySelectorAll( 'input:checked' ), function ( i ) {
				return i.closest( '.sgf-opt' ).querySelector( '.sgf-name' ).textContent;
			} );
			var summary = multi.querySelector( 'summary' );
			summary.dataset.any = summary.dataset.any || summary.textContent;
			summary.textContent = names.length ? names.join( ', ' ) : summary.dataset.any;
		}
	} );

	// Visual state of options; radios can be unchecked by a second click.
	document.addEventListener( 'change', function ( e ) {
		var opt = e.target.closest( '.sgf-opt' );
		if ( opt ) {
			var group = opt.parentNode;
			group.querySelectorAll( '.sgf-opt' ).forEach( function ( o ) {
				o.classList.toggle( 'is-on', o.querySelector( 'input' ).checked );
			} );
		}
	} );
	document.addEventListener( 'mousedown', function ( e ) {
		var radio = e.target.closest( '.sgf-opt' ) && e.target.closest( '.sgf-opt' ).querySelector( 'input[type=radio]' );
		if ( radio ) {
			radio._was = radio.checked;
		}
	} );
	document.addEventListener( 'click', function ( e ) {
		var label = e.target.closest( '.sgf-opt' );
		var radio = label && label.querySelector( 'input[type=radio]' );
		if ( radio && radio._was && e.target === radio ) {
			radio.checked = false;
			radio._was = false;
			label.classList.remove( 'is-on' );
		}
	} );

	// Set up what each drawn panel needs; run again after the products are updated in place.
	function start() {
		longLists();
		loadMore();
		// Price slider <-> number fields.
		document.querySelectorAll( '.sgf-price' ).forEach( function ( box ) {
			var rMin = box.querySelector( '.sgf-r-min' ), rMax = box.querySelector( '.sgf-r-max' );
			var nMin = box.querySelector( '[name=min_price]' ), nMax = box.querySelector( '[name=max_price]' );
			// "Min and max boxes" has no slider.
			if ( ! rMin ) {
				return;
			}
			function paint() {
				var lo = parseFloat( rMin.min ), hi = parseFloat( rMin.max ) || 1;
				box.querySelectorAll( '.sgf-hist i' ).forEach( function ( bar, i, all ) {
					var from = lo + ( hi - lo ) * i / all.length, to = lo + ( hi - lo ) * ( i + 1 ) / all.length;
					bar.classList.toggle( 'is-out', to < parseFloat( rMin.value ) || from > parseFloat( rMax.value ) );
				} );
				box.style.setProperty( '--a', ( ( parseFloat( rMin.value ) - lo ) / ( hi - lo || 1 ) ) * 100 + '%' );
				box.style.setProperty( '--b', ( ( parseFloat( rMax.value ) - lo ) / ( hi - lo || 1 ) ) * 100 + '%' );
			}
			rMin.addEventListener( 'input', function () {
				if ( parseFloat( rMin.value ) > parseFloat( rMax.value ) ) {
					rMin.value = rMax.value;
				}
				nMin.value = rMin.value;
				paint();
			} );
			rMax.addEventListener( 'input', function () {
				if ( parseFloat( rMax.value ) < parseFloat( rMin.value ) ) {
					rMax.value = rMin.value;
				}
				nMax.value = rMax.value;
				paint();
			} );
			nMin.addEventListener( 'change', function () {
				rMin.value = nMin.value;
				paint();
			} );
			nMax.addEventListener( 'change', function () {
				rMax.value = nMax.value;
				paint();
			} );
			paint();
		} );

		// A bar of dropdowns starts closed.
		document.querySelectorAll( '.shopglut-filters.sgf-bar' ).forEach( closeBar );

		// Small screens, and drawers on every screen, start collapsed.
		var small = window.matchMedia( '(max-width: 768px)' ).matches;
		if ( small || document.querySelector( '.shopglut-filters.sgf-offcanvas' ) ) {
			document.querySelectorAll( '.shopglut-filters' ).forEach( function ( f ) {
				var drawer = f.classList.contains( 'sgf-offcanvas' );
				if ( drawer || ( small && ! f.querySelector( '.sgf-chip' ) ) ) {
					f.classList.add( 'is-collapsed' );
					var t = f.querySelector( '.sgf-toggle' );
					if ( t ) {
						t.setAttribute( 'aria-expanded', 'false' );
					}
				}
			} );
		}
	}
	var opts = window.shopglutFilters || {};

	/* Long term lists get a search box and "Show more". */
	function longLists() {
		document.querySelectorAll( '.shopglut-filters .sgf-terms[data-param]' ).forEach( function ( box ) {
			var group = box.closest( '.sgf-group' );
			var limit = ( group && parseInt( group.getAttribute( 'data-limit' ), 10 ) ) || opts.limit || 0;
			if ( limit < 1 ) {
				return;
			}
			var rows = Array.prototype.slice.call( box.querySelectorAll( '.sgf-opt' ) );
			if ( rows.length <= limit || box.sgfLong ) {
				return;
			}
			box.sgfLong = true;
			var open = false, find = document.createElement( 'input' ), more = document.createElement( 'button' );
			find.type = 'search';
			find.placeholder = opts.i18n.search;
			find.setAttribute( 'aria-label', opts.i18n.search );
			more.type = 'button';
			more.className = 'sgf-more';
			function paint() {
				var q = find.value.toLowerCase();
				rows.forEach( function ( row, i ) {
					var hide = q ? row.textContent.toLowerCase().indexOf( q ) < 0 : ! open && i >= limit && ! row.querySelector( 'input' ).checked;
					row.style.display = hide ? 'none' : '';
				} );
				more.textContent = open ? opts.i18n.less : opts.i18n.more;
				more.style.display = q ? 'none' : '';
			}
			find.addEventListener( 'input', paint );
			// The search box is not a filter choice: Enter must not submit.
			find.addEventListener( 'keydown', function ( e ) {
				if ( 'Enter' === e.key ) {
					e.preventDefault();
				}
			} );
			more.addEventListener( 'click', function () {
				open = ! open;
				paint();
			} );
			box.insertBefore( find, box.firstChild );
			box.appendChild( more );
			paint();
		} );
	}

	/* "Load more" button or endless scrolling for the standard WooCommerce product list. */
	function loadMore() {
		if ( ! opts.more || ! window.fetch ) {
			return;
		}
		var lists = document.querySelectorAll( 'ul.products' );
		var nav = document.querySelector( '.woocommerce-pagination' );
		if ( 1 !== lists.length || ! nav || ! nav.querySelector( 'a.next' ) || document.querySelector( '.sgf-load' ) ) {
			return;
		}
		var next = nav.querySelector( 'a.next' ).href, busy = false, button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'sgf-load button wp-element-button';
		button.textContent = opts.i18n.load;
		nav.style.display = 'none';
		nav.parentNode.insertBefore( button, nav );
		function load() {
			if ( busy || ! next || ! button.isConnected ) {
				return;
			}
			busy = true;
			button.disabled = true;
			fetch( next, { credentials: 'same-origin' } ).then( function ( r ) {
				if ( ! r.ok ) {
					throw new Error( r.status );
				}
				return r.text();
			} ).then( function ( text ) {
				var doc = new DOMParser().parseFromString( text, 'text/html' );
				doc.querySelectorAll( 'ul.products > li' ).forEach( function ( li ) {
					lists[ 0 ].appendChild( document.importNode( li, true ) );
				} );
				var link = doc.querySelector( '.woocommerce-pagination a.next' );
				next = link ? link.href : '';
				busy = false;
				button.disabled = false;
				if ( ! next ) {
					button.remove();
				}
			} ).catch( function () {
				// Fall back to the normal page links.
				nav.style.display = '';
				button.remove();
			} );
		}
		button.addEventListener( 'click', load );
		if ( 'scroll' === opts.more && window.IntersectionObserver ) {
			new IntersectionObserver( function ( seen ) {
				if ( seen[ 0 ].isIntersecting ) {
					load();
				}
			}, { rootMargin: '200px' } ).observe( button );
		}
	}
	start();
}() );
