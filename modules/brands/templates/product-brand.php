<?php
/**
 * Brands of a product. Override: yourtheme/shopglut/brands/product-brand.php
 *
 * @var ShopGlut_Module_Brands $this
 * @var array                  $args brands (name, logo, title, link, tooltip), separator.
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

$items = array();
foreach ( $args['brands'] as $brand ) {
	$inner   = $brand['logo'] ? '<img src="' . esc_url( $brand['logo'] ) . '" alt="' . esc_attr( $brand['name'] ) . '">' : '';
	$inner  .= $brand['title'] ? '<span>' . esc_html( $brand['name'] ) . '</span>' : '';
	$tip     = $brand['tooltip'] ? ' title="' . esc_attr( $brand['tooltip'] ) . '"' : '';
	$items[] = $brand['link'] ? '<a href="' . esc_url( $brand['link'] ) . '"' . $tip . '>' . $inner . '</a>' : $inner;
}
echo implode( esc_html( $args['separator'] ), $items ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
