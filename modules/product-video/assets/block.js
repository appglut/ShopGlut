/* Product Video block: drawn by the server. */
( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	wp.blocks.registerBlockType( 'shopglut/product-video', {
		apiVersion: 3,
		title: __( 'Product Video (ShopGlut)', 'shopglut' ),
		icon: 'video-alt3',
		category: 'media',
		attributes: { id: { type: 'integer', default: 0 } },
		edit: function ( props ) {
			return el( 'div', wp.blockEditor.useBlockProps(),
				el( wp.blockEditor.InspectorControls, null,
					el( wp.components.PanelBody, { title: __( 'Product', 'shopglut' ) },
						el( wp.components.TextControl, {
							label: __( 'Product ID (0: the current product)', 'shopglut' ),
							type: 'number',
							value: props.attributes.id,
							onChange: function ( v ) { props.setAttributes( { id: parseInt( v, 10 ) || 0 } ); }
						} )
					)
				),
				props.attributes.id
					? el( wp.serverSideRender, { block: 'shopglut/product-video', attributes: props.attributes } )
					: el( 'p', null, __( 'Product videos of the current product appear here.', 'shopglut' ) )
			);
		},
		save: function () { return null; }
	} );
}( window.wp ) );
