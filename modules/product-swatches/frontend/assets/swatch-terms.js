/**
 * Swatch fields in the admin: color picker, image picker and the quick editor of one term.
 */
( function ( $ ) {
	'use strict';
	var cfg = window.shopglutSwatchTerms || {};

	function pickers( scope ) {
		scope.find( '.shopglut-color-field' ).wpColorPicker();
		$( document.body ).trigger( 'shopglut_swatch_fields', [ scope ] );
	}

	$( function () {
		pickers( $( document.body ) );
	} );

	// The "Add term" form is reset by AJAX after saving.
	$( document ).ajaxComplete( function ( e, xhr, settings ) {
		if ( settings && 'string' === typeof settings.data && settings.data.indexOf( 'action=add-tag' ) > -1 ) {
			var form = $( '#addtag' );
			form.find( '.shopglut-swatch-image img' ).hide().attr( 'src', '' );
			form.find( '.shopglut-swatch-image input' ).val( '' );
			form.find( '.shopglut-swatch-remove' ).hide();
			form.find( '.shopglut-color-field' ).each( function () {
				$( this ).val( '' ).trigger( 'change' ).closest( '.wp-picker-container' ).find( '.wp-color-result' ).css( 'background-color', '' );
			} );
		}
	} );

	$( document ).on( 'click', '.shopglut-swatch-pick', function ( e ) {
		e.preventDefault();
		var box = $( this ).closest( '.shopglut-swatch-image' );
		var frame = wp.media( { title: cfg.choose, button: { text: cfg.use }, library: { type: 'image' }, multiple: false } );
		frame.on( 'select', function () {
			var a = frame.state().get( 'selection' ).first().toJSON();
			box.find( 'input' ).val( a.id );
			box.find( 'img' ).attr( 'src', ( a.sizes && a.sizes.thumbnail ? a.sizes.thumbnail.url : a.url ) ).show();
			box.find( '.shopglut-swatch-remove' ).show();
		} );
		frame.open();
	} );

	$( document ).on( 'click', '.shopglut-swatch-remove', function ( e ) {
		e.preventDefault();
		var box = $( this ).closest( '.shopglut-swatch-image' );
		box.find( 'input' ).val( '' );
		box.find( 'img' ).hide();
		$( this ).hide();
	} );

	/* Quick edit */
	function close() {
		$( '.sgs-pop' ).remove();
	}

	function request( data ) {
		return $.post( cfg.ajax, data + '&action=shopglut_swatch_term&nonce=' + encodeURIComponent( cfg.nonce ) );
	}

	$( document ).on( 'click', '.sgs-quick', function ( e ) {
		e.preventDefault();
		var button = $( this );
		var term = button.attr( 'data-term' );
		close();
		request( 'term_id=' + term ).done( function ( answer ) {
			if ( ! answer || ! answer.success ) {
				window.console.error( cfg.failed );
				return;
			}
			// A div, not a form: the product screen is already one form.
			var pop = $( '<div class="sgs-pop" role="dialog"></div>' );
			$( '<strong></strong>' ).text( answer.data.name ).appendTo( pop );
			pop.append( answer.data.fields );
			var save = $( '<button type="button" class="button button-primary"></button>' ).text( cfg.save );
			var cancel = $( '<button type="button" class="button-link" style="margin-left:10px"></button>' ).text( cfg.cancel );
			pop.append( $( '<p></p>' ).append( save, cancel ) );
			var at = button.offset();
			pop.css( { top: at.top + button.outerHeight() + 6, left: Math.max( 8, Math.min( at.left, $( window ).width() - 320 ) ) } ).appendTo( document.body );
			pickers( pop );
			cancel.on( 'click', close );
			save.on( 'click', function () {
				save.prop( 'disabled', true );
				request( 'term_id=' + term + '&' + pop.find( ':input' ).serialize() ).done( function ( saved ) {
					if ( saved && saved.success ) {
						$( '.sgs-quick[data-term="' + term + '"]' ).html( saved.data.preview );
						close();
					} else {
						save.prop( 'disabled', false ).after( $( '<span></span>' ).text( ' ' + cfg.failed ) );
					}
				} ).fail( function () {
					save.prop( 'disabled', false ).after( $( '<span></span>' ).text( ' ' + cfg.failed ) );
				} );
			} );
		} );
	} );

	$( document ).on( 'keydown', function ( e ) {
		if ( 'Escape' === e.key ) {
			close();
		}
	} );
}( jQuery ) );
