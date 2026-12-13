<?php
/**
 * Grouped brand list. Override: yourtheme/shopglut/brands/az-list.php
 *
 * @var ShopGlut_Module_Brands $this
 * @var array                  $args groups (heading => WP_Term[]), tabs, columns.
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="sg-brand-az<?php echo $args['tabs'] ? ' has-tabs' : ''; ?>" style="--sg-az-cols:<?php echo (int) $args['columns']; ?>">
	<nav>
		<?php if ( $args['tabs'] ) : ?>
			<a href="#" data-sg-tab="" aria-current="true"><?php esc_html_e( 'All', 'shopglut' ); ?></a>
		<?php endif; ?>
		<?php foreach ( array_keys( $args['groups'] ) as $heading ) : ?>
			<a href="#sg-brand-<?php echo esc_attr( md5( (string) $heading ) ); ?>" data-sg-tab="sg-brand-<?php echo esc_attr( md5( (string) $heading ) ); ?>"><?php echo esc_html( $heading ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php foreach ( $args['groups'] as $heading => $terms ) : ?>
		<div class="sg-brand-letter" id="sg-brand-<?php echo esc_attr( md5( (string) $heading ) ); ?>">
			<h3><?php echo esc_html( $heading ); ?></h3>
			<ul>
				<?php foreach ( $terms as $term ) : ?>
					<?php $link = get_term_link( $term ); ?>
					<li><a href="<?php echo esc_url( is_wp_error( $link ) ? '' : $link ); ?>"><?php echo esc_html( $term->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endforeach; ?>
</div>
