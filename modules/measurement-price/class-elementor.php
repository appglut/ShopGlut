<?php
/**
 * Measurement Price: Elementor widget.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Measure_Elementor class.
 */
class ShopGlut_Measure_Elementor extends \Elementor\Widget_Base {

	public function get_name() {
		return 'shopglut-measure-calculator';
	}

	public function get_title() {
		return __( 'ShopGlut measurement calculator', 'shopglut' );
	}

	public function get_icon() {
		return 'eicon-product-add-to-cart';
	}

	public function get_categories() {
		return array( 'general' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Calculator', 'shopglut' ) ) );
		$this->add_control( 'product_id', array( 'label' => __( 'Product ID (empty: the current product)', 'shopglut' ), 'type' => \Elementor\Controls_Manager::NUMBER ) );
		$this->end_controls_section();
	}

	protected function render() {
		echo do_shortcode( '[shopglut_measure_calculator id="' . absint( $this->get_settings_for_display( 'product_id' ) ) . '"]' );
	}
}
