<?php
/**
 * Shop Filters appearances: how the choices of each filter type can look, and the pieces they need
 * (term colors and pictures, the price graph).
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Filters_Appearance class.
 */
class ShopGlut_Filters_Appearance {

	/** Appearances that draw a color. */
	const COLOR = array( 'color', 'color-square', 'color-list', 'color-pill' );

	/** Appearances that draw a picture. */
	const IMAGE = array( 'image', 'image-card', 'image-list' );

	/**
	 * Appearances of a kind of filter: key => name.
	 *
	 * @param string $kind term, price, rating, stock, sale or sort.
	 * @return array
	 */
	public static function choices( $kind ) {
		switch ( $kind ) {
			case 'term':
				return array(
					'check-list'   => __( 'Checkboxes', 'shopglut' ),
					'radio'        => __( 'Radio buttons', 'shopglut' ),
					'switch'       => __( 'Switches', 'shopglut' ),
					'list'         => __( 'Text list', 'shopglut' ),
					'columns'      => __( 'Two columns', 'shopglut' ),
					'dropdown'     => __( 'Dropdown', 'shopglut' ),
					'multi'        => __( 'Dropdown with checkboxes', 'shopglut' ),
					'button'       => __( 'Buttons', 'shopglut' ),
					'cloud'        => __( 'Chips', 'shopglut' ),
					'grid'         => __( 'Grid', 'shopglut' ),
					'box'          => __( 'Square tiles', 'shopglut' ),
					'circle'       => __( 'Round tiles', 'shopglut' ),
					'segment'      => __( 'Joined bar', 'shopglut' ),
					'color'        => __( 'Color circles', 'shopglut' ),
					'color-square' => __( 'Color squares', 'shopglut' ),
					'color-list'   => __( 'Color with name', 'shopglut' ),
					'color-pill'   => __( 'Color chips', 'shopglut' ),
					'image'        => __( 'Round pictures', 'shopglut' ),
					'image-card'   => __( 'Picture cards', 'shopglut' ),
					'image-list'   => __( 'Picture with name', 'shopglut' ),
				);
			case 'price':
				return array(
					'price-range-slider'    => __( 'Slider', 'shopglut' ),
					'price-range-histogram' => __( 'Slider with graph', 'shopglut' ),
					'price-range-inputs'    => __( 'Min and max boxes', 'shopglut' ),
					'price-range-radio'     => __( 'Ranges', 'shopglut' ),
					'price-range-button'    => __( 'Range buttons', 'shopglut' ),
					'price-range-dropdown'  => __( 'Range dropdown', 'shopglut' ),
				);
			case 'rating':
				return array(
					'star-rating'     => __( 'Stars', 'shopglut' ),
					'checkbox-rating' => __( 'Stars with checkboxes', 'shopglut' ),
					'list-rating'     => __( 'Stars only', 'shopglut' ),
					'pill-rating'     => __( 'Rating chips', 'shopglut' ),
					'dropdown-rating' => __( 'Dropdown', 'shopglut' ),
				);
			case 'stock':
				return array(
					'check-list' => __( 'Checkboxes', 'shopglut' ),
					'switch'     => __( 'Switches', 'shopglut' ),
					'cloud'      => __( 'Chips', 'shopglut' ),
				);
			case 'sale':
				return array(
					'check-list' => __( 'Checkbox', 'shopglut' ),
					'switch'     => __( 'Switch', 'shopglut' ),
					'cloud'      => __( 'Chip', 'shopglut' ),
				);
			case 'sort':
				return array(
					'radio'    => __( 'Radio buttons', 'shopglut' ),
					'list'     => __( 'Text list', 'shopglut' ),
					'cloud'    => __( 'Chips', 'shopglut' ),
					'dropdown' => __( 'Dropdown', 'shopglut' ),
				);
		}
		return array();
	}

	/** Pictures of the appearances for the editor: key => address. */
	public static function pictures( $kind ) {
		$out = array();
		foreach ( array_keys( self::choices( $kind ) ) as $key ) {
			$name        = ( 'term' === $kind ? '' : $kind . '-' ) . $key;
			$file        = 'modules/shop-filters/images/appearances/' . $name . '.jpg';
			// The file time makes a redrawn picture load again.
			$out[ $key ] = SHOPGLUT_URL . $file . '?v=' . (int) @filemtime( SHOPGLUT_PATH . $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}
		return $out;
	}

	/**
	 * Color of a term: the filter's own, then the swatch color, then the color its name says.
	 *
	 * @param WP_Term $term Term.
	 * @param array   $own  Colors set on the filter: term ID => color.
	 * @return string
	 */
	public static function color( $term, $own ) {
		$color = (string) ( $own[ $term->term_id ] ?? '' );
		if ( '' === $color ) {
			$color = (string) get_term_meta( $term->term_id, 'shopglut_swatch_color', true );
		}
		if ( preg_match( '/^(#[0-9a-fA-F]{3,8}|rgba?\([0-9.,\s%]+\))$/', $color ) ) {
			return $color;
		}
		$names = array(
			'black' => '#111111', 'white' => '#ffffff', 'red' => '#dc2626', 'blue' => '#2563eb', 'green' => '#16a34a', 'yellow' => '#eab308',
			'orange' => '#ea580c', 'purple' => '#7c3aed', 'pink' => '#ec4899', 'brown' => '#92400e', 'gray' => '#6b7280', 'grey' => '#6b7280',
			'beige' => '#d6c7a1', 'navy' => '#1e3a8a', 'gold' => '#c9a227', 'silver' => '#c0c4cc', 'teal' => '#0f766e', 'maroon' => '#7f1d1d',
		);
		return $names[ strtolower( $term->name ) ] ?? '#e5e7eb';
	}

	/**
	 * Picture of a term: the filter's own, the swatch or category picture, then a product of the term.
	 *
	 * @param WP_Term $term Term.
	 * @param array   $own  Pictures set on the filter: term ID => media value.
	 * @return string Address, or ''.
	 */
	public static function image( $term, $own ) {
		$url = is_array( $own[ $term->term_id ] ?? null ) ? (string) ( $own[ $term->term_id ]['url'] ?? '' ) : '';
		if ( $url ) {
			return $url;
		}
		$id = (int) get_term_meta( $term->term_id, 'shopglut_swatch_image', true );
		$id = $id ? $id : (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
		if ( ! $id ) {
			$key = 'sgf_img_' . $term->term_id . '_' . WC_Cache_Helper::get_transient_version( 'product' );
			$id  = get_transient( $key );
			if ( false === $id ) {
				$ids = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => '_thumbnail_id', 'tax_query' => array( array( 'taxonomy' => $term->taxonomy, 'terms' => $term->term_id ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery -- One product, cached.
				$id  = $ids ? (int) get_post_thumbnail_id( $ids[0] ) : 0;
				set_transient( $key, $id, DAY_IN_SECONDS );
			}
		}
		return $id ? (string) wp_get_attachment_image_url( (int) $id, 'woocommerce_thumbnail' ) : '';
	}

	/**
	 * Bars of the price graph: how many products fall in each of 24 steps between the lowest and highest price.
	 *
	 * @param float $lo Lowest price.
	 * @param float $hi Highest price.
	 * @return string
	 */
	public static function histogram( $lo, $hi ) {
		global $wpdb;
		$key  = 'sgf_hist_' . md5( $lo . '|' . $hi . WC_Cache_Helper::get_transient_version( 'product' ) );
		$bars = get_transient( $key );
		if ( ! is_array( $bars ) ) {
			$bars = array_fill( 0, 24, 0 );
			$step = max( 0.01, ( $hi - $lo ) / 24 );
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- WooCommerce lookup table, cached.
			$rows = $wpdb->get_results( $wpdb->prepare( "SELECT FLOOR((l.min_price - %f) / %f) AS bar, COUNT(*) AS n FROM {$wpdb->wc_product_meta_lookup} l JOIN {$wpdb->posts} p ON p.ID = l.product_id AND p.post_type = 'product' AND p.post_status = 'publish' GROUP BY bar", $lo, $step ) );
			foreach ( $rows as $row ) {
				$bars[ min( 23, max( 0, (int) $row->bar ) ) ] += (int) $row->n;
			}
			set_transient( $key, $bars, DAY_IN_SECONDS );
		}
		$max  = max( 1, max( $bars ) );
		$html = '<div class="sgf-hist" aria-hidden="true">';
		foreach ( $bars as $n ) {
			$html .= '<i style="height:' . ( $n ? max( 12, (int) round( 100 * $n / $max ) ) : 4 ) . '%"></i>';
		}
		return $html . '</div>';
	}
}
