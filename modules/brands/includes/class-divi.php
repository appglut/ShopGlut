<?php
/**
 * Divi (4) module: shows one of the brand elements.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Brands_Divi class.
 */
class ShopGlut_Brands_Divi extends ET_Builder_Module {

	public $slug       = 'sg_brands_divi';
	public $vb_support = 'partial';

	public function init() {
		$this->name = __( 'ShopGlut Brands', 'shopglut' );
	}

	public function get_fields() {
		$options = wp_list_pluck( ShopGlut_Brands_Extras::elements(), 'title' );
		return array(
			'element' => array( 'label' => __( 'Show', 'shopglut' ), 'type' => 'select', 'options' => $options, 'default' => 'shopglut_brands' ),
			'brand'   => array( 'label' => __( 'Brand slug (brand products, about a brand)', 'shopglut' ), 'type' => 'text' ),
			'columns' => array( 'label' => __( 'Columns', 'shopglut' ), 'type' => 'text', 'default' => '4' ),
		);
	}

	public function render( $attrs, $content = null, $render_slug = '' ) {
		return ShopGlut_Brands_Extras::render( (string) $this->props['element'], $this->props );
	}
}

new ShopGlut_Brands_Divi();
