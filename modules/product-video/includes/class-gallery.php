<?php
/**
 * Product Video slider gallery: replaces WooCommerce's product images with one slider of pictures and videos.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Product_Video_Gallery class.
 */
class ShopGlut_Product_Video_Gallery {

	private $module;

	/** @var ShopGlut_Product_Video_Gallery|null */
	public static $instance = null;

	/** @var int Product whose videos the slider has drawn on this page. */
	public static $shown = 0;

	public function __construct( $module ) {
		self::$instance = $this;
		$this->module   = $module;
		add_action( 'wp', array( $this, 'replace' ) );
		add_filter( 'woocommerce_available_variation', array( $this, 'variation' ), 20, 3 );
	}

	/** Swap the gallery on product pages that are not page designs. */
	public function replace() {
		if ( ! $this->module->opt( 'slider', 0 ) || ! function_exists( 'is_product' ) || ! is_product() || ShopGlut_Slots::held( 'product-video' ) ) {
			return;
		}
		remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
		add_action( 'woocommerce_before_single_product_summary', array( $this, 'show' ), 20 );
	}

	/**
	 * One picture slide.
	 *
	 * @param int $id Image.
	 * @return array html, thumb.
	 */
	private function picture( $id ) {
		$full = (string) wp_get_attachment_image_url( $id, 'full' );
		return array(
			'html'  => '<div class="sg-slide" data-full="' . esc_url( $full ) . '">' . wp_get_attachment_image( $id, 'woocommerce_single' ) . '</div>',
			'thumb' => (string) wp_get_attachment_image_url( $id, 'woocommerce_gallery_thumbnail' ),
			'video' => false,
		);
	}

	private function video( $product, $video, $image_id ) {
		$cover = $image_id ? (string) wp_get_attachment_image_url( $image_id, 'large' ) : '';
		$own   = esc_url_raw( (string) $this->module->opt( 'default_thumb', '' ) );
		$thumb = $video['poster'] ? $video['poster'] : ( $own ? $own : ( $image_id ? (string) wp_get_attachment_image_url( $image_id, 'woocommerce_gallery_thumbnail' ) : wc_placeholder_img_src() ) );
		// What the lightbox plays.
		$source = ShopGlut_Module_Product_Video::source( $video['url'] );
		$big    = 'link' === $source['type'] ? '' : ' data-lb-type="' . esc_attr( $source['type'] ) . '" data-lb-src="' . esc_url( 'frame' === $source['type'] ? add_query_arg( 'autoplay', 1, $source['src'] ) : $source['src'] ) . '"';
		return array(
			'html'  => '<div class="sg-slide is-video"' . $big . '>' . $this->module->player( $video, $cover, $product->get_name() ) . '</div>',
			'thumb' => (string) apply_filters( 'shopglut_video_thumb', $thumb, $video ),
			'video' => true,
		);
	}

	/**
	 * Slides of a product: pictures with their videos placed.
	 *
	 * @param WC_Product $product Product.
	 * @param int[]      $ids     Pictures.
	 * @param array[]    $videos  Videos.
	 * @return array[]
	 */
	private function slides( $product, $ids, $videos ) {
		$linked = array();
		$free   = array();
		foreach ( $videos as $video ) {
			if ( $video['image'] && in_array( (int) $video['image'], $ids, true ) ) {
				$linked[ (int) $video['image'] ][] = $video;
			} else {
				$free[] = $this->video( $product, $video, $ids ? $ids[0] : 0 );
			}
		}
		$slides = array();
		foreach ( $ids as $id ) {
			if ( empty( $linked[ $id ] ) ) {
				$slides[] = $this->picture( $id );
				continue;
			}
			foreach ( $linked[ $id ] as $video ) {
				$slides[] = $this->video( $product, $video, $id );
			}
		}
		$place = $this->module->opt( 'gallery_place', 'after_main' );
		$at    = 'start' === $place ? 0 : ( 'end' === $place ? count( $slides ) : min( 1, count( $slides ) ) );
		/**
		 * Where videos that are not linked to a picture go in the slider (0 = first).
		 *
		 * @param int $at    Position.
		 * @param int $count Number of picture slides.
		 */
		$at = max( 0, min( count( $slides ), (int) apply_filters( 'shopglut_video_position', $at, count( $slides ) ) ) );
		array_splice( $slides, $at, 0, $free );
		/** The final slides. Each has 'video' => bool. */
		return array_values( (array) apply_filters( 'shopglut_video_slides', $slides ) );
	}

	/**
	 * Slider markup.
	 *
	 * @param array[] $slides Slides.
	 * @return string
	 */
	private function markup( $slides ) {
		if ( ! $slides ) {
			return '<div class="sg-slider"><div class="sg-stage"><div class="sg-slide is-on">' . wc_placeholder_img( 'woocommerce_single' ) . '</div></div></div>';
		}
		$m      = $this->module;
		$thumbs = (string) $m->opt( 'slider_thumbs', 'bottom' );
		$config = array(
			'loop'  => (bool) $m->opt( 'slider_loop', 1 ),
			'auto'  => max( 0, (int) $m->opt( 'slider_auto', 0 ) ),
			'zoom'  => (string) $m->opt( 'slider_zoom', 'inner' ),
			'open'  => $m->opt( 'slider_lightbox', 1 ) ? (string) $m->opt( 'slider_lightbox_mode', 'lightbox' ) : '',
			'level' => max( 1.5, min( 4, (float) $m->opt( 'slider_zoom_level', 2 ) ) ),
		);
		$arrow  = sanitize_hex_color( (string) $m->opt( 'slider_arrow_color', '#111111' ) );
		$back   = sanitize_hex_color( (string) $m->opt( 'slider_arrow_background', '#ffffff' ) );
		$style  = '--sg-arrow:' . ( $arrow ? $arrow : '#111' ) . ';--sg-arrow-bg:' . ( $back ? $back : '#fff' ) . ';--sg-count:' . max( 3, min( 8, (int) $m->opt( 'slider_count', 4 ) ) );
		$class  = 'sg-slider thumbs-' . sanitize_html_class( $thumbs ) . ( $m->opt( 'slider_fade', 0 ) ? ' is-fade' : '' ) . ( $m->opt( 'slider_adaptive', 1 ) ? ' is-adaptive' : ' is-fixed' ) . ( 'lightbox' === $config['open'] ? ' has-lightbox' : '' );
		/** Extra classes of the slider (thumbnail grid, only videos). */
		$class = (string) apply_filters( 'shopglut_video_slider_class', $class );

		$out = '<div class="' . esc_attr( $class ) . '" style="' . esc_attr( $style ) . '" data-config="' . esc_attr( wp_json_encode( $config ) ) . '"><div class="sg-stage">';
		foreach ( $slides as $i => $slide ) {
			$out .= 0 === $i ? preg_replace( '/class="sg-slide/', 'class="sg-slide is-on', $slide['html'], 1 ) : $slide['html'];
		}
		if ( count( $slides ) > 1 && $m->opt( 'slider_arrows', 1 ) ) {
			$out .= '<button type="button" class="sg-arrow is-prev" aria-label="' . esc_attr__( 'Previous', 'shopglut' ) . '">&#8249;</button><button type="button" class="sg-arrow is-next" aria-label="' . esc_attr__( 'Next', 'shopglut' ) . '">&#8250;</button>';
		}
		if ( $m->opt( 'slider_lightbox', 1 ) ) {
			// A drawing, not an emoji character: WordPress would swap that for a picture in its own colours.
			$glass = 'zoom' === $m->opt( 'slider_lightbox_icon', 'expand' ) ? '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/></svg>' : '&#10530;';
			$label = 'full' === $config['open'] ? __( 'Full screen', 'shopglut' ) : __( 'Open lightbox', 'shopglut' );
			$out  .= '<button type="button" class="sg-full at-' . sanitize_html_class( (string) $m->opt( 'slider_lightbox_position', 'tr' ) ) . '" aria-label="' . esc_attr( $label ) . '">' . $glass . '</button>';
		}
		$out .= '</div>';
		if ( count( $slides ) > 1 && 'none' !== $thumbs ) {
			$arrows = $m->opt( 'slider_thumb_arrows', 0 );
			$out   .= '<div class="sg-thumbs-box">';
			if ( $arrows ) {
				$out .= '<button type="button" class="sg-thumbs-arrow is-prev" aria-label="' . esc_attr__( 'Earlier thumbnails', 'shopglut' ) . '">&#8249;</button>';
			}
			$out .= '<div class="sg-thumbs">';
			foreach ( $slides as $i => $slide ) {
				$out .= '<button type="button" class="sg-thumb' . ( $slide['video'] ? ' is-video' : '' ) . ( 0 === $i ? ' is-on' : '' ) . '" aria-label="' . esc_attr( sprintf( /* translators: %d: slide number. */ __( 'Slide %d', 'shopglut' ), $i + 1 ) ) . '"><img src="' . esc_url( $slide['thumb'] ) . '" alt=""></button>';
			}
			$out .= '</div>';
			if ( $arrows ) {
				$out .= '<button type="button" class="sg-thumbs-arrow is-next" aria-label="' . esc_attr__( 'Later thumbnails', 'shopglut' ) . '">&#8250;</button>';
			}
			$out .= '</div>';
		}
		/** More inside the slider (the callback escapes it). */
		return $out . apply_filters( 'shopglut_video_slider_extra', '', $slides ) . '</div>';
	}

	public function show() {
		global $product;
		// A page design draws its own gallery; this hook also runs inside it.
		if ( ! $product instanceof WC_Product || ShopGlut_Slots::held( 'product-video' ) ) {
			return;
		}
		$videos = ShopGlut_Module_Product_Video::videos( $product );
		$ids    = array_values( array_unique( array_filter( array_merge( array( (int) $product->get_image_id() ), array_map( 'intval', $product->get_gallery_image_ids() ) ) ) ) );
		$this->module->enqueue();
		if ( $videos ) {
			$this->module->shown( $product, $videos );
		}
		self::$shown = $product->get_id();
		// Normally printed under the videos block, which the slider takes the place of. In the gallery's column.
		$after = $videos ? apply_filters( 'shopglut_video_after', '', $product ) : '';
		echo '<div class="images sg-slider-column"><div class="sg-slider-wrap">' . $this->markup( $this->slides( $product, $ids, $videos ) ) . '</div>' . $after . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped while built, and by the callbacks.
	}

	/**
	 * The slider in place of a page design's own pictures, or ''.
	 *
	 * @param WC_Product $item Product.
	 * @return string
	 */
	public function design( $item ) {
		if ( ! $this->module->opt( 'slider', 0 ) || ! is_product() || ! $item instanceof WC_Product ) {
			return '';
		}
		global $product;
		$old     = $product;
		$product = $item; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		ob_start();
		$this->show();
		$product = $old; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		return (string) ob_get_clean();
	}

	/**
	 * A variation's own pictures and video as a slider.
	 *
	 * @param array                $data      Variation data.
	 * @param WC_Product           $product   Parent.
	 * @param WC_Product_Variation $variation Variation.
	 * @return array
	 */
	public function variation( $data, $product, $variation ) {
		if ( ! $this->module->opt( 'slider', 0 ) ) {
			return $data;
		}
		$ids = array_filter( wp_parse_id_list( (string) $variation->get_meta( '_sg_variation_gallery' ) ) );
		$url = (string) $variation->get_meta( ShopGlut_Module_Product_Video::META );
		if ( ! $ids && '' === $url ) {
			return $data;
		}
		$own = (int) $variation->get_image_id( 'edit' );
		$ids = array_values( array_unique( array_filter( array_merge( array( $own ? $own : (int) $product->get_image_id() ), $ids ) ) ) );
		$videos = '' !== $url ? array( array( 'url' => $url, 'title' => '', 'poster' => '', 'image' => 0 ) ) : array();
		$data['sg_slider_html'] = $this->markup( $this->slides( $variation, $ids, $videos ) );
		unset( $data['sg_video_html'] );
		return $data;
	}
}
