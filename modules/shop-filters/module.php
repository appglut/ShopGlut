<?php
/**
 * Shop Filters: product filters (categories, tags, attributes, price, rating, stock) for the shop.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Module_Shop_Filters class.
 */
class ShopGlut_Module_Shop_Filters extends ShopGlut_Module {

	/**
	 * Module ID.
	 *
	 * @return string
	 */
	public function id() {
		return 'shop-filters';
	}

	/**
	 * Module info.
	 *
	 * @return array
	 */
	public function info() {
		return array(
			'title'        => __( 'Shop Filters', 'shopglut' ),
			'description'  => __( 'Filter panels for the shop: categories, tags, attributes, price, rating and stock, with ready templates.', 'shopglut' ),
			'icon'         => 'faFilter',
			'category'     => 'product',
			'order'        => 80,
			'layouts'      => true,
			'single_design' => true,
			'template_url'  => true,
			'wide_cards'    => true,
			'layout_label' => __( 'Filter', 'shopglut' ),
			'layouts_label' => __( 'Filters', 'shopglut' ),
			'features'     => array(
				__( 'Category, tag, attribute, price, rating and stock filters', 'shopglut' ),
				__( 'Checkbox, radio, dropdown, button, color, image, slider and tree designs', 'shopglut' ),
				__( '7 ready templates; switch each filter on or off and set it up', 'shopglut' ),
				__( 'Include / exclude terms per filter', 'shopglut' ),
				__( 'Sort by, custom taxonomies, SKU search, counts that follow the results', 'shopglut' ),
				__( 'Load more, endless scroll, mobile drawer, widget', 'shopglut' ),
			),
			'pro_features' => array(
				__( '17 more templates: dropdown bar, side drawer, dark, glass and others', 'shopglut' ),
				__( 'Custom field filters and a report of filters used', 'shopglut' ),
				__( '"New in the last days" filter', 'shopglut' ),
				__( 'Chosen filters in the page title', 'shopglut' ),
			),
		);
	}

	/**
	 * The 24 filter templates: 1-7 free, 8-24 Pro.
	 *
	 * @return array
	 */
	public function templates() {
		require_once $this->dir . 'frontend/class-shopglut-filters-templates.php';
		$out = array();
		foreach ( ShopGlut_Filters_Templates::names() as $n => $name ) {
			$out[ 'template' . $n ] = array(
				'title'       => $name[0],
				'description' => $name[1],
				'pro'         => $n > ShopGlut_Filters_Templates::FREE,
			);
		}
		return $out;
	}

	/** A new layout starts with the template's filters. */
	public function new_settings( $settings, $module, $template ) {
		return $module->id() === $this->id() ? ShopGlut_Filters_Templates::settings( $template ) : $settings;
	}

	/** Layouts made before there were templates become the first one, which looks the same. */
	private function move_old_layouts() {
		if ( get_option( 'shopglut_filters_templates' ) ) {
			return;
		}
		global $wpdb;
		$wpdb->update( ShopGlut_DB::layouts_table(), array( 'template' => 'template1' ), array( 'module' => 'shop-filters', 'template' => 'filter' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		wp_cache_delete( 'active', ShopGlut_Layouts::CACHE );
		update_option( 'shopglut_filters_templates', 1 );
	}

	/**
	 * Layout options.
	 *
	 * @param string $template Template ID.
	 * @param array  $layout   Layout row.
	 * @return array
	 */
	public function layout_sections( $template, $layout ) {
		require_once $this->dir . 'frontend/class-shopglut-filters-appearance.php';
		return self::extend_editor( $this->schema( $this->dir . 'settings/filter.php' ) );
	}

	/**
	 * Add filter types to the editor's "Filter type" choice, and any extra fields after it.
	 *
	 * @param array $fields Sections or fields, at any depth.
	 * @return array
	 */
	public static function extend_editor( $fields ) {
		$out = array();
		foreach ( $fields as $key => $field ) {
			$extra = array();
			if ( is_array( $field ) ) {
				if ( isset( $field['id'], $field['options'] ) && 'filter-type' === $field['id'] ) {
					if ( taxonomy_exists( 'product_brand' ) ) {
						$field['options']['product-brand'] = __( 'Brands', 'shopglut' );
					}
					$field['options']['product-search']  = __( 'Search box', 'shopglut' );
					$field['options']['product-orderby'] = __( 'Sort by', 'shopglut' );
					foreach ( class_exists( 'ShopGlut_Shop_Filters' ) ? ShopGlut_Shop_Filters::extra_taxonomies() : array() as $name => $label ) {
						$field['options'][ 'tax-' . $name ] = $label;
					}
					/** More filter types: type => name. */
					$field['options'] = (array) apply_filters( 'shopglut_filter_types', $field['options'] );
					/** More settings after the filter type. */
					$extra = (array) apply_filters( 'shopglut_filter_type_fields', array() );
				} else {
					$field = self::extend_editor( $field );
				}
			}
			if ( is_int( $key ) ) {
				$out[] = $field;
				foreach ( $extra as $more ) {
					$out[] = $more;
				}
			} else {
				$out[ $key ] = $field;
			}
		}
		return $out;
	}

	public function settings_sections() {
		return $this->schema( $this->dir . 'settings/options.php', 'options' );
	}

	/**
	 * Front end: filter panel on the shop and archives, [shopglut_filter] shortcode, query filtering.
	 *
	 * @return void
	 */
	public function boot() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		require_once $this->dir . 'frontend/class-shopglut-filters-templates.php';
		require_once $this->dir . 'frontend/class-shopglut-filters-appearance.php';
		$this->move_old_layouts();
		add_filter( 'shopglut_new_layout_settings', array( $this, 'new_settings' ), 10, 3 );
		require_once $this->dir . 'frontend/class-shopglut-shop-filters.php';
		$this->front = new ShopGlut_Shop_Filters( $this->url );
		require_once $this->dir . 'frontend/class-shopglut-filters-extras.php';
		new ShopGlut_Filters_Extras( $this->url );
		require_once __DIR__ . '/frontend/class-shopglut-filters-tools.php';
		( new ShopGlut_Filters_Tools() )->boot();
		require_once $this->dir . 'frontend/class-shopglut-filters-widget.php';
		add_action( 'widgets_init', static function () {
			register_widget( 'ShopGlut_Filters_Widget' );
		} );
	}

	/**
	 * Front end, once booted.
	 *
	 * @var ShopGlut_Shop_Filters|null
	 */
	private $front = null;

	public function design_slots() {
		return $this->front ? array( 'filters' => array( $this->front, 'design_panel' ) ) : array();
	}

	/** With no filter set for the page, a design keeps its own filter widgets. */
	public function design_slot_ready( $slot ) {
		return $this->front && $this->front->ready();
	}
}

return 'ShopGlut_Module_Shop_Filters';
