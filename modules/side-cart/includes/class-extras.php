<?php
/**
 * Under the side cart's items: a free shipping progress bar and product suggestions. Both are drawn with the
 * items, so they stay current when the cart changes.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Side_Cart_Extras class.
 */
class ShopGlut_Side_Cart_Extras {

	public function __construct() {
		add_action( 'shopglut_side_cart_after_items', array( $this, 'output' ) );
		add_action( 'shopglut_side_cart_after_empty', array( $this, 'output_empty' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'assets' ), 40 );
	}

	/** A side cart setting. */
	public static function opt( $key, $default = '' ) {
		$value = shopglut_get_module_setting( 'side-cart', $key, $default );
		return null === $value || is_array( $value ) ? $default : $value;
	}

	public function assets() {
		if ( self::opt( 'suggestions', 0 ) ) {
			wp_enqueue_script( 'wc-add-to-cart' );
		}
	}

	/**
	 * The smallest free shipping amount of the customer's shipping zone, or 0.
	 *
	 * @return float
	 */
	public static function zone_amount() {
		if ( ! function_exists( 'WC' ) || ! WC()->cart || ! class_exists( 'WC_Shipping_Zones' ) ) {
			return 0;
		}
		$packages = WC()->cart->get_shipping_packages();
		if ( ! $packages ) {
			return 0;
		}
		$zone = WC_Shipping_Zones::get_zone_matching_package( reset( $packages ) );
		$best = 0;
		foreach ( $zone->get_shipping_methods( true ) as $method ) {
			// Only a method that an amount alone unlocks can be promised.
			if ( 'free_shipping' === $method->id && in_array( $method->requires, array( 'min_amount', 'either' ), true ) && (float) $method->min_amount > 0 ) {
				$best = $best ? min( $best, (float) $method->min_amount ) : (float) $method->min_amount;
			}
		}
		return $best;
	}

	/** The cart value the goals are measured against: products, with tax as shown, less discounts. */
	public static function cart_value() {
		if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
			return 0;
		}
		$value = (float) WC()->cart->get_displayed_subtotal() - (float) WC()->cart->get_discount_total();
		if ( WC()->cart->display_prices_including_tax() ) {
			$value -= (float) WC()->cart->get_discount_tax();
		}
		return max( 0, round( $value, wc_get_price_decimals() ) );
	}

	/**
	 * The goals to show: amount => array( text before, text after ). Free keeps one: free shipping.
	 *
	 * @return array[] amount, before, done.
	 */
	public function goals() {
		$goals = array();
		if ( self::opt( 'shipping-bar', 0 ) ) {
			$typed  = trim( (string) self::opt( 'shipping-bar-amount' ) );
			$amount = is_numeric( $typed ) && $typed > 0 ? (float) $typed : self::zone_amount();
			if ( $amount > 0 ) {
				$goals[] = array(
					'amount' => $amount,
					'before' => (string) self::opt( 'shipping-bar-text', __( 'Add {amount} more for free shipping.', 'shopglut' ) ),
					'done'   => (string) self::opt( 'shipping-bar-done', __( 'You have free shipping!', 'shopglut' ) ),
				);
			}
		}
		// Further goals, "amount | before | done". "pro_goals" is where they were kept when this was part of Pro.
		$lines = (string) self::opt( 'goals-more' );
		foreach ( preg_split( '/\R/', '' !== trim( $lines ) ? $lines : (string) self::opt( 'pro_goals' ) ) as $line ) {
			$parts = array_map( 'trim', explode( '|', $line ) );
			if ( count( $parts ) >= 3 && is_numeric( $parts[0] ) && $parts[0] > 0 && '' !== $parts[1] && '' !== $parts[2] && count( $goals ) < 6 ) {
				$goals[] = array( 'amount' => (float) $parts[0], 'before' => $parts[1], 'done' => $parts[2] );
			}
		}
		$goals = (array) apply_filters( 'shopglut_side_cart_goals', $goals );
		usort( $goals, static function ( $a, $b ) { return $a['amount'] <=> $b['amount']; } );
		return $goals;
	}

	/** The bar for a cart value. */
	public static function bar( $goals, $value ) {
		if ( ! $goals ) {
			return '';
		}
		$next = null;
		$done = null;
		foreach ( $goals as $goal ) {
			if ( $value >= $goal['amount'] ) {
				$done = $goal;
			} else {
				$next = $goal;
				break;
			}
		}
		$top     = end( $goals )['amount'];
		$percent = (int) floor( min( 100, 100 * $value / $top ) );
		$reached_count = count( array_filter( $goals, static function ( $goal ) use ( $value ) {
			return $value >= $goal['amount'];
		} ) );
		$text    = $next ? str_replace( '{amount}', html_entity_decode( wp_strip_all_tags( wc_price( $next['amount'] - $value ) ) ), $next['before'] ) : $done['done'];
		$marks   = '';
		if ( count( $goals ) > 1 ) {
			foreach ( $goals as $goal ) {
				$marks .= '<s class="' . ( $value >= $goal['amount'] ? 'is-reached' : '' ) . '" style="left:' . (float) round( 100 * $goal['amount'] / $top, 2 ) . '%"></s>';
			}
		}
		$reached = $next && $done ? '<small>' . esc_html( $done['done'] ) . '</small>' : '';
		return '<div class="sg-sc-goal" data-reached="' . (int) $reached_count . '">' . $reached . '<p>' . esc_html( $text ) . '</p><i role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="' . $percent . '"><b style="width:' . $percent . '%"></b>' . $marks . '</i></div>';
	}

	/**
	 * Products to suggest for what is in the cart.
	 *
	 * @param int[] $in_cart Product IDs.
	 * @param int   $limit   Most.
	 * @return WC_Product[]
	 */
	public function suggestions( $in_cart, $limit ) {
		$source = (string) self::opt( 'suggestions-source', 'cross' );
		$ids    = array();
		if ( in_array( $source, array( 'cross', 'up', 'related' ), true ) ) {
			foreach ( $in_cart as $id ) {
				$product = wc_get_product( $id );
				if ( ! $product ) {
					continue;
				}
				if ( 'related' === $source ) {
					$ids = array_merge( $ids, wc_get_related_products( $id, 6 ) );
				} else {
					$ids = array_merge( $ids, 'up' === $source ? $product->get_upsell_ids() : $product->get_cross_sell_ids() );
				}
			}
		} elseif ( 'sale' === $source ) {
			$ids = wc_get_product_ids_on_sale();
		} elseif ( 'featured' === $source ) {
			$ids = wc_get_featured_product_ids();
		} else {
			$ids = wc_get_products( array( 'status' => 'publish', 'limit' => 20, 'orderby' => 'random' === $source ? 'rand' : 'date', 'order' => 'DESC', 'return' => 'ids' ) );
		}
		/** Suggested product IDs. */
		$ids = (array) apply_filters( 'shopglut_side_cart_suggestion_ids', $ids, $in_cart );
		$out = array();
		foreach ( array_diff( array_unique( array_map( 'intval', $ids ) ), $in_cart ) as $id ) {
			$item = wc_get_product( $id );
			if ( $item && $item->is_type( 'simple' ) && 'publish' === $item->get_status() && $item->is_visible() && $item->is_purchasable() && $item->is_in_stock() ) {
				$out[] = $item;
			}
			if ( count( $out ) >= $limit ) {
				break;
			}
		}
		return $out;
	}

	public function output() {
		if ( ! WC()->cart || WC()->cart->is_empty() ) {
			return;
		}
		$this->draw( self::bar( $this->goals(), self::cart_value() ), (bool) self::opt( 'suggestions', 0 ) );
	}

	/** Under "your cart is empty". */
	public function output_empty() {
		$this->draw( '', self::opt( 'suggestions', 0 ) && self::opt( 'suggestions-empty', 0 ) );
	}

	private function draw( $html, $suggest ) {
		$items = array();
		if ( $suggest ) {
			$in_cart = array_values( array_unique( array_map( 'intval', wp_list_pluck( WC()->cart->get_cart(), 'product_id' ) ) ) );
			// An empty cart has nothing to take cross-sells from.
			if ( ! $in_cart && in_array( self::opt( 'suggestions-source', 'cross' ), array( 'cross', 'up', 'related' ), true ) ) {
				$fallback = static function () {
					return wc_get_products( array( 'status' => 'publish', 'limit' => 20, 'orderby' => 'popularity', 'return' => 'ids' ) );
				};
				add_filter( 'shopglut_side_cart_suggestion_ids', $fallback, 5 );
			}
			$items = $this->suggestions( $in_cart, max( 1, min( 6, (int) self::opt( 'suggestions-count', 3 ) ) ) );
			if ( isset( $fallback ) ) {
				remove_filter( 'shopglut_side_cart_suggestion_ids', $fallback, 5 );
			}
		}
		if ( $items ) {
			$html .= '<div class="sg-sc-suggest ' . esc_attr( apply_filters( 'shopglut_side_cart_suggest_class', '' ) ) . '"><h4>' . esc_html( self::opt( 'suggestions-title', __( 'You may also like', 'shopglut' ) ) ) . '</h4><div class="sg-sc-list">';
			foreach ( $items as $item ) {
				$html .= '<div class="sg-sc-item">' . wp_kses_post( $item->get_image( array( 48, 48 ) ) ) . '<span><a href="' . esc_url( $item->get_permalink() ) . '">' . esc_html( $item->get_name() ) . '</a><small>' . wp_kses_post( $item->get_price_html() ) . '</small></span><a href="' . esc_url( $item->add_to_cart_url() ) . '" data-quantity="1" data-product_id="' . (int) $item->get_id() . '" rel="nofollow" class="button add_to_cart_button ajax_add_to_cart">' . esc_html__( 'Add', 'shopglut' ) . '</a></div>';
			}
			$html .= '</div></div>';
		}
		/** More under the cart items. The callback escapes it. */
		$html .= (string) apply_filters( 'shopglut_side_cart_extra_html', '' );
		if ( '' !== $html ) {
			// Printed with the items so a refreshed cart keeps its look.
			echo '<div class="sg-sc-extras">' . $html . '</div><style>.sg-sc-extras{padding:12px 16px}.sg-sc-goal{margin:0 0 14px;text-align:center}.sg-sc-goal p{margin:0 0 6px;font-weight:600}.sg-sc-goal small{display:block;opacity:.75}.sg-sc-goal i{display:block;position:relative;height:8px;border-radius:99px;background:rgba(0,0,0,.1)}.sg-sc-goal b{display:block;height:100%;border-radius:99px;background:#16a34a}.sg-sc-goal s{position:absolute;top:-2px;width:12px;height:12px;margin-left:-6px;border-radius:50%;background:#fff;border:2px solid #9ca3af}.sg-sc-goal s.is-reached{border-color:#16a34a;background:#16a34a}.sg-sc-suggest h4{margin:0 0 8px;font-size:14px}.sg-sc-item{display:flex;gap:10px;align-items:center;padding:6px 0}.sg-sc-item img{width:48px!important;height:48px!important;object-fit:cover;border-radius:6px}.sg-sc-item span{flex:1;font-size:13px}.sg-sc-item span small{display:block;opacity:.75}.sg-sc-item .button{font-size:12px;padding:6px 10px}.sg-sc-extras .added_to_cart{display:none}</style>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every part is escaped where built.
		}
	}
}
