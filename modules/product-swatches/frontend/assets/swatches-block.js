/**
 * Editor side of the "Product Swatches" block. The page draws it with PHP.
 */
( function ( blocks, element, components, blockEditor, ServerSideRender ) {
	'use strict';
	var el = element.createElement;
	var __ = ( window.wp.i18n && window.wp.i18n.__ ) || function ( s ) {
		return s;
	};

	blocks.registerBlockType( 'shopglut/swatches', {
		apiVersion: 3,
		edit: function ( props ) {
			var a = props.attributes;
			return el(
				'div',
				blockEditor.useBlockProps(),
				el(
					blockEditor.InspectorControls,
					{},
					el(
						components.PanelBody,
						{ title: __( 'Product swatches', 'shopglut' ) },
						el( components.TextControl, {
							label: __( 'Product ID (0 = the current product)', 'shopglut' ),
							type: 'number',
							value: a.productId,
							onChange: function ( v ) {
								props.setAttributes( { productId: parseInt( v, 10 ) || 0 } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Only this attribute (slug, optional)', 'shopglut' ),
							value: a.attribute,
							onChange: function ( v ) {
								props.setAttributes( { attribute: v } );
							},
						} )
					)
				),
				a.productId
					? el( ServerSideRender, { block: 'shopglut/swatches', attributes: a } )
					: el( components.Placeholder, { icon: 'art', label: __( 'Product Swatches', 'shopglut' ), instructions: __( 'Set a product ID in the block settings, or use the block on a product page.', 'shopglut' ) } )
			);
		},
		save: function () {
			return null;
		},
	} );
}( window.wp.blocks, window.wp.element, window.wp.components, window.wp.blockEditor, window.wp.serverSideRender ) );
