( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;

	wp.blocks.registerBlockType( 'shopglut/review-summary', {
		title: __( 'ShopGlut review summary', 'shopglut' ),
		icon: 'star-half',
		category: 'widgets',
		attributes: { id: { type: 'integer', default: 0 } },
		edit: function ( props ) {
			return el(
				'div',
				wp.blockEditor.useBlockProps(),
				el( 'strong', null, __( 'Review summary', 'shopglut' ) ),
				el( wp.components.TextControl, {
					label: __( 'Product ID (0 = the current product)', 'shopglut' ),
					type: 'number',
					value: props.attributes.id,
					onChange: function ( value ) {
						props.setAttributes( { id: parseInt( value, 10 ) || 0 } );
					}
				} )
			);
		},
		save: function () {
			return null;
		}
	} );
} )( window.wp );
