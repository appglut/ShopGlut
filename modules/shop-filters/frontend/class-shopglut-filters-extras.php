<?php
/**
 * Shop Filters extras: author filter, term order, search suggestions, saved searches, steps, horizontal
 * layout, matching variations, canonical address and structured data, block and Elementor widget.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Filters_Extras class.
 */
class ShopGlut_Filters_Extras {

	private $url;

	public function __construct( $url ) {
		$this->url = $url;
		add_filter( 'shopglut_filter_types', array( $this, 'types' ), 5 );
		add_filter( 'shopglut_filter_group_body', array( $this, 'author_body' ), 5, 3 );
		add_action( 'shopglut_filter_query', array( $this, 'author_query' ) );
		add_filter( 'shopglut_filter_terms', array( $this, 'order_terms' ), 10, 2 );
		add_filter( 'shopglut_filter_form_class', array( $this, 'form_class' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'assets' ), 40 );
		add_action( 'wp_ajax_shopglut_filter_suggest', array( $this, 'suggest' ) );
		add_action( 'wp_ajax_nopriv_shopglut_filter_suggest', array( $this, 'suggest' ) );
		add_filter( 'posts_where', array( $this, 'variation_stock' ), 20, 2 );
		add_filter( 'woocommerce_loop_product_link', array( $this, 'variation_link' ), 20, 2 );
		add_action( 'wp_head', array( $this, 'seo' ), 5 );
		add_action( 'init', array( $this, 'block' ) );
		add_action( 'elementor/widgets/register', array( $this, 'elementor' ) );
	}

	private static function opt( $key, $default = '' ) {
		return shopglut_get_module_setting( 'shop-filters', $key, $default );
	}

	private static function on_shop() {
		return function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() );
	}

	/* Author. */

	public function types( $types ) {
		$types['product-author'] = __( 'Author', 'shopglut' );
		return $types;
	}

	private static function chosen_authors() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public filter parameter.
		return isset( $_GET['sgf_author'] ) ? array_slice( array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_GET['sgf_author'] ) ) ) ) ), 0, 20 ) : array();
	}

	public function author_body( $html, $item, $type ) {
		if ( 'product-author' !== $type ) {
			return $html;
		}
		global $wpdb;
		$ids = get_transient( 'sg_filter_authors' );
		if ( ! is_array( $ids ) ) {
			$ids = array_map( 'intval', $wpdb->get_col( "SELECT DISTINCT post_author FROM {$wpdb->posts} WHERE post_type = 'product' AND post_status = 'publish' LIMIT 100" ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			set_transient( 'sg_filter_authors', $ids, HOUR_IN_SECONDS );
		}
		$chosen = self::chosen_authors();
		$html   = '<div class="sgf-terms sgf-d-check-list" data-param="sgf_author">';
		foreach ( $ids as $id ) {
			$name = get_the_author_meta( 'display_name', $id );
			if ( $name ) {
				$on    = in_array( $id, $chosen, true );
				$html .= '<label class="sgf-opt' . ( $on ? ' is-on' : '' ) . '"><input type="checkbox" name="sgf_author_c" value="' . (int) $id . '"' . checked( $on, true, false ) . '> <span class="sgf-name">' . esc_html( $name ) . '</span></label>';
			}
		}
		return $html . '<input type="hidden" name="sgf_author" value="' . esc_attr( implode( ',', $chosen ) ) . '"></div>';
	}

	public function author_query( $q ) {
		if ( self::chosen_authors() ) {
			$q->set( 'author__in', self::chosen_authors() );
		}
	}

	/* Order of the choices. */

	public function order_terms( $terms, $taxonomy ) {
		$order = self::opt( 'term_order', '' );
		if ( 'count' === $order ) {
			usort( $terms, static function ( $a, $b ) {
				return $b->count - $a->count;
			} );
		} elseif ( 'name' === $order ) {
			usort( $terms, static function ( $a, $b ) {
				return strnatcasecmp( $a->name, $b->name );
			} );
		}
		return $terms;
	}

	public function form_class( $class ) {
		$class .= self::opt( 'horizontal', 0 ) ? ' sgf-horizontal' : '';
		$class .= self::opt( 'steps', 0 ) ? ' sgf-steps' : '';
		return $class;
	}

	public function assets() {
		wp_register_script( 'shopglut-filters-extras', $this->url . 'frontend/assets/extras.js', array( 'shopglut-filters' ), SHOPGLUT_VERSION, true );
		wp_localize_script( 'shopglut-filters-extras', 'shopglutFilterExtras', array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'suggest' => (bool) self::opt( 'suggest', 0 ),
			'save'    => (bool) self::opt( 'save_searches', 0 ),
			'i18n'    => array( 'next' => __( 'Next', 'shopglut' ), 'back' => __( 'Back', 'shopglut' ), 'save' => __( 'Save this search', 'shopglut' ), 'saved' => __( 'Saved searches', 'shopglut' ), 'remove' => __( 'Remove', 'shopglut' ) ),
		) );
		if ( self::on_shop() ) {
			wp_enqueue_script( 'shopglut-filters-extras' );
			$css = trim( wp_strip_all_tags( (string) self::opt( 'css', '' ) ) );
			if ( $css ) {
				wp_enqueue_style( 'shopglut-filters' );
				wp_add_inline_style( 'shopglut-filters', $css );
			}
		}
	}

	/** Product names for the search box. Only what a visitor can see in the shop. */
	public function suggest() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public search, nothing is changed.
		$text = isset( $_GET['q'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_GET['q'] ) ), 0, 100 ) : '';
		$out  = array();
		if ( self::opt( 'suggest', 0 ) && mb_strlen( $text ) >= 2 ) {
			foreach ( wc_get_products( array( 's' => $text, 'status' => 'publish', 'visibility' => 'search', 'limit' => 6 ) ) as $p ) {
				if ( ! post_password_required( $p->get_id() ) ) {
					$out[] = array( 'name' => wp_strip_all_tags( $p->get_name() ), 'url' => $p->get_permalink() );
				}
			}
		}
		wp_send_json_success( $out );
	}

	/* Variations. */

	/** Chosen attribute slugs: taxonomy => slugs. */
	private static function chosen_attributes() {
		$out = array();
		foreach ( wc_get_attribute_taxonomy_names() as $taxonomy ) {
			$param = 'filter_' . wc_attribute_taxonomy_slug( $taxonomy );
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public filter parameter.
			$raw = isset( $_GET[ $param ] ) ? sanitize_text_field( wp_unslash( $_GET[ $param ] ) ) : '';
			$raw = array_filter( array_map( 'sanitize_title', explode( ',', $raw ) ) );
			if ( $raw ) {
				$out[ $taxonomy ] = array_values( $raw );
			}
		}
		return $out;
	}

	/** Leave out variable products whose chosen variation is sold out. */
	public function variation_stock( $where, $q ) {
		global $wpdb;
		if ( is_admin() || ! $q->is_main_query() || ! self::opt( 'variation_stock', 0 ) || ! ( $q->is_post_type_archive( 'product' ) || $q->is_tax( get_object_taxonomies( 'product' ) ) ) ) {
			return $where;
		}
		// One variation must fit all the chosen attributes at once and not be sold out.
		$fits = '';
		foreach ( self::chosen_attributes() as $taxonomy => $slugs ) {
			$in = implode( ',', array_fill( 0, count( $slugs ), '%s' ) );
			// An attribute the variation does not set (or "any") fits every choice.
			// phpcs:ignore WordPress.DB -- $in holds only %s placeholders.
			$fits .= $wpdb->prepare( " AND NOT EXISTS ( SELECT 1 FROM {$wpdb->postmeta} a WHERE a.post_id = v.ID AND a.meta_key = %s AND a.meta_value <> '' AND a.meta_value NOT IN ($in) )", array_merge( array( 'attribute_' . $taxonomy ), $slugs ) );
		}
		if ( $fits ) {
			$where .= " AND ( NOT EXISTS ( SELECT 1 FROM {$wpdb->posts} v0 WHERE v0.post_parent = {$wpdb->posts}.ID AND v0.post_type = 'product_variation' AND v0.post_status = 'publish' ) OR EXISTS ( SELECT 1 FROM {$wpdb->posts} v JOIN {$wpdb->postmeta} s ON s.post_id = v.ID AND s.meta_key = '_stock_status' AND s.meta_value <> 'outofstock' WHERE v.post_parent = {$wpdb->posts}.ID AND v.post_type = 'product_variation' AND v.post_status = 'publish' {$fits} ) )";
		}
		return $where;
	}

	/** Open a variable product with the filtered choice already selected. */
	public function variation_link( $link, $product ) {
		if ( self::opt( 'variation_link', 0 ) && $product && $product->is_type( 'variable' ) ) {
			$own = $product->get_attributes();
			foreach ( self::chosen_attributes() as $taxonomy => $slugs ) {
				if ( isset( $own[ $taxonomy ] ) && 1 === count( $slugs ) ) {
					$link = add_query_arg( 'attribute_' . $taxonomy, $slugs[0], $link );
				}
			}
		}
		return $link;
	}

	/* Search engines. */

	public function seo() {
		if ( ! self::on_shop() ) {
			return;
		}
		if ( self::opt( 'canonical', 0 ) && ShopGlut_Shop_Filters::filtered() ) {
			$url = is_product_taxonomy() ? get_term_link( get_queried_object() ) : wc_get_page_permalink( 'shop' );
			if ( ! is_wp_error( $url ) ) {
				echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
			}
		}
		if ( self::opt( 'schema', 0 ) ) {
			global $wp_query;
			$list = array();
			foreach ( (array) $wp_query->posts as $i => $post ) {
				$post   = get_post( $post );
				$list[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'url' => get_permalink( $post ), 'name' => wp_strip_all_tags( get_the_title( $post ) ) );
			}
			if ( $list ) {
				echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'ItemList', 'itemListElement' => $list ), JSON_HEX_TAG | JSON_HEX_AMP ) . "</script>\n";
			}
		}
	}

	/* Editors. */

	public function block() {
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}
		wp_register_script( 'shopglut-filters-block', $this->url . 'frontend/assets/block.js', array( 'wp-blocks', 'wp-element', 'wp-i18n' ), SHOPGLUT_VERSION, true );
		register_block_type( 'shopglut/shop-filters', array(
			'title'           => __( 'ShopGlut: Shop filters', 'shopglut' ),
			'category'        => 'widgets',
			'editor_script'   => 'shopglut-filters-block',
			'render_callback' => static function () {
				return do_shortcode( '[shopglut_filter]' );
			},
		) );
	}

	public function elementor( $widgets ) {
		require_once __DIR__ . '/class-shopglut-filters-elementor.php';
		$widgets->register( new ShopGlut_Filters_Elementor() );
	}
}
