/**
 * ShopGlut Popups: triggers, frequency, devices, accessibility and the subscribe form.
 * Runs in the browser so pages can be cached.
 */
( function () {
	'use strict';

	var cfg = window.shopglutPopups || {};
	var all = document.querySelectorAll( '.shopglut-popup' );
	if ( ! all.length ) {
		return;
	}
	var root = document.querySelector( '.shopglut-popups' );
	var maxOpen = ( root && parseInt( root.getAttribute( 'data-max' ), 10 ) ) || 1;
	var opened = 0;
	var lastFocus = null;

	function store( key, value ) {
		try {
			if ( undefined === value ) {
				return JSON.parse( localStorage.getItem( key ) || 'null' );
			}
			localStorage.setItem( key, JSON.stringify( value ) );
		} catch ( e ) {
			return null;
		}
	}

	function count( id, what ) {
		if ( ! cfg.ajax || ! navigator.sendBeacon ) {
			return;
		}
		var data = new FormData();
		data.append( 'action', 'shopglut_popup_count' );
		data.append( 'popup', id );
		data.append( 'what', what );
		navigator.sendBeacon( cfg.ajax, data );
	}

	function device() {
		var w = window.innerWidth;
		return w < 768 ? 'mobile' : ( w < 1025 ? 'tablet' : 'desktop' );
	}

	function allowed( c ) {
		if ( c.preview ) {
			return true;
		}
		if ( c.devices && c.devices.length && c.devices.indexOf( device() ) === -1 ) {
			return false;
		}
		var s = store( 'shopglut_popup_' + c.id ) || {};
		if ( s.done && c.stopAfter ) {
			return false;
		}
		switch ( c.showAgain ) {
			case 'always':
				return true;
			case 'session':
				try {
					return ! sessionStorage.getItem( 'shopglut_popup_' + c.id );
				} catch ( e ) {
					return true;
				}
			case 'never':
				return ! s.closed;
			default:
				return ! s.closed || ( Date.now() - s.closed ) > ( c.days || 7 ) * 864e5;
		}
	}

	function remember( c, done ) {
		if ( done && c.count ) {
			count( c.id, 'actions' );
		}
		var s = store( 'shopglut_popup_' + c.id ) || {};
		s.closed = Date.now();
		if ( done ) {
			s.done = true;
		}
		store( 'shopglut_popup_' + c.id, s );
		try {
			sessionStorage.setItem( 'shopglut_popup_' + c.id, '1' );
		} catch ( e ) {}
	}

	function focusables( el ) {
		return Array.prototype.slice.call( el.querySelectorAll( 'a[href], button:not([disabled]), input:not([type=hidden]):not([tabindex="-1"]), select, textarea' ) ).filter( function ( x ) {
			return x.offsetParent !== null;
		} );
	}

	/* A video loads when its popup opens and stops when it closes. */
	function media( popup, on ) {
		Array.prototype.forEach.call( popup.querySelectorAll( '[data-src]' ), function ( el ) {
			if ( on ) {
				el.setAttribute( 'src', el.getAttribute( 'data-src' ) );
			} else {
				el.removeAttribute( 'src' );
				if ( el.load ) {
					el.load();
				}
			}
		} );
	}

	function open( popup, force ) {
		var c = popup._cfg;
		if ( popup.classList.contains( 'is-open' ) ) {
			return;
		}
		var counts = 'bar' !== c.type;
		if ( ! force && ! c.gate && counts && opened >= maxOpen ) {
			return;
		}
		if ( counts ) {
			opened++;
		}
		lastFocus = document.activeElement;
		popup.hidden = false;
		media( popup, true );
		if ( c.count && ! popup._seen ) {
			popup._seen = true;
			count( c.id, 'views' );
		}
		var close = popup.querySelector( '.shopglut-popup-close' );
		if ( close && c.closeDelay > 0 ) {
			close.style.visibility = 'hidden';
			setTimeout( function () {
				close.style.visibility = '';
			}, c.closeDelay * 1000 );
		}
		requestAnimationFrame( function () {
			popup.classList.add( 'is-open' );
		} );
		if ( c.lockScroll ) {
			document.documentElement.classList.add( 'shopglut-popup-locked' );
		}
		if ( c.push ) {
			var h = popup.querySelector( '.shopglut-popup-box' ).offsetHeight;
			document.documentElement.style.setProperty( '--sgp-bar-' + ( popup.classList.contains( 'pos-bottom' ) ? 'bottom' : 'top' ), h + 'px' );
			document.documentElement.classList.add( popup.classList.contains( 'pos-bottom' ) ? 'shopglut-bar-bottom' : 'shopglut-bar-top' );
		}
		if ( 'bar' !== c.type && 'slide-in' !== c.type ) {
			var f = focusables( popup.querySelector( '.shopglut-popup-box' ) );
			( f[ 0 ] || popup.querySelector( '.shopglut-popup-box' ) ).focus( { preventScroll: true } );
		}
		if ( c.autoClose > 0 ) {
			setTimeout( function () {
				shut( popup, false );
			}, c.autoClose * 1000 );
		}
	}

	function shut( popup, done ) {
		if ( ! popup.classList.contains( 'is-open' ) ) {
			return;
		}
		var c = popup._cfg;
		popup.classList.remove( 'is-open' );
		media( popup, false );
		setTimeout( function () {
			popup.hidden = true;
		}, 300 );
		if ( c.lockScroll ) {
			document.documentElement.classList.remove( 'shopglut-popup-locked' );
		}
		if ( c.push ) {
			document.documentElement.classList.remove( 'shopglut-bar-top', 'shopglut-bar-bottom' );
		}
		if ( ! c.preview ) {
			remember( c, done );
		}
		if ( lastFocus && lastFocus.focus ) {
			lastFocus.focus( { preventScroll: true } );
		}
	}

	function arm( popup ) {
		var c = popup._cfg;
		// Links to #shopglut-popup-ID always open the popup.
		document.addEventListener( 'click', function ( e ) {
			var a = e.target.closest( 'a[href="#shopglut-popup-' + c.id + '"]' );
			var sel = c.selector && e.target.closest( c.selector );
			if ( a || ( 'click' === c.openOn && sel ) ) {
				e.preventDefault();
				open( popup, true );
			}
		} );
		if ( ! allowed( c ) ) {
			return;
		}
		if ( 'scroll' === c.openOn ) {
			var onScroll = function () {
				var max = document.documentElement.scrollHeight - window.innerHeight;
				if ( max <= 0 || ( window.scrollY / max ) * 100 >= c.scroll ) {
					window.removeEventListener( 'scroll', onScroll );
					open( popup );
				}
			};
			window.addEventListener( 'scroll', onScroll, { passive: true } );
		} else if ( 'element' === c.openOn && c.view && window.IntersectionObserver ) {
			var target = null;
			try {
				target = document.querySelector( c.view );
			} catch ( e ) {}
			if ( target ) {
				var watch = new IntersectionObserver( function ( entries ) {
					if ( entries.some( function ( x ) {
						return x.isIntersecting;
					} ) ) {
						watch.disconnect();
						open( popup );
					}
				} );
				watch.observe( target );
			}
		} else if ( 'load' === c.openOn ) {
			setTimeout( function () {
				open( popup );
			}, Math.max( 0, c.delay ) * 1000 );
		}
	}

	/* For extensions: open a popup only if its frequency and device rules allow it. */
	window.shopglutPopupsApi = {
		open: function ( popup ) {
			if ( popup._cfg && allowed( popup._cfg ) ) {
				open( popup );
			}
		}
	};

	/* Popups in one test group: a visitor keeps seeing the same one. */
	var groups = {};
	Array.prototype.forEach.call( all, function ( popup ) {
		try {
			popup._cfg = JSON.parse( popup.getAttribute( 'data-config' ) );
		} catch ( e ) {
			return;
		}
		if ( popup._cfg.ab && ! popup._cfg.preview && ! popup.classList.contains( 'is-inline' ) ) {
			( groups[ popup._cfg.ab ] = groups[ popup._cfg.ab ] || [] ).push( popup._cfg.id );
		}
	} );
	Object.keys( groups ).forEach( function ( name ) {
		var key = 'shopglut_ab_' + name;
		var pick = store( key );
		if ( groups[ name ].indexOf( pick ) === -1 ) {
			pick = groups[ name ][ Math.floor( Math.random() * groups[ name ].length ) ];
			store( key, pick );
		}
		groups[ name ] = pick;
	} );

	Array.prototype.forEach.call( all, function ( popup ) {
		if ( ! popup._cfg ) {
			return;
		}
		var inline = popup.classList.contains( 'is-inline' );
		if ( popup._cfg.preview ) {
			popup._cfg.openOn = 'load';
			popup._cfg.delay = 0;
		}
		if ( ! inline && ( ! popup._cfg.ab || popup._cfg.preview || groups[ popup._cfg.ab ] === popup._cfg.id ) ) {
			arm( popup );
		}

		popup.addEventListener( 'click', function ( e ) {
			var act = e.target.closest( '[data-action]' );
			if ( e.target.classList.contains( 'shopglut-popup-overlay' ) && popup._cfg.overlay ) {
				shut( popup, false );
				return;
			}
			if ( ! act ) {
				return;
			}
			var a = act.getAttribute( 'data-action' );
			if ( 'close' === a ) {
				shut( popup, '1' === act.getAttribute( 'data-done' ) );
			} else if ( 'link' === a ) {
				remember( popup._cfg, true );
			} else if ( 'copy' === a ) {
				var code = act.getAttribute( 'data-code' );
				if ( navigator.clipboard ) {
					navigator.clipboard.writeText( code );
				}
				act.textContent = cfg.i18n.copied;
			}
		} );

		popup.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && popup._cfg.esc ) {
				shut( popup, false );
			}
			if ( 'Tab' === e.key && 'modal' === popup._cfg.type || 'Tab' === e.key && 'subscribe' === popup._cfg.type ) {
				var f = focusables( popup.querySelector( '.shopglut-popup-box' ) );
				if ( ! f.length ) {
					return;
				}
				if ( e.shiftKey && document.activeElement === f[ 0 ] ) {
					e.preventDefault();
					f[ f.length - 1 ].focus();
				} else if ( ! e.shiftKey && document.activeElement === f[ f.length - 1 ] ) {
					e.preventDefault();
					f[ 0 ].focus();
				}
			}
		} );

		var form = popup.querySelector( '.shopglut-popup-form' );
		if ( form ) {
			form.addEventListener( 'submit', function ( e ) {
				e.preventDefault();
				var msg = form.querySelector( '.shopglut-popup-msg' );
				var email = form.querySelector( '[name=email]' );
				var consent = form.querySelector( '[name=consent]' );
				if ( ! /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test( email.value ) ) {
					msg.textContent = cfg.i18n.email;
					email.focus();
					return;
				}
				if ( consent && consent.required && ! consent.checked ) {
					msg.textContent = cfg.i18n.consent;
					return;
				}
				var data = new FormData( form );
				data.append( 'action', 'shopglut_popup_subscribe' );
				data.append( 'page', window.location.href );
				form.classList.add( 'is-loading' );
				fetch( cfg.ajax, { method: 'POST', body: data, credentials: 'same-origin' } ).then( function ( r ) {
					return r.json();
				} ).then( function ( r ) {
					form.classList.remove( 'is-loading' );
					msg.textContent = ( r.data && r.data.message ) || ( r.success ? msg.getAttribute( 'data-success' ) : cfg.i18n.error );
					if ( ! r.success ) {
						return;
					}
					form.classList.add( 'is-done' );
					remember( popup._cfg, true );
					popup.dispatchEvent( new CustomEvent( 'shopglut:subscribed', { detail: r.data || {}, bubbles: true } ) );
					if ( 'close' === popup._cfg.after ) {
						setTimeout( function () {
							shut( popup, true );
						}, 3000 );
					} else if ( 'redirect' === popup._cfg.after && popup._cfg.redirect ) {
						window.location.href = popup._cfg.redirect;
					}
				} ).catch( function () {
					form.classList.remove( 'is-loading' );
					msg.textContent = cfg.i18n.error;
				} );
			} );
		}
	} );
	document.dispatchEvent( new CustomEvent( 'shopglut:popups-ready' ) );
}() );
