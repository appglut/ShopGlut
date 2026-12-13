/* Search suggestions, saved searches, step by step, and sorting without a reload. */
( function () {
	'use strict';
	var o = window.shopglutFilterExtras || {};
	var KEY = 'sgFilterSaved';

	function el( tag, props ) {
		var node = document.createElement( tag );
		Object.keys( props || {} ).forEach( function ( k ) { node[ k ] = props[ k ]; } );
		return node;
	}

	function saved() {
		try {
			return JSON.parse( window.localStorage.getItem( KEY ) ) || [];
		} catch ( e ) {
			return [];
		}
	}

	/* Saved in this browser only; only addresses of this site are offered back. */
	function savedBox( form ) {
		var box = el( 'div', { className: 'sgf-saved' } );
		function draw() {
			box.textContent = '';
			if ( form.querySelector( '.sgf-chip' ) ) {
				var add = el( 'button', { type: 'button', className: 'sgf-more', textContent: o.i18n.save } );
				add.addEventListener( 'click', function () {
					var name = Array.prototype.map.call( form.querySelectorAll( '.sgf-chip' ), function ( c ) { return c.textContent.trim(); } ).join( ', ' );
					var list = saved().filter( function ( s ) { return s.url !== window.location.href; } );
					list.unshift( { name: name, url: window.location.href } );
					window.localStorage.setItem( KEY, JSON.stringify( list.slice( 0, 8 ) ) );
					draw();
				} );
				box.appendChild( add );
			}
			var list = saved().filter( function ( s ) { return 0 === String( s.url ).indexOf( window.location.origin + '/' ); } );
			if ( list.length ) {
				box.appendChild( el( 'strong', { textContent: o.i18n.saved } ) );
				list.forEach( function ( s ) {
					var row = el( 'div' );
					row.appendChild( el( 'a', { href: s.url, textContent: s.name } ) );
					var x = el( 'button', { type: 'button', className: 'sgf-more', textContent: ' ×' } );
					x.setAttribute( 'aria-label', o.i18n.remove );
					x.addEventListener( 'click', function () {
						window.localStorage.setItem( KEY, JSON.stringify( saved().filter( function ( y ) { return y.url !== s.url; } ) ) );
						draw();
					} );
					row.appendChild( x );
					box.appendChild( row );
				} );
			}
		}
		draw();
		form.appendChild( box );
	}

	function steps( form ) {
		var groups = form.querySelectorAll( '.sgf-group' ), at = 0;
		if ( groups.length < 2 ) {
			return;
		}
		var nav = el( 'div', { className: 'sgf-step-nav' } );
		var back = el( 'button', { type: 'button', textContent: o.i18n.back } );
		var next = el( 'button', { type: 'button', textContent: o.i18n.next } );
		var apply = form.querySelector( '.sgf-apply' );
		function show() {
			groups.forEach( function ( g, i ) { g.hidden = i !== at; } );
			back.disabled = 0 === at;
			next.hidden = at === groups.length - 1;
			if ( apply ) {
				apply.hidden = at !== groups.length - 1;
			}
		}
		back.addEventListener( 'click', function () { at--; show(); } );
		next.addEventListener( 'click', function () { at++; show(); } );
		nav.appendChild( back );
		nav.appendChild( next );
		form.querySelector( '.sgf-groups' ).after( nav );
		show();
	}

	var timer;
	document.addEventListener( 'input', function ( e ) {
		if ( ! o.suggest || ! e.target.classList.contains( 'sgf-search' ) ) {
			return;
		}
		var input = e.target, q = input.value.trim();
		window.clearTimeout( timer );
		var old = input.parentNode.querySelector( '.sgf-suggest' );
		if ( old ) {
			old.remove();
		}
		if ( q.length < 2 ) {
			return;
		}
		timer = window.setTimeout( function () {
			window.fetch( o.ajaxUrl + '?action=shopglut_filter_suggest&q=' + encodeURIComponent( q ), { credentials: 'same-origin' } )
				.then( function ( r ) { return r.json(); } )
				.then( function ( r ) {
					if ( input.value.trim() !== q || ! r.success ) {
						return;
					}
					var list = el( 'ul', { className: 'sgf-suggest' } );
					r.data.forEach( function ( p ) {
						var li = el( 'li' );
						li.appendChild( el( 'a', { href: p.url, textContent: p.name } ) );
						list.appendChild( li );
					} );
					var stale = input.parentNode.querySelector( '.sgf-suggest' );
					if ( stale ) {
						stale.remove();
					}
					input.after( list );
				} ).catch( function () {} );
		}, 250 );
	} );

	function start() {
		document.querySelectorAll( '.shopglut-filters' ).forEach( function ( form ) {
			if ( form.sgfExtras ) {
				return;
			}
			form.sgfExtras = true;
			if ( form.classList.contains( 'sgf-steps' ) ) {
				steps( form );
			}
			if ( o.save && window.localStorage ) {
				savedBox( form );
			}
		} );
	}
	document.addEventListener( 'shopglut:filtered', start );
	start();
}() );
