<?php
/**
 * Countdown campaign screen.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Urgency_Admin class.
 */
class ShopGlut_Urgency_Admin {

	private $module;

	public function __construct( $module ) {
		$this->module = $module;
		$type         = ShopGlut_Module_Urgency::POST_TYPE;
		add_action( 'add_meta_boxes_' . $type, array( $this, 'meta_boxes' ) );
		add_action( 'save_post_' . $type, array( $this, 'save' ) );
		ShopGlut_Product_Rules::duplicable( $type, ShopGlut_Module_Urgency::META );
		add_filter( 'manage_' . $type . '_posts_columns', array( $this, 'columns' ) );
		add_action( 'manage_' . $type . '_posts_custom_column', array( $this, 'column' ), 10, 2 );
	}

	public function meta_boxes( $post ) {
		add_meta_box( 'sgcd', __( 'Countdown', 'shopglut' ), array( $this, 'box' ), $post->post_type, 'normal', 'high' );
	}

	public function box( $post ) {
		$d = ShopGlut_Module_Urgency::campaign_data( $post->ID );
		wp_nonce_field( 'sgcd_save', 'sgcd_nonce' );
		/* translators: %s: time zone. */
		echo '<p class="description">' . esc_html( sprintf( __( 'Times are in the store time zone (%s). The countdown only shows the deadline: it does not change prices.', 'shopglut' ), wp_timezone_string() ) ) . '</p>';
		foreach ( array( 'start' => __( 'Starts (empty = now)', 'shopglut' ), 'end' => __( 'Ends', 'shopglut' ) ) as $key => $label ) {
			echo '<p><label><strong>' . esc_html( $label ) . '</strong> <input type="datetime-local" name="sgcd[' . esc_attr( $key ) . ']" value="' . esc_attr( $d[ $key ] ) . '"></label></p>';
		}
		echo '<p><label><strong>' . esc_html__( 'Words before the countdown', 'shopglut' ) . '</strong> <input type="text" class="regular-text" name="sgcd[text]" value="' . esc_attr( $d['text'] ) . '"></label></p><p><label><strong>' . esc_html__( 'At the end', 'shopglut' ) . '</strong> <select name="sgcd[at_end]">';
		foreach ( array( 'hide' => __( 'Hide the countdown', 'shopglut' ), 'message' => __( 'Show a message', 'shopglut' ), 'stop_selling' => __( 'Show a message and stop selling these products', 'shopglut' ) ) as $key => $label ) {
			echo '<option value="' . esc_attr( $key ) . '" ' . selected( $d['at_end'], $key, false ) . '>' . esc_html( $label ) . '</option>';
		}
		echo '</select></label></p><p><label><strong>' . esc_html__( 'End message', 'shopglut' ) . '</strong> <input type="text" class="regular-text" name="sgcd[ended_text]" value="' . esc_attr( $d['ended_text'] ) . '"></label></p>';
		echo '<p><label><input type="checkbox" name="sgcd[to_start]" value="1" ' . checked( $d['to_start'], 1, false ) . '> ' . esc_html__( 'Before it starts, count down to the start', 'shopglut' ) . '</label></p>';
		foreach ( array( 'start_text' => __( 'Words before the start countdown', 'shopglut' ), 'button' => __( 'Button text', 'shopglut' ), 'button_url' => __( 'Button link', 'shopglut' ) ) as $key => $label ) {
			echo '<p><label><strong>' . esc_html( $label ) . '</strong> <input type="text" class="regular-text" name="sgcd[' . esc_attr( $key ) . ']" value="' . esc_attr( $d[ $key ] ) . '"></label></p>';
		}
		echo '<hr>';
		ShopGlut_Product_Rules::fields( $d, 'sgcd', __( 'countdown (shortcode only)', 'shopglut' ) );
	}

	public function save( $post_id ) {
		if ( ! isset( $_POST['sgcd_nonce'], $_POST['sgcd'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sgcd_nonce'] ), 'sgcd_save' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		update_post_meta( $post_id, ShopGlut_Module_Urgency::META, wp_slash( ShopGlut_Module_Urgency::clean_data( (array) wp_unslash( $_POST['sgcd'] ) ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- clean_data() sanitizes.
	}

	public function columns( $columns ) {
		$columns['sgcd_state']     = __( 'Status', 'shopglut' );
		$columns['sgcd_shortcode'] = __( 'Shortcode', 'shopglut' );
		return $columns;
	}

	public function column( $column, $post_id ) {
		if ( 'sgcd_shortcode' === $column ) {
			echo '<code>[shopglut_countdown id="' . (int) $post_id . '"]</code>';
		} elseif ( 'sgcd_state' === $column ) {
			$labels = array( 'unset' => __( 'No end time', 'shopglut' ), 'waiting' => __( 'Not started', 'shopglut' ), 'running' => __( 'Running', 'shopglut' ), 'ended' => __( 'Ended', 'shopglut' ) );
			echo esc_html( $labels[ ShopGlut_Module_Urgency::state( ShopGlut_Module_Urgency::campaign_data( $post_id ) )['state'] ] );
		}
	}
}
