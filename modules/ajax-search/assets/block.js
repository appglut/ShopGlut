( function ( blocks, element, editor, components, i18n, ServerSideRender ) {
	'use strict';
	var el = element.createElement, __ = i18n.__;
	blocks.registerBlockType( 'shopglut/product-search', {
		apiVersion: 3,
		title: __( 'ShopGlut Product Search', 'shopglut' ),
		icon: 'search',
		category: 'widgets',
		attributes: { placeholder: { type: 'string', default: '' }, layout: { type: 'string', default: '' } },
		edit: function ( props ) {
			return el( 'div', editor.useBlockProps(),
				el( editor.InspectorControls, null,
					el( components.PanelBody, { title: __( 'Search box', 'shopglut' ) },
						el( components.TextControl, { label: __( 'Placeholder', 'shopglut' ), value: props.attributes.placeholder, onChange: function ( v ) { props.setAttributes( { placeholder: v } ); } } ),
						el( components.SelectControl, { label: __( 'Layout', 'shopglut' ), value: props.attributes.layout, options: [ { value: '', label: __( 'As in settings', 'shopglut' ) }, { value: 'bar', label: __( 'Search bar', 'shopglut' ) }, { value: 'icon', label: __( 'Icon only', 'shopglut' ) } ], onChange: function ( v ) { props.setAttributes( { layout: v } ); } } )
					)
				),
				el( components.Disabled, null, el( ServerSideRender, { block: 'shopglut/product-search', attributes: props.attributes } ) )
			);
		},
		save: function () { return null; }
	} );
}( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n, window.wp.serverSideRender ) );
