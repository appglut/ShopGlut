<?php
/**
 * Brand page header. Override: yourtheme/shopglut/brands/header.php
 *
 * @var ShopGlut_Module_Brands $this
 * @var array                  $args term, banner, banner_link, new_tab, logo, website.
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

if ( ! $args['banner'] && ! $args['logo'] && ! $args['website'] ) {
	return;
}
?>
<div class="sg-brand-header">
	<?php if ( $args['banner'] ) : ?>
		<div class="sg-brand-banner">
			<?php if ( $args['banner_link'] ) : ?>
				<a href="<?php echo esc_url( $args['banner_link'] ); ?>" rel="noopener"<?php echo $args['new_tab'] ? ' target="_blank"' : ''; ?>><?php echo wp_get_attachment_image( $args['banner'], 'full', false, array( 'alt' => $args['term']->name ) ); ?></a>
			<?php else : ?>
				<?php echo wp_get_attachment_image( $args['banner'], 'full', false, array( 'alt' => $args['term']->name ) ); ?>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<?php if ( $args['logo'] ) : ?>
		<img src="<?php echo esc_url( $args['logo'] ); ?>" alt="<?php echo esc_attr( $args['term']->name ); ?>">
	<?php endif; ?>
	<?php if ( $args['website'] ) : ?>
		<p><?php echo wp_kses_post( $args['website'] ); ?></p>
	<?php endif; ?>
</div>
