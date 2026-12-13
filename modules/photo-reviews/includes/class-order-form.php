<?php
/**
 * One page with a review form for each product of an order, opened by a signed link, no sign-in needed.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Review_Order_Form class.
 */
class ShopGlut_Review_Order_Form {

	/** @var ShopGlut_Module_Photo_Reviews */
	private $module;

	public function __construct( $module ) {
		$this->module = $module;
		add_action( 'template_redirect', array( $this, 'page' ) );
	}

	private static function sign( $order ) {
		return substr( wp_hash( 'sg_order_review|' . $order->get_id() . '|' . $order->get_order_key() ), 0, 24 );
	}

	/** The link of an order's review page. */
	public static function url( $order ) {
		return add_query_arg( array( 'sg_review_order' => $order->get_id(), 'sg_key' => self::sign( $order ) ), home_url( '/' ) );
	}

	/** The order a link is for, or null. */
	public static function order( $id, $key ) {
		$order = $id ? wc_get_order( $id ) : false;
		return $order && $order instanceof WC_Order && hash_equals( self::sign( $order ), (string) $key ) ? $order : null;
	}

	/**
	 * A review form for one product.
	 *
	 * @param int           $product_id Product.
	 * @param WC_Order|null $order      On the order page: the order, whose name and email are used.
	 */
	public function one_form( $product_id, $order ) {
		$action = $order ? self::url( $order ) : site_url( '/wp-comments-post.php' );
		$uid    = 'sgrf' . (int) $product_id;
		echo '<form class="sg-review-form" method="post" enctype="multipart/form-data" action="' . esc_url( $action ) . '">';
		echo '<p><label for="' . esc_attr( $uid ) . 'r">' . esc_html( self::label( 'rating', __( 'Your rating', 'shopglut' ) ) ) . '</label> <select id="' . esc_attr( $uid ) . 'r" name="rating" required><option value="">—</option>';
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only preselects a star from the email.
		$picked = isset( $_GET['sg_stars'] ) ? absint( $_GET['sg_stars'] ) : 0;
		for ( $n = 5; $n >= 1; $n-- ) {
			/* translators: %d: stars. */
			echo '<option value="' . (int) $n . '"' . selected( $picked, $n, false ) . '>' . esc_html( sprintf( _n( '%d star', '%d stars', $n, 'shopglut' ), $n ) ) . '</option>';
		}
		echo '</select></p>';
		if ( ! $order && ! is_user_logged_in() ) {
			echo '<p><label>' . esc_html__( 'Name', 'shopglut' ) . ' <input type="text" name="author" required></label></p>';
			echo '<p><label>' . esc_html__( 'Email', 'shopglut' ) . ' <input type="email" name="email" required></label></p>';
		}
		ShopGlut_Review_Form::fields( $product_id );
		$this->module->reviewing->print_helpers();
		echo '<p><label for="' . esc_attr( $uid ) . 'c">' . esc_html( self::label( 'text', __( 'Your review', 'shopglut' ) ) ) . '</label><textarea id="' . esc_attr( $uid ) . 'c" name="comment" rows="4"' . ( apply_filters( 'shopglut_review_text_optional', false ) ? '' : ' required' ) . '></textarea></p>';
		$this->module->photo_input( $product_id, $order );
		echo '<input type="hidden" name="comment_post_ID" value="' . (int) $product_id . '"><p><button type="submit" class="button">' . esc_html( self::label( 'submit', __( 'Send review', 'shopglut' ) ) ) . '</button></p></form>';
	}

	/** A text of the form, which add-ons may change. */
	public static function label( $key, $default ) {
		return (string) apply_filters( 'shopglut_review_label', $default, $key );
	}

	public function page() {
		// phpcs:disable WordPress.Security.NonceVerification -- the signed key in the address is the proof.
		if ( empty( $_GET['sg_review_order'] ) ) {
			return;
		}
		$order = self::order( absint( $_GET['sg_review_order'] ), isset( $_GET['sg_key'] ) ? sanitize_key( $_GET['sg_key'] ) : '' );
		nocache_headers();
		if ( ! $order ) {
			wp_die( esc_html__( 'This review link is not valid.', 'shopglut' ), '', array( 'response' => 403 ) );
		}
		$notice = '';
		if ( isset( $_SERVER['REQUEST_METHOD'] ) && 'POST' === $_SERVER['REQUEST_METHOD'] ) {
			$result = isset( $_POST['sg_shop_rating'] ) ? $this->module->shop->submit( $order ) : $this->submit( $order );
			$notice = is_wp_error( $result ) ? $result->get_error_message() : (string) apply_filters( 'shopglut_review_thanks', __( 'Thank you for your review.', 'shopglut' ), $result );
		}
		// phpcs:enable
		do_action( 'shopglut_review_form_viewed', $order );
		$this->module->enqueue();
		$waiting = $this->module->reminders->waiting( $order );
		echo '<!doctype html><html ';
		language_attributes();
		echo '><head><meta charset="' . esc_attr( get_bloginfo( 'charset' ) ) . '"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><meta name="referrer" content="no-referrer">';
		wp_head();
		echo '</head><body class="sg-review-page"><main style="max-width:640px;margin:2em auto;padding:0 16px">';
		do_action( 'shopglut_review_page_top', $order );
		echo '<h1>' . esc_html( self::label( 'heading', __( 'Review your order', 'shopglut' ) ) ) . '</h1>';
		if ( $notice ) {
			echo '<p role="status"><strong>' . esc_html( $notice ) . '</strong></p>';
		}
		if ( ! $waiting ) {
			echo '<p>' . esc_html__( 'Nothing left to review.', 'shopglut' ) . '</p>';
		}
		foreach ( (array) apply_filters( 'shopglut_review_form_products', $waiting, $order ) as $id => $name ) {
			echo '<section><h2>' . esc_html( wp_specialchars_decode( $name, ENT_QUOTES ) ) . '</h2>';
			do_action( 'shopglut_review_page_product', $id, $order );
			$this->one_form( $id, $order );
			echo '</section>';
		}
		do_action( 'shopglut_review_page_bottom', $order );
		echo '</main>';
		wp_footer();
		echo '</body></html>';
		exit;
	}

	/**
	 * Save a review sent from the order page.
	 *
	 * @param WC_Order $order Order.
	 * @return int|WP_Error Review id.
	 */
	public function submit( $order ) {
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- the signed key in the address is the proof.
		$product_id = isset( $_POST['comment_post_ID'] ) ? absint( $_POST['comment_post_ID'] ) : 0;
		$rating     = isset( $_POST['rating'] ) ? absint( $_POST['rating'] ) : 0;
		$text       = isset( $_POST['comment'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['comment'] ) ) ) : '';
		// phpcs:enable
		if ( ! isset( $this->module->reminders->waiting( $order )[ $product_id ] ) ) {
			return new WP_Error( 'sg_done', __( 'This product is already reviewed or is not part of the order.', 'shopglut' ) );
		}
		if ( $rating < 1 || $rating > 5 || ( '' === $text && ! apply_filters( 'shopglut_review_text_optional', false ) ) ) {
			return new WP_Error( 'sg_missing', __( 'Please give a rating and write your review.', 'shopglut' ) );
		}
		$name = trim( $order->get_billing_first_name() . ' ' . mb_substr( (string) $order->get_billing_last_name(), 0, 1 ) );
		return wp_new_comment(
			wp_slash(
				array(
					'comment_post_ID'      => $product_id,
					'comment_author'       => $name ? $name : __( 'Customer', 'shopglut' ),
					'comment_author_email' => $order->get_billing_email(),
					'comment_author_url'   => '',
					'comment_content'      => $text,
					'comment_type'         => 'review',
					'comment_parent'       => 0,
					'user_id'              => (int) $order->get_customer_id(),
				)
			),
			true
		);
	}
}
