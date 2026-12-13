<?php
/**
 * Thank You Page Builder (order received page).
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Module_Order_Complete class.
 */
class ShopGlut_Module_Order_Complete extends ShopGlut_Module {

	/**
	 * Module ID.
	 *
	 * @return string
	 */
	public function id() {
		return 'order-complete';
	}

	/**
	 * Module info.
	 *
	 * @return array
	 */
	public function info() {
		return array(
			'title'        => __( 'Thank You Page Builder', 'shopglut' ),
			'description'  => __( 'Design the order received page: header, order summary, items, addresses and next-step buttons.', 'shopglut' ),
			'icon'         => 'faCircleCheck',
			'category'     => 'builders',
			'order'        => 50,
			'layouts'      => true,
			'layout_label' => __( 'Layout', 'shopglut' ),
			'features'     => array(
				__( 'Ready thank you page designs', 'shopglut' ),
				__( 'Order summary, items table, addresses and action buttons', 'shopglut' ),
			),
			'pro_features' => array(
				__( 'Pro thank you page designs', 'shopglut' ),
				__( 'Per-product and per-payment-method thank you pages', 'shopglut' ),
				__( 'Upsell products and coupon for the next order', 'shopglut' ),
			),
		);
	}
}

return 'ShopGlut_Module_Order_Complete';
