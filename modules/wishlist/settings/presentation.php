<?php
/**
 * What a store theme or a page template may change about the Wishlist (see ShopGlut_Presentation).
 *
 * This list is also the allow-list: values that are not described here are never saved or used.
 * "store" is the value of the module settings, shown as "inherited" in the Modules panel.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'shopglut_wishlist_presentation' ) ) {
	/**
	 * Areas and page types.
	 *
	 * @return array
	 */
	function shopglut_wishlist_presentation() {
		$saved = get_option( ShopGlut_Panels::module_option( 'wishlist' ) );
		$saved = is_array( $saved ) ? $saved : array();
		$opt   = static function ( $key, $default ) use ( $saved ) {
			if ( isset( $GLOBALS['shopglut_wishlist'] ) ) {
				return (string) $GLOBALS['shopglut_wishlist']->opt( $key, $default );
			}
			return ( isset( $saved[ $key ] ) && '' !== $saved[ $key ] ) ? (string) $saved[ $key ] : (string) $default;
		};
		$on    = static function ( $key, $default ) use ( $saved ) {
			if ( isset( $GLOBALS['shopglut_wishlist'] ) ) {
				return $GLOBALS['shopglut_wishlist']->on( $key, $default ) ? 'on' : 'off';
			}
			$value = array_key_exists( $key, $saved ) ? (bool) $saved[ $key ] : $default;
			return $value ? 'on' : 'off';
		};

		$list_positions    = array(
			'after-cart'  => __( 'After Add to Cart', 'shopglut' ),
			'before-cart' => __( 'Before Add to Cart', 'shopglut' ),
			'on-image'    => __( 'On the product image', 'shopglut' ),
			'shortcode'   => __( 'Only where I put the shortcode', 'shopglut' ),
		);
		$product_positions = array(
			'after-cart'         => __( 'After Add to Cart', 'shopglut' ),
			'before-cart'        => __( 'Before Add to Cart', 'shopglut' ),
			'before-title'       => __( 'Above the title', 'shopglut' ),
			'after-title'        => __( 'After the title', 'shopglut' ),
			'after-price'        => __( 'After the price', 'shopglut' ),
			'after-excerpt'      => __( 'After the short description', 'shopglut' ),
			'after-product-meta' => __( 'After the product meta', 'shopglut' ),
			'on-image'           => __( 'On the product image', 'shopglut' ),
			'shortcode'          => __( 'Only where I put the shortcode', 'shopglut' ),
		);
		$styles            = array(
			'button-with-icon' => __( 'Text and icon', 'shopglut' ),
			'only-button'      => __( 'Text only', 'shopglut' ),
			'only-icon'        => __( 'Icon only', 'shopglut' ),
		);

		$state = static function ( $store ) {
			return array(
				'type'  => 'state',
				'label' => __( 'Show', 'shopglut' ),
				'store' => $store,
			);
		};

		// The fields of a button, with the store settings of a context (product, shop or archive).
		$button = static function ( $context, $positions ) use ( $opt, $on, $state, $styles ) {
			$colors = array(
				'product' => array( 'wishlist-product-button-color', 'wishlist-product-button-font-color', 'wishlist-product-icon-color' ),
				'shop'    => array( 'wishlist-shop-button-color', 'wishlist-shop-button-text-color', 'wishlist-shop-icon-color' ),
				'archive' => array( 'wishlist-archive-button-color', 'wishlist-archive-button-text-color', 'wishlist-archive-icon-color' ),
			);
			$p      = 'wishlist-' . $context . '-';
			return array(
				'state'         => $state( $on( 'wishlist-enable-' . $context . '-page', true ) ),
				'position'      => array(
					'type'    => 'select',
					'label'   => __( 'Position', 'shopglut' ),
					'options' => $positions,
					'store'   => $opt( $p . 'position', 'after-cart' ),
				),
				'style'         => array(
					'type'    => 'select',
					'label'   => __( 'Style', 'shopglut' ),
					'options' => $styles,
					'store'   => $opt( $p . 'option', 'button-with-icon' ),
				),
				'button_text'   => array(
					'type'  => 'text',
					'label' => __( 'Button text', 'shopglut' ),
					'store' => $opt( $p . 'button-text', __( 'Add to wishlist', 'shopglut' ) ),
				),
				'added_text'    => array(
					'type'  => 'text',
					'label' => __( 'Text after adding', 'shopglut' ),
					'store' => $opt( $p . 'button-text-after-added', __( 'In your wishlist', 'shopglut' ) ),
				),
				'icon_position' => array(
					'type'    => 'select',
					'label'   => __( 'Icon side', 'shopglut' ),
					'options' => array(
						'text-left'  => __( 'Before the text', 'shopglut' ),
						'text-right' => __( 'After the text', 'shopglut' ),
					),
					'store'   => $opt( $p . 'icon-position', 'text-left' ),
				),
				'bg_color'      => array(
					'type'  => 'color',
					'label' => __( 'Background color', 'shopglut' ),
					'store' => $opt( $colors[ $context ][0], '#ffffff' ),
				),
				'text_color'    => array(
					'type'  => 'color',
					'label' => __( 'Text color', 'shopglut' ),
					'store' => $opt( $colors[ $context ][1], '#1f2937' ),
				),
				'icon_color'    => array(
					'type'  => 'color',
					'label' => __( 'Icon color', 'shopglut' ),
					'store' => $opt( $colors[ $context ][2], '#e11d48' ),
				),
			);
		};

		$product               = $button( 'product', $product_positions );
		$product['show_count'] = array(
			'type'    => 'select',
			'label'   => __( 'How many people saved it', 'shopglut' ),
			'options' => array(
				'yes' => __( 'Show', 'shopglut' ),
				'no'  => __( 'Hide', 'shopglut' ),
			),
			'store'   => 'on' === $on( 'wishlist-show-product-count', false ) ? 'yes' : 'no',
		);

		$shop_cards    = $button( 'shop', $list_positions );
		$archive_cards = $button( 'archive', $list_positions );
		// ShopGlut card designs keep the heart on the image until a position is chosen.
		$shop_cards['position']['store_by_owner']    = array( 'shop-archive' => 'on-image' );
		$archive_cards['position']['store_by_owner'] = array( 'shop-archive' => 'on-image' );

		return array(
			'areas'      => array(
				'product'        => array(
					'title'  => __( 'Product page button', 'shopglut' ),
					'desc'   => __( 'The button of the main product.', 'shopglut' ),
					'owners' => array( 'product-page' ),
					'fields' => $product,
				),
				'card_shop'      => array(
					'title'  => __( 'Shop and search cards', 'shopglut' ),
					'desc'   => __( 'Product cards on the shop page and in product search. ShopGlut card designs keep the heart on the image unless you choose a position.', 'shopglut' ),
					'owners' => array( 'shop-archive' ),
					'fields' => $shop_cards,
				),
				'card_archive'   => array(
					'title'  => __( 'Category, tag and attribute cards', 'shopglut' ),
					'desc'   => __( 'Product cards on category, tag and attribute pages.', 'shopglut' ),
					'owners' => array( 'shop-archive' ),
					'fields' => $archive_cards,
				),
				'card_related'   => array(
					'title'    => __( 'Related products, upsells, cross-sells', 'shopglut' ),
					'desc'     => __( 'Cards on product and cart pages. Starts from the shop cards.', 'shopglut' ),
					'owners'   => array( 'product-page', 'cart-page' ),
					'fallback' => 'card_shop',
					'fields'   => $shop_cards,
				),
				'card_embedded'  => array(
					'title'    => __( 'Product cards on other pages', 'shopglut' ),
					'desc'     => __( 'Product blocks and shortcodes on your home page and other pages. Starts from the shop cards.', 'shopglut' ),
					'owners'   => array(),
					'fallback' => 'card_shop',
					'fields'   => $shop_cards,
				),
				'cart_save'      => array(
					'title'  => __( '"Save for later" in the cart', 'shopglut' ),
					'desc'   => __( 'A link under each cart item. It needs a cart page that uses WooCommerce’s classic cart.', 'shopglut' ),
					'owners' => array(),
					'fields' => array( 'state' => $state( $on( 'wishlist-save-for-later', false ) ) ),
				),
				'account_tab'    => array(
					'title'  => __( 'My Account tab', 'shopglut' ),
					'desc'   => __( 'The Wishlist tab in My Account.', 'shopglut' ),
					'owners' => array(),
					'fields' => array( 'state' => $state( $on( 'wishlist-page-account-page', true ) ) ),
				),
				'header_counter' => array(
					'title'  => __( 'Header menu counter', 'shopglut' ),
					'desc'   => __( 'The wishlist link added to the main menu. Shortcodes and blocks you placed stay.', 'shopglut' ),
					'owners' => array(),
					'fields' => array( 'state' => $state( $on( 'wishlist-enable-menu-btn', true ) ) ),
				),
				'floating'       => array(
					'title'  => __( 'Floating button', 'shopglut' ),
					'desc'   => __( 'A round wishlist button in the corner of every page.', 'shopglut' ),
					'owners' => array(),
					'fields' => array(
						'state'    => $state( $on( 'wishlist-floating-button', false ) ),
						'position' => array(
							'type'    => 'select',
							'label'   => __( 'Corner', 'shopglut' ),
							'options' => array(
								'right' => __( 'Bottom right', 'shopglut' ),
								'left'  => __( 'Bottom left', 'shopglut' ),
							),
							'store'   => $opt( 'wishlist-floating-position', 'right' ),
						),
					),
				),
			),
			'page_types' => array(
				'product'    => array( 'product', 'card_related' ),
				'shop'       => array( 'card_shop', 'card_archive' ),
				'cart'       => array( 'card_related', 'cart_save' ),
				'my-account' => array( 'account_tab' ),
			),
		);
	}
}
