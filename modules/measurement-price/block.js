( function ( blocks, element, editor, components, i18n ) {
	'use strict';
	var el = element.createElement, __ = i18n.__;
	blocks.registerBlockType( 'shopglut/measure-calculator', {
		apiVersion: 3,
		title: __( 'ShopGlut measurement calculator', 'shopglut' ),
		icon: 'calculator',
		category: 'widgets',
		attributes: { id: { type: 'number', default: 0 } },
		edit: function ( props ) {
			return el( 'div', editor.useBlockProps(),
				el( components.Placeholder, { icon: 'calculator', label: __( 'Measurement calculator', 'shopglut' ), instructions: __( 'The product with its size boxes and add to cart. Leave the ID empty on a product page.', 'shopglut' ) },
					el( components.TextControl, { label: __( 'Product ID', 'shopglut' ), type: 'number', value: props.attributes.id || '', onChange: function ( v ) { props.setAttributes( { id: parseInt( v, 10 ) || 0 } ); } } )
				)
			);
		},
		save: function () { return null; }
	} );
}( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n ) );
