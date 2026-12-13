<?php
/**
 * One brand in a grid or carousel. Override: yourtheme/shopglut/brands/tile.php
 *
 * @var ShopGlut_Module_Brands $this
 * @var array                  $args term, logo, link, tooltip, title (before | after | none), count.
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

$name  = ! $args['logo'] || 'none' !== $args['title'] ? '<span>' . esc_html( $args['term']->name ) . '</span>' : '';
$image = $args['logo'] ? '<img src="' . esc_url( $args['logo'] ) . '" alt="' . esc_attr( $name ? '' : $args['term']->name ) . '" loading="lazy">' : '';
?>
<a class="sg-brands-item" href="<?php echo esc_url( $args['link'] ); ?>"<?php echo $args['tooltip'] ? ' title="' . esc_attr( $args['tooltip'] ) . '"' : ''; ?>>
	<?php echo 'before' === $args['title'] ? $name . $image : $image . $name; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>
	<?php if ( $args['count'] ) : ?>
		<small><?php echo (int) $args['term']->count; ?></small>
	<?php endif; ?>
</a>
