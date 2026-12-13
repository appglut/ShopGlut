<?php
/**
 * Wishlist blocks: Wishlist page, Counter, Add to Wishlist button and Popular products. Rendered on the
 * server (the editor previews them with ServerSideRender), so they need no build step.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Wishlist_Blocks class.
 */
class ShopGlut_Wishlist_Blocks {

	/**
	 * Wishlist.
	 *
	 * @var ShopGlut_Wishlist
	 */
	private $wl;

	/**
	 * Module URL.
	 *
	 * @var string
	 */
	private $url;

	/**
	 * Constructor.
	 *
	 * @param ShopGlut_Wishlist $wl  Wishlist.
	 * @param string            $url Module URL.
	 */
	public function __construct( $wl, $url ) {
		$this->wl  = $wl;
		$this->url = $url;
		add_action( 'init', array( $this, 'register' ) );
	}

	/**
	 * Register the blocks.
	 *
	 * @return void
	 */
	public function register() {
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}
		wp_register_script(
			'shopglut-wishlist-blocks',
			$this->url . 'frontend/assets/blocks.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n' ),
			SHOPGLUT_VERSION,
			true
		);
		wp_set_script_translations( 'shopglut-wishlist-blocks', 'shopglut', SHOPGLUT_PATH . 'languages' );
		$common = array(
			'editor_script' => 'shopglut-wishlist-blocks',
			'category'      => 'woocommerce',
		);
		register_block_type(
			'shopglut/wishlist',
			$common + array(
				'render_callback' => array( $this, 'render_page' ),
				'attributes'      => array(),
			)
		);
		register_block_type(
			'shopglut/wishlist-counter',
			$common + array(
				'render_callback' => array( $this, 'render_counter' ),
				'attributes'      => array(),
			)
		);
		register_block_type(
			'shopglut/wishlist-button',
			$common + array(
				'render_callback' => array( $this, 'render_button' ),
				'uses_context'    => array( 'postId' ),
				'attributes'      => array(
					'productId' => array(
						'type'    => 'number',
						'default' => 0,
					),
				),
			)
		);
		register_block_type(
			'shopglut/popular-wishlist',
			$common + array(
				'render_callback' => array( $this, 'render_popular' ),
				'attributes'      => array(
					'limit'   => array(
						'type'    => 'number',
						'default' => 4,
					),
					'columns' => array(
						'type'    => 'number',
						'default' => 4,
					),
				),
			)
		);
	}

	/**
	 * Wrap block output.
	 *
	 * @param string $name Block.
	 * @param string $html HTML.
	 * @return string
	 */
	private static function wrap( $name, $html ) {
		return '<div ' . get_block_wrapper_attributes( array( 'class' => 'shopglut-wl-block-' . $name ) ) . '>' . $html . '</div>';
	}

	/**
	 * Wishlist page.
	 *
	 * @return string
	 */
	public function render_page() {
		return self::wrap( 'page', $this->wl->page_shortcode() );
	}

	/**
	 * Counter.
	 *
	 * @return string
	 */
	public function render_counter() {
		return self::wrap( 'counter', $this->wl->counter_shortcode() );
	}

	/**
	 * Button.
	 *
	 * @param array    $atts    Attributes.
	 * @param string   $content Content.
	 * @param WP_Block $block   Block.
	 * @return string
	 */
	public function render_button( $atts, $content = '', $block = null ) {
		$id = ! empty( $atts['productId'] ) ? (int) $atts['productId'] : ( $block && isset( $block->context['postId'] ) ? (int) $block->context['postId'] : get_the_ID() );
		return self::wrap( 'button', $this->wl->button_shortcode( array( 'id' => $id ) ) );
	}

	/**
	 * Popular products.
	 *
	 * @param array $atts Attributes.
	 * @return string
	 */
	public function render_popular( $atts ) {
		$html = $this->wl->popular_shortcode(
			array(
				'limit'   => isset( $atts['limit'] ) ? (int) $atts['limit'] : 4,
				'columns' => isset( $atts['columns'] ) ? (int) $atts['columns'] : 4,
			)
		);
		return self::wrap( 'popular', '' !== $html ? $html : ( defined( 'REST_REQUEST' ) && REST_REQUEST ? '<p>' . esc_html__( 'Popular products appear here once customers save products.', 'shopglut' ) . '</p>' : '' ) );
	}
}
