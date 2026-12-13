<?php
/**
 * Product Badges: shapes, ready-made designs, editor fields, module settings.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Badge_Options class.
 */
class ShopGlut_Badge_Options {

	public static function shapes() {
		return array(
			''         => __( 'As styled', 'shopglut' ),
			'square'   => __( 'Square corners', 'shopglut' ),
			'rounded'  => __( 'Rounded', 'shopglut' ),
			'pill'     => __( 'Pill', 'shopglut' ),
			'circle'   => __( 'Circle', 'shopglut' ),
			'diamond'  => __( 'Diamond', 'shopglut' ),
			'star'     => __( 'Star', 'shopglut' ),
			'burst'    => __( 'Star burst', 'shopglut' ),
			'hexagon'  => __( 'Hexagon', 'shopglut' ),
			'ticket'   => __( 'Ticket', 'shopglut' ),
			'bookmark' => __( 'Bookmark', 'shopglut' ),
			'ribbon'   => __( 'Ribbon end', 'shopglut' ),
			'tag'      => __( 'Price tag', 'shopglut' ),
			'slant'    => __( 'Slanted', 'shopglut' ),
			'bubble'   => __( 'Speech bubble', 'shopglut' ),
			'outline'  => __( 'Outline', 'shopglut' ),
			'corner'   => __( 'Corner ribbon', 'shopglut' ),
		);
	}


	/**
	 * Ready-made picture badges: id => name. The pictures are SVG files in images/pictures/.
	 *
	 * @return array
	 */
	public static function pictures() {
		$list = array(
			'sale-1' => 'Sale (red starburst)',
			'sale-2' => 'Sale (blue sharp burst)',
			'sale-3' => 'Sale (green ring circle)',
			'hot-1' => 'Hot (purple dotted circle)',
			'hot-2' => 'Hot (orange label)',
			'hot-3' => 'Hot (charcoal pill)',
			'new-1' => 'New (red shield)',
			'new-2' => 'New (blue hexagon)',
			'new-3' => 'New (green octagon)',
			'best-seller-1' => 'Best seller (purple diamond)',
			'best-seller-2' => 'Best seller (orange price tag)',
			'best-seller-3' => 'Best seller (charcoal banner)',
			'top-rated-1' => 'Top rated (red ticket)',
			'top-rated-2' => 'Top rated (blue speech bubble)',
			'top-rated-3' => 'Top rated (green five-point star)',
			'trending-1' => 'Trending (purple six-point star)',
			'trending-2' => 'Trending (orange arrow tag)',
			'trending-3' => 'Trending (charcoal folded card)',
			'limited-1' => 'Limited (red arch)',
			'limited-2' => 'Limited (blue scalloped)',
			'limited-3' => 'Limited (green heart)',
			'sold-out-1' => 'Sold out (purple oval)',
			'sold-out-2' => 'Sold out (orange slant)',
			'sold-out-3' => 'Sold out (charcoal double ring)',
			'coming-soon-1' => 'Coming soon (blue starburst)',
			'coming-soon-2' => 'Coming soon (green sharp burst)',
			'coming-soon-3' => 'Coming soon (purple ring circle)',
			'pre-order-1' => 'Pre-order (orange dotted circle)',
			'pre-order-2' => 'Pre-order (charcoal label)',
			'pre-order-3' => 'Pre-order (red pill)',
			'free-shipping-1' => 'Free shipping (blue shield)',
			'free-shipping-2' => 'Free shipping (green hexagon)',
			'free-shipping-3' => 'Free shipping (purple octagon)',
			'bogo-1' => 'Buy 1 get 1 (orange diamond)',
			'bogo-2' => 'Buy 1 get 1 (charcoal price tag)',
			'bogo-3' => 'Buy 1 get 1 (red banner)',
			'clearance-1' => 'Clearance (blue ticket)',
			'clearance-2' => 'Clearance (green speech bubble)',
			'clearance-3' => 'Clearance (purple five-point star)',
			'flash-sale-1' => 'Flash sale (orange six-point star)',
			'flash-sale-2' => 'Flash sale (charcoal arrow tag)',
			'flash-sale-3' => 'Flash sale (red folded card)',
			'special-offer-1' => 'Special offer (blue arch)',
			'special-offer-2' => 'Special offer (green scalloped)',
			'special-offer-3' => 'Special offer (purple heart)',
			'exclusive-1' => 'Exclusive (orange oval)',
			'exclusive-2' => 'Exclusive (charcoal slant)',
			'exclusive-3' => 'Exclusive (red double ring)',
			'warranty-1' => 'Warranty (green starburst)',
			'warranty-2' => 'Warranty (purple sharp burst)',
			'warranty-3' => 'Warranty (orange ring circle)',
			'eco-1' => 'Eco friendly (charcoal dotted circle)',
			'eco-2' => 'Eco friendly (red label)',
			'eco-3' => 'Eco friendly (blue pill)',
			'organic-1' => 'Organic (green shield)',
			'organic-2' => 'Organic (purple hexagon)',
			'organic-3' => 'Organic (orange octagon)',
			'gift-1' => 'Gift idea (charcoal diamond)',
			'gift-2' => 'Gift idea (red price tag)',
			'gift-3' => 'Gift idea (blue banner)',
			'10-off-1' => '10% off (green ticket)',
			'10-off-2' => '10% off (purple speech bubble)',
			'10-off-3' => '10% off (orange five-point star)',
			'20-off-1' => '20% off (charcoal six-point star)',
			'20-off-2' => '20% off (red arrow tag)',
			'20-off-3' => '20% off (blue folded card)',
			'30-off-1' => '30% off (green arch)',
			'30-off-2' => '30% off (purple scalloped)',
			'30-off-3' => '30% off (orange heart)',
			'40-off-1' => '40% off (charcoal oval)',
			'40-off-2' => '40% off (red slant)',
			'40-off-3' => '40% off (blue double ring)',
			'50-off-1' => '50% off (purple starburst)',
			'50-off-2' => '50% off (orange sharp burst)',
			'50-off-3' => '50% off (charcoal ring circle)',
			'60-off-1' => '60% off (red dotted circle)',
			'60-off-2' => '60% off (blue label)',
			'60-off-3' => '60% off (green pill)',
			'70-off-1' => '70% off (purple shield)',
			'70-off-2' => '70% off (orange hexagon)',
			'70-off-3' => '70% off (charcoal octagon)',
			'hot-deal-1' => 'Hot deal (red diamond)',
			'hot-deal-2' => 'Hot deal (blue price tag)',
			'hot-deal-3' => 'Hot deal (green banner)',
			'big-sale-1' => 'Big sale (purple ticket)',
			'big-sale-2' => 'Big sale (orange speech bubble)',
			'big-sale-3' => 'Big sale (charcoal five-point star)',
			'staff-pick-1' => 'Staff pick (red six-point star)',
			'staff-pick-2' => 'Staff pick (blue arrow tag)',
			'staff-pick-3' => 'Staff pick (green folded card)',
			'fan-favorite-1' => 'Fan favorite (purple arch)',
			'fan-favorite-2' => 'Fan favorite (orange scalloped)',
			'fan-favorite-3' => 'Fan favorite (charcoal heart)',
			'handmade-1' => 'Handmade (red oval)',
			'handmade-2' => 'Handmade (blue slant)',
			'handmade-3' => 'Handmade (green double ring)',
			'vegan-1' => 'Vegan (orange starburst)',
			'vegan-2' => 'Vegan (charcoal sharp burst)',
			'vegan-3' => 'Vegan (red ring circle)',
			'gluten-free-1' => 'Gluten free (blue dotted circle)',
			'gluten-free-2' => 'Gluten free (green label)',
			'gluten-free-3' => 'Gluten free (purple pill)',
			'fast-delivery-1' => 'Fast delivery (orange shield)',
			'fast-delivery-2' => 'Fast delivery (charcoal hexagon)',
			'fast-delivery-3' => 'Fast delivery (red octagon)',
			'free-returns-1' => 'Free returns (blue diamond)',
			'free-returns-2' => 'Free returns (green price tag)',
			'free-returns-3' => 'Free returns (purple banner)',
			'cashback-1' => 'Cashback (orange ticket)',
			'cashback-2' => 'Cashback (charcoal speech bubble)',
			'cashback-3' => 'Cashback (red five-point star)',
			'in-stock-1' => 'In stock (blue six-point star)',
			'in-stock-2' => 'In stock (green arrow tag)',
			'in-stock-3' => 'In stock (purple folded card)',
			'back-in-stock-1' => 'Back in stock (orange arch)',
			'back-in-stock-2' => 'Back in stock (charcoal scalloped)',
			'back-in-stock-3' => 'Back in stock (red heart)',
			'last-one-1' => 'Only 1 left (blue oval)',
			'last-one-2' => 'Only 1 left (green slant)',
			'last-one-3' => 'Only 1 left (purple double ring)',
			'last-chance-1' => 'Last chance (charcoal starburst)',
			'last-chance-2' => 'Last chance (red sharp burst)',
			'last-chance-3' => 'Last chance (blue ring circle)',
			'deal-of-day-1' => 'Deal of the day (green dotted circle)',
			'deal-of-day-2' => 'Deal of the day (purple label)',
			'deal-of-day-3' => 'Deal of the day (orange pill)',
			'popular-1' => 'Popular (charcoal shield)',
			'popular-2' => 'Popular (red hexagon)',
			'popular-3' => 'Popular (blue octagon)',
			'premium-1' => 'Premium (green diamond)',
			'premium-2' => 'Premium (purple price tag)',
			'premium-3' => 'Premium (orange banner)',
			'bundle-1' => 'Bundle (charcoal ticket)',
			'bundle-2' => 'Bundle (red speech bubble)',
			'bundle-3' => 'Bundle (blue five-point star)',
			'save-more-1' => 'Save more (green six-point star)',
			'save-more-2' => 'Save more (purple arrow tag)',
			'save-more-3' => 'Save more (orange folded card)',
			'just-in-1' => 'Just in (charcoal arch)',
			'just-in-2' => 'Just in (red scalloped)',
			'just-in-3' => 'Just in (blue heart)',
			'restocked-1' => 'Restocked (green oval)',
			'restocked-2' => 'Restocked (purple slant)',
			'restocked-3' => 'Restocked (orange double ring)',
		);
		/** More pictures (ShopGlut Pro): id => name, or id => array( name, url ). */
		return apply_filters( 'shopglut_badge_pictures', $list );
	}

	/** Address of a ready-made picture. */
	public static function picture_url( $id ) {
		$id = sanitize_file_name( (string) $id );
		if ( '' === $id || ! isset( self::pictures()[ $id ] ) ) {
			return '';
		}
		$url = SHOPGLUT_URL . 'modules/product-badges/images/pictures/' . $id . '.svg?v=3';
		/** Address of a picture; Pro pictures come from the Pro plugin. */
		return (string) apply_filters( 'shopglut_badge_picture_url', $url, $id );
	}

	/** Small icons that can sit before the badge text: id => array( name, SVG paths ). */
	public static function icons() {
		$i = array(
			'star'    => array( __( 'Star', 'shopglut' ), '<path d="M12 2l3 6.9 7.5.7-5.7 5 1.7 7.4L12 18l-6.5 4 1.7-7.4-5.7-5 7.5-.7z"/>' ),
			'heart'   => array( __( 'Heart', 'shopglut' ), '<path d="M12 21s-8-5.2-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 5.8-8 11-8 11z"/>' ),
			'fire'    => array( __( 'Fire', 'shopglut' ), '<path d="M12 2s5 4.5 5 9.5a5 5 0 0 1-10 0c0-1.7.8-3 1.8-4 .2 1.5 1 2.3 1.9 2.5C10 7 12 2 12 2zm0 20a4 4 0 0 1-4-4c0-2 2-3 4-6 2 3 4 4 4 6a4 4 0 0 1-4 4z"/>' ),
			'bolt'    => array( __( 'Lightning', 'shopglut' ), '<path d="M13 2 4 14h6l-1 8 9-12h-6z"/>' ),
			'truck'   => array( __( 'Truck', 'shopglut' ), '<path d="M2 6h12v9H2zM14 9h4l3 3v3h-7zM6 20a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm11 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/>' ),
			'gift'    => array( __( 'Gift', 'shopglut' ), '<path d="M3 8h18v4H3zM5 12h14v9H5zM12 8v13M12 8S10 3 7.5 4.5 8 8 12 8zm0 0s2-5 4.5-3.5S16 8 12 8z"/>' ),
			'tag'     => array( __( 'Price tag', 'shopglut' ), '<path d="M3 3h9l9 9-9 9-9-9zm4 3a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3z"/>' ),
			'check'   => array( __( 'Check mark', 'shopglut' ), '<path d="M4 12.5l5 5L20 6.5" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>' ),
			'clock'   => array( __( 'Clock', 'shopglut' ), '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 5h-2v6l5 3 1-1.7-4-2.3z"/>' ),
			'leaf'    => array( __( 'Leaf', 'shopglut' ), '<path d="M20 3C9 3 4 9 4 15c0 1.5.4 2.8 1 4 1-4 4-8 9-10-4 3-6 7-6.5 11.5C17 21 20 14 20 3z"/>' ),
			'shield'  => array( __( 'Shield', 'shopglut' ), '<path d="M12 2l8 3v6c0 5-3.5 9-8 11-4.5-2-8-6-8-11V5z"/>' ),
			'crown'   => array( __( 'Crown', 'shopglut' ), '<path d="M3 7l5 4 4-7 4 7 5-4-2 12H5z"/>' ),
			'thumbs'  => array( __( 'Thumbs up', 'shopglut' ), '<path d="M2 10h4v11H2zM8 21V10l4-8c1.7 0 3 1.3 3 3v4h5a2 2 0 0 1 2 2.3l-1.4 7A2 2 0 0 1 18.6 21z"/>' ),
			'percent' => array( __( 'Percent', 'shopglut' ), '<path d="M19 5L5 19" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><circle cx="7" cy="7" r="3"/><circle cx="17" cy="17" r="3"/>' ),
		);
		return $i;
	}

	/** The markup of an icon (the SVG comes only from the list above). */
	public static function icon_svg( $id ) {
		$icons = self::icons();
		return isset( $icons[ $id ] ) ? '<svg class="sgb-icon" viewBox="0 0 24 24" width="1.1em" height="1.1em" fill="currentColor" aria-hidden="true">' . $icons[ $id ][1] . '</svg>' : '';
	}

	public static function image_positions() {
		return array(
			'top-left'      => __( 'Top left', 'shopglut' ),
			'top-center'    => __( 'Top center', 'shopglut' ),
			'top-right'     => __( 'Top right', 'shopglut' ),
			'middle-left'   => __( 'Middle left', 'shopglut' ),
			'middle-center' => __( 'Middle center', 'shopglut' ),
			'middle-right'  => __( 'Middle right', 'shopglut' ),
			'bottom-left'   => __( 'Bottom left', 'shopglut' ),
			'bottom-center' => __( 'Bottom center', 'shopglut' ),
			'bottom-right'  => __( 'Bottom right', 'shopglut' ),
			'top-bar'       => __( 'Bar across the top', 'shopglut' ),
			'bottom-bar'    => __( 'Bar across the bottom', 'shopglut' ),
			'left-edge'     => __( 'Left edge, turned', 'shopglut' ),
			'right-edge'    => __( 'Right edge, turned', 'shopglut' ),
		);
	}

	public static function areas() {
		$areas = array(
			'product_image'        => __( 'On the product image', 'shopglut' ),
			'before_product_title' => __( 'Before the title', 'shopglut' ),
			'after_price'          => __( 'After the price', 'shopglut' ),
			'after_cart'           => __( 'After the add to cart button', 'shopglut' ),
			'after_meta'           => __( 'After the product details (single page)', 'shopglut' ),
			'before_price'         => __( 'Before the price', 'shopglut' ),
			'before_cart'          => __( 'Before the add to cart button', 'shopglut' ),
			'before_tabs'          => __( 'Before the product tabs (single page)', 'shopglut' ),
			'after_tabs'           => __( 'After the product tabs (single page)', 'shopglut' ),
			'before_related'       => __( 'Before related products (single page)', 'shopglut' ),
		);
		/** More places (ShopGlut Pro: inside the title). */
		return apply_filters( 'shopglut_badge_areas', $areas );
	}

	/**
	 * Ready-made designs: id => array( name, words, text color, color, second color, shape ).
	 *
	 * @return array
	 */
	public static function designs() {
		$out    = array();
		$colors = array(
			'red'    => array( __( 'red', 'shopglut' ), '#dc2626', '#991b1b' ),
			'green'  => array( __( 'green', 'shopglut' ), '#16a34a', '#166534' ),
			'blue'   => array( __( 'blue', 'shopglut' ), '#2563eb', '#1e3a8a' ),
			'black'  => array( __( 'black', 'shopglut' ), '#111827', '#374151' ),
			'orange' => array( __( 'orange', 'shopglut' ), '#ea580c', '#9a3412' ),
			'purple' => array( __( 'purple', 'shopglut' ), '#7c3aed', '#4c1d95' ),
		);
		$kinds  = array(
			'sale'     => array( __( 'Sale', 'shopglut' ), 'burst', 'red' ),
			'off'      => array( __( '-{percent}%', 'shopglut' ), 'circle', 'red' ),
			'save'     => array( __( 'Save {amount}', 'shopglut' ), 'tag', 'orange' ),
			'new'      => array( __( 'New', 'shopglut' ), 'pill', 'green' ),
			'hot'      => array( __( 'Hot', 'shopglut' ), 'slant', 'orange' ),
			'best'     => array( __( 'Best seller', 'shopglut' ), 'ribbon', 'purple' ),
			'featured' => array( __( 'Featured', 'shopglut' ), 'rounded', 'blue' ),
			'limited'  => array( __( 'Limited', 'shopglut' ), 'ticket', 'black' ),
			'low'      => array( __( 'Only {stock} left', 'shopglut' ), 'rounded', 'orange' ),
			'soldout'  => array( __( 'Sold out', 'shopglut' ), 'square', 'black' ),
			'soon'     => array( __( 'Coming soon', 'shopglut' ), 'pill', 'blue' ),
			'preorder' => array( __( 'Pre-order', 'shopglut' ), 'bubble', 'purple' ),
			'shipping' => array( __( 'Free shipping', 'shopglut' ), 'pill', 'blue' ),
			'returns'  => array( __( 'Free returns', 'shopglut' ), 'outline', 'blue' ),
			'warranty' => array( __( 'Warranty', 'shopglut' ), 'hexagon', 'black' ),
			'eco'      => array( __( 'Eco friendly', 'shopglut' ), 'bookmark', 'green' ),
			'organic'  => array( __( 'Organic', 'shopglut' ), 'circle', 'green' ),
			'bogo'     => array( __( 'Buy 1 get 1', 'shopglut' ), 'burst', 'purple' ),
		);
		foreach ( $kinds as $kind => $info ) {
			// Each kind in its own color, plus a black version.
			foreach ( array_unique( array( $info[2], 'black' ) ) as $color ) {
				$c                          = $colors[ $color ];
				$out[ $kind . '-' . $color ] = array( $info[0] . ' (' . $c[0] . ')', $info[0], '#ffffff', $c[1], $c[2], $info[1] );
			}
		}
		/** More designs (ShopGlut Pro). */
		return apply_filters( 'shopglut_badge_designs', $out );
	}

	private static function f( $id, $type, $title, $default = '', $extra = array() ) {
		return array( 'id' => $id, 'type' => $type, 'title' => $title, 'default' => $default ) + $extra;
	}

	/** Fields every badge type tab has. */
	public static function type_fields( $type ) {
		$p       = $type . '_x_';
		$designs = array( '' => __( 'My own style', 'shopglut' ) ) + wp_list_pluck( self::designs(), 0 );
		return array(
			array( 'type' => 'subheading', 'content' => __( 'Ready-made design and picture', 'shopglut' ) ),
			self::f( $p . 'design', 'select', __( 'Ready-made design (replaces colors and shape)', 'shopglut' ), '', array( 'options' => $designs ) ),
			self::f( $p . 'design_text', 'switcher', __( "Use the design's words", 'shopglut' ), false ),
			self::f( $p . 'picture', 'select', __( 'Ready-made picture (instead of text)', 'shopglut' ), '', array( 'options' => array( '' => __( 'None', 'shopglut' ) ) + array_map( static function ( $v ) { return is_array( $v ) ? $v[0] : $v; }, self::pictures() ) ) ),
			self::f( $p . 'image', 'media', __( 'Or your own picture', 'shopglut' ), '' ),
			self::f( $p . 'image_width', 'number', __( 'Picture width (px)', 'shopglut' ), 80 ),
			self::f( $p . 'icon', 'select', __( 'Icon before the text', 'shopglut' ), '', array( 'options' => array( '' => __( 'None', 'shopglut' ) ) + wp_list_pluck( self::icons(), 0 ) ) ),
			array( 'type' => 'subheading', 'content' => __( 'Shape and place', 'shopglut' ) ),
			self::f( $p . 'shape', 'select', __( 'Shape', 'shopglut' ), '', array( 'options' => self::shapes() ) ),
			self::f( $p . 'width', 'number', __( 'Width (px, empty: automatic)', 'shopglut' ) ),
			self::f( $p . 'height', 'number', __( 'Height (px, empty: automatic)', 'shopglut' ) ),
			self::f( $p . 'rotate', 'number', __( 'Rotation (degrees)', 'shopglut' ) ),
			self::f( $p . 'flip', 'select', __( 'Flip', 'shopglut' ), '', array( 'options' => array( '' => __( 'No', 'shopglut' ), 'h' => __( 'Horizontally', 'shopglut' ), 'v' => __( 'Vertically', 'shopglut' ) ) ) ),
			self::f( $p . 'opacity', 'number', __( 'Opacity (10 to 100)', 'shopglut' ), 100 ),
			self::f( $p . 'move_x', 'number', __( 'Move right (px, negative: left)', 'shopglut' ) ),
			self::f( $p . 'move_y', 'number', __( 'Move down (px, negative: up)', 'shopglut' ) ),
			self::f( $p . 'spacing', 'number', __( 'Letter spacing (px)', 'shopglut' ) ),
			self::f( $p . 'scale', 'number', __( 'Size (percent, 100: as styled)', 'shopglut' ), 100 ),
			self::f( $p . 'scale_single', 'number', __( 'Size on the product page (percent, empty: same)', 'shopglut' ) ),
			self::f( $p . 'margin', 'number', __( 'Outer space (px)', 'shopglut' ) ),
			self::f( $p . 'zindex', 'number', __( 'Layer (z-index, empty: automatic)', 'shopglut' ) ),
			self::f( $p . 'auto_text', 'switcher', __( 'Text color: light or dark by itself, to fit the background', 'shopglut' ), false ),
			self::f( $p . 'hover', 'switcher', __( 'Show only when the mouse is over the picture', 'shopglut' ), false ),
			array( 'type' => 'subheading', 'content' => __( 'Your own HTML and CSS', 'shopglut' ) ),
			self::f( $p . 'html', 'textarea', __( 'HTML instead of the text (variables and shortcodes work)', 'shopglut' ) ),
			self::f( $p . 'css', 'textarea', __( 'CSS of this badge, for example: letter-spacing:2px;', 'shopglut' ) ),
			array( 'type' => 'subheading', 'content' => __( 'Link, tooltip and class', 'shopglut' ) ),
			self::f( $p . 'link', 'text', __( 'Link address ({product_url} is the product)', 'shopglut' ) ),
			self::f( $p . 'link_new', 'switcher', __( 'Open the link in a new tab', 'shopglut' ), false ),
			self::f( $p . 'tooltip', 'text', __( 'Tooltip text', 'shopglut' ) ),
			self::f( $p . 'tooltip_image', 'media', __( 'Picture in the tooltip', 'shopglut' ), '' ),
			self::f( $p . 'tooltip_mode', 'select', __( 'Open the tooltip', 'shopglut' ), 'hover', array( 'options' => array( 'hover' => __( 'When the mouse is over it', 'shopglut' ), 'click' => __( 'When it is clicked', 'shopglut' ) ) ) ),
			self::f( $p . 'tooltip_delay', 'number', __( 'Tooltip delay (milliseconds)', 'shopglut' ), 0 ),
			self::f( $p . 'class', 'text', __( 'Extra CSS class', 'shopglut' ) ),
			array( 'type' => 'subheading', 'content' => __( 'Conditions. Empty rows are ignored.', 'shopglut' ) ),
			self::f( $p . 'match', 'select', __( 'Show the badge when', 'shopglut' ), 'all', array( 'options' => array( 'all' => __( 'all conditions are true (AND)', 'shopglut' ), 'any' => __( 'one condition is true (OR)', 'shopglut' ) ) ) ),
		);
	}

	/** Rows of the condition builder (the rows follow the options above). */
	public static function rule_fields( $type ) {
		$p      = $type . '_x_';
		$fields = array();
		for ( $n = 1; $n <= ShopGlut_Product_Badges::RULES; $n++ ) {
			/* translators: %d: condition number */
			$fields[] = self::f( $p . "r{$n}_what", 'select', sprintf( __( 'Condition %d', 'shopglut' ), $n ), '', array( 'options' => ShopGlut_Product_Badges::rule_subjects() ) );
			$fields[] = self::f( $p . "r{$n}_how", 'select', __( 'Comparison', 'shopglut' ), 'is', array( 'options' => ShopGlut_Product_Badges::rule_operators() ) );
			$fields[] = self::f( $p . "r{$n}_value", 'text', __( 'Value (several: comma separated; custom field: name=value)', 'shopglut' ) );
		}
		return $fields;
	}

	/** Style fields for the types that the settings file does not describe. */
	public static function style_fields( $type ) {
		$p = $type . '_badge_';
		return array(
			self::f( $p . 'font_weight', 'select', __( 'Font weight', 'shopglut' ), '700', array( 'options' => array( '400' => __( 'Normal', 'shopglut' ), '600' => __( 'Semi bold', 'shopglut' ), '700' => __( 'Bold', 'shopglut' ), '800' => __( 'Extra bold', 'shopglut' ) ) ) ),
			self::f( $p . 'text_transform', 'select', __( 'Letter case', 'shopglut' ), 'uppercase', array( 'options' => array( 'none' => __( 'As typed', 'shopglut' ), 'uppercase' => __( 'Uppercase', 'shopglut' ), 'lowercase' => __( 'Lowercase', 'shopglut' ), 'capitalize' => __( 'Capitalize', 'shopglut' ) ) ) ),
			self::f( $p . 'enable_gradient', 'switcher', __( 'Gradient', 'shopglut' ), false ),
			self::f( $p . 'gradient_color', 'color', __( 'Gradient color', 'shopglut' ), '#111111' ),
			self::f( $p . 'padding_v', 'number', __( 'Padding top and bottom (px)', 'shopglut' ), 5 ),
			self::f( $p . 'padding_h', 'number', __( 'Padding left and right (px)', 'shopglut' ), 10 ),
			self::f( $p . 'border_width', 'number', __( 'Border width (px)', 'shopglut' ), 0 ),
			self::f( $p . 'border_color', 'color', __( 'Border color', 'shopglut' ), '#000000' ),
			self::f( $p . 'enable_shadow', 'switcher', __( 'Shadow', 'shopglut' ), false ),
			self::f( $p . 'shadow_color', 'color', __( 'Shadow color', 'shopglut' ), 'rgba(0,0,0,.2)' ),
			self::f( $p . 'shadow_blur', 'number', __( 'Shadow blur (px)', 'shopglut' ), 4 ),
		);
	}

	private static function terms( $taxonomy ) {
		return static function () use ( $taxonomy ) {
			$list  = array();
			$terms = taxonomy_exists( $taxonomy ) ? get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false, 'number' => 300 ) ) : array();
			foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
				$list[ $term->term_id ] = $term->name;
			}
			return $list;
		};
	}

	private static function attribute_terms() {
		return static function () {
			$list = array();
			foreach ( function_exists( 'wc_get_attribute_taxonomies' ) ? wc_get_attribute_taxonomies() : array() as $tax ) {
				$name  = wc_attribute_taxonomy_name( $tax->attribute_name );
				$terms = get_terms( array( 'taxonomy' => $name, 'hide_empty' => false, 'number' => 100 ) );
				foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
					$list[ $name . ':' . $term->term_id ] = $tax->attribute_label . ': ' . $term->name;
				}
			}
			return $list;
		};
	}

	/** Rules of a whole badge set. */
	public static function set_fields() {
		$many  = array( 'multiple' => true, 'chosen' => true );
		$roles = array( 'guest' => __( 'Not signed in', 'shopglut' ) );
		foreach ( wp_roles()->roles as $key => $role ) {
			$roles[ $key ] = translate_user_role( $role['name'] );
		}
		$products = $many + array( 'options' => 'post_type', 'query_args' => array( 'post_type' => 'product' ), 'ajax' => true );
		return array(
			array( 'type' => 'subheading', 'content' => __( 'Only these products (empty: no limit)', 'shopglut' ) ),
			self::f( 'r_products', 'select', __( 'Chosen products', 'shopglut' ), array(), $products ),
			self::f( 'r_brands', 'select', __( 'Brands', 'shopglut' ), array(), $many + array( 'options' => self::terms( 'product_brand' ) ) ),
			self::f( 'r_attributes', 'select', __( 'Attribute values', 'shopglut' ), array(), $many + array( 'options' => self::attribute_terms() ) ),
			self::f( 'r_types', 'select', __( 'Product types', 'shopglut' ), array(), $many + array( 'options' => function_exists( 'wc_get_product_types' ) ? wc_get_product_types() : array() ) ),
			self::f( 'r_price_min', 'number', __( 'Price from', 'shopglut' ) ),
			self::f( 'r_price_max', 'number', __( 'Price up to', 'shopglut' ) ),
			self::f( 'r_rating_min', 'number', __( 'Average rating at least', 'shopglut' ) ),
			self::f( 'r_stock_min', 'number', __( 'Stock quantity from', 'shopglut' ) ),
			self::f( 'r_stock_max', 'number', __( 'Stock quantity up to', 'shopglut' ) ),
			array( 'type' => 'subheading', 'content' => __( 'Never on these', 'shopglut' ) ),
			self::f( 'ex_products', 'select', __( 'Products', 'shopglut' ), array(), $products ),
			self::f( 'ex_cats', 'select', __( 'Categories', 'shopglut' ), array(), $many + array( 'options' => self::terms( 'product_cat' ) ) ),
			self::f( 'ex_tags', 'select', __( 'Tags', 'shopglut' ), array(), $many + array( 'options' => self::terms( 'product_tag' ) ) ),
			self::f( 'ex_brands', 'select', __( 'Brands', 'shopglut' ), array(), $many + array( 'options' => self::terms( 'product_brand' ) ) ),
			array( 'type' => 'subheading', 'content' => __( 'Where, who and when', 'shopglut' ) ),
			self::f( 'r_pages', 'select', __( 'Only on these pages', 'shopglut' ), array(), $many + array( 'options' => array( 'shop' => __( 'Shop', 'shopglut' ), 'category' => __( 'Category pages', 'shopglut' ), 'tag' => __( 'Tag pages', 'shopglut' ), 'search' => __( 'Search results', 'shopglut' ), 'single' => __( 'The product on its own page', 'shopglut' ), 'home' => __( 'Home page', 'shopglut' ), 'related' => __( 'Related and up-sell lists', 'shopglut' ), 'other' => __( 'Other pages', 'shopglut' ) ) ) ),
			self::f( 'r_device', 'select', __( 'Screens', 'shopglut' ), '', array( 'options' => array( '' => __( 'All', 'shopglut' ), 'desktop' => __( 'Large screens only', 'shopglut' ), 'mobile' => __( 'Phones only', 'shopglut' ) ) ) ),
			self::f( 'r_roles', 'select', __( 'Only these visitors', 'shopglut' ), array(), $many + array( 'options' => $roles ) ),
			self::f( 'r_from', 'date', __( 'Show from', 'shopglut' ), '', array( 'mode' => 'datetime' ) ),
			self::f( 'r_to', 'date', __( 'Show until', 'shopglut' ), '', array( 'mode' => 'datetime' ) ),
			self::f( 'r_weekdays', 'select', __( 'Only on these days', 'shopglut' ), array(), $many + array( 'options' => array( '1' => __( 'Monday', 'shopglut' ), '2' => __( 'Tuesday', 'shopglut' ), '3' => __( 'Wednesday', 'shopglut' ), '4' => __( 'Thursday', 'shopglut' ), '5' => __( 'Friday', 'shopglut' ), '6' => __( 'Saturday', 'shopglut' ), '7' => __( 'Sunday', 'shopglut' ) ) ) ),
			self::f( 'r_months', 'select', __( 'Only in these months', 'shopglut' ), array(), $many + array( 'options' => array( '1' => __( 'January', 'shopglut' ), '2' => __( 'February', 'shopglut' ), '3' => __( 'March', 'shopglut' ), '4' => __( 'April', 'shopglut' ), '5' => __( 'May', 'shopglut' ), '6' => __( 'June', 'shopglut' ), '7' => __( 'July', 'shopglut' ), '8' => __( 'August', 'shopglut' ), '9' => __( 'September', 'shopglut' ), '10' => __( 'October', 'shopglut' ), '11' => __( 'November', 'shopglut' ), '12' => __( 'December', 'shopglut' ) ) ) ),
			self::f( 'r_weeks', 'text', __( 'Only in these weeks of the year (for example 1,2,10-12)', 'shopglut' ) ),
			self::f( 'r_time_from', 'date', __( 'Daily from', 'shopglut' ), '', array( 'mode' => 'time' ) ),
			self::f( 'r_time_to', 'date', __( 'Daily until', 'shopglut' ), '', array( 'mode' => 'time' ) ),
		);
	}

	/** The module's Settings page. */
	public static function settings() {
		return array(
			array(
				'id'     => 'badges_general',
				'title'  => __( 'Badges', 'shopglut' ),
				'fields' => array(
					self::f( 'max_product', 'number', __( 'Most badges on one product (0: no limit). Badge sets with a higher priority come first.', 'shopglut' ), 0 ),
					self::f( 'max_position', 'number', __( 'Most badges in one position (0: no limit)', 'shopglut' ), 0 ),
					self::f( 'gap', 'number', __( 'Space between badges (px)', 'shopglut' ), 6 ),
					self::f( 'direction', 'select', __( 'Several badges in one position', 'shopglut' ), 'column', array( 'options' => array( 'column' => __( 'One under the other', 'shopglut' ), 'row' => __( 'Side by side', 'shopglut' ) ) ) ),
					self::f( 'hide_sale', 'select', __( "The store's own sale flash", 'shopglut' ), 'auto', array( 'options' => array( 'auto' => __( 'Hide when a sale badge is set up', 'shopglut' ), 'always' => __( 'Always hide', 'shopglut' ), 'never' => __( 'Keep', 'shopglut' ) ) ) ),
					self::f( 'hide_oos', 'switcher', __( "Hide the theme's out of stock label", 'shopglut' ), false ),
					self::f( 'show_mini_cart', 'switcher', __( 'Show badges in the mini cart', 'shopglut' ), false ),
					self::f( 'show_widgets', 'switcher', __( 'Show badges in product widgets (sidebars, mini lists)', 'shopglut' ), false ),
					self::f( 'mobile_scale', 'number', __( 'Badge size on phones (percent)', 'shopglut' ), 85 ),
					self::f( 'mobile_hide', 'switcher', __( 'Hide badges on phones', 'shopglut' ), false ),
					self::f( 'css', 'textarea', __( 'Custom CSS', 'shopglut' ) ),
				),
			),
		);
	}

	/** CSS of the shapes. */
	public static function shape_css() {
		$s   = '.shopglut-badge.sgb-';
		$box = '{display:inline-flex;align-items:center;justify-content:center;width:62px;height:62px;padding:6px!important;white-space:normal;';
		return $s . 'square{border-radius:0!important}' . $s . 'rounded{border-radius:8px!important}' . $s . 'pill{border-radius:99px!important}'
			. $s . 'circle' . $box . 'border-radius:50%!important}'
			. $s . 'diamond' . $box . 'width:70px;height:70px;clip-path:polygon(50% 0,100% 50%,50% 100%,0 50%)}'
			. $s . 'star' . $box . 'width:76px;height:76px;clip-path:polygon(50% 0,64% 30%,98% 35%,74% 59%,81% 95%,50% 78%,19% 95%,26% 59%,2% 35%,36% 30%)}'
			. $s . 'burst' . $box . 'width:66px;height:66px;clip-path:polygon(50% 0,61% 12%,76% 7%,80% 22%,95% 25%,90% 40%,100% 50%,90% 60%,95% 75%,80% 78%,76% 93%,61% 88%,50% 100%,39% 88%,24% 93%,20% 78%,5% 75%,10% 60%,0 50%,10% 40%,5% 25%,20% 22%,24% 7%,39% 12%)}'
			. $s . 'hexagon' . $box . 'clip-path:polygon(25% 5%,75% 5%,100% 50%,75% 95%,25% 95%,0 50%)}'
			. $s . 'ticket{padding-left:16px!important;padding-right:16px!important;clip-path:polygon(0 0,100% 0,100% 32%,93% 50%,100% 68%,100% 100%,0 100%,0 68%,7% 50%,0 32%)}'
			. $s . 'bookmark{padding-bottom:16px!important;white-space:normal;max-width:70px;clip-path:polygon(0 0,100% 0,100% 100%,50% calc(100% - 10px),0 100%)}'
			. $s . 'ribbon{padding-right:22px!important;clip-path:polygon(0 0,100% 0,calc(100% - 10px) 50%,100% 100%,0 100%)}'
			. $s . 'tag{padding-left:18px!important;clip-path:polygon(12px 0,100% 0,100% 100%,12px 100%,0 50%)}'
			. $s . 'slant{padding-left:16px!important;padding-right:16px!important;clip-path:polygon(10px 0,100% 0,calc(100% - 10px) 100%,0 100%)}'
			. $s . 'bubble{border-radius:8px!important;padding-bottom:12px!important;clip-path:polygon(0 0,100% 0,100% calc(100% - 7px),26px calc(100% - 7px),12px 100%,14px calc(100% - 7px),0 calc(100% - 7px))}'
			. '.shopglut-badge.shopglut-badge.sgb-outline{background:#fff!important;border:2px solid currentColor!important}'
			. '.shopglut-badges--top-left .sgb-corner,.shopglut-badges--top-right .sgb-corner{width:130px;text-align:center;border-radius:0!important;margin-top:8px}'
			. '.shopglut-badges--top-left .sgb-corner{rotate:-45deg;margin-left:-45px}.shopglut-badges--top-right .sgb-corner{rotate:45deg;margin-right:-45px}'
			. '.shopglut-badge-host .woocommerce-product-gallery,.shopglut-badge-host{overflow:visible}.shopglut-badge-host:has(.sgb-corner){overflow:hidden}';
	}
}
