<?php
/**
 * The review form: rating criteria, questions, consent, CAPTCHA, and what each review shows of them.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Review_Form class.
 */
class ShopGlut_Review_Form {

	const CRITERIA = '_sg_criteria';
	const ANSWERS  = '_sg_answers';

	/** CAPTCHA services: script, box class, posted field, check address. */
	const CAPTCHAS = array(
		// phpcs:ignore PluginCheck.CodeAnalysis.Offloading.OffloadedContent -- The CAPTCHA service the shop chose; it only works from its own server. Listed in the readme.
		'turnstile' => array( 'https://challenges.cloudflare.com/turnstile/v0/api.js', 'cf-turnstile', 'cf-turnstile-response', 'https://challenges.cloudflare.com/turnstile/v0/siteverify' ),
		'hcaptcha'  => array( 'https://js.hcaptcha.com/1/api.js', 'h-captcha', 'h-captcha-response', 'https://api.hcaptcha.com/siteverify' ),
		'recaptcha' => array( 'https://www.google.com/recaptcha/api.js', 'g-recaptcha', 'g-recaptcha-response', 'https://www.google.com/recaptcha/api/siteverify' ),
		// Version 3 has no box: a hidden field gets a score token.
		'recaptcha3' => array( 'https://www.google.com/recaptcha/api.js', '', 'sg_recaptcha_token', 'https://www.google.com/recaptcha/api/siteverify' ),
	);

	public function __construct() {
		add_action( 'comment_form_logged_in_after', array( $this, 'on_product' ), 11 );
		add_action( 'comment_form_after_fields', array( $this, 'on_product' ), 11 );
		add_filter( 'preprocess_comment', array( $this, 'check' ), 15 );
		add_action( 'comment_post', array( $this, 'save' ), 20 );
		add_action( 'woocommerce_review_after_comment_text', array( $this, 'show' ), 5 );
	}

	private static function opt( $key, $default = '' ) {
		return shopglut_get_module_setting( 'photo-reviews', $key, $default );
	}

	/** Non-empty lines of a setting. */
	public static function lines( $key ) {
		return array_values( array_filter( array_map( 'trim', explode( "\n", (string) self::opt( $key ) ) ) ) );
	}

	/** Things a product is rated on. Two without Pro. */
	public static function criteria() {
		return array_slice( self::lines( 'criteria' ), 0, (int) apply_filters( 'shopglut_review_criteria_limit', 2 ) );
	}

	/** Questions: "Label" for free text, "Label | A, B, C" for a choice. */
	public static function questions( $product_id = 0 ) {
		$out = array();
		foreach ( array_slice( self::lines( 'questions' ), 0, (int) apply_filters( 'shopglut_review_question_limit', 3 ) ) as $line ) {
			$parts   = array_map( 'trim', explode( '|', $line, 2 ) );
			$choices = isset( $parts[1] ) ? array_values( array_filter( array_map( 'trim', explode( ',', $parts[1] ) ) ) ) : array();
			$multi   = '+' === substr( $parts[0], -1 ) && apply_filters( 'shopglut_review_multi_choice', false );
			$out[]   = array( 'label' => rtrim( $parts[0], '+ ' ), 'choices' => $choices, 'multi' => $multi );
		}
		return (array) apply_filters( 'shopglut_review_questions', $out, (int) $product_id );
	}

	private static function captcha() {
		$type = (string) self::opt( 'captcha' );
		return isset( self::CAPTCHAS[ $type ] ) && self::opt( 'captcha_site' ) && self::opt( 'captcha_secret' ) ? self::CAPTCHAS[ $type ] : null;
	}

	public function on_product() {
		if ( is_product() ) {
			self::fields( get_the_ID() );
		}
	}

	/** Print the extra fields. */
	public static function fields( $product_id ) {
		do_action( 'shopglut_review_form_top', $product_id );
		foreach ( self::criteria() as $i => $name ) {
			echo '<p class="comment-form-sg-criterion"><label for="sg_criteria_' . (int) $i . '">' . esc_html( $name ) . '</label> <select id="sg_criteria_' . (int) $i . '" name="sg_criteria[' . (int) $i . ']"><option value="">—</option>';
			for ( $n = 5; $n >= 1; $n-- ) {
				/* translators: %d: stars. */
				echo '<option value="' . (int) $n . '">' . esc_html( sprintf( _n( '%d star', '%d stars', $n, 'shopglut' ), $n ) ) . '</option>';
			}
			echo '</select></p>';
		}
		foreach ( self::questions( $product_id ) as $i => $q ) {
			echo '<p class="comment-form-sg-question"><label for="sg_q_' . (int) $i . '">' . esc_html( $q['label'] ) . '</label> ';
			if ( $q['choices'] ) {
				echo '<select id="sg_q_' . (int) $i . '" name="sg_q[' . (int) $i . ']' . ( $q['multi'] ? '[]" multiple>' : '"><option value="">—</option>' );
				foreach ( $q['choices'] as $choice ) {
					echo '<option>' . esc_html( $choice ) . '</option>';
				}
				echo '</select></p>';
			} else {
				echo '<input type="text" id="sg_q_' . (int) $i . '" name="sg_q[' . (int) $i . ']" maxlength="200"></p>';
			}
		}
		if ( self::opt( 'consent', 0 ) ) {
			echo '<p class="comment-form-sg-consent"><label><input type="checkbox" name="sg_consent" value="1" required> ' . esc_html( (string) self::opt( 'consent_text', __( 'I agree that my review and photos are published on this site.', 'shopglut' ) ) ) . '</label></p>';
		}
		$captcha = self::captcha();
		if ( $captcha && 'recaptcha3' === self::opt( 'captcha' ) ) {
			$key = (string) self::opt( 'captcha_site' );
			wp_enqueue_script( 'sg-review-captcha', add_query_arg( 'render', rawurlencode( $key ), $captcha[0] ), array(), null, true ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
			echo '<input type="hidden" name="sg_recaptcha_token" class="sg-recaptcha3" data-sitekey="' . esc_attr( $key ) . '">';
			// Tokens live two minutes, so a fresh one is kept ready.
			wp_add_inline_script( 'sg-review-captcha', '(function(){function f(){grecaptcha.ready(function(){document.querySelectorAll("input.sg-recaptcha3").forEach(function(i){grecaptcha.execute(i.dataset.sitekey,{action:"review"}).then(function(t){i.value=t;});});});}f();setInterval(f,100000);window.sgRecaptcha=f;})();' );
		} elseif ( $captcha ) {
			wp_enqueue_script( 'sg-review-captcha', $captcha[0], array(), null, true ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
			echo '<div class="' . esc_attr( $captcha[1] ) . '" data-sitekey="' . esc_attr( self::opt( 'captcha_site' ) ) . '"></div>';
		}
	}

	/** Whether a comment is a customer's review sent from a form (not a reply or an admin's entry). */
	public static function is_review( $data ) {
		return empty( $data['comment_parent'] ) && isset( $_POST['rating'] ) && 'product' === get_post_type( $data['comment_post_ID'] ?? 0 ) // phpcs:ignore WordPress.Security.NonceVerification.Missing
			&& in_array( $data['comment_type'] ?? '', array( '', 'comment', 'review' ), true );
	}

	/** Refuse a review without consent or with a failed CAPTCHA. */
	public function check( $data ) {
		if ( ! self::is_review( $data ) || current_user_can( 'moderate_comments' ) ) {
			return $data;
		}
		$error = '';
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- WordPress checks the comment form.
		if ( self::opt( 'consent', 0 ) && empty( $_POST['sg_consent'] ) ) {
			$error = __( 'Please tick the consent box.', 'shopglut' );
		}
		$captcha = self::captcha();
		if ( ! $error && $captcha ) {
			$token  = isset( $_POST[ $captcha[2] ] ) ? sanitize_text_field( wp_unslash( $_POST[ $captcha[2] ] ) ) : '';
			$result = $token ? wp_remote_post( $captcha[3], array( 'body' => array( 'secret' => self::opt( 'captcha_secret' ), 'response' => $token ) ) ) : null;
			$body   = $result && ! is_wp_error( $result ) ? json_decode( wp_remote_retrieve_body( $result ), true ) : null;
			if ( empty( $body['success'] ) || ( 'recaptcha3' === self::opt( 'captcha' ) && (float) ( $body['score'] ?? 0 ) < 0.5 ) ) {
				$error = __( 'The robot check failed. Please try again.', 'shopglut' );
			}
		}
		// phpcs:enable
		if ( $error ) {
			wp_die( esc_html( $error ), '', array( 'back_link' => true, 'response' => 400 ) );
		}
		return $data;
	}

	/** Store criteria ratings and answers of a new review. */
	public function save( $comment_id ) {
		$comment = get_comment( $comment_id );
		if ( ! $comment || $comment->comment_parent || 'product' !== get_post_type( $comment->comment_post_ID ) ) {
			return;
		}
		// phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput -- WordPress checked the form; each value is checked here.
		$scores = array();
		$posted = isset( $_POST['sg_criteria'] ) ? (array) wp_unslash( $_POST['sg_criteria'] ) : array();
		foreach ( self::criteria() as $i => $name ) {
			$n = isset( $posted[ $i ] ) ? (int) $posted[ $i ] : 0;
			if ( $n >= 1 && $n <= 5 ) {
				$scores[ $name ] = $n;
			}
		}
		$answers = array();
		$posted  = isset( $_POST['sg_q'] ) ? (array) wp_unslash( $_POST['sg_q'] ) : array();
		foreach ( self::questions( $comment->comment_post_ID ) as $i => $q ) {
			$values = array_filter( array_map( 'sanitize_text_field', (array) ( $posted[ $i ] ?? array() ) ), 'strlen' );
			if ( $q['choices'] ) {
				$values = array_intersect( $values, $q['choices'] );
			}
			if ( $values ) {
				$answers[ $q['label'] ] = mb_substr( implode( ', ', $values ), 0, 200 );
			}
		}
		// phpcs:enable
		if ( $scores ) {
			update_comment_meta( $comment_id, self::CRITERIA, $scores );
		}
		if ( $answers ) {
			update_comment_meta( $comment_id, self::ANSWERS, wp_slash( $answers ) );
		}
	}

	public function show( $comment ) {
		$rows = array();
		foreach ( array_filter( (array) get_comment_meta( $comment->comment_ID, self::CRITERIA, true ) ) as $name => $n ) {
			$rows[ $name ] = str_repeat( '★', (int) $n ) . str_repeat( '☆', 5 - (int) $n );
		}
		$rows += array_filter( (array) get_comment_meta( $comment->comment_ID, self::ANSWERS, true ) );
		if ( $rows ) {
			echo '<dl class="sg-review-details">';
			foreach ( $rows as $label => $value ) {
				echo '<div><dt>' . esc_html( $label ) . '</dt><dd>' . esc_html( $value ) . '</dd></div>';
			}
			echo '</dl>';
		}
	}

	/** Average of each criterion over a product's published reviews. */
	public static function averages( $product_id ) {
		$sum = array();
		foreach ( get_comments( array( 'post_id' => $product_id, 'status' => 'approve', 'meta_key' => self::CRITERIA, 'number' => 500 ) ) as $c ) { // phpcs:ignore WordPress.DB.SlowDBQuery
			foreach ( (array) get_comment_meta( $c->comment_ID, self::CRITERIA, true ) as $name => $n ) {
				$sum[ $name ][] = (int) $n;
			}
		}
		return array_map(
			static function ( $values ) {
				return round( array_sum( $values ) / count( $values ), 1 );
			},
			$sum
		);
	}
}
