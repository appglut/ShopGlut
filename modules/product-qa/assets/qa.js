/* Product questions and FAQs: search, category buttons, "show more", open all, votes, view counts, deep links. */
( function () {
	'use strict';
	function post( data ) {
		var body = new FormData();
		Object.keys( data ).forEach( function ( key ) {
			body.append( key, data[ key ] );
		} );
		return fetch( window.sgQa.ajax, { method: 'POST', body: body, credentials: 'same-origin' } ).then( function ( r ) {
			return r.json();
		} );
	}
	var shared = window.CSS && window.CSS.highlights && window.Highlight ? new window.Highlight() : null;
	if ( shared ) {
		window.CSS.highlights.set( 'sg-qa', shared );
	}
	document.querySelectorAll( '.sg-qa' ).forEach( function ( box ) {
		var per = parseInt( box.getAttribute( 'data-per' ), 10 ) || 0;
		var shown = per;
		var cat = '';
		var items = box.querySelectorAll( '.sg-qa-item' );
		// "Show more" counts questions; a list of FAQs only counts those.
		var paged = box.querySelector( '.sg-qa-item.is-question' ) ? 'is-question' : 'sg-qa-faq';
		var more = box.querySelector( '.sg-qa-more' );
		var search = box.querySelector( '.sg-qa-search' );
		// Mark the searched words, where the browser can do it without changing the page.
		var marks = shared;
		var mine = [];
		function mark( q ) {
			if ( ! marks ) {
				return;
			}
			mine.forEach( function ( range ) {
				marks.delete( range );
			} );
			mine = [];
			if ( q.length < 2 ) {
				return;
			}
			items.forEach( function ( item ) {
				var walker = document.createTreeWalker( item, NodeFilter.SHOW_TEXT );
				var node;
				while ( ! item.hidden && ( node = walker.nextNode() ) ) {
					var at = node.nodeValue.toLowerCase().indexOf( q );
					if ( at > -1 ) {
						var range = document.createRange();
						range.setStart( node, at );
						range.setEnd( node, Math.min( node.length, at + q.length ) );
						marks.add( range );
						mine.push( range );
					}
				}
			} );
		}
		function draw() {
			var q = search ? search.value.trim().toLowerCase() : '';
			var counted = 0;
			var found = 0;
			items.forEach( function ( item ) {
				var show = ! q || item.textContent.toLowerCase().indexOf( q ) > -1;
				if ( show && cat && item.classList.contains( 'sg-qa-faq' ) ) {
					show = ( ' ' + item.getAttribute( 'data-cats' ) + ' ' ).indexOf( ' ' + cat + ' ' ) > -1;
				}
				if ( show && ! q && ! cat && per && item.classList.contains( paged ) ) {
					show = ++counted <= shown;
				}
				item.hidden = ! show;
				found += show ? 1 : 0;
			} );
			if ( more ) {
				more.hidden = !! q || !! cat || ! per || box.querySelectorAll( '.' + paged ).length <= shown;
			}
			box.querySelectorAll( '.sg-qa-section' ).forEach( function ( section ) {
				section.hidden = ! section.querySelector( '.sg-qa-item:not([hidden])' );
			} );
			var none = box.querySelector( '.sg-qa-none' );
			if ( none ) {
				none.hidden = ! q || found > 0;
			}
			mark( q );
		}
		if ( search ) {
			search.addEventListener( 'input', draw );
		}
		if ( more ) {
			more.addEventListener( 'click', function () {
				shown += per;
				draw();
			} );
		}
		box.querySelectorAll( '.sg-qa-cats button' ).forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				cat = button.getAttribute( 'data-cat' );
				box.querySelectorAll( '.sg-qa-cats button' ).forEach( function ( other ) {
					other.classList.toggle( 'is-on', other === button );
				} );
				draw();
			} );
		} );
		var all = box.querySelector( '.sg-qa-all' );
		if ( all ) {
			var label = all.textContent;
			all.addEventListener( 'click', function () {
				var open = all.textContent === label;
				box.querySelectorAll( '.sg-qa-faq' ).forEach( function ( faq ) {
					faq.open = open;
				} );
				all.textContent = open ? all.getAttribute( 'data-close' ) : label;
			} );
		}
		draw();
	} );
	var seen = {};
	document.addEventListener( 'toggle', function ( e ) {
		var id = e.target.getAttribute && e.target.getAttribute( 'data-faq' );
		if ( id && e.target.open && ! seen[ id ] ) {
			seen[ id ] = true;
			post( { action: 'sg_qa_view', id: id, page: window.sgQa.page || 0 } );
		}
	}, true );
	document.addEventListener( 'click', function ( e ) {
		var button = e.target.closest( '.sg-qa-vote' );
		if ( ! button || button.disabled ) {
			return;
		}
		button.disabled = true;
		post( { action: 'sg_qa_vote', id: button.getAttribute( 'data-id' ), kind: button.getAttribute( 'data-kind' ) } ).then( function ( r ) {
			if ( r.success && button.querySelector( 'span' ) ) {
				button.querySelector( 'span' ).textContent = r.data;
			}
		} );
	} );
	// A link to #sg-faq-12 opens that FAQ.
	function openHash() {
		var el = /^#sg-faq-\d+$/.test( location.hash ) && document.querySelector( location.hash );
		if ( el ) {
			el.hidden = false;
			el.open = true;
			el.scrollIntoView();
		}
	}
	window.addEventListener( 'hashchange', openHash );
	openHash();
}() );
