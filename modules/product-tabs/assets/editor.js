/* Product Tabs admin: "Insert sample table" button for the editor of a saved tab and of each tab on a product. */
jQuery( function ( $ ) {
	var text = window.sgTabsEditor || {};
	function table() {
		var rows = [ [ 'S', '86-91', '71-76' ], [ 'M', '91-97', '76-81' ], [ 'L', '97-104', '81-89' ] ];
		var html = '<table><thead><tr><th>' + text.size + '</th><th>' + text.chest + '</th><th>' + text.waist + '</th></tr></thead><tbody>';
		rows.forEach( function ( r ) {
			html += '<tr><td>' + r.join( '</td><td>' ) + '</td></tr>';
		} );
		return html + '</tbody></table>';
	}
	function insert( id ) {
		var editor = window.tinymce && window.tinymce.get( id );
		if ( editor && ! editor.isHidden() ) {
			editor.execCommand( 'mceInsertContent', false, table() );
			return;
		}
		var area = document.getElementById( id );
		if ( area ) {
			area.value += ( area.value ? '\n' : '' ) + table();
		}
	}
	$( document ).on( 'click', '.sgpt-sample-table', function () {
		insert( this.getAttribute( 'data-target' ) );
	} );
	function rows() {
		$( '#sgpt-rows .sgpt-row' ).each( function () {
			var row = $( this );
			var area = row.find( 'textarea.sgpt-editor' )[ 0 ];
			if ( ! area || row.find( '.sgpt-sample-table' ).length ) {
				return;
			}
			$( '<button type="button" class="button sgpt-sample-table"></button>' ).text( text.button ).attr( 'data-target', area.id ).css( 'margin-top', '6px' ).appendTo( row );
		} );
	}
	rows();
	var list = document.getElementById( 'sgpt-rows' );
	if ( list && window.MutationObserver ) {
		new MutationObserver( rows ).observe( list, { childList: true } );
	}
} );
