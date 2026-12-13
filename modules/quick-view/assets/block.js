( function ( blocks, element, editor, components, i18n, ServerSideRender ) {
	'use strict';
	var el = element.createElement, __ = i18n.__;
	blocks.registerBlockType( 'shopglut/quick-view-button', {
		apiVersion: 3,
		title: __( 'ShopGlut Quick View button', 'shopglut' ),
		icon: 'visibility',
		category: 'widgets',
		attributes: { id: { type: 'number', default: 0 }, label: { type: 'string', default: '' } },
		edit: function ( props ) {
			return el( 'div', editor.useBlockProps(),
				el( editor.InspectorControls, null,
					el( components.PanelBody, { title: __( 'Button', 'shopglut' ) },
						el( components.TextControl, { label: __( 'Product ID', 'shopglut' ), type: 'number', value: props.attributes.id || '', onChange: function ( v ) { props.setAttributes( { id: parseInt( v, 10 ) || 0 } ); } } ),
						el( components.TextControl, { label: __( 'Text', 'shopglut' ), value: props.attributes.label, onChange: function ( v ) { props.setAttributes( { label: v } ); } } )
					)
				),
				el( components.Disabled, null, el( ServerSideRender, { block: 'shopglut/quick-view-button', attributes: props.attributes } ) )
			);
		},
		save: function () { return null; }
	} );
}( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n, window.wp.serverSideRender ) );
