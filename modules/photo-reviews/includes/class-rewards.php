<?php
/**
 * A thank-you coupon for a published review. Given whatever the rating, and the review says so.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Review_Rewards class.
 */
class ShopGlut_Review_Rewards {

	const META = '_sg_reward';

	public function __construct() {
		add_action( 'transition_comment_status', array( $this, 'on_status' ), 10, 3 );
		add_action( 'wp_insert_comment', array( $this, 'on_insert' ), 30, 2 );
		add_action( 'shopglut_review_after', array( $this, 'disclosure' ) );
		add_filter( 'shopglut_review_reminder_more', array( $this, 'offer_line' ) );
	}

	private function opt( $key, $default = '' ) {
		return shopglut_get_module_setting( 'photo-reviews', $key, $default );
	}

	public function on_status( $new_status, $old_status, $comment ) {
		if ( 'approved' === $new_status && 'approved' !== $old_status ) {
			$this->reward( $comment );
		}
	}

	/** Reviews published at once. Waits until the end of the request, when photos are saved. */
	public function on_insert( $id, $comment ) {
		if ( '1' !== (string) $comment->comment_approved ) {
			return;
		}
		add_action(
			'shutdown',
			function () use ( $id ) {
				$fresh = get_comment( $id );
				if ( $fresh ) {
					$this->reward( $fresh );
				}
			},
			1
		);
	}

	private function on() {
		return (float) $this->opt( 'coupon', 0 ) > 0 || '' !== trim( (string) $this->opt( 'coupon_existing' ) );
	}

	/** Whether a review gets a coupon now. */
	public function earns( $comment ) {
		if ( ! $this->on() || $comment->comment_parent || 'product' !== get_post_type( $comment->comment_post_ID ) || ! get_comment_meta( $comment->comment_ID, 'rating', true )
			|| ! is_email( $comment->comment_author_email ) || get_comment_meta( $comment->comment_ID, self::META, true )
			|| get_comment_meta( $comment->comment_ID, '_sg_imported', true ) || ! apply_filters( 'shopglut_review_coupon_allowed', true, $comment ) ) {
			return false;
		}
		if ( 'photo' === $this->opt( 'coupon_for', 'photo' ) && ! get_comment_meta( $comment->comment_ID, ShopGlut_Module_Photo_Reviews::META, true ) ) {
			return false;
		}
		if ( ! apply_filters( 'shopglut_review_verified', wc_customer_bought_product( $comment->comment_author_email, (int) $comment->user_id, $comment->comment_post_ID ), $comment ) ) {
			return false;
		}
		// One reward per product and address.
		return ! get_comments( array( 'post_id' => $comment->comment_post_ID, 'author_email' => $comment->comment_author_email, 'meta_key' => self::META, 'count' => true, 'status' => 'all' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}

	/** The amount for a review: a higher tier for reviews with a photo or video, when set. */
	public function amount( $comment = null ) {
		$amount = (float) $this->opt( 'coupon', 0 );
		$photo  = (float) $this->opt( 'coupon_photo', 0 );
		if ( $photo > 0 && $comment && get_comment_meta( $comment->comment_ID, ShopGlut_Module_Photo_Reviews::META, true ) ) {
			$amount = $photo;
		}
		return $amount;
	}

	private function fixed() {
		return 'fixed_cart' === $this->opt( 'coupon_type', 'percent' );
	}

	public function discount_text( $amount ) {
		return $this->fixed() ? html_entity_decode( wp_strip_all_tags( wc_price( $amount ) ), ENT_QUOTES ) : (float) min( 90, $amount ) . '%';
	}

	/** A new one-use coupon tied to the address, not yet saved. */
	public function coupon_for( $email, $comment = null ) {
		$amount = max( 1, $this->amount( $comment ) );
		$coupon = new WC_Coupon();
		$coupon->set_code( 'REVIEW-' . strtoupper( wp_generate_password( 8, false ) ) );
		$coupon->set_discount_type( $this->fixed() ? 'fixed_cart' : 'percent' );
		$coupon->set_amount( $this->fixed() ? $amount : min( 90, $amount ) );
		if ( (float) $this->opt( 'coupon_min', 0 ) > 0 ) {
			$coupon->set_minimum_amount( (float) $this->opt( 'coupon_min' ) );
		}
		$coupon->set_free_shipping( (bool) $this->opt( 'coupon_shipping', 0 ) );
		$coupon->set_usage_limit( 1 );
		$coupon->set_usage_limit_per_user( 1 );
		$coupon->set_email_restrictions( array( $email ) );
		$coupon->set_date_expires( time() + max( 1, (int) $this->opt( 'coupon_days', 30 ) ) * DAY_IN_SECONDS );
		return apply_filters( 'shopglut_review_coupon', $coupon, $comment );
	}

	public function reward( $comment ) {
		if ( ! $this->earns( $comment ) ) {
			return;
		}
		$existing = trim( (string) $this->opt( 'coupon_existing' ) );
		if ( '' !== $existing ) {
			if ( ! wc_get_coupon_id_by_code( $existing ) ) {
				return;
			}
			update_comment_meta( $comment->comment_ID, self::META, $existing );
			/* translators: %s: code. */
			$text = sprintf( __( 'Thank you for your review. Use this code on your next order: %s', 'shopglut' ), $existing );
		} else {
			if ( $this->amount( $comment ) <= 0 ) {
				return;
			}
			$coupon = $this->coupon_for( $comment->comment_author_email, $comment );
			update_comment_meta( $comment->comment_ID, self::META, $coupon->get_code() );
			$coupon->save();
			/* translators: 1: discount, 2: code, 3: days. */
			$text = sprintf( __( 'Here is %1$s off your next order. Code: %2$s (one use, valid for %3$d days, with this email address).', 'shopglut' ), $this->discount_text( $coupon->get_amount() ), $coupon->get_code(), (int) $this->opt( 'coupon_days', 30 ) );
		}
		wp_mail( $comment->comment_author_email, __( 'Thank you for your review', 'shopglut' ), $text );
	}

	public function disclosure( $comment ) {
		if ( get_comment_meta( $comment->comment_ID, self::META, true ) ) {
			echo '<p><small>' . esc_html__( 'The shop gave this reviewer a discount for writing a review, whatever the rating.', 'shopglut' ) . '</small></p>';
		}
	}

	/** The offer, mentioned in the request email. */
	public function offer_line( $more ) {
		$amount = max( (float) $this->opt( 'coupon', 0 ), (float) $this->opt( 'coupon_photo', 0 ) );
		if ( $amount <= 0 || '' !== trim( (string) $this->opt( 'coupon_existing' ) ) ) {
			return $more;
		}
		/* translators: %s: discount. */
		$line = 'photo' === $this->opt( 'coupon_for', 'photo' ) ? __( 'Add a photo to your review and we will send you %s off, whatever rating you give.', 'shopglut' ) : __( 'We send up to %s off for a published review, whatever rating you give.', 'shopglut' );
		return $more . sprintf( $line, $this->discount_text( $amount ) ) . "\n\n";
	}
}
