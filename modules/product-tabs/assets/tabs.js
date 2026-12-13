/* Product tabs: open a tab from a link (#tab-name) and show the tabs as an accordion on small screens. */
( function () {
	'use strict';
	var design = document.querySelector( '.sgd-tabs' );
	var box = document.querySelector( '.woocommerce-tabs' );
	if ( ! box && design ) {
		// Tabs drawn by a ShopGlut product design: open from a link, and on mouse over.
		var open = function () {
			var key = location.hash.replace( '#tab-', '' );
			if ( ! key || key === location.hash ) {
				return;
			}
			var button = design.querySelector( '.th>button[data-key="' + CSS.escape( key ) + '"]' );
			var panel = document.getElementById( 'tab-' + key );
			if ( button ) {
				button.click();
			} else if ( panel && 'DETAILS' === panel.tagName ) {
				panel.open = true;
			}
			if ( panel ) {
				design.scrollIntoView();
			}
		};
		var firstKey = window.sgProductTabs && window.sgProductTabs.first;
		if ( firstKey && ! location.hash ) {
			var firstButton = design.querySelector( '.th>button[data-key="' + CSS.escape( firstKey ) + '"]' );
			if ( firstButton ) {
				firstButton.click();
			}
		}
		window.addEventListener( 'hashchange', open );
		window.addEventListener( 'load', open );
		if ( window.sgProductTabs && parseInt( window.sgProductTabs.hover, 10 ) ) {
			design.querySelectorAll( '.th>button' ).forEach( function ( b ) {
				b.addEventListener( 'mouseenter', function () {
					b.click();
				} );
			} );
		}
	}
	if ( ! box ) {
		return;
	}
	var links = box.querySelectorAll( 'ul.tabs a[href^="#tab-"]' );

	function fromHash() {
		links.forEach( function ( a ) {
			if ( a.getAttribute( 'href' ) === location.hash ) {
				a.click();
				box.scrollIntoView();
			}
		} );
	}
	window.addEventListener( 'hashchange', fromHash );
	window.addEventListener( 'load', fromHash );
	var first = window.sgProductTabs && window.sgProductTabs.first;
	if ( first && ! location.hash ) {
		var start = box.querySelector( 'ul.tabs a[href="#tab-' + CSS.escape( first ) + '"]' );
		if ( start ) {
			start.click();
		}
	}

	if ( window.sgProductTabs && parseInt( window.sgProductTabs.hover, 10 ) ) {
		links.forEach( function ( a ) {
			a.addEventListener( 'mouseenter', function () {
				a.click();
			} );
		} );
	}

	var width = window.sgProductTabs ? parseInt( window.sgProductTabs.accordion, 10 ) : 0;
	if ( ! width || ! links.length ) {
		return;
	}
	var heads = [];
	links.forEach( function ( a ) {
		var panel = box.querySelector( a.getAttribute( 'href' ) );
		if ( ! panel ) {
			return;
		}
		var head = document.createElement( 'button' );
		head.type = 'button';
		head.className = 'sg-acc-head';
		head.textContent = a.textContent.trim();
		head.setAttribute( 'aria-controls', panel.id );
		panel.parentNode.insertBefore( head, panel );
		head.addEventListener( 'click', function () {
			set( head, panel, 'true' !== head.getAttribute( 'aria-expanded' ) );
		} );
		heads.push( [ head, panel ] );
	} );
	function set( head, panel, open ) {
		head.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		panel.classList.toggle( 'sg-acc-open', open );
	}
	// Open the tab chosen as "open at first" (or named in the link), else the first one.
	var wanted = location.hash.replace( '#', '' ) || ( first ? 'tab-' + first : '' );
	var openAt = Math.max( 0, heads.findIndex( function ( pair ) {
		return pair[ 1 ].id === wanted;
	} ) );
	heads.forEach( function ( pair, i ) {
		set( pair[ 0 ], pair[ 1 ], i === openAt );
	} );
	var query = window.matchMedia( '(max-width:' + width + 'px)' );
	function apply() {
		box.classList.toggle( 'sg-accordion', query.matches );
	}
	query.addEventListener( 'change', apply );
	apply();
}() );
