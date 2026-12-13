/* Product Q&A admin: own FAQ rows, AI helpers, drag to order the FAQ list. */
( function ( $ ) {
	'use strict';
	var cfg = window.sgQaAdmin;
	function ai( data ) {
		return $.post( window.ajaxurl, $.extend( { action: 'sg_qa_ai', _ajax_nonce: cfg.nonce }, data ) ).then( function ( r ) {
			if ( ! r.success ) {
				window.console.warn( r.data );
				return $.Deferred().reject( r.data );
			}
			return r.data;
		} );
	}
	var next = Date.now();
	function addRow( q, a ) {
		var row = $( $( '#sg-own-tpl' ).html().replace( /__i__/g, next++ ) ).appendTo( '#sg-own-list' );
		row.find( 'input' ).val( q || '' );
		row.find( 'textarea' ).val( a || '' );
	}
	$( '#sg-own-add' ).on( 'click', function () {
		addRow();
	} );
	$( '#sg-own-list' ).sortable( { handle: '.dashicons-menu' } ).on( 'click', '.sg-own-remove', function () {
		$( this ).closest( '.sg-own-row' ).remove();
	} );
	$( '#sg-own-ai' ).on( 'click', function () {
		var button = $( this ).prop( 'disabled', true );
		var note = $( '#sg-own-ai-note' ).text( cfg.working );
		ai( { task: 'faqs', product: button.data( 'product' ), count: $( '#sg-own-ai-count' ).val() } ).then( function ( rows ) {
			rows.forEach( function ( row ) {
				addRow( row.q, row.a );
			} );
			note.text( '' );
		}, function ( message ) {
			note.text( typeof message === 'string' ? message : cfg.failed );
		} ).always( function () {
			button.prop( 'disabled', false );
		} );
	} );
	$( '#sg-own-fill' ).on( 'click', function () {
		var button = $( this ).prop( 'disabled', true );
		ai( { task: 'template', product: button.data( 'product' ) } ).then( function ( rows ) {
			rows.forEach( function ( row ) {
				addRow( row.q, row.a );
			} );
		}, function ( message ) {
			$( '#sg-own-ai-note' ).text( typeof message === 'string' ? message : cfg.failed );
		} ).always( function () {
			button.prop( 'disabled', false );
		} );
	} );
	$( '#sg-q-list' ).sortable( {
		handle: '.dashicons-menu',
		update: function () {
			$( '#sg-q-sorted' ).val( '1' );
		}
	} );
	$( '#sg-qa-build' ).on( 'click', function () {
		var atts = {};
		$( '#sg-qa-builder [data-attr]' ).each( function () {
			atts[ $( this ).data( 'attr' ) ] = $( this ).val();
		} );
		$( '#sg-qa-live' ).text( cfg.working );
		$.post( window.ajaxurl, { action: 'sg_qa_preview', _ajax_nonce: cfg.nonce, atts: atts } ).then( function ( r ) {
			if ( ! r.success ) {
				$( '#sg-qa-live' ).text( cfg.failed );
				return;
			}
			$( '#sg-qa-code' ).val( r.data.shortcode );
			// The server escapes what shortcodes print. Forms stay inert in the preview.
			$( '#sg-qa-live' ).html( r.data.html || '—' ).find( 'form' ).on( 'submit', function () {
				return false;
			} );
		}, function () {
			$( '#sg-qa-live' ).text( cfg.failed );
		} );
	} );
	$( '#sg-faq-improve' ).on( 'click', function () {
		var editor = window.tinymce && window.tinymce.get( 'content' );
		var text = window.wp && wp.data && wp.data.select( 'core/editor' ) ? wp.data.select( 'core/editor' ).getEditedPostContent() : editor && ! editor.isHidden() ? editor.getContent() : $( '#content' ).val();
		var out = $( '#sg-faq-improved' ).show().val( cfg.working );
		ai( { task: 'improve', tone: $( '#sg-faq-tone' ).val(), text: text } ).then( function ( result ) {
			out.val( result );
		}, function ( message ) {
			out.val( typeof message === 'string' ? message : cfg.failed );
		} );
	} );
	if ( cfg.sortList && ! /[?&](orderby|s)=/.test( location.search ) ) {
		$( '#the-list' ).sortable( {
			items: 'tr',
			update: function () {
				var ids = $( '#the-list tr' ).map( function () {
					return this.id.replace( 'post-', '' );
				} ).get();
				$.post( window.ajaxurl, { action: 'sg_faq_order', _ajax_nonce: cfg.nonce, ids: ids } );
			}
		} );
	}
}( window.jQuery ) );
