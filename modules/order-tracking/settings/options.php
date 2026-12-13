<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- File-scope variables, included inside a function by the loader.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}
$SHOPGLUT_ORDER_TRACKING_OPTIONS = 'shopglut_order_tracking_options';
ShopGlut_Schema::createOptions( $SHOPGLUT_ORDER_TRACKING_OPTIONS, array( 'menu_slug' => 'shopglut_order_tracking_options', 'show_bar_menu' => false ) );
ShopGlut_Schema::createSection( $SHOPGLUT_ORDER_TRACKING_OPTIONS, array(
	'title'  => __( 'Settings', 'shopglut' ),
	'fields' => array(
		array( 'id' => 'page_note', 'type' => 'notice', 'style' => 'info', 'content' => ( function () {
			$module = ShopGlut_Modules::instance()->get( 'order-tracking' );
			$url    = $module && method_exists( $module, 'page_url' ) ? $module->page_url() : '';
			if ( $url ) {
				return sprintf( '%s <a href="%s" target="_blank" rel="noopener">%s</a>', esc_html__( 'Your tracking page:', 'shopglut' ), esc_url( $url ), esc_html( $url ) );
			}
			return function_exists( 'wp_nonce_url' ) ? sprintf( '%s <a href="%s">%s</a>', esc_html__( 'There is no tracking page yet.', 'shopglut' ), esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=sg_track_page' ), 'sg_track_page' ) ), esc_html__( 'Create it now', 'shopglut' ) ) : '';
		} )() ),
		array( 'id' => 'title', 'type' => 'text', 'title' => __( 'Form heading', 'shopglut' ), 'default' => 'Track your order' ),
		array( 'id' => 'show_items', 'type' => 'switcher', 'title' => __( 'Show the ordered items', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'show_images', 'type' => 'switcher', 'title' => __( 'Product pictures with the items', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'show_totals', 'type' => 'switcher', 'title' => __( 'Prices and total', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'show_address', 'type' => 'switcher', 'title' => __( 'Delivery address, partly hidden', 'shopglut' ), 'default' => 0 ),
		array( 'id' => 'print_button', 'type' => 'switcher', 'title' => __( 'Print button', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'by_tracking', 'type' => 'switcher', 'title' => __( 'Also find an order by its tracking number', 'shopglut' ), 'desc' => __( 'Shows only the status and the parcels, not the items or address. Anyone who has the number can see that.', 'shopglut' ), 'default' => 0 ),
		array( 'id' => 'processing_statuses', 'type' => 'text', 'title' => __( 'Your own statuses that mean "Processing" (comma separated)', 'shopglut' ), 'default' => '' ),
		array( 'id' => 'shipped_statuses', 'type' => 'text', 'title' => __( 'Your own statuses that mean "Shipped" (comma separated)', 'shopglut' ), 'default' => '' ),
		array( 'id' => 'email_link', 'type' => 'switcher', 'title' => __( '"Track your order" link in customer emails', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'show_notes', 'type' => 'switcher', 'title' => __( 'Show order updates (customer notes)', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'timeline', 'type' => 'switcher', 'title' => __( 'Progress steps', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'in_emails', 'type' => 'switcher', 'title' => __( 'Tracking numbers in customer order emails', 'shopglut' ), 'default' => 1 ),
		array( 'id' => 'shipped_status', 'type' => 'switcher', 'title' => __( 'Add a "Shipped" order status', 'shopglut' ), 'default' => 0, 'desc' => __( 'Before switching it off again, move shipped orders to another status.', 'shopglut' ) ),
		array( 'id' => 'custom_carriers', 'type' => 'textarea', 'title' => __( 'Your own carriers, one per line: Name | https://…{number}', 'shopglut' ), 'default' => '' ),
		array( 'id' => 'lookup_limit', 'type' => 'number', 'title' => __( 'Wrong lookups allowed per visitor per hour (0 = no limit)', 'shopglut' ), 'default' => 10 ),
		array( 'id' => 'help', 'type' => 'textarea', 'title' => __( 'Help', 'shopglut' ), 'default' => '', 'desc' => __( 'Put [shopglut_order_tracking] on any page. Customers enter the order number and the billing email or phone.', 'shopglut' ) ),
	),
) );
