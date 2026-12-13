<?php
/**
 * Elementor widget: the review summary of a product.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Review_Summary_Elementor class.
 */
class ShopGlut_Review_Summary_Elementor extends \Elementor\Widget_Base {

	public function get_name() {
		return 'shopglut-review-summary';
	}

	public function get_title() {
		return __( 'ShopGlut review summary', 'shopglut' );
	}

	public function get_icon() {
		return 'eicon-review';
	}

	public function get_categories() {
		return array( 'general' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Review summary', 'shopglut' ) ) );
		$this->add_control( 'product', array( 'label' => __( 'Product ID (0 = the current product)', 'shopglut' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 0 ) );
		$this->end_controls_section();
	}

	protected function render() {
		echo do_shortcode( '[shopglut_review_summary id="' . absint( $this->get_settings_for_display( 'product' ) ) . '"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode output is escaped by its own code.
	}
}
