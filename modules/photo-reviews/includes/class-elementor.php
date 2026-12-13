<?php
/**
 * Elementor widget for the review shortcodes; one widget per shortcode.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Reviews_Elementor class.
 */
class ShopGlut_Reviews_Elementor extends \Elementor\Widget_Base {

	private $sg_tag = 'shopglut_reviews';

	public function __construct( $data = array(), $args = null ) {
		// Elementor makes new instances from saved data, which carries the widget name.
		$tag          = $args['sg_tag'] ?? ( $data['widgetType'] ?? '' );
		$this->sg_tag = $tag ? $tag : $this->sg_tag;
		parent::__construct( $data, $args );
	}

	public function get_name() {
		return $this->sg_tag;
	}

	public function get_title() {
		return ShopGlut_Review_Extras::elements()[ $this->sg_tag ]['title'] ?? 'ShopGlut';
	}

	public function get_icon() {
		return 'eicon-review';
	}

	public function get_categories() {
		return array( 'general' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'sg', array( 'label' => $this->get_title() ) );
		foreach ( ShopGlut_Review_Extras::elements()[ $this->sg_tag ]['atts'] ?? array() as $key => $default ) {
			$this->add_control( 'sg_' . $key, array( 'label' => $key, 'type' => \Elementor\Controls_Manager::TEXT, 'default' => $default ) );
		}
		$this->end_controls_section();
	}

	protected function render() {
		$atts = '';
		foreach ( $this->get_settings_for_display() as $key => $value ) {
			if ( 0 === strpos( $key, 'sg_' ) && is_scalar( $value ) && '' !== (string) $value ) {
				$atts .= ' ' . sanitize_key( substr( $key, 3 ) ) . '="' . esc_attr( str_replace( array( '[', ']' ), '', (string) $value ) ) . '"';
			}
		}
		echo do_shortcode( '[' . sanitize_key( $this->sg_tag ) . $atts . ']' );
	}
}
