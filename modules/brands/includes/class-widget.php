<?php
/**
 * Brands widget: a list of names or logos, or a dropdown that opens the brand page.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Brands_Widget class.
 */
class ShopGlut_Brands_Widget extends WP_Widget {

	public function __construct() {
		parent::__construct( 'sg_brands', __( 'ShopGlut Brands', 'shopglut' ), array( 'description' => __( 'Product brands as a list, logos or a dropdown.', 'shopglut' ) ) );
	}

	public function widget( $args, $instance ) {
		$module = ShopGlut_Modules::instance()->get( 'brands' );
		if ( ! $module ) {
			return;
		}
		$style  = $instance['style'] ?? 'list';
		$picked = (string) ( $instance['brands'] ?? '' );
		$limit  = absint( $instance['limit'] ?? 0 );
		$body   = $this->body( $module, $style, $picked, $limit );
		if ( '' === $body ) {
			return;
		}
		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( ! empty( $instance['title'] ) ) {
			echo $args['before_title'] . esc_html( $instance['title'] ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo $body . $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- body() escapes.
	}

	/** Widget content, escaped. */
	private function body( $module, $style, $picked, $limit ) {
		$first = trim( explode( ',', $picked )[0] );
		if ( 'az' === $style ) {
			return $module->az_list( array( 'columns' => 1 ) );
		}
		if ( 'products' === $style ) {
			return $module->brand_products( array( 'brand' => $picked, 'limit' => $limit ? $limit : 3, 'columns' => 1 ) );
		}
		if ( 'about' === $style ) {
			$info = ShopGlut_Brands_Extras::render( 'shopglut_brand_info', array( 'brand' => $first ) );
			return $info;
		}
		if ( 'current' === $style ) {
			return is_product() ? $module->product_brand_shortcode( array( 'id' => get_queried_object_id(), 'show' => 'both' ) ) : '';
		}
		if ( 'logos' === $style ) {
			return $module->grid( array( 'columns' => 3, 'title' => 'none', 'count' => 0, 'ids' => $picked, 'limit' => $limit ) );
		}
		$terms = $module->terms( array( 'hide_empty' => 1, 'ids' => $picked, 'limit' => $limit ) );
		if ( ! $terms ) {
			return '';
		}
		$out = 'dropdown' === $style ? '<select aria-label="' . esc_attr__( 'Brand', 'shopglut' ) . '" onchange="if(this.value){location.href=this.value}"><option value="">' . esc_html__( 'Choose a brand', 'shopglut' ) . '</option>' : '<ul>';
		foreach ( $terms as $term ) {
			$link = get_term_link( $term );
			$link = is_wp_error( $link ) ? '' : $link;
			if ( 'dropdown' === $style ) {
				$out .= '<option value="' . esc_url( $link ) . '" ' . selected( is_tax( $term->taxonomy, $term->term_id ), true, false ) . '>' . esc_html( $term->name ) . '</option>';
			} else {
				$out .= '<li><a href="' . esc_url( $link ) . '">' . esc_html( $term->name ) . '</a> (' . (int) $term->count . ')</li>';
			}
		}
		return $out . ( 'dropdown' === $style ? '</select>' : '</ul>' );
	}

	/** Content choices. */
	private function styles() {
		return array( 'list' => __( 'List', 'shopglut' ), 'logos' => __( 'Logos', 'shopglut' ), 'dropdown' => __( 'Dropdown', 'shopglut' ), 'az' => __( 'A–Z list', 'shopglut' ), 'products' => __( 'Products of a brand', 'shopglut' ), 'about' => __( 'About a brand', 'shopglut' ), 'current' => __( 'Brand of the product on show', 'shopglut' ) );
	}

	public function form( $instance ) {
		$title = $instance['title'] ?? __( 'Brands', 'shopglut' );
		$style = $instance['style'] ?? 'list';
		echo '<p><label>' . esc_html__( 'Title', 'shopglut' ) . ' <input class="widefat" name="' . esc_attr( $this->get_field_name( 'title' ) ) . '" value="' . esc_attr( $title ) . '"></label></p>';
		echo '<p><label>' . esc_html__( 'Show', 'shopglut' ) . ' <select class="widefat" name="' . esc_attr( $this->get_field_name( 'style' ) ) . '">';
		foreach ( $this->styles() as $key => $label ) {
			echo '<option value="' . esc_attr( $key ) . '" ' . selected( $style, $key, false ) . '>' . esc_html( $label ) . '</option>';
		}
		echo '</select></label></p>';
		echo '<p><label>' . esc_html__( 'Only these brands (slugs, separated by commas)', 'shopglut' ) . ' <input class="widefat" name="' . esc_attr( $this->get_field_name( 'brands' ) ) . '" value="' . esc_attr( $instance['brands'] ?? '' ) . '"></label></p>';
		echo '<p><label>' . esc_html__( 'Number to show (0 = all)', 'shopglut' ) . ' <input class="tiny-text" type="number" min="0" name="' . esc_attr( $this->get_field_name( 'limit' ) ) . '" value="' . absint( $instance['limit'] ?? 0 ) . '"></label></p>';
	}

	public function update( $new_instance, $old_instance ) {
		return array(
			'title'  => sanitize_text_field( $new_instance['title'] ?? '' ),
			'style'  => isset( $this->styles()[ $new_instance['style'] ?? '' ] ) ? $new_instance['style'] : 'list',
			'brands' => sanitize_text_field( $new_instance['brands'] ?? '' ),
			'limit'  => absint( $new_instance['limit'] ?? 0 ),
		);
	}
}
