/*
 * Video maker. A template is function( ctx, s, t ): s holds the size, colours, product data and pictures,
 * t runs from 0 to 1. Add-ons push to window.sgStudioTemplates before "ready".
 */
window.sgStudioTemplates = window.sgStudioTemplates || [];
jQuery( function ( $ ) {
	'use strict';
	var T = window.sgStudio.text;

	function ease( x ) {
		x = Math.max( 0, Math.min( 1, x ) );
		return 1 - Math.pow( 1 - x, 3 );
	}
	function cover( c, img, x, y, w, h, zoom ) {
		if ( ! img ) {
			return;
		}
		var k = Math.max( w / img.width, h / img.height ) * ( zoom || 1 );
		c.save();
		c.beginPath();
		c.rect( x, y, w, h );
		c.clip();
		c.drawImage( img, x + ( w - img.width * k ) / 2, y + ( h - img.height * k ) / 2, img.width * k, img.height * k );
		c.restore();
	}
	/* Wrapped text, centred on x; returns the height used. */
	function write( c, s, text, x, y, size, width, color, align ) {
		c.fillStyle = color || '#fff';
		c.font = '700 ' + size + 'px ' + s.font;
		c.textAlign = align || 'center';
		c.textBaseline = 'top';
		var words = String( text || '' ).split( /\s+/ ), line = '', lines = [];
		words.forEach( function ( word ) {
			var next = line ? line + ' ' + word : word;
			if ( line && c.measureText( next ).width > width ) {
				lines.push( line );
				line = word;
			} else {
				line = next;
			}
		} );
		lines.push( line );
		lines.forEach( function ( l, i ) { c.fillText( l, x, y + i * size * 1.25 ); } );
		return lines.length * size * 1.25;
	}
	function fill( c, s, color ) {
		c.fillStyle = color || s.color;
		c.fillRect( 0, 0, s.w, s.h );
	}
	function alpha( c, a, draw ) {
		c.save();
		c.globalAlpha = a;
		draw();
		c.restore();
	}
	var api = { ease: ease, cover: cover, write: write, fill: fill, alpha: alpha };
	window.sgStudioDraw = api;

	var base = [
		{ id: 'reveal', name: 'Text reveal', draw: function ( c, s, t ) {
			fill( c, s );
			var u = s.h / 10;
			alpha( c, ease( t * 4 ), function () { write( c, s, s.data.category || s.data.shop, s.w / 2, u * 2, u * 0.5, s.w * 0.8, s.accent ); } );
			alpha( c, ease( t * 4 - 0.8 ), function () { write( c, s, s.data.title, s.w / 2, u * 3 + ( 1 - ease( t * 4 - 0.8 ) ) * u, u, s.w * 0.85 ); } );
			alpha( c, ease( t * 4 - 2 ), function () { write( c, s, s.data.price, s.w / 2, u * 7, u * 0.9, s.w * 0.8, s.accent ); } );
		} },
		{ id: 'slideshow', name: 'Image slideshow', draw: function ( c, s, t ) {
			fill( c, s, '#000' );
			var n = Math.max( 1, s.images.length ), i = Math.min( n - 1, Math.floor( t * n ) ), p = t * n - i;
			cover( c, s.images[ i ], 0, 0, s.w, s.h, 1 + p * 0.12 );
			if ( i && p < 0.2 ) {
				alpha( c, 1 - p / 0.2, function () { cover( c, s.images[ i - 1 ], 0, 0, s.w, s.h, 1.12 ); } );
			}
			c.fillStyle = 'rgba(0,0,0,.55)';
			c.fillRect( 0, s.h * 0.8, s.w, s.h * 0.2 );
			write( c, s, s.data.title, s.w / 2, s.h * 0.85, s.h * 0.055, s.w * 0.9 );
		} },
		{ id: 'card', name: 'Product card', draw: function ( c, s, t ) {
			fill( c, s );
			var square = s.w === s.h;
			var iw = square ? s.w : s.w / 2, ih = square ? s.h * 0.6 : s.h;
			cover( c, s.images[ 0 ], -iw * ( 1 - ease( t * 3 ) ), 0, iw, ih );
			var x = square ? s.w / 2 : s.w * 0.75, y = square ? s.h * 0.64 : s.h * 0.28, u = s.h / 16;
			alpha( c, ease( t * 3 - 0.6 ), function () {
				y += write( c, s, s.data.title, x, y, u, iw * 0.85 ) + u * 0.5;
				y += write( c, s, s.data.price, x, y, u * 1.3, iw * 0.85, s.accent );
				if ( s.data.regular ) {
					write( c, s, s.data.regular, x, y, u * 0.7, iw * 0.85, 'rgba(255,255,255,.6)' );
					var w = c.measureText( s.data.regular ).width;
					c.fillRect( x - w / 2, y + u * 0.35, w, 3 );
				}
			} );
		} },
		{ id: 'quote', name: 'Quote', draw: function ( c, s, t ) {
			fill( c, s );
			var u = s.h / 12;
			write( c, s, '“', s.w / 2, u, u * 3, s.w, s.accent );
			var text = s.data.text || s.data.title;
			write( c, s, text.slice( 0, Math.ceil( text.length * Math.min( 1, t * 1.5 ) ) ), s.w / 2, u * 4, u * 0.75, s.w * 0.8 );
			alpha( c, ease( t * 4 - 2.8 ), function () { write( c, s, s.data.title, s.w / 2, u * 10, u * 0.55, s.w * 0.8, s.accent ); } );
		} },
		{ id: 'headline', name: 'News headline', draw: function ( c, s, t ) {
			fill( c, s, '#000' );
			cover( c, s.images[ 0 ], 0, 0, s.w, s.h, 1 + t * 0.1 );
			var y = s.h * 0.68, k = ease( t * 3 );
			c.fillStyle = s.accent;
			c.fillRect( 0, y - s.h * 0.08, s.w * 0.35 * k, s.h * 0.08 );
			c.fillStyle = s.color;
			c.fillRect( 0, y, s.w * k, s.h - y );
			if ( k > 0.95 ) {
				write( c, s, s.data.regular ? 'SALE' : 'NEW', s.w * 0.03, y - s.h * 0.065, s.h * 0.045, s.w, '#000', 'left' );
				write( c, s, s.data.title, s.w * 0.04, y + s.h * 0.05, s.h * 0.07, s.w * 0.9, '#fff', 'left' );
				write( c, s, s.data.price, s.w * 0.04, s.h * 0.9, s.h * 0.05, s.w, s.accent, 'left' );
			}
		} },
		{ id: 'testimonial', name: 'Testimonial', draw: function ( c, s, t ) {
			fill( c, s );
			var u = s.h / 12, r = u * 2;
			c.save();
			c.beginPath();
			c.arc( s.w / 2, u * 3, r * ease( t * 3 ), 0, 7 );
			c.clip();
			cover( c, s.images[ 0 ], s.w / 2 - r, u, r * 2, r * 2 );
			c.restore();
			for ( var i = 0; i < 5; i++ ) {
				alpha( c, ease( t * 8 - 2 - i * 0.4 ), function () { write( c, s, '★', s.w / 2 + ( i - 2 ) * u, u * 5.5, u * 0.8, u, s.accent ); } );
			}
			alpha( c, ease( t * 4 - 2 ), function () {
				write( c, s, s.quote || s.data.text || s.data.title, s.w / 2, u * 7, u * 0.6, s.w * 0.8 );
			} );
		} },
		{ id: 'kinetic', name: 'Kinetic type', draw: function ( c, s, t ) {
			var words = ( s.data.title + ' ' + s.data.price ).split( /\s+/ ).filter( Boolean );
			var i = Math.min( words.length - 1, Math.floor( t * words.length ) ), p = t * words.length - i;
			fill( c, s, i % 2 ? s.accent : s.color );
			c.save();
			c.translate( s.w / 2, s.h / 2 );
			var k = 0.6 + 0.4 * ease( p * 2.5 );
			c.scale( k, k );
			write( c, s, words[ i ], 0, -s.h * 0.09, s.h * 0.18, s.w, i % 2 ? s.color : '#fff' );
			c.restore();
		} }
	];

	function templates() {
		return base.concat( window.sgStudioTemplates );
	}
	$( document ).trigger( 'sg-studio-templates' );
	templates().forEach( function ( tpl ) {
		$( '#sg-studio-template' ).append( new Option( tpl.name, tpl.id ) );
	} );

	var canvas = document.getElementById( 'sg-studio-canvas' ), running = 0;

	function load( url ) {
		return new Promise( function ( done ) {
			var img = new Image();
			img.crossOrigin = 'anonymous';
			img.onload = function () { done( img ); };
			img.onerror = function () { done( null ); };
			img.src = url;
		} );
	}
	function post( data ) {
		return $.ajax( { url: sgStudio.ajax, method: 'POST', data: data, processData: false, contentType: false } );
	}
	function scene( product ) {
		var form = new FormData();
		form.append( 'action', 'sg_video_data' );
		form.append( '_ajax_nonce', sgStudio.nonce );
		form.append( 'product', product );
		return post( form ).then( function ( r ) {
			return Promise.all( r.data.images.map( load ) ).then( function ( images ) {
				var size = $( '#sg-studio-size' ).val().split( 'x' );
				var s = { w: +size[ 0 ], h: +size[ 1 ], color: $( '#sg-studio-color' ).val(), accent: $( '#sg-studio-accent' ).val(), font: 'system-ui, sans-serif', data: r.data, images: images.filter( Boolean ), seconds: 8 };
				/* Add-ons change the scene here: font, logo, length, music. */
				$( document ).trigger( 'sg-studio-scene', [ s ] );
				return s;
			} );
		} );
	}
	function play( tpl, s, done ) {
		var c = canvas.getContext( '2d' ), start = null, run = ++running;
		canvas.width = s.w;
		canvas.height = s.h;
		function frame( now ) {
			if ( run !== running ) {
				return;
			}
			start = start || now;
			var t = Math.min( 1, ( now - start ) / ( s.seconds * 1000 ) );
			tpl.draw( c, s, t, api );
			if ( s.logo ) {
				var h = s.h * 0.08;
				c.drawImage( s.logo, s.w * 0.03, s.h * 0.03, s.logo.width * h / s.logo.height, h );
			}
			/* A recorder gets no new frame while the picture stands still: one corner pixel keeps changing. */
			c.fillStyle = Math.floor( now / 33 ) % 2 ? 'rgba(0,0,0,.02)' : 'rgba(255,255,255,.02)';
			c.fillRect( s.w - 1, s.h - 1, 1, 1 );
			if ( t < 1 ) {
				window.requestAnimationFrame( frame );
			} else if ( done ) {
				done();
			}
		}
		window.requestAnimationFrame( frame );
	}
	/* Record one product; resolves with the saved file's address. */
	function make( product, templateId ) {
		var tpl = templates().filter( function ( x ) { return x.id === templateId; } )[ 0 ];
		return new Promise( function ( resolve, reject ) {
			if ( ! window.MediaRecorder || ! canvas.captureStream ) {
				reject( T.support );
				return;
			}
			scene( product ).then( function ( s ) {
				var type = [ 'video/mp4;codecs=avc1', 'video/webm;codecs=vp9', 'video/webm' ].filter( function ( x ) { return MediaRecorder.isTypeSupported( x ); } )[ 0 ];
				if ( ! type ) {
					reject( T.support );
					return;
				}
				canvas.width = s.w;
				canvas.height = s.h;
				tpl.draw( canvas.getContext( '2d' ), s, 0, api );
				/* The recorder loses about the first second while it starts. */
				s.seconds += 1;
				var stream = canvas.captureStream( 30 );
				if ( s.audio ) {
					s.audio.start( stream );
				}
				var recorder = new MediaRecorder( stream, { mimeType: type, videoBitsPerSecond: 5000000 } ), parts = [];
				recorder.ondataavailable = function ( e ) { parts.push( e.data ); };
				recorder.onstop = function () {
					if ( s.audio ) {
						s.audio.stop();
					}
					var ext = 0 === type.indexOf( 'video/mp4' ) ? 'mp4' : 'webm';
					var blob = new Blob( parts, { type: 'video/' + ext } ), name = 'product-' + product + '-' + templateId + '.' + ext;
					var send = function () {
						var form = new FormData();
						form.append( 'action', 'sg_video_upload' );
						form.append( '_wpnonce', sgStudio.nonce );
						form.append( 'product', product );
						form.append( 'file', blob, name );
						return post( form );
					};
					/* An add-on may send a large file in parts. */
					( window.sgStudioSend ? window.sgStudioSend( blob, name, product, send ) : send() ).then( function ( r ) {
						r.success ? resolve( r.data.url ) : reject( r.data || T.fail );
					}, function () { reject( T.fail ); } );
				};
				recorder.start();
				play( tpl, s, function () { recorder.stop(); } );
			}, function () { reject( T.fail ); } );
		} );
	}
	window.sgStudioMake = make;

	function status( text ) {
		$( '#sg-studio-status' ).text( text );
	}
	$( '#sg-studio-preview' ).on( 'click', function () {
		var product = $( '#sg-studio-products' ).val();
		if ( ! product ) {
			status( T.pick );
			return;
		}
		var id = $( '#sg-studio-template' ).val();
		scene( product ).then( function ( s ) {
			play( templates().filter( function ( x ) { return x.id === id; } )[ 0 ], s );
		} );
	} );
	$( '#sg-studio-make' ).on( 'click', function () {
		var product = $( '#sg-studio-products' ).val(), button = $( this );
		if ( ! product ) {
			status( T.pick );
			return;
		}
		button.prop( 'disabled', true );
		status( T.making );
		make( product, $( '#sg-studio-template' ).val() ).then( function ( url ) {
			status( T.done + ' ' + url );
		}, status ).finally( function () { button.prop( 'disabled', false ); } );
	} );
} );
