<?php
/**
 * Cart Share Template
 *
 * @package ShopGlut
 */

if (!defined('ABSPATH')) {
    exit;
}

// Get settings safely
$options = ShopGlut_Side_Cart::options();
$button_text = isset($options['cart-share-button-text']) && !is_array($options['cart-share-button-text']) ? $options['cart-share-button-text'] : __('Share Cart', 'shopglut');
?>

<div class="shopglut-cart-share-wrapper">
    <button type="button" class="shopglut-cart-share-button">
        <?php echo ShopGlut_Side_Cart::icon('share-nodes'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        <span><?php echo esc_html($button_text); ?></span>
    </button>
</div>
