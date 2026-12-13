<?php
/**
 * Elementor widget: one saved tab, or the tabs of the current product.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Product_Tabs_Elementor class.
 */
class ShopGlut_Product_Tabs_Elementor extends \Elementor\Widget_Base {

	public function get_name() {
		return 'shopglut-product-tabs';
	}

	public function get_title() {
		return __( 'ShopGlut product tabs', 'shopglut' );
	}

	public function get_icon() {
		return 'eicon-tabs';
	}

	public function get_categories() {
		return array( 'general' );
	}

	protected function register_controls() {
		$options = array( 0 => __( 'All tabs of the current product', 'shopglut' ) );
		foreach ( ShopGlut_Product_Rules::published( ShopGlut_Module_Product_Tabs::POST_TYPE ) as $post ) {
			$options[ $post->ID ] = ShopGlut_Module_Product_Tabs::admin_name( $post->ID );
		}
		$this->start_controls_section( 'content', array( 'label' => __( 'Tab', 'shopglut' ) ) );
		$this->add_control( 'tab', array( 'label' => __( 'Show', 'shopglut' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 0, 'options' => $options ) );
		$this->end_controls_section();
	}

	protected function render() {
		$id = absint( $this->get_settings_for_display( 'tab' ) );
		echo do_shortcode( $id ? '[shopglut_tab id="' . $id . '"]' : '[shopglut_product_tabs]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode output is escaped by its own code.
	}
}
