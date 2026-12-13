<?php
/**
 * Product Table: which products a table lists.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Product_Table_Query class.
 */
class ShopGlut_Product_Table_Query {

	private static function csv( $value, $callback = 'sanitize_title' ) {
		return array_values( array_filter( array_map( $callback, array_map( 'trim', explode( ',', (string) $value ) ) ) ) );
	}

	/** Product IDs a source stands for, or null when the source does not limit the products. */
	private static function source_ids( $atts ) {
		$product = wc_get_product( $atts['product'] ? absint( $atts['product'] ) : get_the_ID() );
		switch ( $atts['source'] ) {
			case 'on_sale':
				return wc_get_product_ids_on_sale();
			case 'featured':
				return wc_get_featured_product_ids();
			case 'related':
				return $product ? wc_get_related_products( $product->get_id(), 20 ) : array();
			case 'upsells':
				return $product ? $product->get_upsell_ids() : array();
			case 'crosssells':
				return $product ? $product->get_cross_sell_ids() : array();
		}
		return '' === $atts['source'] || 'best_selling' === $atts['source'] ? null : (array) apply_filters( 'shopglut_pt_source_ids', array(), $atts['source'], $atts );
	}

	/**
	 * The rows of one page.
	 *
	 * @param array $atts  Table attributes.
	 * @param array $state What the visitor asked: page, search, filters, orderby, order.
	 * @return array rows (products), pages.
	 */
	public static function run( $atts, $state = array() ) {
		// The variations of one product.
		if ( '' !== (string) $atts['product'] && '' === $atts['source'] ) {
			return array( 'rows' => self::variations_of( wc_get_product( absint( $atts['product'] ) ), $atts ), 'pages' => 1 );
		}
		$server = 'yes' === $atts['ajax'];
		$limit  = $server ? max( 1, min( 100, (int) $atts['page_size'] ? (int) $atts['page_size'] : 25 ) ) : max( 1, min( 500, (int) $atts['per_page'] ) );
		$tax    = array(
			array( 'taxonomy' => 'product_visibility', 'field' => 'name', 'terms' => 'exclude-from-catalog', 'operator' => 'NOT IN' ),
			// Only what a table can sell.
			array( 'taxonomy' => 'product_type', 'field' => 'name', 'terms' => array( 'simple', 'variable' ) ),
		);
		foreach ( array( 'category' => 'product_cat', 'tag' => 'product_tag' ) as $key => $taxonomy ) {
			if ( '' !== (string) $atts[ $key ] ) {
				$tax[] = array( 'taxonomy' => $taxonomy, 'field' => 'slug', 'terms' => self::csv( $atts[ $key ] ) );
			}
		}
		if ( '' !== (string) $atts['exclude_category'] ) {
			$tax[] = array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => self::csv( $atts['exclude_category'] ), 'operator' => 'NOT IN' );
		}
		$meta = array();
		$ids  = null;
		$only = static function ( $found ) use ( &$ids ) {
			$found = array_map( 'intval', (array) $found );
			$ids   = null === $ids ? $found : array_intersect( $ids, $found );
		};
		if ( '' !== (string) $atts['ids'] ) {
			$only( self::csv( $atts['ids'], 'absint' ) );
		}
		$source = self::source_ids( $atts );
		if ( null !== $source ) {
			$only( $source );
		}
		$min = $atts['min_price'];
		$max = $atts['max_price'];
		if ( 'yes' === $atts['in_stock'] ) {
			$meta[] = array( 'key' => '_stock_status', 'value' => 'instock' );
		}
		// What the visitor filtered by.
		foreach ( (array) ( $state['filters'] ?? array() ) as $name => $value ) {
			if ( '' === (string) $value ) {
				continue;
			}
			if ( 'min_price' === $name ) {
				$min = max( (float) $min, (float) $value );
			} elseif ( 'max_price' === $name ) {
				$max = '' === (string) $max ? (float) $value : min( (float) $max, (float) $value );
			} elseif ( 'stock' === $name ) {
				$meta[] = array( 'key' => '_stock_status', 'value' => 'instock' );
			} elseif ( 'sale' === $name ) {
				$only( wc_get_product_ids_on_sale() );
			} elseif ( taxonomy_exists( $name ) && is_object_in_taxonomy( 'product', $name ) ) {
				$tax[] = array( 'taxonomy' => $name, 'field' => 'slug', 'terms' => sanitize_title( $value ) );
			}
		}
		if ( '' !== (string) $min ) {
			$meta[] = array( 'key' => '_price', 'value' => (float) $min, 'compare' => '>=', 'type' => 'DECIMAL(20,4)' );
		}
		if ( '' !== (string) $max ) {
			$meta[] = array( 'key' => '_price', 'value' => (float) $max, 'compare' => '<=', 'type' => 'DECIMAL(20,4)' );
		}
		$search = trim( (string) ( $state['search'] ?? '' ) );
		if ( '' !== $search ) {
			$store = WC_Data_Store::load( 'product' );
			$found = array();
			// Finds names, descriptions and SKUs; a variation's SKU leads to its product.
			foreach ( array_filter( (array) $store->search_products( $search, '', true, false, 500 ) ) as $id ) {
				$parent  = wp_get_post_parent_id( $id );
				$found[] = $parent ? $parent : $id;
			}
			$only( $found );
		}
		$orderby = ! empty( $state['orderby'] ) ? $state['orderby'] : ( 'best_selling' === $atts['source'] ? 'popularity' : $atts['orderby'] );
		$order   = 'desc' === strtolower( ! empty( $state['order'] ) ? $state['order'] : ( 'best_selling' === $atts['source'] ? 'desc' : $atts['order'] ) ) ? 'DESC' : 'ASC';
		$args    = array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => $limit, 'paged' => $server ? max( 1, (int) ( $state['page'] ?? 1 ) ) : 1, 'tax_query' => $tax, 'fields' => 'ids', 'order' => $order, 'ignore_sticky_posts' => true ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$numeric = array( 'price' => '_price', 'popularity' => 'total_sales', 'rating' => '_wc_average_rating' );
		if ( isset( $numeric[ $orderby ] ) ) {
			$args += array( 'meta_key' => $numeric[ $orderby ], 'orderby' => 'meta_value_num' ); // phpcs:ignore WordPress.DB.SlowDBQuery
		} elseif ( 'sku' === $orderby ) {
			$args += array( 'meta_key' => '_sku', 'orderby' => 'meta_value' ); // phpcs:ignore WordPress.DB.SlowDBQuery
		} else {
			$args['orderby'] = in_array( $orderby, array( 'title', 'date', 'menu_order', 'rand', 'ID', 'modified', 'id' ), true ) ? ( 'id' === $orderby ? 'ID' : $orderby ) : 'title';
		}
		if ( $meta ) {
			$args['meta_query'] = $meta; // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		$not = self::csv( $atts['exclude'], 'absint' );
		if ( null !== $ids ) {
			$ids              = array_diff( $ids, $not );
			$args['post__in'] = $ids ? array_values( $ids ) : array( 0 );
		} elseif ( $not ) {
			// phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- The IDs the shop typed in the table.
			$args['post__not_in'] = $not;
		}
		$query = new WP_Query( (array) apply_filters( 'shopglut_pt_query_args', $args, $atts ) );
		$rows  = array();
		foreach ( $query->posts as $id ) {
			$p = wc_get_product( $id );
			if ( ! $p ) {
				continue;
			}
			if ( $p->is_type( 'variable' ) ) {
				if ( 'yes' === $atts['variations'] ) {
					$rows = array_merge( $rows, self::variations_of( $p, $atts ) );
				} else {
					$rows[] = $p;
				}
			} elseif ( $p->is_purchasable() ) {
				$rows[] = $p;
			}
		}
		if ( 'yes' === $atts['in_stock'] ) {
			$rows = array_values( array_filter( $rows, static function ( $p ) { return $p->is_in_stock(); } ) );
		}
		// The query matches a variable product by any of its prices; each row must be in the range itself.
		if ( '' !== (string) $min || '' !== (string) $max ) {
			$inside = static function ( $price ) use ( $min, $max ) {
				return ( '' === (string) $min || $price >= (float) $min ) && ( '' === (string) $max || $price <= (float) $max );
			};
			$rows = array_values(
				array_filter(
					$rows,
					static function ( $p ) use ( $inside ) {
						$prices = $p->is_type( 'variable' ) ? array_values( $p->get_variation_prices()['price'] ) : array( $p->get_price() );
						return (bool) array_filter( array_map( 'floatval', $prices ), $inside );
					}
				)
			);
		}
		if ( 'price' === $orderby ) {
			usort( $rows, static function ( $a, $b ) use ( $order ) { return ( 'DESC' === $order ? -1 : 1 ) * ( (float) $a->get_price() <=> (float) $b->get_price() ); } );
		}
		return array( 'rows' => $rows, 'pages' => $server ? max( 1, (int) $query->max_num_pages ) : 1 );
	}

	/** Variations of a product that can be bought as they are. */
	public static function variations_of( $product, $atts ) {
		$rows = array();
		if ( ! $product || ! $product->is_type( 'variable' ) || 'publish' !== $product->get_status() ) {
			return $rows;
		}
		foreach ( $product->get_children() as $id ) {
			$v = wc_get_product( $id );
			if ( $v && $v->is_purchasable() && $v->variation_is_visible() && ! in_array( '', $v->get_variation_attributes(), true ) && ( 'yes' !== $atts['in_stock'] || $v->is_in_stock() ) ) {
				$rows[] = $v;
			}
		}
		return $rows;
	}
}
