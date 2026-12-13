<?php
/**
 * Checkout Page Builder.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Module_Checkout_Page class. Its templates are the page designs (ShopGlut_Designs).
 */
class ShopGlut_Module_Checkout_Page extends ShopGlut_Module {

	public function id() {
		return 'checkout-page';
	}

	public function info() {
		return array(
			'title'        => __( 'Checkout Page Builder', 'shopglut' ),
			'description'  => __( 'Design the checkout page with ready layouts: columns, steps, summary and payment styles.', 'shopglut' ),
			'icon'         => 'faCreditCard',
			'category'     => 'builders',
			'order'        => 45,
			'layouts'      => true,
			'layout_label' => __( 'Layout', 'shopglut' ),
			'features'     => array(
				__( '10 free page designs shown with your store’s data', 'shopglut' ),
				__( 'Show, hide and style every section', 'shopglut' ),
				__( 'Keeps WooCommerce’s own forms, so extensions keep working', 'shopglut' ),
			),
			'pro_features' => array(
				__( '10 Pro page designs', 'shopglut' ),
			),
		);
	}
}

return 'ShopGlut_Module_Checkout_Page';
