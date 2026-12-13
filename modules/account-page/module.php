<?php
/**
 * My Account Builder.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Module_Account_Page class. Its templates are the page designs (ShopGlut_Designs).
 */
class ShopGlut_Module_Account_Page extends ShopGlut_Module {

	public function id() {
		return 'account-page';
	}

	public function info() {
		return array(
			'title'        => __( 'My Account Builder', 'shopglut' ),
			'description'  => __( 'Design sign in, registration and the account dashboard with ready layouts.', 'shopglut' ),
			'icon'         => 'faUser',
			'category'     => 'builders',
			'order'        => 55,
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

return 'ShopGlut_Module_Account_Page';
