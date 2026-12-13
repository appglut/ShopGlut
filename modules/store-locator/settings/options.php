<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- File-scope variables, included inside a function by the loader.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}
$SHOPGLUT_STORE_LOCATOR_OPTIONS = 'shopglut_store_locator_options';
ShopGlut_Schema::createOptions( $SHOPGLUT_STORE_LOCATOR_OPTIONS, array( 'menu_slug' => 'shopglut_store_locator_options', 'show_bar_menu' => false ) );
ShopGlut_Schema::createSection( $SHOPGLUT_STORE_LOCATOR_OPTIONS, array(
	'title'  => __( 'Settings', 'shopglut' ),
	'fields' => array(
		array( 'id' => 'stores', 'type' => 'textarea', 'title' => __( 'Quick list (used only while you have no stores under ShopGlut Stores)', 'shopglut' ), 'default' => '', 'desc' => __( 'One store per line: Name | Address | Phone | Opening hours | latitude,longitude. Example: Gulshan Branch | House 12, Road 45, Gulshan 2, Dhaka | 01711000000 | Sat–Thu 10am–9pm | 23.7925,90.4078', 'shopglut' ) ),
		array( 'id' => 'heading', 'type' => 'text', 'title' => __( 'Heading', 'shopglut' ), 'default' => 'Find a store' ),
		array( 'id' => 'show_map', 'type' => 'switcher', 'title' => __( 'Show a map (OpenStreetMap)', 'shopglut' ), 'desc' => __( 'Map pictures load from openstreetmap.org, which sees the visitor\'s IP address. Mention this in your privacy policy.', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'unit', 'type' => 'select', 'title' => __( 'Distances in', 'shopglut' ), 'options' => array( 'km' => 'km', 'mi' => __( 'miles', 'shopglut' ) ), 'default' => 'km' ),
		array( 'id' => 'near_me', 'type' => 'switcher', 'title' => __( '"Nearest to me" button', 'shopglut' ), 'desc' => __( 'The visitor\'s position stays in their browser.', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'address_search', 'type' => 'switcher', 'title' => __( '"Find near this address" button', 'shopglut' ), 'desc' => __( 'What the visitor types is sent to OpenStreetMap\'s search service (nominatim.openstreetmap.org). Mention this in your privacy policy.', 'shopglut' ), 'default' => 0 ),
		array( 'id' => 'radius', 'type' => 'text', 'title' => __( 'Distance choices (comma separated, empty hides the list)', 'shopglut' ), 'default' => '5, 10, 25, 50, 100' ),
		array( 'id' => 'layout', 'type' => 'select', 'title' => __( 'Map position', 'shopglut' ), 'options' => array( 'side' => __( 'Beside the list', 'shopglut' ), 'above' => __( 'Above the list', 'shopglut' ), 'below' => __( 'Below the list', 'shopglut' ) ), 'default' => 'side' ),
		array( 'id' => 'pin_color', 'type' => 'color', 'title' => __( 'Marker color', 'shopglut' ), 'default' => '#d92d20' ),
		array( 'id' => 'open_now', 'type' => 'switcher', 'title' => __( '"Open now" label', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'show_image', 'type' => 'switcher', 'title' => __( 'Store photos in the list', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'help', 'type' => 'textarea', 'title' => __( 'Help', 'shopglut' ), 'default' => '', 'desc' => __( 'Put [shopglut_stores] on any page (category="slug" map="1" height="420" unit="km" layout="side").', 'shopglut' ) ),
	),
) );
