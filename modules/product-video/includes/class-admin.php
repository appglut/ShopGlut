<?php
/**
 * Product Video admin: the "Videos" panel of a product and the video field of each variation.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Product_Video_Admin class.
 */
class ShopGlut_Product_Video_Admin {

	private $module;

	public function __construct( $module ) {
		$this->module = $module;
		add_filter( 'woocommerce_product_data_tabs', array( $this, 'product_tab' ) );
		add_action( 'woocommerce_product_data_panels', array( $this, 'panel' ) );
		add_action( 'woocommerce_admin_process_product_object', array( $this, 'save' ) );
		add_action( 'woocommerce_product_after_variable_attributes', array( $this, 'variation_field' ), 10, 3 );
		add_action( 'woocommerce_admin_process_variation_object', array( $this, 'save_variation' ), 10, 2 );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
	}

	public function assets() {
		$screen = get_current_screen();
		if ( $screen && 'product' === $screen->id ) {
			wp_enqueue_media();
			ShopGlut_Product_Video_Admin::scripts( $this->module );
		}
	}

	/** Row buttons: media library and cover from a frame. */
	public static function scripts( $module ) {
		wp_enqueue_media();
		wp_enqueue_script( 'sg-product-video-admin', $module->url . 'assets/admin.js', array( 'jquery' ), SHOPGLUT_VERSION, true );
		wp_localize_script(
			'sg-product-video-admin',
			'sgVideoAdmin',
			array(
				'ajax'  => admin_url( 'admin-ajax.php' ),
				'nonce' => wp_create_nonce( 'sg_video_upload' ),
				'file'  => __( 'Frames can be taken only from a video file on this site.', 'shopglut' ),
				'use'   => __( 'Use this frame', 'shopglut' ),
				'close' => __( 'Close', 'shopglut' ),
				'fail'  => __( 'The picture could not be saved.', 'shopglut' ),
			)
		);
	}

	public function product_tab( $tabs ) {
		$tabs['sgpv'] = array( 'label' => __( 'Videos', 'shopglut' ), 'target' => 'sgpv_product_data', 'class' => array(), 'priority' => 67 );
		return $tabs;
	}

	public function row( $i, $video ) {
		$field = static function ( $key, $placeholder, $pick ) use ( $i, $video ) {
			$out = '<span style="display:flex;gap:6px;margin:0 0 4px"><input type="text" style="float:none;flex:1;width:auto" name="sgpv[' . esc_attr( $i ) . '][' . $key . ']" value="' . esc_attr( $video[ $key ] ) . '" placeholder="' . esc_attr( $placeholder ) . '">';
			if ( $pick ) {
				$out .= '<button type="button" class="button sgpv-pick" data-type="' . esc_attr( $pick ) . '">' . esc_html__( 'Media library', 'shopglut' ) . '</button>';
			}
			return $out . '</span>';
		};
		$video += array( 'image' => 0, 'description' => '', 'date' => '' );
		$image  = '<span style="display:flex;gap:6px;margin:0 0 4px;align-items:center"><input type="number" min="0" style="float:none;width:110px" name="sgpv[' . esc_attr( $i ) . '][image]" value="' . esc_attr( $video['image'] ? $video['image'] : '' ) . '" placeholder="' . esc_attr__( 'Picture ID', 'shopglut' ) . '"><button type="button" class="button sgpv-pick" data-type="image" data-value="id">' . esc_html__( 'Link to a gallery picture', 'shopglut' ) . '</button></span>';
		return '<div class="sgpv-row" style="border:1px solid #dcdcde;margin:8px 12px;padding:8px">'
			. $field( 'url', __( 'YouTube, Vimeo, Dailymotion or video file address', 'shopglut' ), 'video' )
			. $field( 'title', __( 'Caption (optional)', 'shopglut' ), '' )
			. $field( 'poster', __( 'Cover picture address (optional; else the product picture)', 'shopglut' ), 'image' )
			. '<button type="button" class="button sgpv-frame" style="margin:0 0 4px">' . esc_html__( 'Take the cover from a video frame', 'shopglut' ) . '</button>'
			. $image
			. (string) apply_filters( 'shopglut_video_row', '', $i, $video )
			. '<br><button type="button" class="button-link sgpv-remove" style="color:#b32d2e">' . esc_html__( 'Remove video', 'shopglut' ) . '</button></div>';
	}

	public function panel() {
		global $post;
		$product = wc_get_product( $post->ID );
		if ( ! $product ) {
			return;
		}
		echo '<div id="sgpv_product_data" class="panel woocommerce_options_panel hidden"><input type="hidden" name="sgpv_panel" value="1"><div id="sgpv-rows">';
		foreach ( ShopGlut_Module_Product_Video::stored( $product ) as $i => $video ) {
			echo $this->row( $i, $video ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- row() escapes.
		}
		echo '</div><p><button type="button" class="button" id="sgpv-add">' . esc_html__( 'Add a video', 'shopglut' ) . '</button></p>';
		echo '<script type="text/template" id="sgpv-template">' . $this->row( '__i__', array( 'url' => '', 'title' => '', 'poster' => '' ) ) . '</script></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Save the videos (nonce checked by WooCommerce's product save).
	 *
	 * @param WC_Product $product Product.
	 */
	public function save( $product ) {
		// phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( ! isset( $_POST['sgpv_panel'] ) ) {
			return;
		}
		$videos = array();
		foreach ( isset( $_POST['sgpv'] ) ? (array) wp_unslash( $_POST['sgpv'] ) : array() as $video ) {
			$url = esc_url_raw( trim( (string) ( $video['url'] ?? '' ) ), array( 'http', 'https' ) );
			if ( '' !== $url ) {
				$videos[] = (array) apply_filters( 'shopglut_video_save', array(
					'url'    => $url,
					'title'  => sanitize_text_field( (string) ( $video['title'] ?? '' ) ),
					'poster' => esc_url_raw( trim( (string) ( $video['poster'] ?? '' ) ), array( 'http', 'https' ) ),
					'image'  => absint( $video['image'] ?? 0 ),
				), $video );
			}
		}
		$product->update_meta_data( '_sg_videos', $videos );
		// The older single video is now part of the list above.
		$product->delete_meta_data( ShopGlut_Module_Product_Video::META );
		// phpcs:enable
	}

	public function variation_field( $loop, $data, $variation ) {
		woocommerce_wp_text_input(
			array(
				'id'            => 'sgpv_gallery_' . $loop,
				'name'          => 'sgpv_gallery[' . $loop . ']',
				'label'         => __( 'Variation gallery picture IDs (slider gallery), comma separated', 'shopglut' ),
				'value'         => get_post_meta( $variation->ID, '_sg_variation_gallery', true ),
				'wrapper_class' => 'form-row form-row-full',
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'            => 'sgpv_variation_' . $loop,
				'name'          => 'sgpv_variation[' . $loop . ']',
				'label'         => __( 'Variation video address', 'shopglut' ),
				'value'         => get_post_meta( $variation->ID, ShopGlut_Module_Product_Video::META, true ),
				'wrapper_class' => 'form-row form-row-full',
			)
		);
	}

	/**
	 * Save a variation's video (nonce checked by WooCommerce).
	 *
	 * @param WC_Product_Variation $variation Variation.
	 * @param int                  $i         Row.
	 */
	public function save_variation( $variation, $i ) {
		if ( isset( $_POST['sgpv_gallery'][ $i ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$ids = wp_parse_id_list( sanitize_text_field( wp_unslash( $_POST['sgpv_gallery'][ $i ] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$variation->update_meta_data( '_sg_variation_gallery', implode( ',', array_filter( $ids ) ) );
		}
		if ( isset( $_POST['sgpv_variation'][ $i ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$variation->update_meta_data( ShopGlut_Module_Product_Video::META, esc_url_raw( wp_unslash( $_POST['sgpv_variation'][ $i ] ), array( 'http', 'https' ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		}
	}
}
