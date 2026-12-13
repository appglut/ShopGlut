<?php
/**
 * Bought Together admin: the products, discounts and texts chosen on a product.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Bought_Together_Admin class.
 */
class ShopGlut_Bought_Together_Admin {

	public function __construct() {
		add_action( 'woocommerce_product_options_related', array( $this, 'fields' ) );
		add_action( 'woocommerce_admin_process_product_object', array( $this, 'save' ) );
	}

	public function fields() {
		global $post;
		$ids = array_filter( array_map( 'absint', (array) get_post_meta( $post->ID, '_sg_fbt_ids', true ) ) );
		echo '<p class="form-field"><label for="sg_fbt_ids">' . esc_html__( 'Bought together', 'shopglut' ) . '</label><input type="hidden" name="sg_fbt_panel" value="1"><select class="wc-product-search" multiple style="width:50%" id="sg_fbt_ids" name="sg_fbt_ids[]" data-sortable="true" data-placeholder="' . esc_attr__( 'Search for a product…', 'shopglut' ) . '" data-action="woocommerce_json_search_products_and_variations" data-exclude="' . (int) $post->ID . '">';
		foreach ( $ids as $id ) {
			$product = wc_get_product( $id );
			if ( $product ) {
				echo '<option value="' . (int) $id . '" selected>' . esc_html( wp_strip_all_tags( $product->get_formatted_name() ) ) . '</option>';
			}
		}
		echo '</select> ' . wp_kses_post( wc_help_tip( __( 'Empty: the store setting chooses. Simple products and single variations can be added.', 'shopglut' ) ) ) . '</p>';
		// A price cut per item, offered once the products are saved.
		$cuts = (array) get_post_meta( $post->ID, '_sg_fbt_items', true );
		if ( $ids ) {
			echo '<p class="form-field"><label>' . esc_html__( 'Price cut per item', 'shopglut' ) . '</label><span style="display:block;overflow:hidden">';
			foreach ( array_merge( array( 'main' ), $ids ) as $id ) {
				$product = 'main' === $id ? null : wc_get_product( $id );
				if ( 'main' !== $id && ! $product ) {
					continue;
				}
				echo '<span style="display:block;clear:both;overflow:hidden;line-height:30px;margin-bottom:4px"><input type="text" style="width:80px;margin-right:8px" name="sg_fbt_items[' . esc_attr( $id ) . ']" value="' . esc_attr( $cuts[ $id ] ?? '' ) . '" placeholder="10%">' . esc_html( $product ? wp_strip_all_tags( $product->get_name() ) : __( 'This product, when bought with any of them', 'shopglut' ) ) . '</span>';
			}
			echo '<em style="display:block;clear:both">' . esc_html__( 'An amount (5) or a percentage (10%). Empty: no cut.', 'shopglut' ) . '</em></span></p>';
		}
				woocommerce_wp_text_input( array( 'id' => '_sg_fbt_discount', 'label' => __( 'Set discount (empty = store setting)', 'shopglut' ), 'type' => 'number', 'custom_attributes' => array( 'min' => '0', 'step' => 'any' ) ) );
		woocommerce_wp_select( array( 'id' => '_sg_fbt_discount_type', 'label' => __( 'Set discount is', 'shopglut' ), 'options' => array( 'percent' => __( 'A percentage', 'shopglut' ), 'fixed' => __( 'A fixed amount', 'shopglut' ) ) ) );
		woocommerce_wp_text_input( array( 'id' => '_sg_fbt_title', 'label' => __( 'Box heading (empty = store setting)', 'shopglut' ) ) );
		woocommerce_wp_textarea_input( array( 'id' => '_sg_fbt_text', 'label' => __( 'Text above the box', 'shopglut' ) ) );
		woocommerce_wp_checkbox( array( 'id' => '_sg_fbt_off', 'label' => __( 'No bought together box', 'shopglut' ), 'description' => __( 'Switch the box off for this product', 'shopglut' ) ) );
	}

	public function save( $product ) {
		// phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput -- checked by WooCommerce; sanitized here.
		if ( ! isset( $_POST['sg_fbt_panel'] ) ) {
			return;
		}
		$product->update_meta_data( '_sg_fbt_ids', array_values( array_filter( array_map( 'absint', isset( $_POST['sg_fbt_ids'] ) ? (array) wp_unslash( $_POST['sg_fbt_ids'] ) : array() ) ) ) );
		$amount = isset( $_POST['_sg_fbt_discount'] ) ? trim( (string) wp_unslash( $_POST['_sg_fbt_discount'] ) ) : '';
		$product->update_meta_data( '_sg_fbt_discount', is_numeric( $amount ) ? (string) max( 0, (float) $amount ) : '' );
		$cuts = array();
		foreach ( isset( $_POST['sg_fbt_items'] ) ? (array) wp_unslash( $_POST['sg_fbt_items'] ) : array() as $id => $text ) {
			$text = sanitize_text_field( $text );
			if ( ShopGlut_Module_Bought_Together::cut( $text ) ) {
				$cuts[ 'main' === $id ? 'main' : absint( $id ) ] = $text;
			}
		}
		$product->update_meta_data( '_sg_fbt_items', $cuts );
		$product->update_meta_data( '_sg_fbt_title', isset( $_POST['_sg_fbt_title'] ) ? sanitize_text_field( wp_unslash( $_POST['_sg_fbt_title'] ) ) : '' );
		$product->update_meta_data( '_sg_fbt_text', isset( $_POST['_sg_fbt_text'] ) ? wp_kses_post( wp_unslash( $_POST['_sg_fbt_text'] ) ) : '' );
		$product->update_meta_data( '_sg_fbt_off', isset( $_POST['_sg_fbt_off'] ) ? 'yes' : '' );
		$product->update_meta_data( '_sg_fbt_discount_type', isset( $_POST['_sg_fbt_discount_type'] ) && 'fixed' === $_POST['_sg_fbt_discount_type'] ? 'fixed' : 'percent' );
		// phpcs:enable
	}
}
