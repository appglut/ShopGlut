<?php
/**
 * Product Video in more places: the featured video of posts by shortcode and block, translations, external
 * products, themes that replace the WooCommerce gallery, and Divi.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Product_Video_Places class.
 */
class ShopGlut_Product_Video_Places {

	private $module;

	public function __construct( $module ) {
		$this->module = $module;
		add_shortcode( 'shopglut_featured_video', array( $this, 'shortcode' ) );
		add_filter( 'shopglut_videos', array( $this, 'translated' ), 5, 2 );
		add_filter( 'shopglut_videos', array( $this, 'external' ), 8, 2 );
		add_filter( 'blocksy:woocommerce:product-view:use-default', array( $this, 'default_gallery' ), 20 );
		add_filter( 'astra_addon_override_single_product_layout', array( $this, 'astra_gallery' ), 20 );
		add_action( 'et_builder_ready', array( $this, 'divi' ) );
	}

	/** Featured video of a post or page, by ID (0: the current one). */
	public static function post_video( $id ) {
		return $id ? ShopGlut_Product_Video_Extras::$instance->post_video( $id ) : '';
	}

	public function shortcode( $atts ) {
		$atts = shortcode_atts( array( 'id' => 0 ), $atts );
		return self::post_video( $atts['id'] ? absint( $atts['id'] ) : (int) get_the_ID() );
	}

	/** WPML: a translation without videos shows those of the original product. */
	public function translated( $videos, $product ) {
		if ( $videos || ! defined( 'ICL_SITEPRESS_VERSION' ) ) {
			return $videos;
		}
		$original = (int) apply_filters( 'wpml_object_id', $product->get_id(), 'product', false, apply_filters( 'wpml_default_language', null ) );
		if ( ! $original || $original === $product->get_id() ) {
			return $videos;
		}
		$source = wc_get_product( $original );
		return $source ? ShopGlut_Module_Product_Video::stored( $source ) : $videos;
	}

	/** An external product whose address is a video shows it. */
	public function external( $videos, $product ) {
		if ( $videos || ! $this->module->opt( 'external_url', 0 ) || ! $product->is_type( 'external' ) ) {
			return $videos;
		}
		$url    = (string) $product->get_product_url();
		$source = $url ? ShopGlut_Module_Product_Video::source( $url ) : array( 'type' => 'link' );
		if ( 'link' === $source['type'] ) {
			return $videos;
		}
		return array( array( 'url' => $url, 'title' => '', 'poster' => '', 'image' => 0, 'description' => '', 'date' => '' ) );
	}

	private function needs_default_gallery() {
		if ( 'gallery' !== $this->module->opt( 'position', 'after_gallery' ) && ! $this->module->opt( 'slider', 0 ) ) {
			return false;
		}
		$product = wc_get_product( get_queried_object_id() );
		return $product && ShopGlut_Module_Product_Video::videos( $product );
	}

	/** Blocksy: use WooCommerce's gallery on products with videos, so that the videos can be in it. */
	public function default_gallery( $use ) {
		return $this->needs_default_gallery() ? true : $use;
	}

	/** Astra Pro: the same. */
	public function astra_gallery( $override ) {
		return $this->needs_default_gallery() ? false : $override;
	}

	public function divi() {
		if ( class_exists( 'ET_Builder_Module' ) ) {
			require_once $this->module->dir . 'includes/class-divi-module.php';
			new ShopGlut_Product_Video_Divi();
		}
	}
}
