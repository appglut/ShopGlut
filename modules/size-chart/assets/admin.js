/* Size chart table editor. */
( function () {
	'use strict';
	var grid = document.getElementById( 'sgsc-grid' );
	var store = document.getElementById( 'sgsc-rows' );
	if ( ! grid || ! store ) {
		return;
	}
	var cfg = window.sgSizeChart;
	var rows = [];
	try {
		rows = JSON.parse( store.value ) || [];
	} catch ( e ) {}
	if ( ! rows.length ) {
		rows = [ [ '', '' ], [ '', '' ] ];
	}

	function width() {
		return rows.reduce( function ( w, r ) { return Math.max( w, r.length ); }, 1 );
	}
	function pad() {
		var w = width();
		rows.forEach( function ( r ) {
			while ( r.length < w ) {
				r.push( '' );
			}
		} );
	}
	function save() {
		store.value = JSON.stringify( rows );
		preview();
	}
	function preview() {
		var box = document.getElementById( 'sgsc-preview' );
		if ( ! box ) {
			return;
		}
		box.innerHTML = '';
		var table = null;
		rows.forEach( function ( row ) {
			if ( ! row.join( '' ).trim() ) {
				return;
			}
			var first = ( row[ 0 ] || '' ).trim();
			if ( table && 0 === first.indexOf( '***' ) ) {
				var section = table.insertRow().appendChild( document.createElement( 'th' ) );
				section.colSpan = row.length;
				section.textContent = first.replace( /^\*+|\*+$/g, '' ).trim();
				return;
			}
			if ( 0 === first.indexOf( '##' ) ) {
				var title = document.createElement( 'h4' );
				title.textContent = first.slice( 2 ).trim();
				box.appendChild( title );
				table = null;
				return;
			}
			var head = ! table;
			if ( head ) {
				table = box.appendChild( document.createElement( 'table' ) );
			}
			var tr = table.insertRow();
			row.forEach( function ( value ) {
				var cell = tr.appendChild( document.createElement( head ? 'th' : 'td' ) );
				cell.textContent = value;
			} );
		} );
	}
	function remover( label, run ) {
		var b = document.createElement( 'button' );
		b.type = 'button';
		b.className = 'sgsc-x';
		b.textContent = '×';
		b.setAttribute( 'aria-label', label );
		b.addEventListener( 'click', function () {
			run();
			draw();
		} );
		return b;
	}
	function draw() {
		pad();
		grid.innerHTML = '';
		var top = grid.insertRow();
		rows[ 0 ].forEach( function ( unused, c ) {
			top.insertCell().appendChild( remover( cfg.remove, function () {
				if ( width() > 1 ) {
					rows.forEach( function ( r ) { r.splice( c, 1 ); } );
				}
			} ) );
		} );
		rows.forEach( function ( row, r ) {
			var tr = grid.insertRow();
			tr.className = r ? '' : 'is-head';
			row.forEach( function ( value, c ) {
				var input = document.createElement( 'input' );
				input.type = 'text';
				input.value = value;
				input.addEventListener( 'input', function () {
					rows[ r ][ c ] = input.value;
					save();
				} );
				input.addEventListener( 'keydown', function ( e ) {
					if ( 'Enter' === e.key ) {
						e.preventDefault();
					}
				} );
				input.addEventListener( 'paste', function ( e ) {
					var text = ( e.clipboardData || window.clipboardData ).getData( 'text' );
					if ( -1 === text.indexOf( '\t' ) && -1 === text.trim().indexOf( '\n' ) ) {
						return;
					}
					e.preventDefault();
					parse( text.replace( /\r?\n$/, '' ), '\t' ).forEach( function ( line, i ) {
						while ( rows.length <= r + i ) {
							rows.push( [] );
						}
						line.forEach( function ( cell, j ) {
							while ( rows[ r + i ].length < c + j ) {
								rows[ r + i ].push( '' );
							}
							rows[ r + i ][ c + j ] = cell;
						} );
					} );
					draw();
				} );
				tr.insertCell().appendChild( input );
			} );
			tr.insertCell().appendChild( remover( cfg.remove, function () {
				if ( rows.length > 1 ) {
					rows.splice( r, 1 );
				}
			} ) );
		} );
		save();
	}
	/* CSV / TSV with quoted cells. */
	function parse( text, sep ) {
		var out = [], row = [], cell = '', quoted = false;
		for ( var i = 0; i < text.length; i++ ) {
			var ch = text[ i ];
			if ( quoted ) {
				if ( '"' === ch && '"' === text[ i + 1 ] ) {
					cell += '"';
					i++;
				} else if ( '"' === ch ) {
					quoted = false;
				} else {
					cell += ch;
				}
			} else if ( '"' === ch && '' === cell ) {
				quoted = true;
			} else if ( ch === sep ) {
				row.push( cell );
				cell = '';
			} else if ( '\n' === ch ) {
				row.push( cell );
				out.push( row );
				row = [];
				cell = '';
			} else if ( '\r' !== ch ) {
				cell += ch;
			}
		}
		row.push( cell );
		out.push( row );
		return out.filter( function ( r ) { return r.join( '' ).trim(); } );
	}

	function count() {
		return Math.max( 1, Math.min( 50, parseInt( document.getElementById( 'sgsc-count' ).value, 10 ) || 1 ) );
	}
	function on( id, run ) {
		document.getElementById( id ).addEventListener( 'click', run );
	}
	on( 'sgsc-add-row', function () {
		for ( var i = count(); i; i-- ) {
			rows.push( [] );
		}
		draw();
	} );
	on( 'sgsc-add-col', function () {
		pad();
		var n = count();
		rows.forEach( function ( r ) {
			for ( var i = 0; i < n; i++ ) {
				r.push( '' );
			}
		} );
		draw();
	} );
	on( 'sgsc-del-row', function () {
		rows.splice( Math.max( 1, rows.length - count() ) );
		draw();
	} );
	on( 'sgsc-del-col', function () {
		pad();
		var keep = Math.max( 1, width() - count() );
		rows.forEach( function ( r ) { r.splice( keep ); } );
		draw();
	} );
	var how = document.getElementById( 'sgsc-how' );
	if ( how ) {
		on( 'sgsc-how-sample', function () {
			how.value += ( how.value ? '\n' : '' ) + cfg.sample;
		} );
		on( 'sgsc-how-picture', function () {
			var frame = window.wp.media( { multiple: false, library: { type: 'image' } } );
			frame.on( 'select', function () {
				var picture = frame.state().get( 'selection' ).first().toJSON();
				var img = document.createElement( 'img' );
				img.setAttribute( 'src', picture.url );
				img.setAttribute( 'alt', picture.alt || '' );
				how.value += ( how.value ? '\n' : '' ) + img.outerHTML;
			} );
			frame.open();
		} );
	}
	/* The whole chart, drawn by the server from the unsaved values. */
	on( 'sgsc-full-preview', function () {
		var dialog = document.getElementById( 'sgsc-full' );
		var fields = new URLSearchParams();
		document.querySelectorAll( '[name^="sgsc["]' ).forEach( function ( field ) {
			if ( ( 'checkbox' === field.type || 'radio' === field.type ) && ! field.checked ) {
				return;
			}
			fields.append( field.name, field.value );
		} );
		var editor = window.wp && window.wp.data && window.wp.data.select( 'core/editor' );
		var content = editor ? editor.getEditedPostContent() : ( ( document.getElementById( 'content' ) || {} ).value || '' );
		var data = new URLSearchParams( {
			action: 'sgsc_preview',
			nonce: document.getElementById( 'sgsc_nonce' ).value,
			post: this.getAttribute( 'data-post' ),
			fields: fields.toString(),
			content: content
		} );
		fetch( window.ajaxurl, { method: 'POST', body: data } ).then( function ( r ) { return r.json(); } ).then( function ( r ) {
			if ( r && r.success ) {
				dialog.lastElementChild.innerHTML = r.data;
				dialog.showModal();
			}
		} );
	} );
	function filled() {
		return rows.some( function ( r ) { return r.join( '' ).trim(); } );
	}
	var preset = document.getElementById( 'sgsc-preset' );
	Object.keys( cfg.presets ).forEach( function ( id ) {
		preset.add( new Option( cfg.presets[ id ].title, id ) );
	} );
	preset.addEventListener( 'change', function () {
		var p = cfg.presets[ preset.value ];
		if ( p && ( ! filled() || window.confirm( cfg.replace ) ) ) {
			rows = JSON.parse( JSON.stringify( p.rows ) );
			document.getElementById( 'sgsc-unit' ).value = p.unit;
			draw();
		}
		preset.value = '';
	} );
	document.getElementById( 'sgsc-import' ).addEventListener( 'change', function () {
		var input = this;
		var file = input.files[ 0 ];
		if ( ! file ) {
			return;
		}
		file.text().then( function ( text ) {
			text = text.replace( /^﻿/, '' );
			/* Count separators outside quotes: a quoted header may hold commas. */
			var first = text.split( '\n' )[ 0 ].replace( /"[^"]*"/g, '' );
			var sep = -1 !== first.indexOf( '\t' ) ? '\t' : ( first.split( ';' ).length > first.split( ',' ).length ? ';' : ',' );
			var found = parse( text, sep );
			if ( found.length ) {
				rows = found;
				draw();
			} else {
				window.alert( cfg.badFile );
			}
			input.value = '';
		} );
	} );
	document.getElementById( 'sgsc-export' ).addEventListener( 'click', function () {
		var csv = rows.map( function ( r ) {
			return r.map( function ( c ) {
				/* A leading = + @ would run as a formula in a spreadsheet. */
				var v = /^[=+@]/.test( c ) ? "'" + c : c;
				return /[",\n]/.test( v ) ? '"' + v.replace( /"/g, '""' ) + '"' : v;
			} ).join( ',' );
		} ).join( '\r\n' );
		var a = document.createElement( 'a' );
		a.href = URL.createObjectURL( new Blob( [ csv ], { type: 'text/csv' } ) );
		a.download = 'size-chart.csv';
		a.click();
		URL.revokeObjectURL( a.href );
	} );
	draw();
}() );
