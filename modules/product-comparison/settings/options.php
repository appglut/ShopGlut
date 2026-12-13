<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- File-scope variables, included inside a function by the loader.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}
$SHOPGLUT_PRODUCT_COMPARISON_OPTIONS = 'shopglut_product_comparison_options';
ShopGlut_Schema::createOptions( $SHOPGLUT_PRODUCT_COMPARISON_OPTIONS, array( 'menu_slug' => 'shopglut_product_comparison_options', 'show_bar_menu' => false ) );
ShopGlut_Schema::createSection( $SHOPGLUT_PRODUCT_COMPARISON_OPTIONS, array(
	'title'  => __( 'Settings', 'shopglut' ),
	'fields' => array(
		array( 'id' => 'on_shop', 'type' => 'switcher', 'title' => __( 'Button on standard shop and category cards', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'on_single', 'type' => 'switcher', 'title' => __( 'Button on standard product pages', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'shop_position', 'type' => 'select', 'title' => __( 'Place on shop cards', 'shopglut' ), 'options' => array( 'after' => __( 'After add to cart', 'shopglut' ), 'before' => __( 'Before add to cart', 'shopglut' ) ), 'default' => 'after' ),
		array( 'id' => 'single_position', 'type' => 'select', 'title' => __( 'Place on product pages', 'shopglut' ), 'options' => array( 'after' => __( 'After the add to cart form', 'shopglut' ), 'before' => __( 'Before the add to cart form', 'shopglut' ) ), 'default' => 'after' ),
		array( 'id' => 'text_add', 'type' => 'text', 'title' => __( 'Button text', 'shopglut' ), 'default' => '', 'desc' => __( 'Empty: "Compare". Anywhere else: [shopglut_compare_button id="12"], and [shopglut_compare_link] for a link with a counter.', 'shopglut' ) ),
		array( 'id' => 'text_added', 'type' => 'text', 'title' => __( 'Button text after adding', 'shopglut' ), 'default' => '' ),
		array( 'id' => 'hide_cats', 'type' => 'text', 'title' => __( 'No button in these categories', 'shopglut' ), 'default' => '', 'desc' => __( 'Category slugs separated by commas.', 'shopglut' ) ),
		array( 'id' => 'same_category', 'type' => 'switcher', 'title' => __( 'Only compare products that share a category', 'shopglut' ), 'default' => 0 ),
		array( 'id' => 'max', 'type' => 'number', 'title' => __( 'Most products at once (2 to 6)', 'shopglut' ), 'default' => 4 ),
		array( 'id' => 'fields', 'type' => 'text', 'title' => __( 'Rows, in order', 'shopglut' ), 'default' => 'price,rating,stock,sku,description,attributes', 'desc' => __( 'From: price, rating, reviews, stock, sku, description, weight, dimensions, categories, tags, brand, attributes. A comparison page: [shopglut_compare ids="1,2"].', 'shopglut' ) ),
		array( 'id' => 'highlight', 'type' => 'switcher', 'title' => __( 'Highlight rows that differ', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'only_differences', 'type' => 'switcher', 'title' => __( '"Show only differences" tick box', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'search', 'type' => 'switcher', 'title' => __( 'Search box to add products inside the comparison', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'auto_open', 'type' => 'switcher', 'title' => __( 'Open the comparison as soon as a second product is added', 'shopglut' ), 'default' => 0 ),
		array( 'id' => 'page', 'type' => 'select', 'title' => __( 'Comparison page', 'shopglut' ), 'options' => 'pages', 'default' => '', 'placeholder' => __( 'None', 'shopglut' ), 'desc' => __( 'A page holding [shopglut_compare].', 'shopglut' ) ),
		array( 'id' => 'open_in', 'type' => 'select', 'title' => __( '"Compare now" opens', 'shopglut' ), 'options' => array( 'popup' => __( 'A window over the page', 'shopglut' ), 'page' => __( 'The comparison page', 'shopglut' ) ), 'default' => 'popup' ),
		array( 'id' => 'design', 'type' => 'select', 'title' => __( 'Popup look (standard pages)', 'shopglut' ), 'options' => ShopGlut_Module_Product_Comparison::designs(), 'default' => 'cmp-classic' ),
		array( 'id' => 'accent', 'type' => 'color', 'title' => __( 'Accent color', 'shopglut' ), 'default' => '' ),
	),
) );
