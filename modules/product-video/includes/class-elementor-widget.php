<?php
/**
 * Elementor widget: a product's videos.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Product_Video_Elementor class.
 */
class ShopGlut_Product_Video_Elementor extends \Elementor\Widget_Base {

	public function get_name() {
		return 'sg-product-video';
	}

	public function get_title() {
		return __( 'Product Video (ShopGlut)', 'shopglut' );
	}

	public function get_icon() {
		return 'eicon-youtube';
	}

	public function get_categories() {
		return array( 'general' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Product', 'shopglut' ) ) );
		$this->add_control( 'product_id', array( 'label' => __( 'Product ID (0: the current product)', 'shopglut' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 0 ) );
		$this->end_controls_section();
	}

	protected function render() {
		echo ShopGlut_Product_Video_Integrations::$instance->render( array( 'id' => $this->get_settings_for_display( 'product_id' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by the module.
	}
}
