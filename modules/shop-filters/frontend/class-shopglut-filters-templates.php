<?php
/**
 * Shop Filters templates: 24 ready filter sets (7 Free, 17 Pro). A template is a set of filters, each with its own
 * settings and an on/off switch, plus a style sheet. The style sheets of templates 8-24 ship with ShopGlut Pro.
 *
 * In a style sheet "&" stands for the filter form of that template.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Filters_Templates class.
 */
class ShopGlut_Filters_Templates {

	/** How many templates are free. */
	const FREE = 7;

	/**
	 * Names of all templates: number => array( name, line ).
	 *
	 * @return array
	 */
	public static function names() {
		return array(
			1  => array( __( 'Classic panel', 'shopglut' ), __( 'Cards in a soft panel: categories, price, color, size, rating and stock.', 'shopglut' ) ),
			2  => array( __( 'Clean sidebar', 'shopglut' ), __( 'No boxes, just sections with thin dividers and a search box.', 'shopglut' ) ),
			3  => array( __( 'Boxed cards', 'shopglut' ), __( 'Every filter in its own card with a soft shadow.', 'shopglut' ) ),
			4  => array( __( 'Top bar', 'shopglut' ), __( 'Filters side by side above the products, with dropdowns.', 'shopglut' ) ),
			5  => array( __( 'Chips', 'shopglut' ), __( 'Round pill buttons for categories and sizes, color circles.', 'shopglut' ) ),
			6  => array( __( 'Compact list', 'shopglut' ), __( 'Small, dense and folded, for long filter lists.', 'shopglut' ) ),
			7  => array( __( 'Accent headers', 'shopglut' ), __( 'A solid colored title bar on every filter.', 'shopglut' ) ),
			8  => array( __( 'Dropdown bar', 'shopglut' ), __( 'One row of buttons; each opens its filter as a dropdown.', 'shopglut' ) ),
			9  => array( __( 'Off-canvas drawer', 'shopglut' ), __( 'A single "Filters" button opens a side drawer on every screen.', 'shopglut' ) ),
			10 => array( __( 'Midnight', 'shopglut' ), __( 'Dark panel with bright accents.', 'shopglut' ) ),
			11 => array( __( 'Glass', 'shopglut' ), __( 'Frosted glass cards on a soft gradient.', 'shopglut' ) ),
			12 => array( __( 'Neon', 'shopglut' ), __( 'Black panel with glowing outlines.', 'shopglut' ) ),
			13 => array( __( 'Minimal underline', 'shopglut' ), __( 'Spaced capitals and hairlines, no backgrounds.', 'shopglut' ) ),
			14 => array( __( 'Swatch studio', 'shopglut' ), __( 'Large color circles and square size tiles for fashion.', 'shopglut' ) ),
			15 => array( __( 'Tech spec', 'shopglut' ), __( 'Square corners and data-sheet type for electronics.', 'shopglut' ) ),
			16 => array( __( 'Fresh market', 'shopglut' ), __( 'Round green tiles for grocery categories.', 'shopglut' ) ),
			17 => array( __( 'Luxury serif', 'shopglut' ), __( 'Serif titles and fine gold lines.', 'shopglut' ) ),
			18 => array( __( 'Bold blocks', 'shopglut' ), __( 'Thick black borders with offset shadows.', 'shopglut' ) ),
			19 => array( __( 'Soft pastel', 'shopglut' ), __( 'Very round, light pastel cards.', 'shopglut' ) ),
			20 => array( __( 'Gradient header', 'shopglut' ), __( 'A gradient band on top and gradient buttons.', 'shopglut' ) ),
			21 => array( __( 'Numbered steps', 'shopglut' ), __( 'Each filter is numbered, like a guided choice.', 'shopglut' ) ),
			22 => array( __( 'Accent rail', 'shopglut' ), __( 'A line down the side with a dot at every filter.', 'shopglut' ) ),
			23 => array( __( 'Mega panel', 'shopglut' ), __( 'A wide multi-column panel with everything in view.', 'shopglut' ) ),
			24 => array( __( 'Deals and new', 'shopglut' ), __( 'Sale, new arrivals and price first, for campaigns.', 'shopglut' ) ),
		);
	}

	/**
	 * What each template switches on, in order: kind => settings. Kinds: search, cat, tag, brand, price, color, size,
	 * material, rating, stock, sale, sort, date (Pro). The other kinds are listed too, switched off.
	 *
	 * @param int $n Template number.
	 * @return array
	 */
	private static function picks( $n ) {
		$picks = array(
			1  => array( 'cat' => array( 'filter-term-appearance' => 'check-list', 'show-count' => true ), 'price' => array( 'filter-product-price-appearance' => 'price-range-slider' ), 'color' => array( 'design' => 'color' ), 'size' => array( 'design' => 'button' ), 'rating' => array( 'filter-product-rating-appearance' => 'star-rating' ), 'stock' => array( 'filter-stock-appearance' => 'check-list' ) ),
			2  => array( 'search' => array(), 'cat' => array( 'filter-term-appearance' => 'list' ), 'price' => array( 'filter-product-price-appearance' => 'price-range-inputs' ), 'color' => array( 'design' => 'color-list' ), 'size' => array( 'design' => 'box' ), 'rating' => array( 'filter-product-rating-appearance' => 'list-rating' ), 'stock' => array( 'filter-stock-appearance' => 'switch' ), 'sale' => array( 'filter-onsale-appearance' => 'switch' ) ),
			3  => array( 'cat' => array( 'filter-term-appearance' => 'image-list', 'show-count' => true ), 'brand' => array( 'filter-term-appearance' => 'check-list', 'show-count' => true ), 'price' => array( 'filter-product-price-appearance' => 'price-range-histogram' ), 'color' => array( 'design' => 'color-square' ), 'size' => array( 'design' => 'circle' ) ),
			4  => array( 'cat' => array( 'filter-term-appearance' => 'multi' ), 'color' => array( 'design' => 'multi' ), 'size' => array( 'design' => 'dropdown' ), 'price' => array( 'filter-product-price-appearance' => 'price-range-dropdown' ), 'sort' => array( 'filter-orderby-appearance' => 'dropdown' ) ),
			5  => array( 'cat' => array( 'filter-term-appearance' => 'cloud' ), 'color' => array( 'design' => 'color-pill' ), 'size' => array( 'design' => 'circle' ), 'price' => array( 'filter-product-price-appearance' => 'price-range-button' ), 'rating' => array( 'filter-product-rating-appearance' => 'pill-rating' ), 'sale' => array( 'filter-onsale-appearance' => 'cloud' ) ),
			6  => array( 'cat' => array( 'filter-term-appearance' => 'columns', 'show-count' => true ), 'tag' => array( 'filter-term-appearance' => 'cloud', 'filter-collapsed' => true ), 'color' => array( 'design' => 'color-square' ), 'size' => array( 'design' => 'segment' ), 'material' => array( 'design' => 'switch', 'filter-collapsed' => true ), 'stock' => array( 'filter-stock-appearance' => 'switch', 'filter-collapsed' => true ) ),
			7  => array( 'search' => array(), 'cat' => array( 'filter-term-appearance' => 'radio', 'show-count' => true ), 'price' => array( 'filter-product-price-appearance' => 'price-range-radio' ), 'rating' => array( 'filter-product-rating-appearance' => 'checkbox-rating' ), 'sort' => array( 'filter-orderby-appearance' => 'dropdown' ) ),
			8  => array( 'cat' => array( 'filter-term-appearance' => 'image-list', 'show-count' => true ), 'color' => array( 'design' => 'color-list' ), 'size' => array( 'design' => 'box' ), 'price' => array( 'filter-product-price-appearance' => 'price-range-histogram' ), 'rating' => array( 'filter-product-rating-appearance' => 'star-rating' ), 'sort' => array( 'filter-orderby-appearance' => 'radio' ) ),
			9  => array( 'search' => array(), 'cat' => array( 'filter-term-appearance' => 'image-card' ), 'price' => array( 'filter-product-price-appearance' => 'price-range-histogram' ), 'color' => array( 'design' => 'color' ), 'size' => array( 'design' => 'box' ), 'rating' => array( 'filter-product-rating-appearance' => 'pill-rating' ), 'stock' => array( 'filter-stock-appearance' => 'switch' ), 'sale' => array( 'filter-onsale-appearance' => 'switch' ) ),
			10 => array( 'cat' => array( 'filter-term-appearance' => 'switch', 'show-count' => true ), 'price' => array( 'filter-product-price-appearance' => 'price-range-histogram' ), 'color' => array( 'design' => 'color' ), 'rating' => array( 'filter-product-rating-appearance' => 'list-rating' ), 'stock' => array( 'filter-stock-appearance' => 'switch' ) ),
			11 => array( 'search' => array(), 'cat' => array( 'filter-term-appearance' => 'image' ), 'color' => array( 'design' => 'color-pill' ), 'price' => array( 'filter-product-price-appearance' => 'price-range-slider' ), 'rating' => array( 'filter-product-rating-appearance' => 'pill-rating' ) ),
			12 => array( 'cat' => array( 'filter-term-appearance' => 'button' ), 'size' => array( 'design' => 'segment' ), 'price' => array( 'filter-product-price-appearance' => 'price-range-button' ), 'sale' => array( 'filter-onsale-appearance' => 'switch' ) ),
			13 => array( 'cat' => array( 'filter-term-appearance' => 'list', 'show-count' => true ), 'color' => array( 'design' => 'color-list' ), 'size' => array( 'design' => 'list' ), 'price' => array( 'filter-product-price-appearance' => 'price-range-inputs' ), 'sort' => array( 'filter-orderby-appearance' => 'list' ) ),
			14 => array( 'color' => array( 'design' => 'color' ), 'size' => array( 'design' => 'box' ), 'cat' => array( 'filter-term-appearance' => 'image-card' ), 'material' => array( 'design' => 'cloud' ), 'price' => array( 'filter-product-price-appearance' => 'price-range-slider' ) ),
			15 => array( 'search' => array(), 'brand' => array( 'filter-term-appearance' => 'columns', 'show-count' => true ), 'cat' => array( 'filter-term-appearance' => 'check-list', 'show-count' => true ), 'price' => array( 'filter-product-price-appearance' => 'price-range-histogram' ), 'stock' => array( 'filter-stock-appearance' => 'switch' ), 'rating' => array( 'filter-product-rating-appearance' => 'checkbox-rating' ) ),
			16 => array( 'search' => array(), 'cat' => array( 'filter-term-appearance' => 'image-card' ), 'price' => array( 'filter-product-price-appearance' => 'price-range-button' ), 'stock' => array( 'filter-stock-appearance' => 'switch' ), 'sale' => array( 'filter-onsale-appearance' => 'switch' ) ),
			17 => array( 'cat' => array( 'filter-term-appearance' => 'list', 'show-count' => true ), 'material' => array( 'design' => 'list' ), 'color' => array( 'design' => 'color-square' ), 'price' => array( 'filter-product-price-appearance' => 'price-range-inputs' ) ),
			18 => array( 'cat' => array( 'filter-term-appearance' => 'grid' ), 'color' => array( 'design' => 'color-square' ), 'size' => array( 'design' => 'box' ), 'sale' => array( 'filter-onsale-appearance' => 'cloud' ), 'price' => array( 'filter-product-price-appearance' => 'price-range-button' ) ),
			19 => array( 'cat' => array( 'filter-term-appearance' => 'image' ), 'color' => array( 'design' => 'color' ), 'size' => array( 'design' => 'circle' ), 'rating' => array( 'filter-product-rating-appearance' => 'pill-rating' ) ),
			20 => array( 'search' => array(), 'cat' => array( 'filter-term-appearance' => 'button' ), 'price' => array( 'filter-product-price-appearance' => 'price-range-histogram' ), 'rating' => array( 'filter-product-rating-appearance' => 'star-rating' ), 'sort' => array( 'filter-orderby-appearance' => 'cloud' ) ),
			21 => array( 'cat' => array( 'filter-term-appearance' => 'image-card' ), 'size' => array( 'design' => 'circle' ), 'color' => array( 'design' => 'color-pill' ), 'price' => array( 'filter-product-price-appearance' => 'price-range-radio' ) ),
			22 => array( 'cat' => array( 'filter-term-appearance' => 'list', 'show-count' => true ), 'brand' => array( 'filter-term-appearance' => 'switch' ), 'price' => array( 'filter-product-price-appearance' => 'price-range-slider' ), 'rating' => array( 'filter-product-rating-appearance' => 'list-rating' ), 'stock' => array( 'filter-stock-appearance' => 'switch' ) ),
			23 => array( 'cat' => array( 'filter-term-appearance' => 'image-list', 'show-count' => true ), 'tag' => array( 'filter-term-appearance' => 'cloud' ), 'color' => array( 'design' => 'color-list' ), 'size' => array( 'design' => 'box' ), 'material' => array( 'design' => 'columns' ), 'price' => array( 'filter-product-price-appearance' => 'price-range-histogram' ), 'rating' => array( 'filter-product-rating-appearance' => 'star-rating' ), 'stock' => array( 'filter-stock-appearance' => 'cloud' ) ),
			24 => array( 'sale' => array( 'filter-onsale-appearance' => 'switch' ), 'date' => array( 'filter-date-appearance' => 'cloud' ), 'price' => array( 'filter-product-price-appearance' => 'price-range-button' ), 'cat' => array( 'filter-term-appearance' => 'image-card' ), 'sort' => array( 'filter-orderby-appearance' => 'cloud' ) ),
		);
		return $picks[ $n ] ?? $picks[1];
	}

	/** The store's attribute taxonomy for a kind ("color", "size", "material"), or ''. */
	private static function attribute( $kind ) {
		$words = array( 'color' => '/colou?r/i', 'size' => '/size/i', 'material' => '/material|fabric/i' );
		foreach ( (array) wc_get_attribute_taxonomies() as $attribute ) {
			if ( preg_match( $words[ $kind ], $attribute->attribute_name ) ) {
				return wc_attribute_taxonomy_name( $attribute->attribute_name );
			}
		}
		return '';
	}

	/** The filter type of a kind, or '' when the store has nothing for it. */
	private static function type( $kind ) {
		$types = array(
			'search' => 'product-search',
			'cat'    => 'product-categories',
			'tag'    => 'product-tags',
			'price'  => 'product-price',
			'rating' => 'product-rating',
			'stock'  => 'product-stock',
			'sale'   => 'product-onsale',
			'sort'   => 'product-orderby',
		);
		if ( isset( $types[ $kind ] ) ) {
			return $types[ $kind ];
		}
		if ( 'brand' === $kind ) {
			return taxonomy_exists( 'product_brand' ) ? 'product-brand' : '';
		}
		if ( 'date' === $kind ) {
			return shopglut_is_pro() ? 'product-date' : '';
		}
		return self::attribute( $kind );
	}

	/**
	 * The filters a template starts with: its own switched on, then the others switched off.
	 *
	 * @param int $n Template number.
	 * @return array Rows of the editor.
	 */
	public static function rows( $n ) {
		$picks = self::picks( $n );
		$all   = $picks;
		foreach ( array( 'search', 'cat', 'tag', 'brand', 'price', 'color', 'size', 'material', 'rating', 'stock', 'sale', 'sort' ) as $kind ) {
			if ( ! isset( $all[ $kind ] ) ) {
				$all[ $kind ] = 'color' === $kind ? array( 'design' => 'color' ) : array();
			}
		}
		$titles = array(
			'search'   => __( 'Search', 'shopglut' ),
			'cat'      => __( 'Categories', 'shopglut' ),
			'tag'      => __( 'Tags', 'shopglut' ),
			'brand'    => __( 'Brands', 'shopglut' ),
			'price'    => __( 'Price', 'shopglut' ),
			'color'    => __( 'Color', 'shopglut' ),
			'size'     => __( 'Size', 'shopglut' ),
			'material' => __( 'Material', 'shopglut' ),
			'rating'   => __( 'Rating', 'shopglut' ),
			'stock'    => __( 'Availability', 'shopglut' ),
			'sale'     => __( 'Deals', 'shopglut' ),
			'sort'     => __( 'Sort by', 'shopglut' ),
			'date'     => __( 'New arrivals', 'shopglut' ),
		);
		$rows = array();
		foreach ( $all as $kind => $own ) {
			$type = self::type( $kind );
			if ( '' === $type ) {
				continue;
			}
			$item = array(
				'filter-enabled'  => isset( $picks[ $kind ] ) ? '1' : '0',
				'accordion-title' => $titles[ $kind ],
				'filter-type'     => $type,
			);
			if ( isset( $own['design'] ) ) {
				$item[ 'filter-' . $type . '-appearance' ] = $own['design'];
				unset( $own['design'] );
			}
			$rows[] = array( 'shopg-filter-accordion' => array( 'shopg-filter-sub-tabbed' => $item + $own ) );
		}
		return $rows;
	}

	/**
	 * Settings a new layout of a template starts with.
	 *
	 * @param string $template Template ID.
	 * @return array
	 */
	public static function settings( $template ) {
		return array(
			'shopg_filter_options_settings' => array(
				'shopglut-filter-settings-main-tab' => array(
					'shopg-filter-add-new' => self::rows( self::number( $template ) ),
					'filter-show-on-pages' => array( 'Woo Shop Page' ),
					'filter-position'      => self::position( self::number( $template ) ),
				),
			),
		);
	}

	/** Where a template puts its panel. */
	public static function position( $n ) {
		return in_array( $n, array( 2, 6, 14, 22 ), true ) ? 'left' : 'top';
	}

	/** Number of a template ID ("template12" => 12). */
	public static function number( $template ) {
		return max( 1, (int) preg_replace( '/\D/', '', (string) $template ) );
	}

	/**
	 * Style sheets: number => css. 1-7 here, 8-24 from ShopGlut Pro.
	 *
	 * @return array
	 */
	public static function defs() {
		$free = array(
			1 => '',
			2 => '&{--sgf-panel:transparent;--sgf-bg:transparent;border:0;border-radius:0;padding:0}& .sgf-groups{gap:0 28px}& .sgf-group{border:0;border-bottom:1px solid #e5e7eb;border-radius:0;padding:16px 0}& .sgf-title{text-transform:uppercase;font-size:13px;letter-spacing:.06em}',
			3 => '&{--sgf-panel:transparent;border:0;padding:0}& .sgf-groups{gap:18px}& .sgf-group{border:0;box-shadow:0 6px 24px rgba(15,23,42,.09);padding:18px}& .sgf-title{border-bottom:1px solid #eef0f4;margin-bottom:10px}& .sgf-title[aria-expanded=false]{border:0;margin:0}',
			4 => '&{--sgf-panel:#fff;--sgf-radius:10px;padding:14px 16px}& .sgf-groups{display:flex;flex-wrap:wrap;gap:14px;align-items:flex-start}& .sgf-group{flex:1 1 170px;border:0;padding:0}& .sgf-title{font-size:12px;text-transform:uppercase;color:#6b7280;padding-bottom:6px}& .sgf-title[aria-expanded=true] .shopglut-ic{display:none}& .sgf-body{max-height:132px}& .sgf-actions{justify-content:flex-end;border-top:1px solid #eef0f4;padding-top:12px}',
			5 => '&{--sgf-panel:#fff;--sgf-radius:18px;--sgf-accent:#111827}& .sgf-group{border:0;padding:6px 0}& .sgf-d-cloud .sgf-opt,& .sgf-d-button .sgf-opt{border-radius:999px;padding:7px 15px}& .sgf-price-ranges{display:flex;flex-wrap:wrap;gap:6px}& .sgf-price-ranges .sgf-opt{border:1px solid #d1d5db;border-radius:999px;padding:6px 13px}& .sgf-price-ranges .sgf-opt input{position:absolute;opacity:0;width:1px;height:1px}& .sgf-price-ranges .sgf-opt.is-on{background:var(--sgf-accent);border-color:var(--sgf-accent);color:#fff}& .sgf-apply{border-radius:999px}',
			6 => '&{--sgf-panel:#fff;--sgf-radius:6px;font-size:13px;padding:4px 14px 14px}& .sgf-groups{gap:0;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));column-gap:18px}& .sgf-group{border:0;border-bottom:1px solid #eef0f4;border-radius:0;padding:9px 0}& .sgf-title{padding-bottom:4px}& .sgf-opt{padding:2px 0}& .sgf-body{max-height:180px}& .sgf-actions{margin-top:10px}& .sgf-apply{padding:7px 14px}',
			7 => '&{--sgf-accent:#0f766e;--sgf-panel:transparent;--sgf-radius:8px;border:0;padding:0}& .sgf-group{padding:0;overflow:hidden;border-color:#e5e7eb}& .sgf-title{background:var(--sgf-accent);color:#fff;padding:10px 14px}& .sgf-title[aria-expanded=false]{padding-bottom:10px}& .sgf-body{padding:10px 14px}',
		);
		/**
		 * Style sheets of the filter templates.
		 *
		 * @param array $defs number => css.
		 */
		return (array) apply_filters( 'shopglut_filter_template_defs', $free );
	}

	/**
	 * The style sheet of a template, written for its form.
	 *
	 * @param int $n Template number.
	 * @return string
	 */
	public static function css( $n ) {
		$defs = self::defs();
		return str_replace( '&', '.shopglut-filters.sgf-tpl-' . (int) $n, (string) ( $defs[ $n ] ?? '' ) );
	}

	/** Templates whose form behaves differently: a bar of dropdowns, or a drawer. */
	public static function form_class( $n ) {
		$extra = array( 8 => ' sgf-bar', 9 => ' sgf-offcanvas' );
		return ' sgf-tpl-' . (int) $n . ( $extra[ $n ] ?? '' );
	}
}
