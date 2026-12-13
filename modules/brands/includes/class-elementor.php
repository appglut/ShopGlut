<?php
/**
 * Elementor widget for the brand shortcodes; one widget per shortcode.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Brands_Elementor class.
 */
class ShopGlut_Brands_Elementor extends \Elementor\Widget_Base {

	private $sg_tag = 'shopglut_brands';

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
		return ShopGlut_Brands_Extras::elements()[ $this->sg_tag ]['title'] ?? 'ShopGlut';
	}

	public function get_icon() {
		return 'eicon-tags';
	}

	public function get_categories() {
		return array( 'general' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'sg', array( 'label' => $this->get_title() ) );
		foreach ( ShopGlut_Brands_Extras::elements()[ $this->sg_tag ]['atts'] ?? array() as $key => $default ) {
			$this->add_control( 'sg_' . $key, array( 'label' => $key, 'type' => \Elementor\Controls_Manager::TEXT, 'default' => $default ) );
		}
		$this->end_controls_section();
	}

	protected function render() {
		$values = array();
		foreach ( $this->get_settings_for_display() as $key => $value ) {
			if ( 0 === strpos( $key, 'sg_' ) && is_scalar( $value ) ) {
				$values[ substr( $key, 3 ) ] = $value;
			}
		}
		echo ShopGlut_Brands_Extras::render( $this->sg_tag, $values ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the shortcodes escape.
	}
}
