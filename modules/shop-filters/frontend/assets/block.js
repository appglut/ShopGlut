( function ( blocks, element, i18n ) {
	blocks.registerBlockType( 'shopglut/shop-filters', {
		title: i18n.__( 'ShopGlut: Shop filters', 'shopglut' ),
		icon: 'filter',
		category: 'widgets',
		edit: function () {
			return element.createElement( 'p', null, i18n.__( 'The shop filter panel shows here on the store.', 'shopglut' ) );
		},
		save: function () {
			return null;
		},
	} );
}( window.wp.blocks, window.wp.element, window.wp.i18n ) );
