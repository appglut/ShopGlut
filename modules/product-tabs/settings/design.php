<?php
/**
 * Settings of a Product Tabs layout: the same for every template. A field left empty keeps the template's own look.
 * Saved as settings[shopg_product_tabs_settings][tab_style][field].
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- File-scope variables, included inside a function by the loader.
$shopglut_tabs_box = 'shopg_product_tabs_settings';
ShopGlut_Schema::createMetabox(
	$shopglut_tabs_box,
	array(
		'title'     => __( 'Tab design', 'shopglut' ),
		'post_type' => 'product_tabs',
		'context'   => 'side',
	)
);
$shopglut_tabs_color  = static function ( $id, $title, $desc = '' ) {
	return array( 'id' => $id, 'type' => 'color', 'title' => $title, 'desc' => $desc, 'default' => '' );
};
$shopglut_tabs_number = static function ( $id, $title, $desc = '' ) {
	return array( 'id' => $id, 'type' => 'number', 'title' => $title, 'desc' => $desc, 'unit' => 'px', 'min' => 0, 'max' => 120, 'default' => '' );
};
ShopGlut_Schema::createSection(
	$shopglut_tabs_box,
	array(
		'fields' => array(
			array(
				'type'    => 'notice',
				'style'   => 'info',
				'content' => __( 'These settings work on every template. A field left empty keeps the template\'s own look. How tabs behave (hover, accordion, order, names) is set in the module settings.', 'shopglut' ),
			),
			array(
				'id'     => 'tab_style',
				'type'   => 'fieldset',
				'title'  => __( 'Tabs', 'shopglut' ),
				'fields' => array(
					$shopglut_tabs_color( 'accent', __( 'Accent color', 'shopglut' ), __( 'Lines, open tab fill, edges.', 'shopglut' ) ),
					$shopglut_tabs_color( 'text', __( 'Tab text color', 'shopglut' ) ),
					$shopglut_tabs_color( 'on_text', __( 'Open tab text color', 'shopglut' ) ),
					$shopglut_tabs_color( 'bg', __( 'Tab background', 'shopglut' ) ),
					$shopglut_tabs_color( 'panel_bg', __( 'Panel background', 'shopglut' ) ),
					$shopglut_tabs_color( 'border', __( 'Border and line color', 'shopglut' ) ),
					$shopglut_tabs_number( 'radius', __( 'Corner radius', 'shopglut' ) ),
					$shopglut_tabs_number( 'gap', __( 'Space between tabs', 'shopglut' ) ),
					$shopglut_tabs_number( 'padx', __( 'Tab padding, left and right', 'shopglut' ) ),
					$shopglut_tabs_number( 'pady', __( 'Tab padding, top and bottom', 'shopglut' ) ),
					$shopglut_tabs_number( 'size', __( 'Tab text size', 'shopglut' ) ),
					array(
						'id'      => 'default_icons',
						'type'    => 'select',
						'title'   => __( 'Icons on tabs without one', 'shopglut' ),
						'desc'    => __( 'Gives the standard tabs and saved tabs a default icon. Set your own icon on a saved tab to replace it.', 'shopglut' ),
						'options' => array( '' => __( 'Template', 'shopglut' ), 'on' => __( 'Yes', 'shopglut' ), 'off' => __( 'No', 'shopglut' ) ),
						'default' => '',
					),
					array(
						'id'      => 'icon_pos',
						'type'    => 'select',
						'title'   => __( 'Icon position', 'shopglut' ),
						'options' => array( '' => __( 'Template', 'shopglut' ), 'none' => __( 'No icons', 'shopglut' ), 'left' => __( 'Before the name', 'shopglut' ), 'top' => __( 'Above the name', 'shopglut' ), 'right' => __( 'After the name', 'shopglut' ) ),
						'default' => '',
					),
					array(
						'id'      => 'icon_shape',
						'type'    => 'select',
						'title'   => __( 'Icon shape', 'shopglut' ),
						'options' => array( '' => __( 'Template', 'shopglut' ), 'none' => __( 'Plain', 'shopglut' ), 'circle' => __( 'Circle', 'shopglut' ), 'rounded' => __( 'Rounded square', 'shopglut' ), 'square' => __( 'Square', 'shopglut' ) ),
						'default' => '',
					),
					$shopglut_tabs_number( 'icon_size', __( 'Icon size', 'shopglut' ) ),
					array(
						'id'      => 'align',
						'type'    => 'select',
						'title'   => __( 'Alignment of the tabs', 'shopglut' ),
						'options' => array( '' => __( 'Template', 'shopglut' ), 'flex-start' => __( 'Left', 'shopglut' ), 'center' => __( 'Center', 'shopglut' ), 'flex-end' => __( 'Right', 'shopglut' ), 'justify' => __( 'Full width', 'shopglut' ) ),
						'default' => '',
					),
					array(
						'id'      => 'layout',
						'type'    => 'select',
						'title'   => __( 'Tab layout', 'shopglut' ),
						'options' => array( '' => __( 'Template', 'shopglut' ), 'horizontal' => __( 'Tabs on top', 'shopglut' ), 'vertical-left' => __( 'Tabs on the left', 'shopglut' ), 'vertical-right' => __( 'Tabs on the right', 'shopglut' ) ),
						'default' => '',
					),
				),
			),
		),
	)
);
