<?php
/**
 * Review request emails: one per completed order, only when switched on, with a way to stop them.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Review_Reminders class.
 */
class ShopGlut_Review_Reminders {

	const HOOK   = 'shopglut_review_reminder';
	const OPTOUT = 'shopglut_review_optout';

	/** @var ShopGlut_Module_Photo_Reviews */
	private $module;

	public function __construct( $module ) {
		$this->module = $module;
		add_action( 'woocommerce_order_status_completed', array( $this, 'schedule' ) );
		add_action( 'woocommerce_order_status_processing', array( $this, 'schedule_processing' ) );
		add_action( self::HOOK, array( $this, 'send' ), 10, 2 );
		add_action( 'template_redirect', array( $this, 'unsubscribe' ) );
	}

	private function opt( $key, $default = '' ) {
		return shopglut_get_module_setting( 'photo-reviews', $key, $default );
	}

	public function schedule( $order_id ) {
		if ( $this->opt( 'reminder', 0 ) && ! wp_next_scheduled( self::HOOK, array( (int) $order_id, 1 ) ) ) {
			$when = time() + max( 1, (int) $this->opt( 'reminder_days', 7 ) ) * DAY_IN_SECONDS;
			wp_schedule_single_event( (int) apply_filters( 'shopglut_review_reminder_time', $when, $order_id ), self::HOOK, array( (int) $order_id, 1 ) );
		}
	}

	public function schedule_processing( $order_id ) {
		if ( 'processing' === $this->opt( 'reminder_status' ) ) {
			$this->schedule( $order_id );
		}
	}

	/** Order statuses a request may be sent for. */
	private function statuses() {
		$statuses = array( 'completed', 'sg-shipped' );
		if ( 'processing' === $this->opt( 'reminder_status' ) ) {
			$statuses[] = 'processing';
		}
		return $statuses;
	}

	/**
	 * Schedule requests for past orders that were never asked, a minute apart.
	 *
	 * @param int $days How far back.
	 * @return int Orders scheduled.
	 */
	public function schedule_past( $days ) {
		$orders = wc_get_orders( array( 'status' => $this->statuses(), 'limit' => 200, 'type' => 'shop_order', 'date_created' => '>' . ( time() - min( 365, max( 1, (int) $days ) ) * DAY_IN_SECONDS ) ) );
		$n      = 0;
		foreach ( $orders as $order ) {
			$args = array( (int) $order->get_id(), 1 );
			if ( ! $order->get_meta( '_sg_review_asked' ) && ! wp_next_scheduled( self::HOOK, $args ) && $this->message( $order ) ) {
				wp_schedule_single_event( time() + 60 * ++$n, self::HOOK, $args );
			}
		}
		return $n;
	}

	/** Whether a product is left out of requests. */
	private function excluded( $id ) {
		$ids  = array_filter( array_map( 'absint', explode( ',', (string) $this->opt( 'exclude_products' ) ) ) );
		$cats = array_filter( array_map( 'sanitize_title', explode( ',', (string) $this->opt( 'exclude_categories' ) ) ) );
		if ( in_array( (int) $id, $ids, true ) || ( $cats && has_term( $cats, 'product_cat', $id ) ) ) {
			return true;
		}
		$only = array_filter( array_map( 'sanitize_title', explode( ',', (string) $this->opt( 'only_categories' ) ) ) );
		if ( $only && ! has_term( $only, 'product_cat', $id ) ) {
			return true;
		}
		$product = $this->opt( 'skip_free', 0 ) ? wc_get_product( $id ) : null;
		return $product && 0.0 === (float) $product->get_price();
	}

	/** A key for an address, so the list of people who said stop holds no addresses. */
	public static function key( $email ) {
		return substr( wp_hash( 'sg_review_optout|' . strtolower( trim( $email ) ) ), 0, 32 );
	}

	public static function opted_out( $email ) {
		return in_array( self::key( $email ), (array) get_option( self::OPTOUT, array() ), true );
	}

	/**
	 * Products of an order the customer has not reviewed.
	 *
	 * @param WC_Order $order Order.
	 * @return array ID => name.
	 */
	public function waiting( $order ) {
		$out = array();
		foreach ( $order->get_items() as $item ) {
			$id = $item->get_product_id();
			if ( $id && 'publish' === get_post_status( $id ) && comments_open( $id ) && ! $this->excluded( $id ) && ! get_comments( array( 'post_id' => $id, 'author_email' => $order->get_billing_email(), 'type' => 'review', 'count' => true ) ) ) {
				$out[ $id ] = get_the_title( $id );
			}
		}
		return $out;
	}

	/**
	 * Build the email, or null when none should go.
	 *
	 * @param WC_Order $order Order.
	 * @return array|null to, subject, body.
	 */
	public function message( $order ) {
		$email = $order->get_billing_email();
		if ( ! is_email( $email ) || self::opted_out( $email ) || ! $order->has_status( $this->statuses() ) || ! apply_filters( 'shopglut_review_reminder_allowed', true, $order ) ) {
			return null;
		}
		$products = $this->waiting( $order );
		if ( ! $products ) {
			return null;
		}
		$swap  = array( '{name}' => $order->get_billing_first_name(), '{site}' => wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) );
		$body  = strtr( (string) apply_filters( 'shopglut_review_string', (string) $this->opt( 'reminder_text', 'Hi {name}, thank you for shopping at {site}. Would you tell other shoppers what you think?' ), $order ), $swap ) . "\n\n";
		if ( $this->opt( 'order_page', 1 ) ) {
			$body .= __( 'Review everything on one page:', 'shopglut' ) . "\n" . ShopGlut_Review_Order_Form::url( $order ) . "\n\n";
		}
		foreach ( array_slice( $products, 0, 10, true ) as $id => $name ) {
			$body .= wp_specialchars_decode( $name, ENT_QUOTES ) . "\n" . get_permalink( $id ) . "#reviews\n\n";
		}
		/** More text, before the stop link. */
		$body .= (string) apply_filters( 'shopglut_review_reminder_more', '', $order );
		$stop  = add_query_arg( array( 'sg_review_stop' => self::key( $email ), 'sg_sig' => wp_hash( 'stop|' . self::key( $email ) ) ), home_url( '/' ) );
		$body .= __( 'To stop these emails:', 'shopglut' ) . ' ' . $stop;
		$message = array( 'to' => $email, 'subject' => strtr( (string) apply_filters( 'shopglut_review_string', (string) $this->opt( 'reminder_subject', 'How was your order from {site}?' ), $order ), $swap ), 'body' => $body, 'headers' => array() );
		return apply_filters( 'shopglut_review_reminder_message', $message, $order, $products, $stop );
	}

	public function send( $order_id, $number = 1 ) {
		$order = wc_get_order( $order_id );
		if ( ! $order || ! $this->opt( 'reminder', 0 ) || (int) $order->get_meta( '_sg_review_asked' ) >= $number ) {
			return;
		}
		do_action( 'shopglut_review_before_send', $order );
		$message = $this->message( $order );
		if ( ! $message ) {
			do_action( 'shopglut_review_after_send', $order );
			return;
		}
		$order->update_meta_data( '_sg_review_asked', (int) $number );
		$order->save();
		wp_mail( $message['to'], $message['subject'], $message['body'], $message['headers'] );
		do_action( 'shopglut_review_after_send', $order );
		do_action( 'shopglut_review_reminder_sent', $order, (int) $number );
	}

	/** The stop link: valid only with its signature. */
	public function unsubscribe() {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- the signature is the proof.
		if ( empty( $_GET['sg_review_stop'] ) || empty( $_GET['sg_sig'] ) ) {
			return;
		}
		$key = sanitize_key( $_GET['sg_review_stop'] );
		if ( ! hash_equals( wp_hash( 'stop|' . $key ), sanitize_key( $_GET['sg_sig'] ) ) ) {
			return;
		}
		// phpcs:enable
		$list = (array) get_option( self::OPTOUT, array() );
		if ( ! in_array( $key, $list, true ) ) {
			$list[] = $key;
			update_option( self::OPTOUT, $list, false );
		}
		wp_die( esc_html__( 'You will not get review request emails from this shop again.', 'shopglut' ), '', array( 'response' => 200 ) );
	}
}
