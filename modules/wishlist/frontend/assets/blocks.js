/**
 * ShopGlut Wishlist blocks (editor). Server-rendered: the editor shows a live preview.
 */
( function ( wp ) {
	'use strict';
	if ( ! wp || ! wp.blocks ) {
		return;
	}
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var SSR = wp.serverSideRender;
	var be = wp.blockEditor;
	var c = wp.components;

	function heart() {
		return el( 'svg', { viewBox: '0 0 24 24', width: 24, height: 24 }, el( 'path', { d: 'M12 21s-7.5-4.6-9.3-9.2C1.4 8.5 3.6 5 7 5c2 0 3.5 1.1 5 3 1.5-1.9 3-3 5-3 3.4 0 5.6 3.5 4.3 6.8C19.5 16.4 12 21 12 21z', fill: 'none', stroke: 'currentColor', strokeWidth: 2 } ) );
	}

	function preview( name, attrs ) {
		return el( 'div', be.useBlockProps(), el( SSR, { block: name, attributes: attrs } ) );
	}

	wp.blocks.registerBlockType( 'shopglut/wishlist', {
		apiVersion: 2,
		title: __( 'Wishlist', 'shopglut' ),
		description: __( 'The customer\'s wishlist (table or grid), with sharing and bulk actions.', 'shopglut' ),
		icon: heart,
		category: 'woocommerce',
		supports: { html: false, align: [ 'wide', 'full' ] },
		edit: function () {
			return preview( 'shopglut/wishlist', {} );
		},
		save: function () {
			return null;
		}
	} );

	wp.blocks.registerBlockType( 'shopglut/wishlist-counter', {
		apiVersion: 2,
		title: __( 'Wishlist Counter', 'shopglut' ),
		description: __( 'A heart with the number of saved products, linking to the wishlist.', 'shopglut' ),
		icon: heart,
		category: 'woocommerce',
		supports: { html: false },
		edit: function () {
			return preview( 'shopglut/wishlist-counter', {} );
		},
		save: function () {
			return null;
		}
	} );

	wp.blocks.registerBlockType( 'shopglut/wishlist-button', {
		apiVersion: 2,
		title: __( 'Add to Wishlist Button', 'shopglut' ),
		description: __( 'The button of the current product, or of a product you choose by ID.', 'shopglut' ),
		icon: heart,
		category: 'woocommerce',
		usesContext: [ 'postId' ],
		attributes: { productId: { type: 'number', default: 0 } },
		supports: { html: false },
		edit: function ( props ) {
			return el(
				wp.element.Fragment,
				null,
				el( be.InspectorControls, null, el( c.PanelBody, { title: __( 'Product', 'shopglut' ) },
					el( c.TextControl, {
						label: __( 'Product ID (empty: the current product)', 'shopglut' ),
						type: 'number',
						value: props.attributes.productId || '',
						onChange: function ( v ) {
							props.setAttributes( { productId: parseInt( v, 10 ) || 0 } );
						}
					} )
				) ),
				props.attributes.productId ? preview( 'shopglut/wishlist-button', props.attributes ) : el( 'div', be.useBlockProps( { className: 'shopglut-wl-block-placeholder' } ), el( 'button', { type: 'button', className: 'shopglut-wl-btn', disabled: true }, heart(), ' ', __( 'Add to wishlist', 'shopglut' ) ) )
			);
		},
		save: function () {
			return null;
		}
	} );

	wp.blocks.registerBlockType( 'shopglut/popular-wishlist', {
		apiVersion: 2,
		title: __( 'Most Wishlisted Products', 'shopglut' ),
		description: __( 'Products saved in the most wishlists.', 'shopglut' ),
		icon: heart,
		category: 'woocommerce',
		attributes: { limit: { type: 'number', default: 4 }, columns: { type: 'number', default: 4 } },
		supports: { html: false, align: [ 'wide', 'full' ] },
		edit: function ( props ) {
			return el(
				wp.element.Fragment,
				null,
				el( be.InspectorControls, null, el( c.PanelBody, { title: __( 'Settings', 'shopglut' ) },
					el( c.RangeControl, { label: __( 'Products', 'shopglut' ), min: 1, max: 24, value: props.attributes.limit, onChange: function ( v ) { props.setAttributes( { limit: v } ); } } ),
					el( c.RangeControl, { label: __( 'Columns', 'shopglut' ), min: 1, max: 6, value: props.attributes.columns, onChange: function ( v ) { props.setAttributes( { columns: v } ); } } )
				) ),
				preview( 'shopglut/popular-wishlist', props.attributes )
			);
		},
		save: function () {
			return null;
		}
	} );
}( window.wp ) );
