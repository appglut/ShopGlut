<?php
/**
 * Widget: the filter panel in a sidebar.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Filters_Widget class.
 */
class ShopGlut_Filters_Widget extends WP_Widget {

	public function __construct() {
		parent::__construct( 'shopglut_filters', __( 'ShopGlut: Shop filters', 'shopglut' ), array( 'description' => __( 'The filter panel on shop and category pages.', 'shopglut' ) ) );
	}

	public function widget( $args, $instance ) {
		if ( ! function_exists( 'is_shop' ) || ! ( is_shop() || is_product_taxonomy() ) ) {
			return;
		}
		$panel = do_shortcode( '[shopglut_filter]' );
		if ( $panel ) {
			echo $args['before_widget'] . $panel . $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme wrappers and the escaped panel.
		}
	}

	public function form( $instance ) {
		echo '<p>' . esc_html__( 'Shows the filter set in use. It then no longer prints above the products.', 'shopglut' ) . '</p>';
	}
}
