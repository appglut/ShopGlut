<?php
/**
 * Elementor widget: the filter panel.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Filters_Elementor class.
 */
class ShopGlut_Filters_Elementor extends \Elementor\Widget_Base {

	public function get_name() {
		return 'shopglut-shop-filters';
	}

	public function get_title() {
		return __( 'ShopGlut Shop Filters', 'shopglut' );
	}

	public function get_icon() {
		return 'eicon-filter';
	}

	public function get_categories() {
		return array( 'general' );
	}

	protected function render() {
		echo do_shortcode( '[shopglut_filter]' );
	}
}
