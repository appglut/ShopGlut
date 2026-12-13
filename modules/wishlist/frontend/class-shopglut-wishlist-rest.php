<?php
/**
 * Wishlist REST API (namespace shopglut/v1). Logged-in customers manage their own lists (cookie + nonce,
 * or application passwords); shared lists can be read by anyone who has the link.
 *
 *   GET    /wishlist                      Lists and items of the current customer.
 *   POST   /wishlist/items                { product_id, list? }     Add.
 *   PATCH  /wishlist/items/{id}           { list?, qty?, note? }    Change quantity or note.
 *   DELETE /wishlist/items/{id}?list=     Remove.
 *   GET    /wishlist/shared/{key}?list=   A shared list (read-only).
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Wishlist_REST class.
 */
class ShopGlut_Wishlist_REST {

	const NS = 'shopglut/v1';

	/**
	 * Wishlist.
	 *
	 * @var ShopGlut_Wishlist
	 */
	private $wl;

	/**
	 * Constructor.
	 *
	 * @param ShopGlut_Wishlist $wl Wishlist.
	 */
	public function __construct( $wl ) {
		$this->wl = $wl;
		add_action( 'rest_api_init', array( $this, 'routes' ) );
	}

	/**
	 * Register the routes.
	 *
	 * @return void
	 */
	public function routes() {
		$own = array( $this, 'can_manage' );
		register_rest_route(
			self::NS,
			'/wishlist',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( $this, 'get_lists' ),
				'permission_callback' => $own,
			)
		);
		register_rest_route(
			self::NS,
			'/wishlist/items',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'add_item' ),
				'permission_callback' => $own,
				'args'                => array(
					'product_id' => array(
						'required'          => true,
						'sanitize_callback' => 'absint',
					),
					'list'       => array(
						'default'           => '',
						'sanitize_callback' => 'sanitize_key',
					),
				),
			)
		);
		register_rest_route(
			self::NS,
			'/wishlist/items/(?P<id>\d+)',
			array(
				array(
					'methods'             => 'PATCH',
					'callback'            => array( $this, 'update_item' ),
					'permission_callback' => $own,
				),
				array(
					'methods'             => WP_REST_Server::DELETABLE,
					'callback'            => array( $this, 'delete_item' ),
					'permission_callback' => $own,
				),
			)
		);
		register_rest_route(
			self::NS,
			'/wishlist/shared/(?P<key>[a-z0-9]+)',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( $this, 'get_shared' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	/**
	 * Logged-in customers who may use the wishlist.
	 *
	 * @return bool|WP_Error
	 */
	public function can_manage() {
		if ( ! is_user_logged_in() ) {
			return new WP_Error( 'shopglut_wishlist_login', __( 'Log in to use the wishlist.', 'shopglut' ), array( 'status' => 401 ) );
		}
		return $this->wl->can_use() ? true : new WP_Error( 'shopglut_wishlist_forbidden', __( 'The wishlist is not available for your account.', 'shopglut' ), array( 'status' => 403 ) );
	}

	/**
	 * A list ID the customer owns ('' = default).
	 *
	 * @param WP_REST_Request $request Request.
	 * @return string|WP_Error
	 */
	private function list_of( $request ) {
		$list = sanitize_key( (string) $request->get_param( 'list' ) );
		if ( '' !== $list && ! isset( ShopGlut_Wishlist::user_lists( get_current_user_id() )[ $list ] ) ) {
			return new WP_Error( 'shopglut_wishlist_list', __( 'That list does not exist.', 'shopglut' ), array( 'status' => 404 ) );
		}
		return $list;
	}

	/**
	 * Items as data.
	 *
	 * @param array $items Items.
	 * @return array
	 */
	private static function items_data( $items ) {
		$out = array();
		foreach ( $items as $id => $item ) {
			$product = wc_get_product( $id );
			if ( ! $product ) {
				continue;
			}
			$out[] = array(
				'id'             => (int) $id,
				'product_id'     => $product->get_parent_id() ? $product->get_parent_id() : (int) $id,
				'variation_id'   => $product->get_parent_id() ? (int) $id : 0,
				'name'           => $product->get_name(),
				'sku'            => $product->get_sku(),
				'url'            => $product->get_permalink(),
				'image'          => wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_thumbnail' ),
				'price'          => $product->get_price(),
				'price_at_added' => $item['p'],
				'in_stock'       => $product->is_in_stock(),
				'quantity'       => $item['q'],
				'note'           => $item['n'],
				'added'          => $item['t'] ? gmdate( 'c', $item['t'] ) : null,
			);
		}
		return $out;
	}

	/**
	 * GET /wishlist.
	 *
	 * @return WP_REST_Response
	 */
	public function get_lists() {
		$user  = get_current_user_id();
		$lists = array(
			array(
				'id'      => '',
				'name'    => __( 'Wishlist', 'shopglut' ),
				'privacy' => 'shared',
				'items'   => self::items_data( ShopGlut_Wishlist::user_items( $user ) ),
			),
		);
		foreach ( ShopGlut_Wishlist::user_lists( $user ) as $id => $list ) {
			$lists[] = array(
				'id'      => (string) $id,
				'name'    => isset( $list['name'] ) ? $list['name'] : '',
				'privacy' => isset( $list['privacy'] ) ? $list['privacy'] : 'shared',
				'items'   => self::items_data( ShopGlut_Wishlist::user_items( $user, (string) $id ) ),
			);
		}
		return rest_ensure_response(
			array(
				'count'     => count( $this->wl->all_ids() ),
				'share_url' => $this->wl->share_url(),
				'lists'     => $lists,
			)
		);
	}

	/**
	 * POST /wishlist/items.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function add_item( $request ) {
		$list = $this->list_of( $request );
		if ( is_wp_error( $list ) ) {
			return $list;
		}
		$id      = absint( $request->get_param( 'product_id' ) );
		$product = $id ? wc_get_product( $id ) : null;
		if ( ! $product || 'publish' !== get_post_status( $product->get_parent_id() ? $product->get_parent_id() : $id ) ) {
			return new WP_Error( 'shopglut_wishlist_product', __( 'Product not found.', 'shopglut' ), array( 'status' => 404 ) );
		}
		$added = $this->wl->add( $id, $list );
		return rest_ensure_response(
			array(
				'added' => $added,
				'count' => count( $this->wl->all_ids() ),
				'items' => self::items_data( $this->wl->items( $list ) ),
			)
		);
	}

	/**
	 * PATCH /wishlist/items/{id}.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function update_item( $request ) {
		$list = $this->list_of( $request );
		if ( is_wp_error( $list ) ) {
			return $list;
		}
		$id    = absint( $request['id'] );
		$items = $this->wl->items( $list );
		if ( ! isset( $items[ $id ] ) ) {
			return new WP_Error( 'shopglut_wishlist_item', __( 'This product is not in the list.', 'shopglut' ), array( 'status' => 404 ) );
		}
		if ( null !== $request->get_param( 'qty' ) ) {
			$items[ $id ]['q'] = max( 1, min( 9999, absint( $request->get_param( 'qty' ) ) ) );
		}
		if ( null !== $request->get_param( 'note' ) ) {
			$items[ $id ]['n'] = mb_substr( sanitize_textarea_field( (string) $request->get_param( 'note' ) ), 0, 300 );
		}
		$this->wl->store( $items, $list );
		return rest_ensure_response( array( 'items' => self::items_data( $items ) ) );
	}

	/**
	 * DELETE /wishlist/items/{id}.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function delete_item( $request ) {
		$list = $this->list_of( $request );
		if ( is_wp_error( $list ) ) {
			return $list;
		}
		$removed = $this->wl->remove( absint( $request['id'] ), $list );
		return rest_ensure_response(
			array(
				'removed' => $removed,
				'count'   => count( $this->wl->all_ids() ),
			)
		);
	}

	/**
	 * GET /wishlist/shared/{key}.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_shared( $request ) {
		$owner = ShopGlut_Wishlist::user_by_key( sanitize_key( $request['key'] ) );
		$list  = sanitize_key( (string) $request->get_param( 'list' ) );
		/** This filter is documented in class-shopglut-wishlist.php. */
		$can = $owner && apply_filters( 'shopglut_wishlist_can_view', '' === $list && $this->wl->on( 'wishlist-enable-other-wishlist', true ), $owner, $list );
		if ( ! $can ) {
			return new WP_Error( 'shopglut_wishlist_private', __( 'This wishlist is private.', 'shopglut' ), array( 'status' => 403 ) );
		}
		return rest_ensure_response( array( 'items' => self::items_data( ShopGlut_Wishlist::user_items( $owner, $list ) ) ) );
	}
}
