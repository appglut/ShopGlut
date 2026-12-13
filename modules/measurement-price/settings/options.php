<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- File-scope variables, included inside a function by the loader.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}
$SHOPGLUT_MEASUREMENT_OPTIONS = 'shopglut_measurement_price_options';
ShopGlut_Schema::createOptions( $SHOPGLUT_MEASUREMENT_OPTIONS, array( 'menu_slug' => $SHOPGLUT_MEASUREMENT_OPTIONS, 'show_bar_menu' => false ) );
ShopGlut_Schema::createSection( $SHOPGLUT_MEASUREMENT_OPTIONS, array(
	'title'  => __( 'Settings', 'shopglut' ),
	'fields' => array(
		array( 'id' => 'width_label', 'type' => 'text', 'title' => __( 'Width label', 'shopglut' ), 'default' => __( 'Width', 'shopglut' ) ),
		array( 'id' => 'length_label', 'type' => 'text', 'title' => __( 'Length label', 'shopglut' ), 'default' => __( 'Length', 'shopglut' ) ),
		array( 'id' => 'height_label', 'type' => 'text', 'title' => __( 'Height label', 'shopglut' ), 'default' => __( 'Height', 'shopglut' ) ),
		array( 'id' => 'price_label', 'type' => 'text', 'title' => __( 'Price label', 'shopglut' ), 'default' => __( 'Price:', 'shopglut' ) ),
		array( 'id' => 'default_waste', 'type' => 'number', 'title' => __( 'Waste (%) for products that leave it empty', 'shopglut' ), 'default' => 0 ),
		array( 'id' => 'room_helper', 'type' => 'switcher', 'title' => __( 'Offer "work it out from the room size" for typed areas', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'breakdown', 'type' => 'switcher', 'title' => __( 'Show what the price is made of', 'shopglut' ), 'default' => 0 ),
		array( 'id' => 'layout', 'type' => 'select', 'title' => __( 'Layout', 'shopglut' ), 'default' => '', 'options' => array( '' => __( 'Fields side by side', 'shopglut' ), 'stacked' => __( 'One field per line', 'shopglut' ), 'popup' => __( 'In a popup, behind a button', 'shopglut' ) ) ),
		array( 'id' => 'popup_button', 'type' => 'text', 'title' => __( 'Popup button text', 'shopglut' ), 'default' => __( 'Enter your size', 'shopglut' ) ),
		array( 'id' => 'extra_style', 'type' => 'select', 'title' => __( 'Lists of paid extras show as', 'shopglut' ), 'default' => 'select', 'options' => array( 'select' => __( 'Dropdown', 'shopglut' ), 'radio' => __( 'Radio buttons', 'shopglut' ) ) ),
		array( 'id' => 'slider', 'type' => 'switcher', 'title' => __( 'Slider under sizes that have a smallest and largest size', 'shopglut' ), 'default' => 0 ),
		array( 'id' => 'pack_price', 'type' => 'switcher', 'title' => __( 'Show the price per pack (or per unit) beside the price', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'unit_names', 'type' => 'textarea', 'title' => __( 'Own unit names', 'shopglut' ), 'default' => '', 'desc' => __( 'One per line: unit as shown = your name. Lengths and area units are separate, e.g. m = metre and m² = sq. metre', 'shopglut' ) ),
		array( 'id' => 'total_color', 'type' => 'color', 'title' => __( 'Price text colour', 'shopglut' ) ),
		array( 'id' => 'custom_css', 'type' => 'textarea', 'title' => __( 'Custom CSS', 'shopglut' ), 'default' => '' ),
		array( 'id' => 'accent', 'type' => 'color', 'title' => __( 'Accent line colour', 'shopglut' ) ),
	),
) );
