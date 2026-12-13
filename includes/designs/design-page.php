<?php
/**
 * A WooCommerce page in a ShopGlut page design: the theme's header and footer around the design. The design
 * is rendered first, so styles it needs are enqueued before wp_head().
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

$shopglut_block = wp_is_block_theme();
ob_start();
echo '<div class="woocommerce shopglut-design-main">';
echo ShopGlut_Design_Router::render(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the renderer.
echo '</div>';
$shopglut_content = ob_get_clean();

if ( ! $shopglut_block ) {
	get_header( 'shop' );
	echo $shopglut_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered above.
	get_footer( 'shop' );
	return;
}

ob_start();
echo do_blocks( '<!-- wp:template-part {"slug":"header","tagName":"header"} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block output.
echo '<main class="wp-block-group">' . $shopglut_content . '</main>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered above.
echo do_blocks( '<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block output.
$shopglut_page = ob_get_clean();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'woocommerce woocommerce-page shopglut-design' ); ?>>
<?php wp_body_open(); ?>
<div class="wp-site-blocks">
<?php echo $shopglut_page; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered above. ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
