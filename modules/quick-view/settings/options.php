<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- File-scope variables, included inside a function by the loader.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}
$SHOPGLUT_QUICK_VIEW_OPTIONS = 'shopglut_quick_view_options';
ShopGlut_Schema::createOptions( $SHOPGLUT_QUICK_VIEW_OPTIONS, array( 'menu_slug' => 'shopglut_quick_view_options', 'show_bar_menu' => false ) );

$sg_f = static function ( $type, $id, $title, $default = '', $extra = array() ) {
	return array( 'id' => $id, 'type' => $type, 'title' => $title, 'default' => $default ) + $extra;
};
$sg_section = static function ( $title, $fields ) use ( $SHOPGLUT_QUICK_VIEW_OPTIONS ) {
	ShopGlut_Schema::createSection( $SHOPGLUT_QUICK_VIEW_OPTIONS, array( 'title' => $title, 'fields' => $fields ) );
};

$sg_section( __( 'Button', 'shopglut' ), array(
	$sg_f( 'switcher', 'on_shop', __( 'Button on standard shop and category cards', 'shopglut' ), 1, array( 'desc' => __( 'Page designs choose their own button and popup look. Also: the Quick View block, or [shopglut_quick_view id="12" label="" class=""].', 'shopglut' ) ) ),
	$sg_f( 'select', 'position', __( 'Position', 'shopglut' ), 'after', array( 'options' => (array) apply_filters( 'shopglut_quick_view_position_names', array( 'after' => __( 'After add to cart', 'shopglut' ), 'above_title' => __( 'Above the name', 'shopglut' ), 'rating' => __( 'Under the rating', 'shopglut' ), 'before' => __( 'Before add to cart', 'shopglut' ), 'title' => __( 'Under the name', 'shopglut' ), 'price' => __( 'Under the price', 'shopglut' ), 'image' => __( 'On the picture', 'shopglut' ) ) ) ) ),
	$sg_f( 'select', 'button_type', __( 'Style', 'shopglut' ), 'button', array( 'options' => array( 'button' => __( 'Button', 'shopglut' ), 'link' => __( 'Link', 'shopglut' ) ) ) ),
	$sg_f( 'select', 'button_content', __( 'Shows', 'shopglut' ), 'text', array( 'options' => array( 'text' => __( 'Text', 'shopglut' ), 'icon' => __( 'Icon', 'shopglut' ), 'both' => __( 'Icon and text', 'shopglut' ) ) ) ),
	$sg_f( 'text', 'button_text', __( 'Button text', 'shopglut' ), 'Quick view' ),
	$sg_f( 'color', 'button_bg', __( 'Background', 'shopglut' ) ),
	$sg_f( 'color', 'button_color', __( 'Text colour', 'shopglut' ) ),
	$sg_f( 'color', 'button_border', __( 'Border', 'shopglut' ) ),
	$sg_f( 'number', 'button_radius', __( 'Corner roundness (px)', 'shopglut' ) ),
	$sg_f( 'text', 'categories', __( 'Only for these category IDs (comma separated)', 'shopglut' ) ),
	$sg_f( 'switcher', 'mobile', __( 'Show on phones', 'shopglut' ), 1 ),
	$sg_f( 'select', 'icon', __( 'Icon', 'shopglut' ), 'eye', array( 'options' => array( 'eye' => __( 'Eye', 'shopglut' ), 'search' => __( 'Magnifier', 'shopglut' ), 'zoom' => __( 'Magnifier with plus', 'shopglut' ), 'plus' => __( 'Plus', 'shopglut' ), 'expand' => __( 'Expand', 'shopglut' ), 'info' => __( 'Information', 'shopglut' ) ) ) ),
	$sg_f( 'text', 'icon_url', __( 'Own icon (image address)', 'shopglut' ), (string) shopglut_get_module_setting( 'quick-view', 'pro_icon', '' ) ),
	$sg_f( 'select', 'icon_side', __( 'Icon side', 'shopglut' ), 'left', array( 'options' => array( 'left' => __( 'Before the text', 'shopglut' ), 'right' => __( 'After the text', 'shopglut' ) ) ) ),
	$sg_f( 'number', 'icon_size', __( 'Icon size (px)', 'shopglut' ) ),
	$sg_f( 'color', 'button_bg_hover', __( 'Background on hover', 'shopglut' ) ),
	$sg_f( 'color', 'button_color_hover', __( 'Text colour on hover', 'shopglut' ) ),
	$sg_f( 'text', 'button_padding', __( 'Padding in px, e.g. 9 14', 'shopglut' ) ),
	$sg_f( 'text', 'button_class', __( 'Extra CSS class', 'shopglut' ) ),
	$sg_f( 'switcher', 'in_cart', __( 'Also on the cart page (classic cart)', 'shopglut' ), 0 ),
	$sg_f( 'switcher', 'in_mini_cart', __( 'Also in the mini cart (classic mini cart)', 'shopglut' ), 0 ),
) );
$sg_section( __( 'Popup', 'shopglut' ), array(
	$sg_f( 'select', 'design', __( 'Popup look', 'shopglut' ), 'qv-center', array( 'options' => ShopGlut_Module_Quick_View::designs() ) ),
	$sg_f( 'select', 'effect', __( 'Opening effect', 'shopglut' ), '', array( 'options' => array( '' => __( "The look's own", 'shopglut' ), 'fade' => __( 'Fade', 'shopglut' ), 'zoomout' => __( 'Zoom out', 'shopglut' ), 'up' => __( 'From below', 'shopglut' ), 'down' => __( 'From above', 'shopglut' ), 'side' => __( 'From the side', 'shopglut' ), 'flip' => __( 'Flip', 'shopglut' ), 'newspaper' => __( 'Newspaper', 'shopglut' ), 'none' => __( 'None', 'shopglut' ) ) ) ),
	$sg_f( 'number', 'width', __( 'Width in px (0 = the look\'s own)', 'shopglut' ), 0 ),
	$sg_f( 'switcher', 'close_outside', __( 'Close when clicking outside', 'shopglut' ), 1 ),
	$sg_f( 'switcher', 'arrows', __( 'Previous and next product arrows', 'shopglut' ), 0 ),
	$sg_f( 'switcher', 'inline', __( 'Open inside the page, under the product\'s row, instead of over it', 'shopglut' ), 0 ),
	$sg_f( 'text', 'heading', __( 'Heading at the top of the popup', 'shopglut' ) ),
	$sg_f( 'number', 'height', __( 'Height in px (0 = fits the content)', 'shopglut' ), 0 ),
	$sg_f( 'number', 'radius', __( 'Corner roundness (px)', 'shopglut' ) ),
	$sg_f( 'number', 'popup_padding', __( 'Space around the text (px)', 'shopglut' ) ),
	$sg_f( 'number', 'z_index', __( 'Stacking order (z-index)', 'shopglut' ) ),
	$sg_f( 'select', 'after_add', __( 'After adding to the cart', 'shopglut' ), 'stay', array( 'options' => array( 'stay' => __( 'Stay in the popup', 'shopglut' ), 'close' => __( 'Close the popup', 'shopglut' ) ) ) ),
	$sg_f( 'switcher', 'history', __( 'Address bar follows the popup; the Back button closes it', 'shopglut' ), 0 ),
	$sg_f( 'switcher', 'close_button', __( 'Close button', 'shopglut' ), 1 ),
	$sg_f( 'number', 'close_size', __( 'Close icon size (px)', 'shopglut' ) ),
	$sg_f( 'text', 'loading_text', __( 'Text while loading', 'shopglut' ) ),
	$sg_f( 'color', 'loading_color', __( 'Loading text colour', 'shopglut' ) ),
	$sg_f( 'color', 'color_title', __( 'Name', 'shopglut' ) ),
	$sg_f( 'color', 'color_regular', __( 'Old price (on sale)', 'shopglut' ) ),
	$sg_f( 'number', 'title_size', __( 'Name size (px)', 'shopglut' ) ),
	$sg_f( 'number', 'price_size', __( 'Price size (px)', 'shopglut' ) ),
	$sg_f( 'color', 'accent', __( 'Accent color', 'shopglut' ) ),
	$sg_f( 'color', 'color_bg', __( 'Background', 'shopglut' ) ),
	$sg_f( 'color', 'color_text', __( 'Text', 'shopglut' ) ),
	$sg_f( 'color', 'color_soft', __( 'Picture area', 'shopglut' ) ),
	$sg_f( 'color', 'color_overlay', __( 'Page cover', 'shopglut' ) ),
	$sg_f( 'color', 'color_close', __( 'Close icon', 'shopglut' ) ),
	$sg_f( 'color', 'color_price', __( 'Price', 'shopglut' ) ),
	$sg_f( 'color', 'color_stars', __( 'Stars', 'shopglut' ) ),
	$sg_f( 'textarea', 'custom_css', __( 'Custom CSS', 'shopglut' ) ),
) );
$sg_section( __( 'Content', 'shopglut' ), array(
	$sg_f( 'switcher', 'show_image', __( 'Picture', 'shopglut' ), 1 ),
	$sg_f( 'switcher', 'show_gallery', __( 'Gallery thumbnails', 'shopglut' ), 1 ),
	$sg_f( 'select', 'image_size', __( 'Picture size', 'shopglut' ), 'woocommerce_single', array( 'options' => array( 'woocommerce_single' => __( 'Product page size', 'shopglut' ), 'woocommerce_thumbnail' => __( 'Card size', 'shopglut' ), 'large' => __( 'Large', 'shopglut' ), 'full' => __( 'Original', 'shopglut' ) ) ) ),
	$sg_f( 'select', 'thumbs', __( 'Thumbnails position', 'shopglut' ), 'below', array( 'options' => array( 'below' => __( 'Under the picture', 'shopglut' ), 'left' => __( 'Left of the picture', 'shopglut' ), 'right' => __( 'Right of the picture', 'shopglut' ) ) ) ),
	$sg_f( 'number', 'thumb_size', __( 'Thumbnail size (px)', 'shopglut' ) ),
	$sg_f( 'switcher', 'zoom', __( 'Zoom the picture on hover', 'shopglut' ), (int) shopglut_get_module_setting( 'quick-view', 'pro_zoom', 0 ) ),
	$sg_f( 'select', 'description_place', __( 'Description sits', 'shopglut' ), 'before_cart', array( 'options' => array( 'before_cart' => __( 'Above add to cart', 'shopglut' ), 'after_cart' => __( 'Under add to cart', 'shopglut' ) ) ) ),
	$sg_f( 'switcher', 'show_quantity', __( 'Quantity box', 'shopglut' ), 1 ),
	$sg_f( 'switcher', 'buy_now', __( '"Buy now" for simple products (goes to checkout)', 'shopglut' ), (int) shopglut_get_module_setting( 'quick-view', 'pro_buy_now', 0 ) ),
	$sg_f( 'text', 'buy_text', __( '"Buy now" text', 'shopglut' ), (string) shopglut_get_module_setting( 'quick-view', 'pro_buy_text', __( 'Buy now', 'shopglut' ) ) ),
	$sg_f( 'switcher', 'show_sale', __( 'Sale badge', 'shopglut' ), 1 ),
	$sg_f( 'switcher', 'show_title', __( 'Name', 'shopglut' ), 1 ),
	$sg_f( 'switcher', 'show_rating', __( 'Rating', 'shopglut' ), 1 ),
	$sg_f( 'switcher', 'show_price', __( 'Price', 'shopglut' ), 1 ),
	$sg_f( 'select', 'description', __( 'Description', 'shopglut' ), 'short', array( 'options' => array( 'short' => __( 'Short', 'shopglut' ), 'full' => __( 'Full', 'shopglut' ), 'none' => __( 'None', 'shopglut' ) ) ) ),
	$sg_f( 'switcher', 'show_cart', __( 'Add to cart', 'shopglut' ), 1 ),
	$sg_f( 'switcher', 'show_meta', __( 'SKU, categories and tags', 'shopglut' ), 0 ),
	$sg_f( 'switcher', 'show_link', __( '"View full details" link', 'shopglut' ), 1 ),
	$sg_f( 'text', 'link_text', __( 'Link text', 'shopglut' ) ),
) );
