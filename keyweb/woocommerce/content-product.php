<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files - you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woo.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
    return;
}
?>
<li <?php wc_product_class( 'menu-item-card', $product ); ?>>
    <div class="product-inner">

        <div class="product-image">
            <a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="product-link">
                <?php echo woocommerce_get_product_thumbnail( 'full' ); ?>
            </a>
        </div>

        <div class="product-info">
            <a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="product-title-link">
                <?php
                /**
                 * Hook: woocommerce_shop_loop_item_title.
                 *
                 * @hooked woocommerce_template_loop_product_title - 10
                 */
                do_action( 'woocommerce_shop_loop_item_title' );
                ?>
            </a>
            <?php if ( $short_desc = $product->get_short_description() ) : ?>
            <div class="short-description">
                <?php echo wp_kses_post( $short_desc ); ?>
            </div>
            <?php endif; ?>


            <div class="product-actions">
                <div class="product-price">
                    <?php
                /**
                 * Hook: woocommerce_after_shop_loop_item_title.
                 *
                 * @hooked woocommerce_template_loop_rating - 5
                 * @hooked woocommerce_template_loop_price - 10
                 */
                do_action( 'woocommerce_after_shop_loop_item_title' );
                ?>
                </div>
                <!-- Nút "Đặt món +" -->
                <button type="button" class="dat-mon-btn"
                    data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
                    Đặt món +
                </button>
            </div>
        </div>

    </div>

    <!-- POPUP ĐẶT MÓN -->
    <div id="order-popup-<?php echo esc_attr( $product->get_id() ); ?>" class="order-popup">
        <div class="popup-overlay"></div>
        <div class="popup-content">
            <button class="popup-close" type="button">&times;</button>

            <div class="popup-head">
                <?php if ( has_post_thumbnail() ) : ?>
                <img src="<?php echo esc_url( get_the_post_thumbnail_url( $product->get_id(), 'medium' ) ); ?>"
                    alt="<?php echo esc_attr( $product->get_name() ); ?>">
                <?php endif; ?>
                <h3><?php echo esc_html( $product->get_name() ); ?></h3>
            </div>

            <div class="order-popup-body">
                <div class="note-section">
                    <label>
                        <i class="fas fa-pencil-alt"></i>
                        <input type="text" class="order-note" placeholder="Thêm ghi chú món này">
                    </label>
                </div>

                <div class="popup-bottom">
                    <div class="quantity-section">
                        <button type="button" class="qty-btn qty-minus">−</button>
                        <input type="number" class="quantity-input" value="1" min="1" readonly>
                        <button type="button" class="qty-btn qty-plus">+</button>
                    </div>

                    <button type="button" class="add-to-cart-button"
                        data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
                        THÊM VÀO GIỎ
                        <span class="popup-price" data-base-price="<?php echo esc_attr( $product->get_price() ); ?>">
                            <?php echo number_format( $product->get_price(), 0, ',', '.' ); ?>₫
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</li>