( function ( wp ) {
	'use strict';
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	wp.blocks.registerBlockType( 'shopglut/reviews', {
		apiVersion: 3,
		title: __( 'Customer reviews (ShopGlut)', 'shopglut' ),
		icon: 'star-filled',
		category: 'widgets',
		edit: function ( props ) {
			return el( 'div', wp.blockEditor.useBlockProps(),
				el( wp.blockEditor.InspectorControls, null,
					el( wp.components.PanelBody, { title: __( 'Reviews', 'shopglut' ) },
						el( wp.components.SelectControl, {
							label: __( 'Layout', 'shopglut' ),
							value: props.attributes.layout,
							options: [ 'grid', 'list', 'masonry', 'slider' ].map( function ( v ) { return { label: v, value: v }; } ),
							onChange: function ( v ) { props.setAttributes( { layout: v } ); }
						} ),
						el( wp.components.RangeControl, {
							label: __( 'Number', 'shopglut' ),
							min: 1,
							max: 50,
							value: props.attributes.number,
							onChange: function ( v ) { props.setAttributes( { number: v } ); }
						} )
					)
				),
				el( wp.serverSideRender, { block: 'shopglut/reviews', attributes: props.attributes } )
			);
		},
		save: function () { return null; }
	} );
}( window.wp ) );
