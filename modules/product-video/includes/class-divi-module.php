<?php
/**
 * Divi builder module: a product's videos, or a post's featured video.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Product_Video_Divi class.
 */
class ShopGlut_Product_Video_Divi extends ET_Builder_Module {

	public $slug       = 'sg_product_video';
	public $vb_support = 'partial';

	public function init() {
		$this->name = esc_html__( 'Product Video (ShopGlut)', 'shopglut' );
	}

	public function get_fields() {
		return array(
			'product_id' => array(
				'label'       => esc_html__( 'Product or post ID (0: the current one)', 'shopglut' ),
				'type'        => 'text',
				'default'     => '0',
				'toggle_slug' => 'main_content',
			),
		);
	}

	public function render( $attrs, $content = null, $render_slug = '' ) {
		return ShopGlut_Product_Video_Integrations::$instance->render( array( 'id' => $this->props['product_id'] ?? 0 ) );
	}
}
