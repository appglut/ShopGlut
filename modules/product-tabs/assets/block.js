/* Block "ShopGlut product tabs": one saved tab, or the tabs of the current product. */
( function ( wp, data ) {
	var el = wp.element.createElement;
	var options = [ { value: 0, label: wp.i18n.__( 'All tabs of the current product', 'shopglut' ) } ].concat( data.tabs || [] );
	wp.blocks.registerBlockType( 'shopglut/product-tab', {
		apiVersion: 2,
		title: wp.i18n.__( 'ShopGlut product tabs', 'shopglut' ),
		icon: 'index-card',
		category: 'widgets',
		attributes: { tab: { type: 'integer', default: 0 } },
		edit: function ( props ) {
			var current = options.filter( function ( o ) {
				return parseInt( o.value, 10 ) === props.attributes.tab;
			} )[ 0 ];
			return el(
				'div',
				wp.blockEditor.useBlockProps(),
				el(
					wp.blockEditor.InspectorControls,
					null,
					el( wp.components.PanelBody, { title: wp.i18n.__( 'Tab', 'shopglut' ) }, el( wp.components.SelectControl, {
						label: wp.i18n.__( 'Show', 'shopglut' ),
						value: props.attributes.tab,
						options: options,
						onChange: function ( value ) {
							props.setAttributes( { tab: parseInt( value, 10 ) || 0 } );
						}
					} ) )
				),
				el( 'p', null, wp.i18n.__( 'Product tab:', 'shopglut' ) + ' ' + ( current ? current.label : '' ) )
			);
		},
		save: function () {
			return null;
		}
	} );
}( window.wp, window.sgTabsBlock || {} ) );
