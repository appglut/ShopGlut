<?php
/**
 * Elementor widgets of the wishlist. Each prints the shortcode of the same name.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shared parts.
 */
abstract class ShopGlut_Wishlist_Elementor_Widget extends \Elementor\Widget_Base {

	const TAG = '';

	public function get_name() {
		return str_replace( '_', '-', static::TAG );
	}

	public function get_icon() {
		return 'eicon-heart';
	}

	public function get_categories() {
		return array( 'general' );
	}

	protected function render() {
		echo do_shortcode( '[' . static::TAG . ']' );
	}
}

/**
 * Page widget.
 */
class ShopGlut_Wishlist_Elementor_Page extends ShopGlut_Wishlist_Elementor_Widget {

	const TAG = 'shopglut_wishlist';

	public function get_title() {
		return __( 'ShopGlut Wishlist', 'shopglut' );
	}
}

/**
 * Button widget.
 */
class ShopGlut_Wishlist_Elementor_Button extends ShopGlut_Wishlist_Elementor_Widget {

	const TAG = 'shopglut_wishlist_button';

	public function get_title() {
		return __( 'ShopGlut Wishlist Button', 'shopglut' );
	}
}

/**
 * Counter widget.
 */
class ShopGlut_Wishlist_Elementor_Counter extends ShopGlut_Wishlist_Elementor_Widget {

	const TAG = 'shopglut_wishlist_counter';

	public function get_title() {
		return __( 'ShopGlut Wishlist Counter', 'shopglut' );
	}
}

/**
 * Popular widget.
 */
class ShopGlut_Wishlist_Elementor_Popular extends ShopGlut_Wishlist_Elementor_Widget {

	const TAG = 'shopglut_popular_wishlist';

	public function get_title() {
		return __( 'ShopGlut Most Wishlisted', 'shopglut' );
	}
}
