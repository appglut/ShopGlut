/* Product video: load the player on click, popup from shop cards, swap in a variation's video. */
( function ( $ ) {
	'use strict';
	function frame( src, title ) {
		var el = document.createElement( 'iframe' );
		el.src = src;
		el.title = title || '';
		el.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
		el.allowFullscreen = true;
		return el;
	}
	/* Capture phase: the gallery's own click handlers must not swallow the play button. */
	document.addEventListener( 'click', function ( e ) {
		var play = e.target.closest( '[data-sg-video]' );
		if ( play ) {
			e.preventDefault();
			e.stopPropagation();
			play.replaceWith( frame( play.getAttribute( 'data-sg-video' ), play.getAttribute( 'data-title' ) ) );
			return;
		}
		var card = e.target.closest( '[data-sg-popup]' );
		if ( card ) {
			e.preventDefault();
			e.stopPropagation();
			var dialog = document.createElement( 'dialog' );
			dialog.className = 'sg-video-dialog';
			var close = document.createElement( 'button' );
			close.type = 'button';
			close.textContent = '×';
			close.setAttribute( 'aria-label', 'Close' );
			var player;
			if ( 'file' === card.getAttribute( 'data-type' ) ) {
				player = document.createElement( 'video' );
				player.src = card.getAttribute( 'data-sg-popup' );
				player.controls = player.autoplay = true;
			} else {
				player = frame( card.getAttribute( 'data-sg-popup' ), card.getAttribute( 'data-title' ) );
			}
			dialog.append( close, player );
			document.body.appendChild( dialog );
			close.addEventListener( 'click', function () { dialog.close(); } );
			dialog.addEventListener( 'click', function ( ev ) {
				if ( ev.target === dialog ) {
					dialog.close();
				}
			} );
			/* Removing the player stops the sound. */
			dialog.addEventListener( 'close', function () { dialog.remove(); } );
			dialog.showModal();
		}
	}, true );

	if ( $ ) {
		$( document ).on( 'found_variation', 'form.variations_form', function ( e, variation ) {
			var form = $( this );
			form.next( '.sg-variation-video' ).remove();
			if ( variation && variation.sg_video_html ) {
				form.after( $( '<div class="sg-variation-video sg-product-video"></div>' ).html( variation.sg_video_html ) );
			}
		} );
		$( document ).on( 'reset_data', 'form.variations_form', function () {
			$( this ).next( '.sg-variation-video' ).remove();
		} );
	}
}( window.jQuery ) );

/* Slider gallery, shop card video, sticky button, view and play reports. */
( function ( $ ) {
	'use strict';
	var cfg = window.sgVideo || {};

	function el( tag, cls ) {
		var node = document.createElement( tag );
		if ( cls ) {
			node.className = cls;
		}
		return node;
	}

	function player( item ) {
		var node;
		if ( 'file' === item.type ) {
			node = el( 'video' );
			node.controls = node.autoplay = node.playsInline = true;
		} else {
			node = el( 'iframe' );
			node.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
			node.allowFullscreen = true;
		}
		node.src = item.src;
		node.title = item.title || '';
		return node;
	}

	/* A slide that is left stops playing. */
	function stop( slide ) {
		var video = slide.querySelector( 'video' );
		if ( video ) {
			video.pause();
		}
		var frame = slide.querySelector( 'iframe' );
		if ( frame ) {
			frame.src = frame.src.replace( /([?&])autoplay=1/, '$1autoplay=0' );
		}
	}

	function slider( root ) {
		if ( root.sgReady ) {
			return;
		}
		root.sgReady = true;
		var conf = JSON.parse( root.getAttribute( 'data-config' ) || '{}' );
		var stage = root.querySelector( '.sg-stage' );
		var slides = stage.querySelectorAll( '.sg-slide' );
		var thumbs = root.querySelectorAll( '.sg-thumb' );
		var at = 0;

		function go( to ) {
			var n = slides.length;
			to = conf.loop ? ( to + n ) % n : Math.max( 0, Math.min( n - 1, to ) );
			if ( to === at ) {
				return;
			}
			stop( slides[ at ] );
			slides[ at ].classList.remove( 'is-on' );
			slides[ to ].classList.add( 'is-on' );
			if ( thumbs[ to ] ) {
				thumbs[ at ].classList.remove( 'is-on' );
				thumbs[ to ].classList.add( 'is-on' );
				var strip = thumbs[ to ].parentNode;
				strip.scrollTo( { left: thumbs[ to ].offsetLeft - strip.offsetLeft, top: thumbs[ to ].offsetTop - strip.offsetTop, behavior: 'smooth' } );
			}
			at = to;
		}

		thumbs.forEach( function ( thumb, i ) {
			thumb.addEventListener( 'click', function () { go( i ); } );
		} );
		var prev = root.querySelector( '.sg-arrow.is-prev' );
		if ( prev ) {
			prev.addEventListener( 'click', function () { go( at - 1 ); } );
			root.querySelector( '.sg-arrow.is-next' ).addEventListener( 'click', function () { go( at + 1 ); } );
		}
		var x = null;
		stage.addEventListener( 'touchstart', function ( e ) { x = e.touches[ 0 ].clientX; }, { passive: true } );
		stage.addEventListener( 'touchend', function ( e ) {
			var d = null === x ? 0 : e.changedTouches[ 0 ].clientX - x;
			if ( 'rtl' === getComputedStyle( root ).direction ) {
				d = -d;
			}
			if ( Math.abs( d ) > 40 ) {
				go( at + ( d < 0 ? 1 : -1 ) );
			}
			x = null;
		} );

		if ( conf.auto ) {
			var hover = false;
			root.addEventListener( 'mouseenter', function () { hover = true; } );
			root.addEventListener( 'mouseleave', function () { hover = false; } );
			setInterval( function () {
				/* Not while someone looks, or while a video is on show. */
				if ( ! hover && ! slides[ at ].classList.contains( 'is-video' ) ) {
					go( at + 1 < slides.length ? at + 1 : 0 );
				}
			}, conf.auto * 1000 );
		}

		var strip = root.querySelector( '.sg-thumbs' );
		root.querySelectorAll( '.sg-thumbs-arrow' ).forEach( function ( arrow ) {
			arrow.addEventListener( 'click', function () {
				var side = strip.scrollHeight > strip.clientHeight + 1;
				var by = ( arrow.classList.contains( 'is-next' ) ? 1 : -1 ) * ( side ? strip.clientHeight : strip.clientWidth );
				if ( ! side && 'rtl' === getComputedStyle( root ).direction ) {
					by = -by;
				}
				strip.scrollBy( { left: side ? 0 : by, top: side ? by : 0, behavior: 'smooth' } );
			} );
		} );

		if ( 'lightbox' === conf.open ) {
			stage.addEventListener( 'click', function ( e ) {
				if ( e.target.closest( '.sg-full' ) || ( 'IMG' === e.target.tagName && e.target.closest( '.sg-slide' ) ) ) {
					e.preventDefault();
					stop( slides[ at ] );
					lightbox( slides, at );
				}
			} );
		}
		var full = root.querySelector( '.sg-full' );
		if ( full && 'full' === conf.open ) {
			full.addEventListener( 'click', function () {
				if ( document.fullscreenElement ) {
					document.exitFullscreen();
				} else if ( stage.requestFullscreen ) {
					stage.requestFullscreen();
				}
			} );
		}

		if ( conf.zoom && 'off' !== conf.zoom && window.matchMedia( '(hover:hover)' ).matches ) {
			slides.forEach( function ( slide ) {
				var url = slide.getAttribute( 'data-full' );
				if ( ! url ) {
					return;
				}
				var glass = el( 'span', 'sg-zoom is-' + conf.zoom );
				( 'window' === conf.zoom ? root : slide ).appendChild( glass );
				glass.style.backgroundImage = 'url("' + url + '")';
				slide.addEventListener( 'mousemove', function ( e ) {
					var r = slide.getBoundingClientRect();
					var px = ( e.clientX - r.left ) / r.width;
					var py = ( e.clientY - r.top ) / r.height;
					glass.style.display = 'block';
					glass.style.backgroundSize = ( r.width * conf.level ) + 'px ' + ( r.height * conf.level ) + 'px';
					if ( 'lens' === conf.zoom ) {
						glass.style.left = ( e.clientX - r.left - 80 ) + 'px';
						glass.style.top = ( e.clientY - r.top - 80 ) + 'px';
						glass.style.backgroundPosition = ( 80 - px * r.width * conf.level ) + 'px ' + ( 80 - py * r.height * conf.level ) + 'px';
					} else {
						glass.style.backgroundPosition = ( px * 100 ) + '% ' + ( py * 100 ) + '%';
					}
				} );
				slide.addEventListener( 'mouseleave', function () { glass.style.display = 'none'; } );
			} );
		}
	}

	/* Lightbox: every picture and video of the slider, one at a time. */
	function lightbox( slides, first ) {
		var items = [];
		var start = 0;
		slides.forEach( function ( slide, i ) {
			var item = slide.getAttribute( 'data-lb-src' ) ? { type: slide.getAttribute( 'data-lb-type' ), src: slide.getAttribute( 'data-lb-src' ) } : ( slide.getAttribute( 'data-full' ) ? { type: 'image', src: slide.getAttribute( 'data-full' ) } : null );
			if ( item ) {
				if ( i === first ) {
					start = items.length;
				}
				items.push( item );
			}
		} );
		if ( ! items.length ) {
			return;
		}
		var dialog = el( 'dialog', 'sg-video-dialog sg-lightbox' );
		var body = el( 'div', 'sg-lightbox-body' );
		var at = start;
		function button( cls, text, label, run ) {
			var b = el( 'button', cls );
			b.type = 'button';
			b.textContent = text;
			b.setAttribute( 'aria-label', label );
			b.addEventListener( 'click', run );
			dialog.appendChild( b );
		}
		function show( i ) {
			at = ( i + items.length ) % items.length;
			body.textContent = '';
			if ( 'image' === items[ at ].type ) {
				var img = el( 'img' );
				img.src = items[ at ].src;
				img.alt = '';
				body.appendChild( img );
			} else {
				body.appendChild( player( items[ at ] ) );
			}
		}
		button( 'sg-lightbox-close', '×', 'Close', function () { dialog.close(); } );
		dialog.appendChild( body );
		if ( items.length > 1 ) {
			button( 'sg-lightbox-prev', '‹', 'Previous', function () { show( at - 1 ); } );
			button( 'sg-lightbox-next', '›', 'Next', function () { show( at + 1 ); } );
			dialog.addEventListener( 'keydown', function ( e ) {
				if ( 'ArrowLeft' === e.key || 'ArrowRight' === e.key ) {
					show( at + ( 'ArrowRight' === e.key ? 1 : -1 ) );
				}
			} );
		}
		dialog.addEventListener( 'close', function () { dialog.remove(); } );
		document.body.appendChild( dialog );
		dialog.showModal();
		show( start );
	}

	/* Play while the pointer is over a video on the page. */
	function hoverPlay( frame ) {
		if ( frame.sgHover || ! window.matchMedia( '(hover:hover)' ).matches ) {
			return;
		}
		var hover = cfg.hover || {};
		var wide = window.innerWidth > ( hover.breakpoint || 0 );
		if ( false === ( wide ? hover.desktop : hover.mobile ) || ( hover.reduced && window.matchMedia( '(prefers-reduced-motion:reduce)' ).matches ) ) {
			return;
		}
		frame.sgHover = true;
		var timer, preview, ours = false;
		frame.addEventListener( 'mouseenter', function () {
			timer = setTimeout( function () {
				var video = frame.querySelector( 'video' );
				if ( video ) {
					if ( video.paused ) {
						ours = true;
						video.muted = true;
						video.play().catch( function () {} );
					}
					return;
				}
				var button = frame.querySelector( '[data-sg-hover]' );
				if ( button && ! preview ) {
					preview = el( 'iframe', 'sg-hover-preview' );
					preview.allow = 'autoplay';
					preview.tabIndex = -1;
					preview.src = button.getAttribute( 'data-sg-hover' );
					button.appendChild( preview );
				}
			}, undefined === hover.delay ? 100 : hover.delay );
		} );
		/* A click takes the preview over: sound as set, and it keeps playing when the pointer leaves. */
		frame.addEventListener( 'click', function () {
			var video = frame.querySelector( 'video' );
			if ( video && ours ) {
				ours = false;
				video.muted = video.defaultMuted;
			}
		}, true );
		frame.addEventListener( 'mouseleave', function () {
			clearTimeout( timer );
			var video = frame.querySelector( 'video' );
			if ( video && ours ) {
				video.pause();
				ours = false;
			}
			if ( preview ) {
				preview.remove();
				preview = null;
			}
		} );
	}

	/* Shop cards. */
	function card( mark ) {
		var host = mark.closest( 'li, .product' );
		var img = host && host.querySelector( 'img' );
		if ( ! img || mark.sgReady ) {
			return;
		}
		mark.sgReady = true;
		var hover = cfg.hover || {};
		var always = 'always' === mark.getAttribute( 'data-mode' );
		var wide = window.innerWidth > ( hover.breakpoint || 0 );
		if ( ! always && ( false === ( wide ? hover.desktop : hover.mobile ) ) ) {
			return;
		}
		if ( hover.reduced && window.matchMedia( '(prefers-reduced-motion:reduce)' ).matches ) {
			return;
		}
		if ( hover.types && hover.types.indexOf( mark.getAttribute( 'data-type' ) ) < 0 ) {
			return;
		}
		host.classList.add( 'sg-card-host' );
		var timer, node;
		function play() {
			if ( node ) {
				return;
			}
			var c = host.getBoundingClientRect();
			var r = img.getBoundingClientRect();
			node = el( 'file' === mark.getAttribute( 'data-type' ) ? 'video' : 'iframe' );
			if ( 'VIDEO' === node.tagName ) {
				node.muted = node.loop = node.autoplay = node.playsInline = true;
			} else {
				node.allow = 'autoplay';
				node.tabIndex = -1;
			}
			node.src = mark.getAttribute( 'data-src' );
			mark.style.cssText = 'left:' + ( r.left - c.left ) + 'px;top:' + ( r.top - c.top ) + 'px;width:' + r.width + 'px;height:' + r.height + 'px';
			mark.appendChild( node );
			mark.classList.add( 'is-on' );
		}
		function end() {
			clearTimeout( timer );
			if ( node ) {
				node.remove();
				node = null;
				mark.classList.remove( 'is-on' );
			}
		}
		if ( always ) {
			new IntersectionObserver( function ( seen ) {
				seen[ 0 ].isIntersecting ? play() : end();
			} ).observe( img );
			return;
		}
		function start() {
			clearTimeout( timer );
			timer = setTimeout( play, undefined === hover.delay ? 100 : hover.delay );
		}
		host.addEventListener( 'mouseenter', start );
		host.addEventListener( 'mouseleave', end );
		if ( hover.focus ) {
			host.addEventListener( 'focusin', start );
			host.addEventListener( 'focusout', end );
		}
	}

	/* Sticky button: popup with every video; "story" layout shows bars at the top. */
	document.addEventListener( 'click', function ( e ) {
		var button = e.target.closest( '.sg-sticky-play,.sg-playlist-open' );
		if ( ! button ) {
			return;
		}
		var list = JSON.parse( button.getAttribute( 'data-videos' ) );
		var story = 'story' === button.getAttribute( 'data-layout' );
		var dialog = el( 'dialog', 'sg-video-dialog' + ( story ? ' is-story' : '' ) );
		var close = el( 'button' );
		var tabs = el( 'div', 'sg-video-tabs' );
		var body = el( 'div' );
		var tab = [];
		close.type = 'button';
		close.textContent = '×';
		close.setAttribute( 'aria-label', 'Close' );
		function open( i ) {
			body.textContent = '';
			var node = player( list[ i ] );
			body.appendChild( node );
			tab.forEach( function ( t, n ) { t.classList.toggle( 'is-on', n === i ); } );
			if ( story && 'VIDEO' === node.tagName ) {
				node.addEventListener( 'ended', function () { open( ( i + 1 ) % list.length ); } );
			}
		}
		if ( list.length > 1 ) {
			list.forEach( function ( item, i ) {
				var t = el( 'button' );
				t.type = 'button';
				t.textContent = story ? '' : ( item.title || String( i + 1 ) );
				t.setAttribute( 'aria-label', item.title || 'Video ' + ( i + 1 ) );
				t.addEventListener( 'click', function () { open( i ); } );
				tab.push( t );
				tabs.appendChild( t );
			} );
		}
		dialog.append( close, tabs, body );
		document.body.appendChild( dialog );
		close.addEventListener( 'click', function () { dialog.close(); } );
		dialog.addEventListener( 'close', function () { dialog.remove(); } );
		dialog.showModal();
		open( 0 );
	} );

	/* Reports: a view is a player on screen, a play is a visitor starting it. */
	var seen = {};
	function send( kind, item, seconds ) {
		if ( ! cfg.stats || ! item ) {
			return;
		}
		var key = kind + item.getAttribute( 'data-sg-id' );
		if ( 'time' !== kind ) {
			if ( seen[ key ] ) {
				return;
			}
			seen[ key ] = true;
		}
		var box = item.closest( '[data-product]' );
		var data = new FormData();
		data.append( 'action', 'sg_video_stat' );
		data.append( 'kind', kind );
		data.append( 'video', item.getAttribute( 'data-sg-id' ) );
		data.append( 'post', box ? box.getAttribute( 'data-product' ) : cfg.post );
		data.append( 'seconds', seconds || 0 );
		if ( cfg.visits ) {
			data.append( 'from', document.referrer );
		}
		navigator.sendBeacon( cfg.stats, data );
	}
	if ( cfg.stats ) {
		document.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( '.sg-video-play' ) ) {
				send( 'play', e.target.closest( '[data-sg-id]' ) );
			}
		}, true );
		document.addEventListener( 'play', function ( e ) {
			send( 'play', e.target.closest && e.target.closest( '[data-sg-id]' ) );
		}, true );
		if ( cfg.watch ) {
			var last = new WeakMap();
			var total = new WeakMap();
			var flush = function ( video ) {
				var s = Math.round( total.get( video ) || 0 );
				if ( s > 0 ) {
					send( 'time', video.closest( '[data-sg-id]' ), s );
					total.set( video, 0 );
				}
			};
			document.addEventListener( 'timeupdate', function ( e ) {
				var v = e.target;
				var d = v.currentTime - ( last.has( v ) ? last.get( v ) : v.currentTime );
				last.set( v, v.currentTime );
				if ( d > 0 && d < 2 ) {
					total.set( v, ( total.get( v ) || 0 ) + d );
				}
			}, true );
			document.addEventListener( 'pause', function ( e ) { flush( e.target ); }, true );
			document.addEventListener( 'ended', function ( e ) {
				flush( e.target );
				send( 'complete', e.target.closest( '[data-sg-id]' ) );
			}, true );
			window.addEventListener( 'pagehide', function () {
				document.querySelectorAll( '[data-sg-id] video' ).forEach( flush );
			} );
		}
	}

	function start() {
		document.querySelectorAll( '.sg-slider' ).forEach( slider );
		document.querySelectorAll( '.sg-card-media' ).forEach( card );
		if ( cfg.hoverPlay ) {
			document.querySelectorAll( '.sg-video-frame' ).forEach( hoverPlay );
		}
		if ( cfg.stats ) {
			var watcher = new IntersectionObserver( function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						send( 'view', entry.target );
						watcher.unobserve( entry.target );
					}
				} );
			}, { threshold: 0.5 } );
			document.querySelectorAll( '[data-sg-id]' ).forEach( function ( item ) { watcher.observe( item ); } );
		}
		document.dispatchEvent( new CustomEvent( 'sg-video-ready' ) );
	}
	'loading' === document.readyState ? document.addEventListener( 'DOMContentLoaded', start ) : start();

	/* A variation with its own pictures replaces the slider until the choice is cleared. */
	if ( $ ) {
		var original = null;
		var swap = function ( html ) {
			var wrap = document.querySelector( '.sg-slider-wrap' );
			if ( ! wrap ) {
				return;
			}
			if ( null === original ) {
				original = wrap.innerHTML;
			}
			wrap.innerHTML = html || original;
			wrap.querySelectorAll( '.sg-zoom' ).forEach( function ( z ) { z.remove(); } );
			wrap.querySelectorAll( '.sg-slider' ).forEach( slider );
		};
		$( document ).on( 'found_variation', 'form.variations_form', function ( e, v ) {
			if ( v && ( v.sg_slider_html || null !== original ) ) {
				swap( v.sg_slider_html );
			}
		} );
		$( document ).on( 'reset_data', 'form.variations_form', function () {
			if ( null !== original ) {
				swap( '' );
			}
		} );
	}
}( window.jQuery ) );
