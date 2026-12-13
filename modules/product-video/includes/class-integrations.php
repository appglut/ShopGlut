<?php
/**
 * Product Video in editors and other plugins: block, Elementor widget, Bricks element, Dokan vendor form.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Product_Video_Integrations class.
 */
class ShopGlut_Product_Video_Integrations {

	private $module;

	/** @var self */
	public static $instance;

	public function __construct( $module ) {
		$this->module   = $module;
		self::$instance = $this;
		add_action( 'init', array( $this, 'block' ), 20 );
		add_action( 'elementor/widgets/register', array( $this, 'elementor' ) );
		add_action( 'init', array( $this, 'bricks' ), 11 );
		add_action( 'dokan_product_edit_after_product_tags', array( $this, 'dokan_fields' ), 10, 2 );
		add_action( 'dokan_product_updated', array( $this, 'dokan_save' ) );
	}

	/** The product's videos, for editors. */
	public function render( $atts ) {
		$id = absint( $atts['id'] ?? 0 );
		$id = $id ? $id : (int) get_the_ID();
		// A post or page shows its featured video; a product its videos.
		if ( $id && 'product' !== get_post_type( $id ) ) {
			return ShopGlut_Product_Video_Places::post_video( $id );
		}
		return $this->module->shortcode( array( 'id' => $id ) );
	}

	public function block() {
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}
		wp_register_script( 'sg-video-block', $this->module->url . 'assets/block.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n' ), SHOPGLUT_VERSION, true );
		register_block_type(
			'shopglut/product-video',
			array(
				'api_version'     => 3,
				'title'           => __( 'Product Video (ShopGlut)', 'shopglut' ),
				'editor_script'   => 'sg-video-block',
				'attributes'      => array( 'id' => array( 'type' => 'integer', 'default' => 0 ) ),
				'render_callback' => array( $this, 'render' ),
			)
		);
	}

	public function elementor( $widgets ) {
		require_once $this->module->dir . 'includes/class-elementor-widget.php';
		$widgets->register( new ShopGlut_Product_Video_Elementor() );
	}

	public function bricks() {
		if ( class_exists( '\Bricks\Elements' ) ) {
			\Bricks\Elements::register_element( $this->module->dir . 'includes/class-bricks-element.php', 'sg-product-video', 'ShopGlut_Product_Video_Bricks' );
		}
	}

	public function dokan_fields( $post, $post_id ) {
		$product = wc_get_product( $post_id );
		if ( ! $product ) {
			return;
		}
		$urls = implode( "\n", wp_list_pluck( ShopGlut_Module_Product_Video::stored( $product ), 'url' ) );
		wp_nonce_field( 'sg_dokan_video', 'sg_dokan_video_nonce' );
		echo '<div class="dokan-form-group"><label class="form-label" for="sg_dokan_videos">' . esc_html__( 'Product videos (one address per line)', 'shopglut' ) . '</label><textarea class="dokan-form-control" rows="3" id="sg_dokan_videos" name="sg_dokan_videos">' . esc_textarea( $urls ) . '</textarea></div>';
	}

	public function dokan_save( $product_id ) {
		$product = wc_get_product( $product_id );
		if ( ! $product || ! isset( $_POST['sg_dokan_video_nonce'], $_POST['sg_dokan_videos'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sg_dokan_video_nonce'] ), 'sg_dokan_video' ) ) {
			return;
		}
		// A vendor may change only their own product.
		if ( (int) get_post_field( 'post_author', $product_id ) !== get_current_user_id() && ! current_user_can( 'edit_post', $product_id ) ) {
			return;
		}
		$old    = array_column( ShopGlut_Module_Product_Video::stored( $product ), null, 'url' );
		$videos = array();
		foreach ( preg_split( '/\R/', sanitize_textarea_field( wp_unslash( $_POST['sg_dokan_videos'] ) ) ) as $url ) {
			$url = esc_url_raw( trim( $url ), array( 'http', 'https' ) );
			if ( $url ) {
				$videos[] = $old[ $url ] ?? array( 'url' => $url, 'title' => '', 'poster' => '' );
			}
		}
		$product->update_meta_data( '_sg_videos', $videos );
		$product->delete_meta_data( ShopGlut_Module_Product_Video::META );
		$product->save();
	}
}
