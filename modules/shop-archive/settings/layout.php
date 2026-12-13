<?php
/**
 * Shop layout options besides the design's own sections: what the product list leaves out.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

ShopGlut_Schema::createMetabox(
	'shopg_options_settings',
	array( 'title' => esc_html__( 'Left out products', 'shopglut' ) )
);

ShopGlut_Schema::createSection(
	'shopg_options_settings',
	array(
		'fields' => array(
			array(
				'id'          => 'shopg-layouts-exclude-products',
				'type'        => 'select_products',
				'title'       => esc_html__( 'Exclude Products', 'shopglut' ),
				'multiple'    => true,
				'placeholder' => esc_html__( 'Choose Product', 'shopglut' ),
			),
			array(
				'id'          => 'shopg-layouts-exclude-categories',
				'type'        => 'select',
				'title'       => esc_html__( 'Exclude Categories', 'shopglut' ),
				'multiple'    => true,
				'placeholder' => esc_html__( 'Choose Category', 'shopglut' ),
				'options'     => 'categories',
				'query_args'  => array( 'taxonomy' => 'product_cat' ),
			),
			array(
				'id'          => 'shopg-layouts-exclude-tags',
				'type'        => 'select',
				'title'       => esc_html__( 'Exclude Tags', 'shopglut' ),
				'multiple'    => true,
				'placeholder' => esc_html__( 'Choose Tag', 'shopglut' ),
				'options'     => 'categories',
				'query_args'  => array( 'taxonomy' => 'product_tag' ),
			),
		),
	)
);
