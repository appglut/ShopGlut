<?php
/**
 * Bricks element: a product's videos.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Product_Video_Bricks class.
 */
class ShopGlut_Product_Video_Bricks extends \Bricks\Element {

	public $category = 'general';
	public $name     = 'sg-product-video';
	public $icon     = 'ti-video-clapper';

	public function get_label() {
		return __( 'Product Video (ShopGlut)', 'shopglut' );
	}

	public function set_controls() {
		$this->controls['productId'] = array( 'tab' => 'content', 'label' => __( 'Product ID (0: the current product)', 'shopglut' ), 'type' => 'number', 'default' => 0 );
	}

	public function render() {
		echo '<div ' . $this->render_attributes( '_root' ) . '>' . ShopGlut_Product_Video_Integrations::$instance->render( array( 'id' => $this->settings['productId'] ?? 0 ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by Bricks and the module.
	}
}
